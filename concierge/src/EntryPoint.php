<?php
declare(strict_types=1);

namespace Grotta\Concierge;

use Grotta\Concierge\Provider\HttpTransport;
use Grotta\Concierge\Provider\ProviderFactory;
use Grotta\Concierge\Provider\ProviderInterface;

/**
 * HTTP layer: same-origin, HTTPS-only, POST JSON only, size-limited. Pure function of ($server, $body) so it is
 * testable without a web server. Returns [status, headers, json]. The thin public file only wires PHP globals to it.
 * No cookies, sessions or CORS headers are ever sent: there is no session state to protect and no cross-origin use.
 */
final class EntryPoint
{
    private const HEADERS = ['Content-Type' => 'application/json; charset=utf-8', 'Cache-Control' => 'no-store', 'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'no-referrer'];

    public static function run(Config $cfg, array $server, string $body, ?ProviderInterface $providerOverride = null, ?\Closure $now = null, ?HttpTransport $transport = null): array
    {
        @ini_set('display_errors', '0');                       // never print PHP errors to a guest
        @ini_set('log_errors', '1');
        try {
            return self::dispatch($cfg, $server, $body, $providerOverride, $now ?? static fn(): int => time(), $transport);
        } catch (\Throwable) {
            // Nothing about the failure (message, file, trace) is ever returned. The host's error log has the details.
            return [500, self::HEADERS, json_encode(['ok' => false, 'error' => 'server_error'])];
        }
    }

    private static function fallback(string $reason): array
    {
        return [200, self::HEADERS, json_encode(['ok' => true, 'mode' => 'fallback', 'reason' => $reason, 'engine' => 'none', 'reply' => ['text' => 'The concierge is unavailable right now. You can still browse the experiences and prepare a WhatsApp message for the Grotta team.', 'notes' => []], 'cards' => [], 'journey' => null, 'common_notes' => [], 'suggested_replies' => [], 'actions' => [['type' => 'open_whatsapp_review', 'plan_ids' => [], 'journey_id' => null]]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
    }

    private static function dispatch(Config $cfg, array $server, string $body, ?ProviderInterface $providerOverride, \Closure $now, ?HttpTransport $transport): array
    {
        $reply = static fn(int $s, array $b, array $h = []): array => [$s, $h + self::HEADERS, json_encode($b, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];

        if (!$cfg->isConfigured()) {
            return self::fallback('not_configured');           // fail closed but calm: the page shows its non-AI path
        }
        $dir = static fn(string $k): ?string => is_string($cfg->get($k)) && $cfg->get($k) !== '' ? (string)$cfg->get($k) : null;
        $logger = new Logger($dir('log_dir'), $cfg->int('max_log_bytes_per_day'), $now);
        if (($problems = $cfg->productionProblems()) !== []) {
            $logger->event('misconfigured', ['code' => $problems[0]]);
            return self::fallback('misconfigured');
        }
        if (($server['REQUEST_METHOD'] ?? '') !== 'POST') {
            return $reply(405, ['ok' => false, 'error' => 'method_not_allowed'], ['Allow' => 'POST']);
        }
        $https = ($server['HTTPS'] ?? '') !== '' && strtolower((string)$server['HTTPS']) !== 'off' || (string)($server['SERVER_PORT'] ?? '') === '443';
        if ($cfg->get('require_https') === true && !$https) {
            return $reply(403, ['ok' => false, 'error' => 'https_required']);
        }
        $ct = strtolower((string)($server['CONTENT_TYPE'] ?? ''));
        if (!str_starts_with($ct, 'application/json')) {
            return $reply(415, ['ok' => false, 'error' => 'json_required']);
        }
        if (!self::sameOrigin($cfg, $server, $https)) {
            return $reply(403, ['ok' => false, 'error' => 'origin_not_allowed']);
        }
        if (strlen($body) > $cfg->int('max_body_bytes')) {
            return $reply(413, ['ok' => false, 'error' => 'body_too_large']);
        }
        try {
            $payload = json_decode($body, true, 8, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $reply(400, ['ok' => false, 'error' => 'bad_json']);
        }

        $kbDir = $dir('kb_dir');
        $src = $dir('catalogue_source_path');
        $manifest = $cfg->get('kb_manifest_required') === true;
        $loader = static function () use ($kbDir, $src, $manifest): KnowledgeBase {
            if ($kbDir === null) {
                throw new KnowledgeBaseException('kb_dir_not_set');
            }
            return KnowledgeBase::load($kbDir, $src, $manifest);
        };

        $provider = $providerOverride;
        if ($provider === null) {
            try {
                $provider = ProviderFactory::create($cfg, $transport);
            } catch (ProviderException $e) {
                $logger->event('ai_not_enabled', ['code' => preg_match('/^[a-z_]{3,40}$/', $e->getMessage()) === 1 ? $e->getMessage() : 'provider_error']);
                $provider = null;                              // no usable provider: the gateway serves the no-AI fallback
            }
        }

        // The visitor key is a salted hash. The raw address never reaches the provider, the logs or the counters' content.
        $key = hash('sha256', (string)$cfg->get('hash_salt') . '|' . self::clientIp($cfg, $server));
        @set_time_limit(max(30, $cfg->int('provider_timeout_s') * max(1, $cfg->int('max_attempts')) + 10));

        $limiter = new RateLimiter($dir('state_dir'), $cfg->int('limit_per_minute'), $cfg->int('limit_per_hour'), $now, $cfg->int('limit_per_day'), $cfg->int('duplicate_window_s'));
        $budget = new Budget($dir('state_dir'), $cfg->int('daily_request_cap'), $cfg->int('daily_token_cap'), $now, $cfg->int('monthly_request_cap'), $cfg->int('monthly_token_cap'));
        $gateway = new Gateway($cfg, $loader, $provider, $limiter, $budget, $logger);
        $out = $gateway->handle($payload, $key, $body);
        if (random_int(1, 100) === 1) {                        // housekeeping on about 1% of requests: no cron needed
            $limiter->sweep();
            $budget->sweep();
            $logger->purge($cfg->int('log_retention_days'));
        }
        $extra = isset($out['body']['retry_after']) ? ['Retry-After' => (string)$out['body']['retry_after']] : [];
        return $reply($out['status'], $out['body'], $extra);
    }

    /** REMOTE_ADDR, unless the request came through a proxy we were told to trust. */
    private static function clientIp(Config $cfg, array $server): string
    {
        $ip = (string)($server['REMOTE_ADDR'] ?? '');
        $trusted = (array)$cfg->get('trusted_proxies');
        if ($trusted !== [] && in_array($ip, $trusted, true)) {
            $hdr = (string)($server[(string)$cfg->get('client_ip_header')] ?? '');
            $first = trim(explode(',', $hdr)[0]);
            if ($first !== '' && filter_var($first, FILTER_VALIDATE_IP) !== false) {
                return $first;
            }
        }
        return $ip;
    }

    private static function sameOrigin(Config $cfg, array $server, bool $https): bool
    {
        $origin = (string)($server['HTTP_ORIGIN'] ?? '');
        if ($origin === '') {
            return false;                                          // browsers always send Origin on a JSON POST from a page
        }
        $host = (string)($server['HTTP_HOST'] ?? '');
        if ($host !== '' && hash_equals(($https ? 'https://' : 'http://') . $host, $origin)) {
            return true;
        }
        return in_array($origin, (array)$cfg->get('allowed_origins'), true);
    }
}
