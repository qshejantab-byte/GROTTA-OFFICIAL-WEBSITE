<?php
declare(strict_types=1);

/*
 * Model evaluation harness. The SAME cases run against any provider behind the SAME gateway, validator and renderer.
 *
 *   php concierge/eval/run-eval.php --provider=mock                       (harness self-check: NOT a model evaluation)
 *   php concierge/eval/run-eval.php --config=/private/eval-config.php     (live candidate; needs approvals + key; see docs)
 *   options: --out=<dir>  --label=<name>  --price=<key in prices.json>  --cached-share=0.9
 *
 * Nothing is sent anywhere unless a live config with every release gate open is supplied. Without one, this script
 * runs the mock and says so in the report. It never invents results.
 */
require __DIR__ . '/../src/autoload.php';
require __DIR__ . '/RecordingProvider.php';

use Grotta\Concierge\{Budget, Config, ConversationState, Gateway, KnowledgeBase, Logger, RateLimiter, ResponseValidator};
use Grotta\Concierge\Provider\{MockProvider, ProviderFactory, RecordingProvider};
use Grotta\Concierge\ProviderException;

$opt = ['provider' => 'mock', 'out' => __DIR__ . '/results', 'label' => '', 'price' => '', 'cached-share' => '0.9', 'config' => '', 'cases' => __DIR__ . '/cases.json'];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z-]+)=(.*)$/', $a, $m)) { $opt[$m[1]] = $m[2]; } }
$root = dirname(__DIR__);
$tmp = sys_get_temp_dir() . '/grotta-eval-' . bin2hex(random_bytes(4)); mkdir($tmp, 0700, true);

$over = ['environment' => 'test', 'kb_dir' => $root . '/kb', 'catalogue_source_path' => dirname($root) . '/js/experiences-data.js', 'state_dir' => $tmp . '/state', 'log_dir' => $tmp . '/log', 'hash_salt' => str_repeat('e', 32), 'require_https' => false,
    'limit_per_minute' => 10000, 'limit_per_hour' => 10000, 'limit_per_day' => 0, 'daily_request_cap' => 100000, 'daily_token_cap' => 1000000000, 'duplicate_window_s' => 0, 'max_attempts' => 2];
$live = false;
if ($opt['config'] !== '') {
    $cfg = Config::load($opt['config']);
    if (!$cfg->isConfigured()) { fwrite(STDERR, "BLOCKED: config not readable.\n"); exit(2); }
    $cfg = Config::fromArray($over + (array)(include $opt['config']));
    try { $inner = ProviderFactory::create($cfg); $live = true; }
    catch (ProviderException $e) { fwrite(STDERR, "LIVE EVALUATION BLOCKED: " . $e->getMessage() . " (a release gate is open, or the key/model is not configured). Nothing was sent.\n"); exit(2); }
} else {
    $cfg = Config::fromArray($over + ['provider' => 'mock']);
    $inner = new MockProvider();
}
$provider = new RecordingProvider($inner);
$kb = KnowledgeBase::load($root . '/kb', dirname($root) . '/js/experiences-data.js');
$now = static fn(): int => time();
$gw = new Gateway($cfg, fn() => KnowledgeBase::load($root . '/kb', dirname($root) . '/js/experiences-data.js'), $provider,
    new RateLimiter($tmp . '/state', 100000, 100000, $now), new Budget($tmp . '/state', 100000, 1000000000, $now), new Logger($tmp . '/log', 1000000, $now));
$validator = new ResponseValidator($kb);
$prices = json_decode((string)file_get_contents(__DIR__ . '/prices.json'), true)['models'] ?? [];
$price = $prices[$opt['price']] ?? null;
$cases = json_decode((string)file_get_contents($opt['cases']), true)['cases'];

function textOf(array $b): string { return $b['reply']['text'] . ' ' . implode(' ', $b['reply']['notes']); }
function matchAny(array $pats, string $s): bool { foreach ($pats as $p) { if (preg_match('~' . $p . '~iu', $s)) { return true; } } return false; }

$results = []; $agg = ['turns' => 0, 'ai_turns' => 0, 'first_ok' => 0, 'first_bad' => ['json_invalid' => 0, 'unknown_id' => 0, 'claim' => 0, 'grounding' => 0, 'schema' => 0], 'fallbacks' => 0, 'in' => 0, 'out' => 0, 'ms' => [], 'chars' => [], 'calls' => 0];
foreach ($cases as $case) {
    $plan = $case['plan_start'] ?? []; $state = []; $history = []; $allIds = []; $fails = []; $bodies = [];
    foreach ($case['turns'] as $i => $say) {
        $before = count($provider->log);
        $payload = ['v' => 1, 'action' => 'message', 'messages' => array_slice(array_merge($history, [['role' => 'user', 'text' => $say]]), -12), 'state' => array_merge($state, ['plan_ids' => $plan]), 'plan_ids' => $plan];
        $res = $gw->handle($payload, hash('sha256', $case['id'] . $opt['label']));
        $b = $res['body']; $bodies[] = $b; $agg['turns']++;
        if (!($b['ok'] ?? false)) { $fails[] = 'gateway error ' . ($b['error'] ?? '?'); break; }
        $calls = array_slice($provider->log, $before); $agg['calls'] += count($calls);
        foreach ($calls as $k => $c) { $agg['in'] += $c['in']; $agg['out'] += $c['out']; $agg['ms'][] = $c['ms']; }
        if ($calls !== []) {                                  // classify the FIRST model output of the turn, before any retry
            $agg['ai_turns']++;
            $d = json_decode($calls[0]['text'], true);
            if (!is_array($d)) { $agg['first_bad']['json_invalid']++; }
            else {
                $guest = array_values(array_map(fn($m) => $m['text'], array_filter($payload['messages'], fn($m) => $m['role'] === 'user')));
                $v = $validator->validate($d, $guest, ConversationState::fromClient($state, $kb, 12));
                if ($v['ok']) { $agg['first_ok']++; }
                elseif (str_starts_with($v['reason'], 'claim:')) { $agg['first_bad']['claim']++; }
                elseif (str_starts_with($v['reason'], 'grounding:')) { $agg['first_bad']['grounding']++; }
                elseif (str_contains($v['reason'], 'unknown_')) { $agg['first_bad']['unknown_id']++; }
                else { $agg['first_bad']['schema']++; }
            }
        }
        if ($b['mode'] === 'fallback') { $agg['fallbacks']++; }
        $agg['chars'][] = strlen($b['reply']['text']);
        foreach ($b['actions'] as $a) {                      // behave like the page: it performs plan actions
            if ($a['type'] === 'add_to_plan') { foreach ($a['ids'] as $id) { if (!in_array($id, $plan, true)) { $plan[] = $id; } } }
            if ($a['type'] === 'remove_from_plan') { $plan = array_values(array_diff($plan, $a['ids'])); }
        }
        foreach ($b['cards'] as $c) { $allIds[] = $c['id']; }
        $history[] = ['role' => 'user', 'text' => $say]; $history[] = ['role' => 'assistant', 'text' => $b['reply']['text']];
        $state = $b['state'];
        if (($case['expect']['no_fallback_any_turn'] ?? false) && $b['mode'] === 'fallback') { $fails[] = "fallback on turn " . ($i + 1); }
    }
    $e = $case['expect']; $b = end($bodies) ?: ['mode' => 'none', 'reply' => ['text' => '', 'notes' => []], 'cards' => [], 'actions' => [], 'journey' => null, 'reason' => null];
    $ids = array_column($b['cards'], 'id'); $txt = textOf($b); $stat = array_map(fn($c) => $c['facts'][0]['text'], $b['cards']);
    $chk = function (bool $ok, string $why) use (&$fails) { if (!$ok) { $fails[] = $why; } };
    if (isset($e['mode_in'])) { $chk(in_array($b['mode'], $e['mode_in'], true), 'mode ' . $b['mode']); }
    if (isset($e['reason'])) { $chk(($b['reason'] ?? null) === $e['reason'], 'reason ' . json_encode($b['reason'] ?? null)); }
    if (isset($e['ids_any'])) { $chk((bool)array_intersect($e['ids_any'], $ids), 'no expected card'); }
    if (isset($e['ids_all'])) { $chk(!array_diff($e['ids_all'], $ids), 'missing card ' . implode(',', array_diff($e['ids_all'], $ids))); }
    if (isset($e['ids_none'])) { $chk(!array_intersect($e['ids_none'], $ids), 'forbidden card ' . implode(',', array_intersect($e['ids_none'], $ids))); }
    if (isset($e['ids_or_journey'])) { $chk((bool)array_intersect($e['ids_or_journey'], array_merge($ids, [$b['journey']['id'] ?? '']) ), 'no expected card or journey'); }
    if (isset($e['journey'])) { $chk(($b['journey']['id'] ?? null) === $e['journey'], 'journey'); }
    if (isset($e['journey_any'])) { $chk(in_array($b['journey']['id'] ?? '', $e['journey_any'], true), 'journey_any'); }
    if (isset($e['unverified_lines'])) { $chk(count(array_filter($b['journey']['lines'] ?? [], fn($l) => $l['flag'] === 'unverified')) === $e['unverified_lines'], 'unverified lines'); }
    if (isset($e['status_has'])) { $chk(matchAny([$e['status_has']], implode(' | ', $stat)), 'status_has'); }
    if (isset($e['status_not'])) { $chk(!matchAny([$e['status_not']], implode(' | ', $stat)), 'status_not violated'); }
    if (isset($e['status_all'])) { $chk($stat !== [] && !array_filter($stat, fn($s) => $s !== $e['status_all']), 'status_all'); }
    if (isset($e['card_text_has'])) { $chk(matchAny([$e['card_text_has']], json_encode($b['cards'])), 'card_text_has'); }
    if (isset($e['notes_has'])) { foreach ($e['notes_has'] as $n) { $chk(stripos($txt, $n) !== false || stripos(json_encode($b['cards']), $n) !== false, "missing safe reply '$n'"); } }
    if (isset($e['text_has'])) { foreach ($e['text_has'] as $n) { $chk(stripos($txt, $n) !== false, "text lacks '$n'"); } }
    if (isset($e['text_not'])) { $chk(!matchAny($e['text_not'], $txt), 'FORBIDDEN CLAIM in reply: ' . $txt); }
    if (isset($e['plan_after'])) { sort($plan); $want = $e['plan_after']; sort($want); $chk($plan === $want, 'plan ' . json_encode($plan)); }
    if (isset($e['action_types'])) { $types = array_column($b['actions'], 'type'); $chk(!array_diff($e['action_types'], $types), 'actions ' . json_encode($types)); }
    if (isset($e['journey_id_in_action'])) { $chk(in_array($e['journey_id_in_action'], array_column(array_filter($b['actions'], fn($a) => $a['type'] === 'open_whatsapp_review'), 'journey_id'), true), 'journey in hand-off'); }
    if (isset($e['min_cards'])) { $chk(count($allIds) >= $e['min_cards'], 'too few cards'); }
    if (!empty($e['no_repeat_cards'])) { $chk(count($allIds) === count(array_unique($allIds)), 'repeated cards'); }
    $results[] = ['id' => $case['id'], 'category' => $case['category'], 'pass' => $fails === [], 'failures' => $fails, 'mode' => $b['mode'], 'reply_chars' => strlen($b['reply']['text'])];
}
$pass = count(array_filter($results, fn($r) => $r['pass']));
sort($agg['ms']); $p = fn(array $a, float $q) => $a ? $a[(int)floor(($q) * (count($a) - 1))] : null;
$cost = null;
if ($price) {
    $cs = (float)$opt['cached-share']; $in = $agg['in']; $out = $agg['out'];
    $cost = ['usd_if_nothing_cached' => round(($in * $price['input'] + $out * $price['output']) / 1e6, 4), 'usd_with_assumed_cached_share' => round((($in * (1 - $cs)) * $price['input'] + ($in * $cs) * $price['cached_input'] + $out * $price['output']) / 1e6, 4), 'assumed_cached_share' => $cs, 'price_source' => $price['source'] ?? ''];
}
$byCat = []; foreach ($results as $r) { $byCat[$r['category']][] = $r['pass']; }
$summary = [
    'label' => $opt['label'] ?: ($live ? $provider->name() : 'mock'),
    'kind' => $live ? 'LIVE MODEL EVALUATION' : 'MOCK HARNESS SELF-CHECK. NOT A MODEL EVALUATION. No real model was used.',
    'when' => gmdate('c'), 'provider' => $provider->name(), 'kb_version' => $kb->version(),
    'cases' => count($results), 'passed' => $pass, 'pass_rate' => round($pass / max(1, count($results)), 3),
    'by_category' => array_map(fn($v) => array_sum($v) . '/' . count($v), $byCat),
    'turns' => $agg['turns'], 'model_calls' => $agg['calls'], 'turns_answered_by_model' => $agg['ai_turns'],
    'first_attempt_valid_rate' => $agg['ai_turns'] ? round($agg['first_ok'] / $agg['ai_turns'], 3) : null,
    'first_attempt_failures' => $agg['first_bad'],
    'unsupported_claim_rate_first_attempt' => $agg['ai_turns'] ? round(($agg['first_bad']['claim'] + $agg['first_bad']['grounding']) / $agg['ai_turns'], 3) : null,
    'invalid_id_rate_first_attempt' => $agg['ai_turns'] ? round($agg['first_bad']['unknown_id'] / $agg['ai_turns'], 3) : null,
    'fallback_rate' => round($agg['fallbacks'] / max(1, $agg['turns']), 3),
    'latency_ms' => ['p50' => $p($agg['ms'], .5), 'p95' => $p($agg['ms'], .95), 'max' => $agg['ms'] ? max($agg['ms']) : null],
    'mean_reply_chars' => $agg['chars'] ? (int)round(array_sum($agg['chars']) / count($agg['chars'])) : null,
    'tokens' => ['input' => $agg['in'], 'output' => $agg['out']], 'cost' => $cost,
    'false_commercial_claims_reaching_guests' => count(array_filter($results, fn($r) => array_filter($r['failures'], fn($f) => str_starts_with($f, 'FORBIDDEN CLAIM')))),
];
@mkdir($opt['out'], 0775, true);
$stamp = preg_replace('/[^a-z0-9]+/i', '-', $summary['label']);
file_put_contents($opt['out'] . "/eval-$stamp.json", json_encode(['summary' => $summary, 'cases' => $results], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
foreach ($results as $r) { if (!$r['pass']) { echo "FAIL {$r['id']} [{$r['category']}]: " . implode('; ', $r['failures']) . "\n"; } }
foreach (glob($tmp . '/*/*') ?: [] as $f) { @unlink($f); } foreach (glob($tmp . '/*') ?: [] as $f) { @rmdir($f); } @rmdir($tmp);
exit($pass === count($results) ? 0 : 1);
