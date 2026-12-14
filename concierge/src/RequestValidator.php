<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Strict shape and size checks on the decoded request. Anything unexpected is rejected by code only.
 *
 * Request: {"v":1,"action":"start|message|reset","messages":[{"role":"user|assistant","text":"..."}],
 *           "state":{...},"plan_ids":["id",...]}
 */
final class RequestValidator
{
    public function __construct(private Config $cfg)
    {
    }

    /** @return array{action:string,messages:array<int,array{role:string,text:string}>,state:mixed,plan_ids:array} */
    public function validate(mixed $p): array
    {
        if (!is_array($p) || array_is_list($p) && $p !== []) {
            throw new RequestException('bad_request', 400);
        }
        if (($p['v'] ?? null) !== 1) {
            throw new RequestException('bad_version', 400);
        }
        $action = $p['action'] ?? null;
        if (!is_string($action) || !in_array($action, ['start', 'message', 'reset'], true)) {
            throw new RequestException('bad_action', 400);
        }
        $msgs = $p['messages'] ?? [];
        if (!is_array($msgs) || !array_is_list($msgs)) {
            throw new RequestException('bad_messages', 400);
        }
        if (count($msgs) > $this->cfg->int('max_messages')) {
            throw new RequestException('too_many_messages', 413);
        }
        $out = [];
        $total = 0;
        $userTurns = 0;
        foreach ($msgs as $m) {
            if (!is_array($m) || !isset($m['role'], $m['text']) || !is_string($m['role']) || !is_string($m['text'])
                || !in_array($m['role'], ['user', 'assistant'], true)) {
                throw new RequestException('bad_message', 400);
            }
            if (!Text::isUtf8($m['text'])) {
                throw new RequestException('bad_encoding', 400);
            }
            if (Text::len($m['text']) > $this->cfg->int('max_message_chars')) {
                throw new RequestException('message_too_long', 413);
            }
            $text = Text::clean($m['text'], $this->cfg->int('max_message_chars'));
            $total += Text::len($text);
            if ($m['role'] === 'user') {
                $userTurns++;
            }
            $out[] = ['role' => $m['role'], 'text' => $text];
        }
        if ($total > $this->cfg->int('max_total_chars')) {
            throw new RequestException('conversation_too_large', 413);
        }
        if ($action === 'message') {
            if ($out === [] || $out[count($out) - 1]['role'] !== 'user' || $out[count($out) - 1]['text'] === '') {
                throw new RequestException('no_user_message', 400);
            }
        }
        $plan = $p['plan_ids'] ?? [];
        if (!is_array($plan) || count($plan) > $this->cfg->int('max_plan_ids')) {
            throw new RequestException('bad_plan', 400);
        }
        return ['action' => $action, 'messages' => $out, 'state' => $p['state'] ?? null, 'plan_ids' => array_values($plan), 'user_turns' => $userTurns];
    }
}
