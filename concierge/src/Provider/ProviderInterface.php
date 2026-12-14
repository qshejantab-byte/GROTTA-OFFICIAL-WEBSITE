<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/**
 * The ONLY thing the conversation engine knows about an AI provider.
 * A provider adapter turns a ProviderRequest into one HTTPS call (or a mock) and returns the model's raw text,
 * which MUST be a JSON document matching ResponseSchema. The engine validates it; adapters never are trusted.
 *
 * Contract:
 *  - throw ProviderTimeoutException when the call exceeds $request->timeoutSeconds;
 *  - throw ProviderException for any other transport or API failure (no secrets or bodies in the message);
 *  - never receive or add IP addresses, device data, the WhatsApp number or any link;
 *  - never log message content.
 */
interface ProviderInterface
{
    public function name(): string;

    public function complete(ProviderRequest $request): ProviderResponse;
}
