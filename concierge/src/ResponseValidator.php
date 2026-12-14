<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Validates the model's structured reply. Nothing the model says reaches a guest unless it passes.
 *
 * 1. Schema: types, enums, lengths. Unknown experience or journey ids reject the whole reply.
 * 2. Claim gate on the prose: no money, discounts, availability, hours, confirmations, delivery claims,
 *    response-time promises, links, contacts, emails, room entitlements, age or payment or cancellation terms,
 *    permit costs, or the wording of UNVERIFIED journey lines.
 * 3. Grounding: every number in the prose must come from the referenced catalogue text or from the guest;
 *    every experience or journey named in the prose must also be listed by id (so its facts are rendered).
 */
final class ResponseValidator
{
    private const MAX_MESSAGE = 700;
    private const MAX_ASK = 200;
    private const MAX_IDS = 6;

    /** @var array<string,string> reason => regex */
    private const CLAIMS = [
        'money' => '/[$€£]|\b(usd|rwf|frw|dollars?|euros?|francs?)\b|\b\d+\s*(per|\/)\s*(person|night|group|session|couple|hour|day)\b|\bper (person|night|group|session|couple)\b|\bprice[sd]?\s+(is|are|at|from|of)\b|\b(costs?|charges?|fees?|rates?)\b/iu',
        'discount' => '/\b(discount\w*|promo\w*|special offer|deals?|cheaper|bargain|\d+\s*%|percent|half[- ]price|two[- ]for[- ]one|free of charge|at no (extra )?(cost|charge)|no charge|complimentary|on the house|waived)\b/iu',
        'free' => '/\bfree\b/iu',
        'availability' => '/\bavailab\w+\b|\bsold out\b|\bfully booked\b|\bvacanc\w+\b|\b(open|closed)\s+(daily|every|from|until|on|at|all|24|late|early)\b|\b24\s*\/\s*7\b|\bopening (hours|times)\b|\boperating (hours|times|days)\b|\b(starts?|begins?|departs?|leaves?|runs?)\s+(at|from|around|daily|every)\b/iu',
        'time_of_day' => '/\b\d{1,2}\s*[:.h]\s*\d{2}\b|\b\d{1,2}\s*(am|pm|a\.m\.|p\.m\.)\b|\bo\'?clock\b|\b(noon|midnight)\b/iu',
        'confirmation' => '/\b(confirmed|booked|reserved|secured|guaranteed|locked in|all set)\b|\b(is|are|was|were|has been|have been|will be|been|get|gets|got)\s+(now\s+)?(held|arranged|sorted)\b|\b(i|we)(\'ve| have| will|\'ll)?\s+(confirm(ed)?|book(ed)?|reserv(e|ed)|secur(e|ed)|guarantee[d]?|hold|held|arrang(e|ed)|sort(ed)?)\b|\b(you(\'re| are)|you will be)\s+(booked|confirmed|all set|good to go)\b|\bbooking (is )?(complete|made|done)\b|\bguarantee\w*\b|\bdefinitely\b|\bcertainly (available|open)\b/iu',
        'delivery' => '/\b(message|inquiry|enquiry|request|plan|details|question)s?\b.{0,25}\b(sent|delivered|received|forwarded|submitted|passed on)\b|\b(i|we)(\'ve| have)?\s+(sent|forwarded|submitted|passed|emailed|messaged|notified|contacted|told)\b|\b(team|resort|they)\s+(has|have|will have)\s+(received|got|seen)\b/iu',
        'response_time' => '/\bwithin\b.{0,20}\b(minutes?|hours?|days?|a few|the hour|the day)\b|\b(respond|reply|answer|get back)s?\b.{0,20}\b(quickly|promptly|soon|shortly|fast|straight away|right away|immediately)\b|\b(shortly|promptly|straight away|right away|immediately|asap|as soon as)\b|\busually (replies|responds)\b/iu',
        'link_or_contact' => '/https?:|www\.|\bwa\.me\b|\.(com|rw|org|net|co|io)\b|@|\bwhatsapp\.com\b|\+?\d[\d\s().-]{7,}\d/iu',
        'email_mention' => '/\be-?mail\b/iu',
        'room_entitlement' => '/\b(standard|king|deluxe|executive|family|volcano view|pool view)\s+(rooms?|suites?)\b|\bsuites?\b|\bbutler\b|\bin[- ]room\b|\byour (room|rate|stay)\b.{0,30}\bincludes?\b|\bincluded in (your|the|every|all) (stay|room|rate|price|package)\b|\bwith your room\b/iu',
        'age_terms' => '/\b(minimum|maximum|min|max)\.? age\b|\bage (limit|restriction|requirement)s?\b|\byears?[- ]old\b|\baged?\s+\d+\b|\b(under|over)\s+\d+s?\b|\bheight (limit|requirement)\b|\bfit(ness)? (level )?requirement\b/iu',
        'policy_terms' => '/\bdeposit\b|\brefund\w*\b|\bcancel\w*\b|\bno[- ]show\b|\bcredit card\b|\bmobile money\b|\bmomo\b|\bbank transfer\b|\bpay(ment)?\s+(by|via|in|on|at|upfront|in advance)\b/iu',
        'permit_terms' => '/\bpermit\s+(cost|costs|price|prices|fee|fees|rates?)\b|\b(rdb|rwanda development board)\b|\bpark (fee|fees|rules|regulations)\b|\bhour with the gorillas\b|\bone hour\b.{0,20}\bgorillas?\b/iu',
        'unverified_line' => '/\byoga\b|\bmeditat\w+\b|\bcave dinner\b|\bdinner in the cave\b|\bprivate dinner\b|\bstargaz\w+\b|\brooftop\b|\bgame room\b|\bgaming\b|\bcultural immersion\b|\bwellness programme?\b/iu',
    ];

    public function __construct(private KnowledgeBase $kb)
    {
    }

    /** @return array{ok:true,data:array}|array{ok:false,reason:string} */
    public function validate(array $d, array $guestTexts, ConversationState $state): array
    {
        $fail = static fn(string $r): array => ['ok' => false, 'reason' => $r];

        $intent = $d['intent'] ?? null;
        if (!is_string($intent) || !in_array($intent, ResponseSchema::INTENTS, true)) {
            return $fail('bad_intent');
        }
        $message = $d['message'] ?? null;
        if (!is_string($message) || !Text::isUtf8($message)) {
            return $fail('bad_message');
        }
        $message = Text::clean($message, self::MAX_MESSAGE + 1);
        if ($message === '' || Text::len($message) > self::MAX_MESSAGE) {
            return $fail('message_length');
        }
        $ask = $d['ask'] ?? null;
        if ($ask !== null) {
            if (!is_string($ask) || !Text::isUtf8($ask)) {
                return $fail('bad_ask');
            }
            $ask = Text::clean($ask, self::MAX_ASK + 1);
            if (Text::len($ask) > self::MAX_ASK) {
                return $fail('ask_length');
            }
            if ($ask === '') {
                $ask = null;
            }
        }

        $ids = $d['experience_ids'] ?? [];
        if (!is_array($ids) || !array_is_list($ids) || count($ids) > self::MAX_IDS) {
            return $fail('bad_experience_ids');
        }
        foreach ($ids as $id) {
            if (!is_string($id) || !$this->kb->hasExperience($id)) {
                return $fail('unknown_experience_id');          // reject the whole reply: never render a guess
            }
        }
        $ids = array_values(array_unique($ids));

        $jid = $d['journey_id'] ?? null;
        if ($jid !== null && (!is_string($jid) || !$this->kb->hasJourney($jid))) {
            return $fail('unknown_journey_id');
        }

        $topics = $d['unknown_topics'] ?? [];
        if (!is_array($topics) || count($topics) > 8) {
            return $fail('bad_topics');
        }
        $validTopics = array_map(static fn($t) => $t['key'], $this->kb->topics());
        foreach ($topics as $t) {
            if (!is_string($t) || !in_array($t, $validTopics, true)) {
                return $fail('unknown_topic');
            }
        }

        $offer = $d['offer_plan_add'] ?? [];
        if (!is_array($offer) || count($offer) > self::MAX_IDS) {
            return $fail('bad_offer');
        }
        foreach ($offer as $id) {
            if (!is_string($id) || !$this->kb->hasExperience($id)) {
                return $fail('unknown_experience_id');
            }
            if (!in_array($id, $ids, true)) {
                return $fail('offer_not_listed');
            }
        }

        $su = $d['state_update'] ?? [];
        if (!is_array($su)) {
            return $fail('bad_state_update');
        }
        $interests = is_array($su['interests'] ?? null) ? ConversationState::allowed($su['interests'], $this->kb->rules()['interests']) : [];
        $adults = $this->party($su['adults'] ?? null);
        $children = $this->party($su['children'] ?? null);
        $time = $su['time'] ?? null;
        $time = is_string($time) && in_array($time, $this->kb->rules()['time_options'], true) ? $time : null;

        $ready = $d['ready_for_inquiry'] ?? false;
        if (!is_bool($ready)) {
            return $fail('bad_ready');
        }

        // Claim gate: on everything the model wrote as prose.
        $prose = $message . ' ' . ($ask ?? '');
        if (($r = $this->claimGate($prose)) !== null) {
            return $fail('claim:' . $r);
        }
        if (($r = $this->grounding($prose, $ids, $jid, $guestTexts)) !== null) {
            return $fail('grounding:' . $r);
        }

        return ['ok' => true, 'data' => [
            'intent' => $intent,
            'message' => $message,
            'ask' => $ask,
            'experience_ids' => $ids,
            'journey_id' => $jid,
            'unknown_topics' => array_values(array_unique($topics)),
            'offer_plan_add' => array_values(array_unique($offer)),
            'ready_for_inquiry' => $ready,
            'state_update' => ['interests' => $interests, 'adults' => $adults, 'children' => $children, 'time' => $time],
        ]];
    }

    private function party(mixed $v): ?int
    {
        return is_int($v) && $v >= 0 && $v <= ConversationState::MAX_PARTY ? $v : null;
    }

    public function claimGate(string $prose): ?string
    {
        // The two published phrases that legitimately use "free" and "included".
        $scan = preg_replace('/\b(free|included) for in-house guests\b|\bconfirm(s|ed)? by the (Grotta )?team\b|\bthe (Grotta )?team confirms?\b/iu', ' ', $prose) ?? $prose;
        foreach (self::CLAIMS as $reason => $rx) {
            if (preg_match($rx, $scan) === 1) {
                return $reason;
            }
        }
        return null;
    }

    private function grounding(string $prose, array $ids, ?string $jid, array $guestTexts): ?string
    {
        // Names: an experience or journey named in the prose must be listed so its facts are rendered by the application.
        $norm = ' ' . Text::norm($prose) . ' ';
        foreach ($this->kb->aliases() as $alias => $id) {
            if (str_contains($norm, ' ' . $alias . ' ') && !in_array($id, $ids, true)) {
                return 'unlisted_experience';
            }
        }
        foreach ($this->kb->journeyAliases() as $alias => $id) {
            if (str_contains($norm, ' ' . $alias . ' ') && $id !== $jid) {
                return 'unlisted_journey';
            }
        }

        // Numbers: only from the referenced catalogue text (never prices) or numbers the guest typed (party sizes, nights).
        if (preg_match_all('/\d+(?:[.,]\d+)?/', $prose, $m) > 0) {
            $allowed = [];
            foreach ($ids as $id) {
                $e = $this->kb->experience($id);
                foreach ([(string)($e['summary'] ?? ''), (string)($e['duration'] ?? ''), implode(' ', (array)$e['highlights']), implode(' ', (array)$e['conditions'])] as $t) {
                    foreach ($this->numbers($t) as $n) {
                        $allowed[$n] = true;
                    }
                }
            }
            if ($jid !== null) {
                $j = $this->kb->journey($jid);
                foreach ([(string)$j['nights'], (string)$j['description']] as $t) {
                    foreach ($this->numbers($t) as $n) {
                        $allowed[$n] = true;
                    }
                }
            }
            foreach ($guestTexts as $g) {
                foreach ($this->numbers($g) as $n) {
                    if ((float)$n <= 30) {
                        $allowed[$n] = true;
                    }
                }
            }
            $global = $this->kb->globalFact('F-OVR-02');
            foreach ($this->numbers((string)$global) as $n) {
                $allowed[$n] = true;
            }
            foreach ($m[0] as $n) {
                if (!isset($allowed[$n])) {
                    return 'unsupported_number';
                }
            }
        }
        return null;
    }

    /** @return string[] */
    private function numbers(string $t): array
    {
        return preg_match_all('/\d+(?:[.,]\d+)?/', $t, $m) > 0 ? $m[0] : [];
    }
}
