<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

use Grotta\Concierge\ProviderException;
use Grotta\Concierge\ProviderTimeoutException;

/**
 * Shared behaviour of the real provider adapters: one HTTPS call with bounded retries, an overall deadline,
 * and normalised errors. Subclasses only build the vendor request and read the vendor response.
 * Error codes (the ONLY text ever carried by exceptions, never bodies or keys):
 *   provider_auth, provider_bad_request, provider_budget_exhausted, provider_rate_limited, provider_overloaded,
 *   provider_server_error, provider_refusal, provider_bad_response, provider_timeout, provider_network.
 */
abstract class LiveProvider implements ProviderInterface
{
    /** @var callable */
    private $sleep;

    public function __construct(
        protected HttpTransport $http,
        protected string $model,
        private \Closure $keyReader,
        protected string $baseUrl,
        protected int $maxRetries = 1,
        ?callable $sleep = null
    ) {
        $this->sleep = $sleep ?? static function (int $ms): void { usleep($ms * 1000); };
    }

    /** @return array{0:string,1:string[],2:string} url, header lines, JSON body */
    abstract protected function build(ProviderRequest $r, string $key): array;

    abstract protected function parse(HttpResponse $res): ProviderResponse;

    /** Vendor-specific mapping of a non-2xx response to one of the normalised codes. */
    abstract protected function classify(HttpResponse $res): string;

    public function complete(ProviderRequest $request): ProviderResponse
    {
        $key = ($this->keyReader)();
        if (!is_string($key) || strlen($key) < 8) {
            throw new ProviderException('provider_auth');          // not configured: never call out without a key
        }
        [$url, $headers, $body] = $this->build($request, $key);
        $deadline = microtime(true) + max(2, $request->timeoutSeconds);
        $attempt = 0;
        while (true) {
            $remaining = (int)floor($deadline - microtime(true));
            if ($remaining < 1) {
                throw new ProviderTimeoutException('provider_timeout');
            }
            $res = $this->http->post($url, $headers, $body, min(5, $remaining), $remaining);
            if ($res->status >= 200 && $res->status < 300) {
                return $this->parse($res);
            }
            $code = $this->classify($res);
            $retryable = in_array($code, ['provider_rate_limited', 'provider_overloaded', 'provider_server_error'], true);
            if (!$retryable || $attempt >= $this->maxRetries) {
                throw new ProviderException($code);
            }
            $wait = 300 * (2 ** $attempt) + random_int(0, 150);
            $ra = isset($res->headers['retry-after']) && ctype_digit($res->headers['retry-after']) ? (int)$res->headers['retry-after'] * 1000 : 0;
            $wait = max($wait, $ra);
            if (microtime(true) + $wait / 1000 + 1 >= $deadline) {
                throw new ProviderException($code);                // no time left for a polite retry
            }
            ($this->sleep)($wait);
            $attempt++;
        }
    }

    protected static function statusCode(int $status): string
    {
        return match (true) {
            $status === 401, $status === 403 => 'provider_auth',
            $status === 429 => 'provider_rate_limited',
            $status === 529, $status === 503 => 'provider_overloaded',
            $status >= 500 => 'provider_server_error',
            default => 'provider_bad_request',
        };
    }

    /** Merge consecutive same-role messages and drop leading assistant turns: vendors require alternation. */
    protected static function alternate(array $messages): array
    {
        $out = [];
        foreach ($messages as $m) {
            $role = $m['role'] === 'assistant' ? 'assistant' : 'user';
            if ($out === [] && $role === 'assistant') {
                continue;
            }
            if ($out !== [] && $out[count($out) - 1]['role'] === $role) {
                $out[count($out) - 1]['text'] .= "\n" . $m['text'];
            } else {
                $out[] = ['role' => $role, 'text' => $m['text']];
            }
        }
        return $out;
    }

    protected static function json(mixed $v): string
    {
        return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
