<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Settings. The REAL config file lives in a private folder above public_html and holds the provider
 * credential in Task 44. Nothing secret is ever stored in this repository: config.sample.php has no key.
 */
final class Config
{
    private const DEFAULTS = [
        'environment' => 'production',        // 'production' | 'development' | 'test'. Mock provider is refused in production.
        'provider' => 'none',                 // 'none' | 'mock' (dev/test only) | 'live'
        'kb_dir' => null,                     // folder holding the generated and hand-written KB files
        'catalogue_source_path' => null,      // path of js/experiences-data.js on the host, for the stale-hash check
        'state_dir' => null,                  // rate-limit and budget counters (private, writable)
        'log_dir' => null,                    // content-free logs (private, writable)
        'hash_salt' => '',                    // salt for hashing the visitor key (set in the private config)
        'require_https' => true,
        'allowed_origins' => [],              // extra exact origins; same-origin is always allowed
        'max_body_bytes' => 16384,
        'max_messages' => 12,
        'max_user_turns' => 10,
        'max_message_chars' => 1000,
        'max_total_chars' => 6000,
        'max_plan_ids' => 12,
        'max_output_tokens' => 400,
        'provider_timeout_s' => 12,
        'max_attempts' => 2,                  // provider calls per guest message when validation fails
        'limit_per_minute' => 6,
        'limit_per_hour' => 40,
        'daily_request_cap' => 1500,
        'daily_token_cap' => 2000000,
        'max_log_bytes_per_day' => 1000000,
        'log_retention_days' => 30,           // code-only logs older than this are deleted
        'limit_per_day' => 150,               // per visitor, rolling 24 h
        'monthly_request_cap' => 30000,       // global model calls per calendar month
        'monthly_token_cap' => 60000000,      // global estimated tokens per calendar month
        'duplicate_window_s' => 2,            // an identical request from the same visitor inside this window is refused
        'trusted_proxies' => [],              // REMOTE_ADDR values allowed to supply the real client address
        'client_ip_header' => 'HTTP_X_FORWARDED_FOR',
        'kb_manifest_required' => false,      // production: true (every KB file must match its sealed hash)
        /* Live AI is OFF unless every release gate below is explicitly true in the PRIVATE config. */
        'live' => [
            'enabled' => false,
            'vendor' => '',                   // 'anthropic' | 'openai'
            'model' => '',
            'api_key_file' => '',             // path to a private file holding ONLY the key (preferred), or:
            'api_key_env' => '',              // name of an environment variable holding the key
            'base_url' => '',                 // optional override; must be https
            'max_retries' => 1,
            'max_tokens' => 1024,
            'effort' => 'low',
            'approvals' => ['legal_review' => false, 'management_content' => false, 'provider_terms' => false, 'privacy_notice' => false],
        ],
    ];

    private array $v;
    private bool $configured;

    private function __construct(array $v, bool $configured)
    {
        $this->v = $v;
        $this->configured = $configured;
    }

    public static function fromArray(array $overrides): self
    {
        return new self(array_merge(self::DEFAULTS, $overrides), true);
    }

    /** Loads a PHP file that returns an array. A missing or unreadable file means "not configured" (fail closed). */
    public static function load(?string $path): self
    {
        if ($path === null || !is_file($path) || !is_readable($path)) {
            return new self(self::DEFAULTS, false);
        }
        $data = (static function (string $p) {
            return include $p;
        })($path);
        return is_array($data) ? new self(array_merge(self::DEFAULTS, $data), true) : new self(self::DEFAULTS, false);
    }

    public function get(string $key): mixed
    {
        return $this->v[$key] ?? null;
    }

    public function int(string $key): int
    {
        return (int)($this->v[$key] ?? 0);
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    /** Settings that must not be left weak in production. Returns problem codes (never values). */
    public function productionProblems(): array
    {
        if ($this->v['environment'] !== 'production') {
            return [];
        }
        $p = [];
        if (strlen((string)$this->v['hash_salt']) < 16 || str_contains(strtolower((string)$this->v['hash_salt']), 'change-me')) {
            $p[] = 'weak_hash_salt';
        }
        if ($this->v['require_https'] !== true) {
            $p[] = 'https_not_required';
        }
        foreach (['kb_dir', 'state_dir', 'log_dir'] as $k) {
            if (!is_string($this->v[$k]) || $this->v[$k] === '') {
                $p[] = 'missing_' . $k;
            }
        }
        if ($this->v['kb_manifest_required'] !== true) {
            $p[] = 'kb_manifest_not_required';
        }
        return $p;
    }

    /** The provider credential, read at call time from a private file or an environment variable. Never logged. */
    public function liveKey(): ?string
    {
        $l = (array)$this->v['live'];
        if (is_string($l['api_key_file'] ?? null) && $l['api_key_file'] !== '' && is_file($l['api_key_file']) && is_readable($l['api_key_file'])) {
            $k = trim((string)file_get_contents($l['api_key_file']));
            return $k !== '' ? $k : null;
        }
        if (is_string($l['api_key_env'] ?? null) && $l['api_key_env'] !== '') {
            $k = getenv($l['api_key_env']);
            return is_string($k) && $k !== '' ? $k : null;
        }
        return null;
    }

    public function mockAllowed(): bool
    {
        return in_array($this->v['environment'], ['development', 'test'], true);
    }
}
