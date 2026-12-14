<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

use Grotta\Concierge\ProviderException;
use Grotta\Concierge\ProviderTimeoutException;

/**
 * HTTPS-only cURL transport: certificate and host verification on, no redirects, bounded response size,
 * no verbose output, no cookies. Needs the curl and openssl extensions (unconfirmed on AOS: Task 40 gate).
 */
final class CurlTransport implements HttpTransport
{
    private const MAX_BYTES = 262144;

    public function post(string $url, array $headers, string $body, int $connectTimeoutS, int $totalTimeoutS): HttpResponse
    {
        if (!str_starts_with($url, 'https://')) {
            throw new ProviderException('provider_https_required');
        }
        if (!function_exists('curl_init')) {
            throw new ProviderException('provider_curl_missing');
        }
        $ch = curl_init($url);
        if ($ch === false) {
            throw new ProviderException('provider_network');
        }
        $respHeaders = [];
        $buf = '';
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => max(1, $connectTimeoutS),
            CURLOPT_TIMEOUT => max(1, $totalTimeoutS),
            CURLOPT_USERAGENT => 'GrottaConcierge/1',
            CURLOPT_VERBOSE => false,
            CURLOPT_COOKIEFILE => '',
            CURLOPT_HEADERFUNCTION => static function ($c, string $line) use (&$respHeaders): int {
                $p = strpos($line, ':');
                if ($p !== false) {
                    $respHeaders[strtolower(trim(substr($line, 0, $p)))] = trim(substr($line, $p + 1));
                }
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function ($c, string $chunk) use (&$buf): int {
                $buf .= $chunk;
                return strlen($buf) > self::MAX_BYTES ? 0 : strlen($chunk);     // 0 aborts: an oversized body is an error
            },
        ]);
        $ok = curl_exec($ch);
        $errno = curl_errno($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($ok === false) {
            if ($errno === 28) {
                throw new ProviderTimeoutException('provider_timeout');
            }
            throw new ProviderException(strlen($buf) > self::MAX_BYTES ? 'provider_bad_response' : 'provider_network');
        }
        return new HttpResponse($status, $respHeaders, $buf);
    }
}
