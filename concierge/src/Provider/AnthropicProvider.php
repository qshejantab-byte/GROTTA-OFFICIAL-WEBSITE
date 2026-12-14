<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

use Grotta\Concierge\ProviderException;

/**
 * Anthropic Messages API adapter. Request shape follows the official documentation read on 2026-11-19
 * (messages, system blocks with cache_control, output_config.format json_schema, output_config.effort).
 * NOT yet run against the live API: no credentials or approval exist (Stage 2 gate).
 * The catalogue block is marked for prompt caching so repeated conversations reuse it.
 */
final class AnthropicProvider extends LiveProvider
{
    public function __construct(HttpTransport $http, string $model, \Closure $keyReader, string $baseUrl = 'https://api.anthropic.com',
        int $maxRetries = 1, private string $effort = 'low', private int $maxTokens = 1024, ?callable $sleep = null)
    {
        parent::__construct($http, $model, $keyReader, $baseUrl, $maxRetries, $sleep);
    }

    public function name(): string
    {
        return 'anthropic';
    }

    protected function build(ProviderRequest $r, string $key): array
    {
        $catalogue = self::json($r->context);
        $msgs = self::alternate($r->messages);
        if ($msgs === [] || $msgs[count($msgs) - 1]['role'] !== 'user') {
            throw new ProviderException('provider_bad_request');
        }
        // Conversation state (codes only) rides at the front of the last guest message, so the cached prefix stays identical.
        $msgs[count($msgs) - 1]['text'] = "<conversation_state>" . self::json($r->state) . "</conversation_state>\n" . $msgs[count($msgs) - 1]['text'];
        $body = [
            'model' => $this->model,
            // Thinking tokens count toward max_tokens, so leave room beyond the visible reply budget.
            'max_tokens' => max($r->maxOutputTokens, $this->maxTokens),
            'system' => [
                ['type' => 'text', 'text' => $r->system],
                ['type' => 'text', 'text' => "APPROVED CATALOGUE (the only source of facts):\n" . $catalogue, 'cache_control' => ['type' => 'ephemeral']],
            ],
            'messages' => array_map(static fn($m) => ['role' => $m['role'], 'content' => $m['text']], $msgs),
            'output_config' => ['effort' => $this->effort, 'format' => ['type' => 'json_schema', 'schema' => $r->schema]],
        ];
        return [rtrim($this->baseUrl, '/') . '/v1/messages', [
            'x-api-key: ' . $key,
            'anthropic-version: 2023-06-01',
            'content-type: application/json',
            'accept: application/json',
        ], self::json($body)];
    }

    protected function classify(HttpResponse $res): string
    {
        $d = json_decode($res->body, true);
        $msg = is_array($d) ? (string)($d['error']['message'] ?? '') : '';
        $err = is_array($d) ? (string)($d['error']['details']['error_code'] ?? '') : '';
        if ($err === 'enforced_spend_limit_reached' || ($res->status === 400 && str_starts_with($msg, 'You have reached your specified'))) {
            return 'provider_budget_exhausted';                    // a spend limit, not a transient rate limit: never retried
        }
        return self::statusCode($res->status);
    }

    protected function parse(HttpResponse $res): ProviderResponse
    {
        $d = json_decode($res->body, true, 32);
        if (!is_array($d) || ($d['type'] ?? '') !== 'message' || !is_array($d['content'] ?? null)) {
            throw new ProviderException('provider_bad_response');
        }
        if (($d['stop_reason'] ?? '') === 'refusal') {
            throw new ProviderException('provider_refusal');
        }
        $text = '';
        foreach ($d['content'] as $b) {
            if (is_array($b) && ($b['type'] ?? '') === 'text' && is_string($b['text'] ?? null)) {
                $text .= $b['text'];
            }
        }
        $u = (array)($d['usage'] ?? []);
        $in = (int)($u['input_tokens'] ?? 0) + (int)($u['cache_creation_input_tokens'] ?? 0) + (int)($u['cache_read_input_tokens'] ?? 0);
        return new ProviderResponse($text, $in, (int)($u['output_tokens'] ?? 0));
    }
}
