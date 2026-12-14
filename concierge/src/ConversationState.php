<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * The conversation state. It lives in the guest's browser (session storage) and travels with each request;
 * the server stores nothing. It is therefore UNTRUSTED: every field is re-validated here, and an invalid value
 * is dropped (never trusted, never an error). It holds codes and ids only: no free text, no personal data.
 */
final class ConversationState
{
    public const MAX_PARTY = 30;

    /** @param string[] $interests  @param string[] $planIds */
    public function __construct(
        public string $stage = 'discover',
        public array $interests = [],
        public ?int $adults = null,
        public ?int $children = null,
        public ?string $time = null,
        public array $planIds = [],
        public ?string $journeyId = null,
        public int $turns = 0,
        public array $shown = []
    ) {
    }

    public static function fromClient(mixed $raw, KnowledgeBase $kb, int $maxPlan): self
    {
        $s = new self();
        if (!is_array($raw)) {
            return $s;
        }
        $rules = $kb->rules();
        if (isset($raw['stage']) && is_string($raw['stage']) && in_array($raw['stage'], $rules['stages'], true)) {
            $s->stage = $raw['stage'];
        }
        if (isset($raw['interests']) && is_array($raw['interests'])) {
            $s->interests = self::allowed($raw['interests'], $rules['interests']);
        }
        $s->adults = self::party($raw['adults'] ?? null);
        $s->children = self::party($raw['children'] ?? null);
        if (isset($raw['time']) && is_string($raw['time']) && in_array($raw['time'], $rules['time_options'], true)) {
            $s->time = $raw['time'];
        }
        if (isset($raw['plan_ids']) && is_array($raw['plan_ids'])) {
            foreach ($raw['plan_ids'] as $id) {
                if (is_string($id) && $kb->plannerAddable($id) && !in_array($id, $s->planIds, true) && count($s->planIds) < $maxPlan) {
                    $s->planIds[] = $id;
                }
            }
        }
        if (isset($raw['journey_id']) && is_string($raw['journey_id']) && $kb->hasJourney($raw['journey_id'])) {
            $s->journeyId = $raw['journey_id'];
        }
        if (isset($raw['shown_ids']) && is_array($raw['shown_ids'])) {
            foreach ($raw['shown_ids'] as $id) {
                if (is_string($id) && $kb->hasExperience($id) && !in_array($id, $s->shown, true) && count($s->shown) < 12) {
                    $s->shown[] = $id;
                }
            }
        }
        if (isset($raw['turns']) && is_int($raw['turns']) && $raw['turns'] >= 0 && $raw['turns'] <= 100) {
            $s->turns = $raw['turns'];
        }
        return $s;
    }

    private static function party(mixed $v): ?int
    {
        return is_int($v) && $v >= 0 && $v <= self::MAX_PARTY ? $v : null;
    }

    /** @param array<mixed> $values @param string[] $allowed @return string[] */
    public static function allowed(array $values, array $allowed): array
    {
        $out = [];
        foreach ($values as $v) {
            if (is_string($v) && in_array($v, $allowed, true) && !in_array($v, $out, true)) {
                $out[] = $v;
            }
        }
        return array_slice($out, 0, 8);
    }

    public function toArray(): array
    {
        return [
            'stage' => $this->stage,
            'interests' => $this->interests,
            'adults' => $this->adults,
            'children' => $this->children,
            'time' => $this->time,
            'plan_ids' => $this->planIds,
            'journey_id' => $this->journeyId,
            'turns' => $this->turns,
            'shown_ids' => $this->shown,
        ];
    }

    /** What the model may be told: codes only, no personal data. */
    public function forModel(): array
    {
        $a = $this->toArray();
        return $a;
    }

    public function hasPlan(): bool
    {
        return $this->planIds !== [] || $this->journeyId !== null;
    }
}
