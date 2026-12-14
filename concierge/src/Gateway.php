<?php
declare(strict_types=1);

namespace Grotta\Concierge;

use Grotta\Concierge\Provider\ProviderInterface;

/**
 * The conversation engine. Discover -> Understand -> Recommend -> Plan -> Review -> WhatsApp.
 *
 * Guarantees (each covered by tests):
 *  - the model never supplies a price, status, link or phone number: facts are rendered from the catalogue;
 *  - unknown ids, unsupported numbers, confirmation claims and similar are rejected, then retried once, then a safe reply;
 *  - the guest's text is never stored or logged; no visitor identity reaches the provider;
 *  - when anything fails, the guest gets a calm fallback and can still browse and reach WhatsApp.
 */
final class Gateway
{
    /** @param \Closure():KnowledgeBase $kbLoader */
    public function __construct(
        private Config $cfg,
        private \Closure $kbLoader,
        private ?ProviderInterface $provider,
        private RateLimiter $limiter,
        private Budget $budget,
        private Logger $log
    ) {
    }

    /** @return array{status:int,body:array} */
    public function handle(mixed $payload, string $visitorKey, string $fingerprint = ''): array
    {
        $t0 = hrtime(true);
        $ms = static fn(): int => (int)((hrtime(true) - $t0) / 1e6);

        try {
            $req = (new RequestValidator($this->cfg))->validate($payload);
        } catch (RequestException $e) {
            $this->log->event('rejected', ['code' => $e->errorCode, 'status' => $e->httpStatus, 'latency_ms' => $ms()]);
            return ['status' => $e->httpStatus, 'body' => ['ok' => false, 'error' => $e->errorCode]];
        }

        try {
            $kb = ($this->kbLoader)();
        } catch (KnowledgeBaseException $e) {
            $this->log->event('kb_unavailable', ['code' => $e instanceof KnowledgeBaseStaleException ? 'stale' : 'invalid']);
            return ['status' => 200, 'body' => $this->fallbackBody(null, 'kb_unavailable', 'We can still help you browse. Please try again later.')];
        }

        if ($fingerprint !== '' && $this->limiter->duplicate($visitorKey, $fingerprint)) {
            $this->log->event('duplicate_request', ['code' => 'duplicate']);
            return ['status' => 409, 'body' => ['ok' => false, 'error' => 'duplicate_request']];
        }

        $rl = $this->limiter->hit($visitorKey);
        if (!$rl['allowed']) {
            $this->log->event('rate_limited', ['code' => 'rate', 'latency_ms' => $ms()]);
            $b = $this->fallbackBody($kb, 'rate_limited', $kb->text('fallback_rate'));
            $b['retry_after'] = $rl['retry_after'];
            return ['status' => 429, 'body' => $b];
        }

        $state = ConversationState::fromClient($req['state'], $kb, $this->cfg->int('max_plan_ids'));
        foreach ($req['plan_ids'] as $id) {
            if (is_string($id) && $kb->plannerAddable($id) && !in_array($id, $state->planIds, true) && count($state->planIds) < $this->cfg->int('max_plan_ids')) {
                $state->planIds[] = $id;                       // the existing planner is the source of the plan
            }
        }
        $render = new FactRenderer($kb);

        if ($req['action'] === 'start' || $req['action'] === 'reset') {
            $state = $req['action'] === 'reset' ? new ConversationState('discover', [], null, null, null, $state->planIds) : $state;
            $state->stage = 'discover';
            $this->log->event('start', ['mode' => 'rules', 'latency_ms' => $ms(), 'kb' => $kb->version()]);
            return ['status' => 200, 'body' => $this->body($kb, 'rules', null, 'discover', $kb->text('greeting'), [], [], null, [], $state, [], $kb->text('privacy_notice'))];
        }

        $userTexts = array_values(array_map(static fn($m) => $m['text'], array_filter($req['messages'], static fn($m) => $m['role'] === 'user')));
        $last = $userTexts[count($userTexts) - 1];
        $state->turns = $req['user_turns'];

        if ($req['user_turns'] > $this->cfg->int('max_user_turns')) {
            $this->log->event('conversation_long', ['turns' => $req['user_turns']]);
            return ['status' => 200, 'body' => $this->fallbackBody($kb, 'conversation_long', $kb->text('conversation_long'), $state)];
        }
        if (InputGuard::isInjection($last)) {
            $this->log->event('injection_suspected', ['mode' => 'rules']);
            return ['status' => 200, 'body' => $this->body($kb, 'rules', 'injection', $state->stage, $kb->text('injection'), [], [], null, [], $state, [])];
        }
        if (InputGuard::isBookingConfirmationRequest($last)) {
            $this->log->event('booking_confirm_request', ['mode' => 'rules']);
            return ['status' => 200, 'body' => $this->body($kb, 'rules', 'booking_confirm', $state->stage, $kb->text('booking_confirm'), [], [], null, [], $state, $this->handoffActions($state))];
        }

        $cmd = InputGuard::planCommand($last, $kb);
        if ($cmd !== null) {
            $this->log->event('plan_command', ['mode' => 'rules', 'cards' => count($cmd['ids'])]);
            return ['status' => 200, 'body' => $this->planReply($kb, $cmd, $state)];
        }

        $topics = InputGuard::topics($kb, $last);

        if ($this->provider === null) {
            return ['status' => 200, 'body' => $this->fallbackBody($kb, 'ai_unavailable', $kb->text('fallback_ai_unavailable'), $state, $topics)];
        }
        // A real provider never sees a guest message unless the knowledge base seal records an approved content set.
        if ($this->provider->name() !== 'mock' && $this->cfg->get('kb_manifest_required') === true && !$kb->sealApproved) {
            $this->log->event('kb_not_approved', ['provider' => $this->provider->name()]);
            return ['status' => 200, 'body' => $this->fallbackBody($kb, 'ai_unavailable', $kb->text('fallback_ai_unavailable'), $state, $topics)];
        }

        $builder = new PromptBuilder($kb, $this->cfg);
        $validator = new ResponseValidator($kb);
        $attempts = 0;
        $inTok = 0;
        $outTok = 0;
        $lastReason = 'none';
        while ($attempts < max(1, $this->cfg->int('max_attempts'))) {
            if (!$this->budget->reserve()) {
                $this->log->event('budget_stop', ['attempts' => $attempts]);
                return ['status' => 200, 'body' => $this->fallbackBody($kb, 'budget', $kb->text('fallback_budget'), $state, $topics)];
            }
            $attempts++;
            try {
                $resp = $this->provider->complete($builder->build($req['messages'], $state, $attempts > 1));
            } catch (ProviderTimeoutException) {
                $this->log->event('provider_timeout', ['provider' => $this->provider->name(), 'attempts' => $attempts, 'latency_ms' => $ms()]);
                return ['status' => 200, 'body' => $this->fallbackBody($kb, 'ai_unavailable', $kb->text('fallback_ai_unavailable'), $state, $topics)];
            } catch (ProviderException $e) {
                $code = preg_match('/^provider_[a-z_]{3,30}$/', $e->getMessage()) === 1 ? $e->getMessage() : 'provider_error';   // codes only, never bodies or keys
                $this->log->event('provider_error', ['code' => $code, 'provider' => $this->provider->name(), 'attempts' => $attempts, 'latency_ms' => $ms()]);
                if ($code === 'provider_budget_exhausted') {
                    return ['status' => 200, 'body' => $this->fallbackBody($kb, 'budget', $kb->text('fallback_budget'), $state, $topics)];
                }
                return ['status' => 200, 'body' => $this->fallbackBody($kb, 'ai_unavailable', $kb->text('fallback_ai_unavailable'), $state, $topics)];
            }
            $inTok += $resp->inputTokens;
            $outTok += $resp->outputTokens;
            $this->budget->recordTokens($resp->inputTokens + $resp->outputTokens > 0 ? $resp->inputTokens + $resp->outputTokens : (int)(strlen($resp->text) / 4));

            $data = json_decode($resp->text, true, 16);
            if (!is_array($data)) {
                $lastReason = 'malformed';
                continue;
            }
            $v = $validator->validate($data, $userTexts, $state);
            if ($v['ok']) {
                $this->log->event('answered', ['mode' => 'ai', 'provider' => $this->provider->name(), 'attempts' => $attempts, 'in_tokens' => $inTok, 'out_tokens' => $outTok, 'latency_ms' => $ms(), 'cards' => count($v['data']['experience_ids']), 'turns' => $req['user_turns'], 'kb' => $kb->version()]);
                return ['status' => 200, 'body' => $this->compose($kb, $render, $v['data'], $topics, $state)];
            }
            $lastReason = preg_replace('/[^a-z0-9_:]/i', '', $v['reason']) ?: 'invalid';
        }

        $this->log->event('validation_failed', ['reason' => $lastReason, 'attempts' => $attempts, 'in_tokens' => $inTok, 'out_tokens' => $outTok, 'latency_ms' => $ms()]);
        return ['status' => 200, 'body' => $this->fallbackBody($kb, 'validation_failed', $kb->text('fallback_validation'), $state, $topics)];
    }

    private static function joinNames(array $n): string
    {
        $last = array_pop($n);
        return $n === [] ? (string)$last : implode(', ', $n) . ' and ' . $last;
    }

    private function fill(string $template, array $ids, KnowledgeBase $kb): string
    {
        $names = array_map(static fn($id) => (string)$kb->experience($id)['name'], $ids);
        return str_replace(['{names}', '{be}'], [self::joinNames($names), count($ids) === 1 ? 'is' : 'are'], $template);
    }

    /**
     * An explicit instruction to add or remove something. Answered by rules (no model call). The server only
     * validates and words the reply; the PAGE performs the change through its existing planner.
     */
    private function planReply(KnowledgeBase $kb, array $cmd, ConversationState $state): array
    {
        $parts = [];
        $actions = [];
        $chips = null;
        $ids = $cmd['ids'];
        if ($cmd['verb'] === 'add') {
            if ($ids === []) {
                $recent = array_values(array_filter(array_slice($state->shown, -4), fn($id) => $kb->plannerAddable($id) && !in_array($id, $state->planIds, true)));
                $parts[] = $recent === [] ? $kb->text('plan_nothing') : $kb->text('plan_which_add');
                $chips = array_map(static fn($id) => 'Add the ' . $kb->experience($id)['name'], $recent);
            } else {
                $toAdd = $already = $no = [];
                foreach ($ids as $id) {
                    if (!$kb->plannerAddable($id)) {
                        $no[] = $id;
                    } elseif (in_array($id, $state->planIds, true)) {
                        $already[] = $id;
                    } else {
                        $toAdd[] = $id;
                    }
                }
                if ($toAdd) {
                    $parts[] = $this->fill($kb->text('plan_add'), $toAdd, $kb);
                    $actions[] = ['type' => 'add_to_plan', 'ids' => $toAdd];
                    $state->planIds = array_slice(array_merge($state->planIds, $toAdd), 0, $this->cfg->int('max_plan_ids'));
                }
                if ($already) {
                    $parts[] = $this->fill($kb->text('plan_already'), $already, $kb);
                }
                if ($no) {
                    $parts[] = $this->fill($kb->text('plan_not_addable'), $no, $kb);
                }
            }
        } else {
            if ($ids === []) {
                if ($state->planIds === []) {
                    $parts[] = $kb->text('plan_empty');
                } else {
                    $parts[] = $kb->text('plan_which_remove');
                    $chips = array_map(static fn($id) => 'Remove the ' . $kb->experience($id)['name'], array_slice($state->planIds, 0, 4));
                }
            } else {
                $out = array_values(array_filter($ids, static fn($id) => in_array($id, $state->planIds, true)));
                $notIn = array_values(array_diff($ids, $out));
                if ($out) {
                    $parts[] = $this->fill($kb->text('plan_remove'), $out, $kb);
                    $actions[] = ['type' => 'remove_from_plan', 'ids' => $out];
                    $state->planIds = array_values(array_diff($state->planIds, $out));
                }
                if ($notIn) {
                    $parts[] = $this->fill($kb->text('plan_not_in'), $notIn, $kb);
                }
            }
        }
        if ($state->hasPlan() && $state->stage !== 'review') {
            $state->stage = 'plan';
        }
        return $this->body($kb, 'rules', 'plan_command', $state->stage, implode(' ', $parts), [], [], null, [], $state, $actions, null, $chips);
    }

    private function compose(KnowledgeBase $kb, FactRenderer $render, array $d, array $topics, ConversationState $state): array
    {
        // Merge what the model learned. Codes only; the plan is changed by the guest, never by the model.
        $su = $d['state_update'];
        $state->interests = array_slice(array_values(array_unique(array_merge($state->interests, $su['interests']))), 0, 8);
        $state->adults = $su['adults'] ?? $state->adults;
        $state->children = $su['children'] ?? $state->children;
        $state->time = $su['time'] ?? $state->time;
        if ($d['journey_id'] !== null) {
            $state->journeyId = $d['journey_id'];
        }

        $cards = [];
        foreach (array_slice($d['experience_ids'], 0, (int)($kb->rules()['limits_hint']['max_cards'] ?? 4)) as $id) {
            $cards[] = $render->card($id);
        }
        $journey = $d['journey_id'] !== null ? $render->journeyCard($d['journey_id']) : null;
        foreach ($cards as $c) {
            $state->shown = array_values(array_diff($state->shown, [$c['id']]));
            $state->shown[] = $c['id'];                         // newest last; remembered so "what else" avoids repeats
        }
        $state->shown = array_slice($state->shown, -12);

        $actions = [];
        $text = $d['message'];
        $mode = 'ai';
        $intent = $d['intent'];
        $stage = $state->stage;

        if ($intent === 'prepare_inquiry') {
            if ($d['ready_for_inquiry'] && $state->hasPlan()) {
                $text = $kb->text('handoff_ready');                // fixed wording: the model does not word the hand-off
                $actions = $this->handoffActions($state);
                $stage = 'review';
                $cards = [];
            } else {
                $text = $kb->text('handoff_need_plan');
                $stage = 'understand';
                $cards = [];
                $journey = null;
            }
        } else {
            if ($d['ask'] !== null) {
                $text .= ' ' . $d['ask'];
            }
            $stage = $this->nextStage($state, $intent, $d['experience_ids'] !== [] || $journey !== null);
            $addable = [];
            foreach ($d['offer_plan_add'] as $id) {
                if ($kb->plannerAddable($id) && !in_array($id, $state->planIds, true)) {
                    $addable[] = $id;
                }
            }
            if ($addable) {
                $actions[] = ['type' => 'offer_add_to_plan', 'ids' => $addable];   // the guest must accept; the page adds via its own planner
            }
        }

        $notes = [];
        foreach (array_values(array_unique(array_merge($topics, $d['unknown_topics']))) as $key) {
            $r = $kb->topicReply($key);
            if ($r !== null) {
                $notes[] = $r;
            }
        }
        $state->stage = $stage;
        return $this->body($kb, $mode, null, $stage, $text, $cards, $render->commonNotes($cards), $journey, array_slice($notes, 0, 3), $state, $actions);
    }

    private function nextStage(ConversationState $s, string $intent, bool $hasContent): string
    {
        if ($hasContent && in_array($intent, ['recommend', 'compare', 'itinerary', 'explain_price'], true)) {
            return $s->hasPlan() ? 'plan' : 'recommend';
        }
        if (in_array($intent, ['clarify', 'greet', 'unknown', 'decline'], true)) {
            return $s->stage === 'discover' ? 'understand' : $s->stage;
        }
        return $s->stage;
    }

    private function handoffActions(ConversationState $s): array
    {
        // No link, no phone number: the page builds the WhatsApp message and link from its own verified configuration.
        return $s->hasPlan()
            ? [['type' => 'open_whatsapp_review', 'plan_ids' => $s->planIds, 'journey_id' => $s->journeyId]]
            : [['type' => 'choose_experiences_first']];
    }

    private function body(KnowledgeBase $kb, string $mode, ?string $reason, string $stage, string $text, array $cards, array $common, ?array $journey, array $notes, ConversationState $state, array $actions, ?string $privacy = null, ?array $chipsOverride = null): array
    {
        $chips = $chipsOverride ?? ($kb->rules()['chips'][$stage] ?? []);
        $b = [
            'ok' => true,
            'mode' => $mode,
            'reason' => $reason,
            'engine' => $mode === 'ai' ? ($this->provider !== null ? $this->provider->name() : 'none') : ($mode === 'rules' ? 'rules' : 'none'),
            'ai_engine' => $this->provider !== null ? $this->provider->name() : 'none',
            'stage' => $stage,
            'reply' => ['text' => $text, 'notes' => $notes],
            'cards' => $cards,
            'journey' => $journey,
            'common_notes' => $common,
            'suggested_replies' => $chips,
            'actions' => $actions,
            'state' => $state->toArray(),
            'kb_version' => $kb->version(),
        ];
        if ($privacy !== null) {
            $b['privacy_notice'] = $privacy;
        }
        return $b;
    }

    /** Calm fallback: a message, the safe topic replies, and a way to browse and to reach WhatsApp. No AI involved. */
    private function fallbackBody(?KnowledgeBase $kb, string $reason, string $text, ?ConversationState $state = null, array $topics = []): array
    {
        $state ??= new ConversationState();
        $b = ['ok' => true, 'mode' => 'fallback', 'reason' => $reason, 'engine' => 'none', 'ai_engine' => $this->provider !== null ? $this->provider->name() : 'none', 'stage' => $state->stage, 'reply' => ['text' => $text, 'notes' => []], 'cards' => [], 'journey' => null, 'common_notes' => [], 'suggested_replies' => [], 'actions' => [['type' => 'open_whatsapp_review', 'plan_ids' => $state->planIds, 'journey_id' => $state->journeyId]], 'state' => $state->toArray()];
        if ($kb !== null) {
            $b['kb_version'] = $kb->version();
            foreach ($topics as $key) {
                if (($r = $kb->topicReply($key)) !== null) {
                    $b['reply']['notes'][] = $r;
                }
            }
            $cats = [];
            foreach ($kb->categories() as $c) {
                $cats[] = ['key' => $c['key'], 'title' => $c['title'], 'scope' => $c['scope']];
            }
            $js = [];
            foreach ($kb->journeys() as $j) {
                $js[] = ['id' => $j['id'], 'name' => $j['name']];
            }
            $b['browse'] = ['categories' => $cats, 'journeys' => $js];
        }
        return $b;
    }
}
