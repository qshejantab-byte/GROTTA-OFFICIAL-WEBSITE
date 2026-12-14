<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/** Provider-neutral request. Contains only what the model needs: no visitor identity, no IP, no headers. */
final class ProviderRequest
{
    /**
     * @param string $system        house rules (from rules.json)
     * @param array  $context       approved catalogue view (KnowledgeBase::compactForModel())
     * @param array  $messages      [['role'=>'user|assistant','text'=>'...'], ...] untrusted, sanitised
     * @param array  $state         codes only (ConversationState::forModel())
     * @param array  $schema        JSON schema the reply must follow (ResponseSchema::definition())
     */
    public function __construct(
        public readonly string $system,
        public readonly array $context,
        public readonly array $messages,
        public readonly array $state,
        public readonly array $schema,
        public readonly int $maxOutputTokens,
        public readonly int $timeoutSeconds,
        public readonly bool $isRetry = false
    ) {
    }
}
