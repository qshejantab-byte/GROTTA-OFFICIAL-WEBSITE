<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

use Grotta\Concierge\ProviderException;

/**
 * OpenAI Responses API adapter (structured output via text.format json_schema, strict; store:false so responses
 * are not kept by the application-state feature). Shapes follow the OpenAI structured-outputs guide read on 2026-11-19.
 * NOT yet run against the live API: no credentials or approval exist (Stage 2 gate).
 */
final class OpenAiProvider extends LiveProvider
{
    public function __construct(HttpTransport $http, string $model, \Closure $keyReader, string $baseUrl = 'https://api.openai.com',
        int $maxRetries = 1, private int $maxTokens = 1024, ?callable $sleep = null)
    {
        parent::__construct($http, $model, $keyReader, $baseUrl, $maxRetries, $sleep);
    }

    public function name(): string
    {
        return 'openai';
    }

    /** Strict mode wants nullable fields as type unions rather than anyOf with null. */
    public static function strictSchema(array $s): array
    {
        if (isset($s['anyOf']) && count($s['anyOf']) === 2) {
            $types = array_map(static fn($x) => $x['type'] ?? null, $s['anyOf']);
            if (in_array('null', $types, true)) {
                $other = $types[0] === 'null' ? $types[1] : $types[0];
                return ['type' => [$other, 'null']];
            }
        }
        foreach (['properties'] as $k) {
            if (isset($s[$k])) {
                foreach ($s[$k] as $n => $v) {
                    $s[$k][$n] = self::strictSchema($v);
                }
            }
        }
        if (isset($s['items'])) {
            $s['items'] = self::strictSchema($s['items']);
        }
        return $s;
    }

    protected function build(ProviderRequest $r, string $key): array
    {
        $msgs = self::alternate($r->messages);
        if ($msgs === [] || $msgs[count($msgs) - 1]['role'] !== 'user') {
            throw new ProviderException('provider_bad_request');
        }
        $msgs[count($msgs) - 1]['text'] = "<conversation_state>" . self::json($r->state) . "</conversation_state>\n" . $msgs[count($msgs) - 1]['text'];
        $body = [
            'model' => $this->model,
            'instructions' => $r->system . "\n\nAPPROVED CATALOGUE (the only source of facts):\n" . self::json($r->context),
            'input' => array_map(static fn($m) => ['role' => $m['role'], 'content' => $m['text']], $msgs),
            'max_output_tokens' => max($r->maxOutputTokens, $this->maxTokens),
            'store' => false,
            'text' => ['format' => ['type' => 'json_schema', 'name' => 'concierge_reply', 'strict' => true, 'schema' => self::strictSchema($r->schema)]],
        ];
        return [rtrim($this->baseUrl, '/') . '/v1/responses', [
            'Authorization: Bearer ' . $key,
            'Content-Type: application/json',
            'Accept: application/json',
        ], self::json($body)];
    }

    protected function classify(HttpResponse $res): string
    {
        $d = json_decode($res->body, true);
        $code = is_array($d) ? (string)($d['error']['code'] ?? $d['error']['type'] ?? '') : '';
        if ($code === 'insufficient_quota' || $code === 'billing_hard_limit_reached') {
            return 'provider_budget_exhausted';
        }
        return self::statusCode($res->status);
    }

    protected function parse(HttpResponse $res): ProviderResponse
    {
        $d = json_decode($res->body, true, 32);
        if (!is_array($d) || !is_array($d['output'] ?? null)) {
            throw new ProviderException('provider_bad_response');
        }
        if (($d['status'] ?? 'completed') === 'incomplete') {
            throw new ProviderException('provider_bad_response');      // truncated output cannot match the schema
        }
        $text = '';
        foreach ($d['output'] as $item) {
            foreach ((array)($item['content'] ?? []) as $c) {
                if (($c['type'] ?? '') === 'refusal') {
                    throw new ProviderException('provider_refusal');
                }
                if (($c['type'] ?? '') === 'output_text' && is_string($c['text'] ?? null)) {
                    $text .= $c['text'];
                }
            }
        }
        $u = (array)($d['usage'] ?? []);
        return new ProviderResponse($text, (int)($u['input_tokens'] ?? 0), (int)($u['output_tokens'] ?? 0));
    }
}
