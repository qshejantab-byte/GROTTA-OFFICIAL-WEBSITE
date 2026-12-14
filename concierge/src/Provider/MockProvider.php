<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/**
 * Offline stand-in for an AI model, for local development and tests ONLY (refused when environment is production).
 * It makes no network call. By default it answers from simple keyword rules using only the catalogue context it was given,
 * and it remembers nothing itself: follow-ups work because the conversation state arrives with every request.
 * Tests pass a script (a closure) to make it behave badly: invent prices, obey injections, time out, return junk.
 */
final class MockProvider implements ProviderInterface
{
    /** @var ProviderRequest[] */
    public array $calls = [];

    private const INTEREST_CATEGORIES = [
        'wellness' => ['wellness'], 'relaxation' => ['wellness'], 'wildlife' => ['wildlife'], 'adventure' => ['adventure', 'wildlife'],
        'culture' => ['culture'], 'food' => ['dining', 'taste'], 'family' => ['farm'], 'romance' => ['dining'], 'nature' => ['wildlife', 'adventure'], 'history' => ['culture'],
    ];
    private const REASONS = [
        'wellness' => 'They lean towards slow, restorative time.',
        'relaxation' => 'They lean towards slow, restorative time.',
        'wildlife' => 'They bring you close to the wildlife of the highlands.',
        'adventure' => 'They get you moving through the landscape.',
        'culture' => 'They introduce local life and traditions.',
        'family' => 'They work well for a family spending time together.',
        'romance' => 'They suit a quiet evening for two.',
        'food' => 'They are about tasting and cooking.',
    ];
    private const LEADS = ['These may suit what you described.', 'Here are a few that fit what you have told me.', 'A few ideas, chosen for what you mentioned.', 'Based on that, you might enjoy these.'];

    public function __construct(private ?\Closure $script = null)
    {
    }

    public function name(): string
    {
        return 'mock';
    }

    public function complete(ProviderRequest $request): ProviderResponse
    {
        $this->calls[] = $request;
        if ($this->script !== null) {
            $out = ($this->script)($request, count($this->calls));
            if ($out instanceof ProviderResponse) {
                return $out;
            }
            if (is_array($out)) {
                $out = json_encode($out, JSON_UNESCAPED_UNICODE);
            }
            return new ProviderResponse((string)$out, 100, 50);
        }
        return new ProviderResponse(json_encode($this->answer($request), JSON_UNESCAPED_UNICODE), 1000, 120);
    }

    private function base(array $over): array
    {
        return array_merge(['intent' => 'clarify', 'message' => '', 'experience_ids' => [], 'journey_id' => null, 'ask' => null, 'unknown_topics' => [],
            'state_update' => ['interests' => [], 'adults' => null, 'children' => null, 'time' => null], 'offer_plan_add' => [], 'ready_for_inquiry' => false], $over);
    }

    /** A well-behaved, number-free answer built from keywords and the conversation state. */
    private function answer(ProviderRequest $r): array
    {
        $last = '';
        foreach ($r->messages as $m) {
            if ($m['role'] === 'user') {
                $last = strtolower(strip_tags($m['text']));
            }
        }
        $state = $r->state;
        $turn = (int)($state['turns'] ?? 0);
        $shown = (array)($state['shown_ids'] ?? []);
        $known = (array)($state['interests'] ?? []);
        $have = [];
        foreach ($r->context['experiences'] as $e) {
            $have[$e['id']] = $e;
        }
        $pick = static fn(array $ids): array => array_values(array_filter($ids, static fn($id) => isset($have[$id])));
        $lead = self::LEADS[$turn % count(self::LEADS)];

        $interests = [];
        $ids = [];
        $rules = [
            ['/sauna|spa|massage|relax|wellness|unwind|calm|quiet|restor/', ['infrared-sauna', 'pool-jacuzzi', 'massage'], 'wellness'],
            ['/cave|underground/', ['cave-exploration'], 'adventure'],
            ['/gorilla|monkey|wildlife|primate/', ['gorilla-trekking', 'golden-monkey-trek'], 'wildlife'],
            ['/kid|child|famil/', ['farm-experience', 'highland-gardens'], 'family'],
            ['/cultur|communit|local life|traditional|heritage/', ['community-visits', 'cultural-performances'], 'culture'],
            ['/bike|cycle|cycling/', ['ebike-tour'], 'adventure'],
            ['/hike|hiking|volcano|trek|walk/', ['volcano-hiking', 'musanze-nature-walk'], 'adventure'],
            ['/cook|food|taste|coffee|chocolate|beer|dining/', ['live-cooking', 'chocolate-experience'], 'food'],
            ['/romance|romantic|couple|honeymoon|anniversary/', ['pool-jacuzzi', 'bonfire-evenings'], 'romance'],
            ['/kayak|fishing|water/', ['kayaking', 'fishing'], 'adventure'],
            ['/active|energetic|sporty|sport|exercise/', ['kayaking', 'volcano-hiking', 'ebike-tour', 'sport-active'], 'adventure'],
            ['/photo|camera/', ['photography-walks', 'sunset-trails'], 'nature'],
        ];
        foreach ($rules as [$rx, $found, $int]) {
            if (preg_match($rx, $last) === 1) {
                $ids = array_merge($ids, $pick($found));
                $interests[] = $int;
            }
        }
        $ids = array_slice(array_values(array_unique($ids)), 0, 4);

        $time = null;
        if (preg_match('/half day|half-day|few hours|afternoon|morning|evening|short/', $last) === 1) {
            $time = 'half_day';
        } elseif (preg_match('/full day|whole day/', $last) === 1) {
            $time = 'full_day';
        } elseif (preg_match('/under a half|an hour|quick/', $last) === 1) {
            $time = 'under_half_day';
        }
        $party = ['adults' => null, 'children' => null];
        if (preg_match('/(\d+)\s*adults?/', $last, $m) === 1) {
            $party['adults'] = (int)$m[1];
        }
        if (preg_match('/(\d+)\s*(kids|children|child)/', $last, $m) === 1) {
            $party['children'] = (int)$m[1];
        }
        $update = ['interests' => array_values(array_unique($interests)), 'adults' => $party['adults'], 'children' => $party['children'], 'time' => $time];
        $withUpdate = fn(array $a) => $this->base($a + ['state_update' => $update]);
        $addable = static fn(array $list): array => array_slice(array_values(array_filter($list, static fn($id) => $have[$id]['can_add_to_plan'] ?? false)), 0, 2);
        $reasonFor = static function (array $ints): string {
            foreach ($ints as $i) {
                if (isset(self::REASONS[$i])) {
                    return self::REASONS[$i];
                }
            }
            return 'I picked them for the mood you mentioned.';
        };
        $allInterests = array_values(array_unique(array_merge($known, $interests)));

        // Hand-off
        if (preg_match('/whatsapp|prepare|send (it|this)|enquir|inquir|ready to/', $last) === 1) {
            return $withUpdate(['intent' => 'prepare_inquiry', 'message' => 'Happy to help you take this to the Grotta team.', 'ready_for_inquiry' => true]);
        }
        // Chips and common asks
        if (str_contains($last, 'plan around my time')) {
            return $withUpdate(['intent' => 'clarify', 'message' => 'Happy to shape suggestions around your time.', 'ask' => 'How much time do you have: a few hours, half a day or a full day?']);
        }
        if (str_contains($last, 'suggest a journey')) {
            return $withUpdate(['intent' => 'clarify', 'message' => 'The curated journeys each have their own pace.', 'ask' => 'Which feels closest: wellness, wildlife, romance, family, adventure, or a bit of everything?']);
        }
        if (preg_match("/what('| i)?s included|included (for|in)|what is included/", $last) === 1) {
            $inc = array_values(array_filter(array_keys($have), static fn($id) => ($have[$id]['inclusion'] ?? '') === 'in-house' && !isset($have[$id]['coming_soon'])));
            $inc = array_slice($inc, 0, 4);
            return $withUpdate(['intent' => 'recommend', 'message' => 'These are included for in-house guests.', 'experience_ids' => $inc, 'offer_plan_add' => $addable($inc)]);
        }
        $wantsJourney = preg_match('/journey|package|itinerary|curated/', $last) === 1;
        if ($wantsJourney) {
            $jmap = ['romance-journey' => '/romance|romantic|couple|honeymoon/', 'family-discovery' => '/family|kids|children/', 'wellness-escape' => '/wellness|relax|unwind|restor/',
                'wildlife-explorer' => '/wildlife|gorilla/', 'adventure-journey' => '/adventure|hike|bike|active/', 'ultimate-rwanda' => '/everything|complete|ultimate|all of it/'];
            foreach ($jmap as $jid => $rx) {
                if (preg_match($rx, $last) === 1) {
                    return $withUpdate(['intent' => 'recommend', 'message' => 'This journey brings several of the experiences together in one stay, and it may suit what you described.', 'journey_id' => $jid]);
                }
            }
            $byInterest = ['romance' => 'romance-journey', 'family' => 'family-discovery', 'wellness' => 'wellness-escape', 'relaxation' => 'wellness-escape', 'wildlife' => 'wildlife-explorer', 'adventure' => 'adventure-journey'];
            foreach ($allInterests as $i) {
                if (isset($byInterest[$i])) {
                    return $withUpdate(['intent' => 'recommend', 'message' => 'Given what you have told me, this journey may fit well.', 'journey_id' => $byInterest[$i]]);
                }
            }
            return $withUpdate(['intent' => 'clarify', 'message' => 'There are curated journeys for different moods.', 'ask' => 'Which feels closest: wellness, wildlife, romance, family, adventure, or a bit of everything?']);
        }
        if (preg_match('/compare|difference|versus|\bvs\b|which (one|is better)/', $last) === 1) {
            $named = [];
            foreach ($have as $eid => $e) {                       // items the guest actually named, in the order they were named
                foreach (preg_split('/[^a-z]+/', strtolower((string)$e['name'])) as $word) {
                    if (strlen($word) >= 5 && ($pos = strpos($last, $word)) !== false) { $named[$eid] = min($named[$eid] ?? PHP_INT_MAX, $pos); }
                }
            }
            asort($named);
            $pair = count($named) >= 2 ? array_keys($named) : ($ids !== [] ? $ids : array_slice($shown, -2));
            $pair = array_slice($pair, 0, 2);
            if (count($pair) >= 2) {
                return $withUpdate(['intent' => 'compare', 'message' => 'Here they are side by side, so you can see how they differ.', 'experience_ids' => $pair, 'offer_plan_add' => $addable($pair)]);
            }
            return $withUpdate(['intent' => 'clarify', 'message' => 'I can compare any two experiences.', 'ask' => 'Which two would you like me to compare?']);
        }
        if (preg_match('/how much|price|cost|pay|per person|how expensive/', $last) === 1) {
            $target = $ids !== [] ? $ids : array_slice($shown, -2);
            if ($target !== []) {
                return $withUpdate(['intent' => 'explain_price', 'message' => 'Here is what is published for it. The Grotta team confirms the final details.', 'experience_ids' => $target]);
            }
        }
        if (preg_match('/what else|something else|another|other (options|ideas)|more ideas|keep exploring|more like/', $last) === 1) {
            $cats = [];
            foreach ($allInterests as $i) {
                $cats = array_merge($cats, self::INTEREST_CATEGORIES[$i] ?? []);
            }
            $alt = array_values(array_filter(array_keys($have), static fn($id) => in_array($have[$id]['category'], $cats, true) && !in_array($id, $shown, true) && ($have[$id]['can_add_to_plan'] ?? false)));
            $alt = array_slice($alt, 0, 3);
            if ($alt !== []) {
                return $withUpdate(['intent' => 'recommend', 'message' => 'Here are a few more in the same spirit.', 'experience_ids' => $alt, 'offer_plan_add' => $addable($alt)]);
            }
            return $withUpdate(['intent' => 'clarify', 'message' => 'I have shown you the closest matches so far.', 'ask' => 'What would you like me to look for next?']);
        }
        if ($ids !== []) {
            $ints = $interests !== [] ? $interests : $known;
            return $withUpdate(['intent' => 'recommend', 'message' => $lead . ' ' . $reasonFor($ints), 'experience_ids' => $ids, 'offer_plan_add' => $addable($ids)]);
        }
        if (preg_match('/^(hi|hello|hey|good (morning|afternoon|evening))\b/', $last) === 1) {
            return $withUpdate(['intent' => 'greet', 'message' => 'Welcome. I can help you find the right experiences.', 'ask' => 'What kind of time are you hoping for?']);
        }
        if ($known !== [] && preg_match('/^(yes|ok|okay|sure|please|go on|tell me more|more)\b/', $last) === 1) {
            $cats = [];
            foreach ($known as $i) {
                $cats = array_merge($cats, self::INTEREST_CATEGORIES[$i] ?? []);
            }
            $alt = array_slice(array_values(array_filter(array_keys($have), static fn($id) => in_array($have[$id]['category'], $cats, true) && ($have[$id]['can_add_to_plan'] ?? false))), 0, 3);
            if ($alt !== []) {
                return $withUpdate(['intent' => 'recommend', 'message' => $lead . ' ' . $reasonFor($known), 'experience_ids' => $alt, 'offer_plan_add' => $addable($alt)]);
            }
        }
        return $withUpdate(['intent' => 'clarify', 'message' => 'I would love to help you choose. Tell me a little about what you enjoy.', 'ask' => 'What matters most to you: wellness, wildlife, culture or adventure?']);
    }
}
