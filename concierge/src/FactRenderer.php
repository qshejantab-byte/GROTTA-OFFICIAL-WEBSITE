<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Deterministic commercial wording. Every price, status, duration and condition shown to the guest is built
 * HERE from the catalogue. Model text is never used for these facts. Wording matches the Experiences page
 * and the WhatsApp message builder (experiences.js).
 */
final class FactRenderer
{
    public function __construct(private KnowledgeBase $kb)
    {
    }

    public function card(string $id): array
    {
        $e = $this->kb->experience($id);
        if ($e === null) {
            throw new \InvalidArgumentException('unknown experience id');   // callers validate first; never render a guess
        }
        $fs = $e['field_status'];
        $np = $this->kb->text('not_published');
        $facts = [];

        $facts[] = ['label' => 'Status', 'text' => $this->statusLine($e), 'status' => $fs['inclusion'] === 'verified' && $fs['price'] === 'verified' ? 'verified' : 'pending'];
        if ($e['booking'] === 'by-arrangement') {
            $facts[] = ['label' => 'Booking', 'text' => 'Advance arrangement needed', 'status' => 'verified'];
        }
        $facts[] = $e['duration']
            ? ['label' => 'Duration', 'text' => (string)$e['duration'], 'status' => $fs['duration']]
            : ['label' => 'Duration', 'text' => 'Duration: ' . $np, 'status' => 'unavailable'];
        if ($e['location']) {
            $facts[] = ['label' => 'Where', 'text' => (string)$e['location'], 'status' => $fs['location']];
        } else {
            $facts[] = ['label' => 'Where', 'text' => 'Location: ' . $np, 'status' => 'unavailable'];
        }
        if ($e['conditions']) {
            foreach ($e['conditions'] as $c) {
                $facts[] = ['label' => 'Condition', 'text' => (string)$c, 'status' => 'verified'];
            }
        } else {
            $facts[] = ['label' => 'Conditions', 'text' => 'Conditions: ' . $np, 'status' => 'unavailable'];
        }

        $pending = $fs['price'] === 'pending' || $fs['inclusion'] === 'pending' || $fs['duration'] === 'pending' || $fs['location'] === 'pending';
        return [
            'id' => $e['id'],
            'name' => $e['name'],
            'scope' => $e['scope'],
            'category' => $e['category'],
            'summary' => $e['summary'] ?? '',
            'facts' => $facts,
            'caveat' => $pending ? $this->kb->text('pending_flag') : null,
            'can_add_to_plan' => $this->kb->plannerAddable($e['id']),
        ];
    }

    private function statusLine(array $e): string
    {
        $p = $e['price'];
        if ($e['status'] === 'coming-soon') {
            return 'Coming soon, not bookable';
        }
        switch ($e['inclusion']) {
            case 'in-house':
                return 'Included for in-house guests';
            case 'select-rooms':
                return 'Included with select room types only';
            case 'a-la-carte':
                return 'À la carte, priced per item';
            case 'paid':
                $t = 'Paid: ' . $p['display'];
                return $e['price_basis']
                    ? $t . ' ' . $e['price_basis']
                    : $t . ' (per person or per group is confirmed by the Grotta team)';
            case 'on-request':
                return $p['type'] === 'by-arrangement'
                    ? 'Advance arrangement; price confirmed by the Grotta team'
                    : 'On request; price confirmed by the Grotta team';
            default:
                return 'To be confirmed by the Grotta team';
        }
    }

    public function journeyCard(string $id): array
    {
        $j = $this->kb->journey($id);
        if ($j === null) {
            throw new \InvalidArgumentException('unknown journey id');
        }
        $lines = [];
        foreach ($j['inclusions'] as $i) {
            $kind = $i['kind'] ?? '';
            if ($kind === 'accommodation') {
                $flag = 'room_options';
            } elseif (($i['status'] ?? '') === 'UNVERIFIED' || !empty($i['unverified_parts'])) {
                $flag = 'unverified';
            } else {
                $flag = 'listed';
            }
            $lines[] = [
                'text' => (string)$i['text'],
                'flag' => $flag,
                'note' => $flag === 'unverified' ? $this->kb->text('journey_unverified_flag') : null,
                'experience_ids' => array_values((array)$i['catalogue_ids']),
            ];
        }
        return [
            'id' => $j['id'],
            'name' => $j['name'],
            'nights' => $j['nights'],
            'price_line' => $j['price_display'],               // verbatim, never multiplied or combined
            'permit_note' => !empty($j['permit_excluded']) ? ($j['note'] ?: 'Gorilla trekking permit not included') : null,
            'summary' => $j['description'],
            'lines' => $lines,
            'footnote' => $this->kb->text('journey_team_confirms'),
        ];
    }

    /** Shared notes shown once per response, taken from published page wording. */
    public function commonNotes(array $cards): array
    {
        $paid = false;
        $inhouse = false;
        $wild = false;
        foreach ($cards as $c) {
            foreach ($c['facts'] as $f) {
                if ($f['label'] === 'Status') {
                    $paid = $paid || str_starts_with($f['text'], 'Paid');
                    $inhouse = $inhouse || str_starts_with($f['text'], 'Included for in-house');
                }
            }
            $wild = $wild || $c['category'] === 'wildlife';
        }
        $n = [];
        if ($paid) {
            foreach (['F-PRC-01', 'F-PRC-02', 'F-PRC-03'] as $id) {
                $t = $this->kb->globalFact($id);
                if ($t !== null) {
                    $n[] = $t;
                }
            }
        }
        if ($inhouse && ($t = $this->kb->globalFact('F-INC-01')) !== null) {
            $n[] = $t;
        }
        if ($wild && ($t = $this->kb->globalFact('F-PER-03')) !== null) {
            $n[] = $t;
        }
        return $n;
    }
}
