<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/** The only network seam of the live adapters. Tests inject a fake; production uses CurlTransport. */
interface HttpTransport
{
    /**
     * @param string[] $headers "Name: value" lines
     * @throws \Grotta\Concierge\ProviderTimeoutException when the timeout is hit
     * @throws \Grotta\Concierge\ProviderException         for any other transport failure (no secrets in the message)
     */
    public function post(string $url, array $headers, string $body, int $connectTimeoutS, int $totalTimeoutS): HttpResponse;
}
