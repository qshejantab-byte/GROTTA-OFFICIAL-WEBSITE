<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/** Raw provider output plus usage. The text is untrusted until ResponseValidator accepts it. */
final class ProviderResponse
{
    public function __construct(
        public readonly string $text,
        public readonly int $inputTokens = 0,
        public readonly int $outputTokens = 0
    ) {
    }
}
