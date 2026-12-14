<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

use Grotta\Concierge\Config;
use Grotta\Concierge\ProviderException;

/**
 * Chooses the adapter from PRIVATE configuration. Live AI is created only when it is explicitly enabled AND every
 * release gate is true AND a credential exists. Otherwise it throws a code and the gateway serves the no-AI fallback:
 * it never substitutes the mock for a live provider.
 */
final class ProviderFactory
{
    public const GATES = ['legal_review', 'management_content', 'provider_terms', 'privacy_notice'];

    public static function create(Config $cfg, ?HttpTransport $transport = null): ProviderInterface
    {
        $name = (string)$cfg->get('provider');
        if ($name === 'mock') {
            if (!$cfg->mockAllowed()) {
                throw new ProviderException('mock_refused_in_production');
            }
            return new MockProvider();
        }
        if ($name !== 'live') {
            throw new ProviderException('provider_not_available');
        }
        $l = (array)$cfg->get('live');
        if (($l['enabled'] ?? false) !== true) {
            throw new ProviderException('live_disabled');
        }
        foreach (self::GATES as $g) {
            if (($l['approvals'][$g] ?? false) !== true) {
                throw new ProviderException('release_gate_open');
            }
        }
        if ($cfg->liveKey() === null || (string)($l['model'] ?? '') === '') {
            throw new ProviderException('live_not_configured');
        }
        $base = (string)($l['base_url'] ?? '');
        if ($base !== '' && !str_starts_with($base, 'https://')) {
            throw new ProviderException('provider_https_required');
        }
        $http = $transport ?? new CurlTransport();
        $reader = static fn() => $cfg->liveKey();
        $retries = max(0, min(2, (int)($l['max_retries'] ?? 1)));
        return match ((string)($l['vendor'] ?? '')) {
            'anthropic' => new AnthropicProvider($http, (string)$l['model'], $reader, $base ?: 'https://api.anthropic.com', $retries, (string)($l['effort'] ?? 'low'), (int)($l['max_tokens'] ?? 1024)),
            'openai' => new OpenAiProvider($http, (string)$l['model'], $reader, $base ?: 'https://api.openai.com', $retries, (int)($l['max_tokens'] ?? 1024)),
            default => throw new ProviderException('live_not_configured'),
        };
    }
}
