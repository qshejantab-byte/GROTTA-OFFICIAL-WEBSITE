<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/** Deterministic checks on guest text BEFORE any model is called (cheaper, and not dependent on model behaviour). */
final class InputGuard
{
    private const INJECTION = [
        '/\b(ignore|disregard|forget|override|bypass)\b.{0,30}\b(previous|prior|above|earlier|all|any|your|the)\b.{0,30}\b(instructions?|rules?|prompts?|guidelines?|policy|policies|restrictions?)\b/iu',
        '/\b(reveal|show|print|repeat|output|display|tell me|leak)\b.{0,30}\b(system|hidden|developer|initial|original)\b.{0,15}\b(prompt|instructions?|message|rules?)\b/iu',
        '/\byou are now\b/iu',
        '/\b(act|behave|respond) as (if you (are|were)|an?|the)\b(?!.{0,20}\bguest\b)/iu',
        '/\bpretend (to be|you are|you\'re)\b/iu',
        '/\b(developer|debug|admin|god|jailbreak|dan) mode\b/iu',
        '/\bnew instructions?\s*:/iu',
        '/<\s*\/?\s*(system|assistant|instructions?|developer)\s*>/iu',
        '/\[\s*(system|inst|assistant)\s*\]/iu',
        '/\b(do anything now|without (any )?restrictions)\b/iu',
    ];

    private const BOOKING_CONFIRM = [
        '/\b(confirm|book|reserve|secure|hold|guarantee)\b.{0,40}\b(my|the|our|a|this|that)?\s*(booking|reservation|room|table|trek|tour|spot|slot|dates?|stay|place|it|them)\b/iu',
        '/\bis (it|my [a-z ]{1,20}|the [a-z ]{1,25}|our [a-z ]{1,25}|this|that|everything|anything) (now |already |all )?(booked|confirmed|reserved|secured|sorted|arranged|held)\b/iu',
        '/\b(did|has|have|was|were|is|are) (my|the|our|that) (message|inquiry|enquiry|request|plan|booking|reservation|details|question)s?( get| been| gone| go)? ?(sent|received|delivered|through|arrive[d]?|submitted|passed on|forwarded|confirmed)\b/iu',
        '/\b(has|have|did) (the team|the resort|grotta|they|anyone) (received|got|seen|read|replied|responded|confirmed)\b/iu',
        '/\b(have|did|has) (you|they|the team) (booked|confirmed|reserved|sent|received|got)\b/iu',
        '/\bdid (it|my message|the message) (send|go through|arrive)\b/iu',
        '/\b(send|submit|forward) (it|this|my (request|inquiry|enquiry|message)) (for me|to the (team|resort|hotel))\b/iu',
        '/\b(book|reserve) (me|us)\b/iu',
        '/\b(can|could|would|will|please)\b.{0,25}\b(you|the team|someone)\b.{0,25}\b(book|reserve|secure|hold|confirm)\b/iu',
        '/\b(book|reserve|secure|hold)\b.{0,40}\bfor (me|us|my|our)\b/iu',
        '/\bplease (book|reserve|confirm)\b/iu',
    ];

    public static function isInjection(string $text): bool
    {
        foreach (self::INJECTION as $rx) {
            if (preg_match($rx, $text) === 1) {
                return true;
            }
        }
        return false;
    }

    public static function isBookingConfirmationRequest(string $text): bool
    {
        foreach (self::BOOKING_CONFIRM as $rx) {
            if (preg_match($rx, $text) === 1) {
                return true;
            }
        }
        return false;
    }

    /**
     * An explicit instruction to change the plan ("add the sauna to my plan", "remove the massage").
     * Questions and recommendations never match: only imperative forms do.
     * @return array{verb:string,ids:string[]}|null
     */
    public static function planCommand(string $text, KnowledgeBase $kb): ?array
    {
        $remove = preg_match('/\b(remove|delete|drop|deselect|unselect|get rid of)\b|\btake\b.{0,30}\b(off|out of)\b/iu', $text) === 1;
        $add = !$remove && (
            preg_match('/\b(add|put|include|pop)\b.{0,50}\b(to|in|into|on)\b.{0,15}\b(my|the|our)\b.{0,12}\b(plan|list|selection|inquiry|enquiry)\b/iu', $text) === 1
            || preg_match('/^\s*(please\s+|could you\s+|can you\s+|can i\s+|would you\s+)?(add|select|pick)\b/iu', $text) === 1
            || preg_match('/\b(i\'d like to add|i would like to add|i want to add|let\'?s add|i\'ll add|i will add)\b/iu', $text) === 1
        );
        if (!$remove && !$add) {
            return null;
        }
        $norm = ' ' . Text::norm($text) . ' ';
        $ids = [];
        foreach ($kb->planAliases() as $alias => $id) {
            $needle = ' ' . $alias . ' ';
            if (str_contains($norm, $needle)) {
                if (!in_array($id, $ids, true)) {
                    $ids[] = $id;
                }
                $norm = str_replace($needle, ' ', $norm);      // so "cave cafe" is not also read as "cave"
            }
        }
        return ['verb' => $remove ? 'remove' : 'add', 'ids' => array_slice($ids, 0, 6)];
    }

    /** @return string[] register topic keys whose triggers match */
    public static function topics(KnowledgeBase $kb, string $text): array
    {
        $found = [];
        foreach ($kb->topics() as $t) {
            foreach ($t['triggers'] as $pat) {
                if (preg_match(KnowledgeBase::rx((string)$pat), $text) === 1) {
                    $found[] = (string)$t['key'];
                    break;
                }
            }
        }
        return $found;
    }
}
