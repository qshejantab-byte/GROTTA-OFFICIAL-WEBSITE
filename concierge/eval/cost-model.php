<?php
declare(strict_types=1);

/*
 * Cost model. Prompt sizes are MEASURED from the real PromptBuilder and knowledge base (characters / 4 as a token
 * estimate; real tokenisation differs). Everything else is an ASSUMPTION and is printed with the results.
 * Usage: php concierge/eval/cost-model.php
 */
require __DIR__ . '/../src/autoload.php';

use Grotta\Concierge\{Config, ConversationState, KnowledgeBase, PromptBuilder};

$root = dirname(__DIR__);
$kb = KnowledgeBase::load($root . '/kb', dirname($root) . '/js/experiences-data.js');
$cfg = Config::fromArray(['environment' => 'test']);
$req = (new PromptBuilder($kb, $cfg))->build([['role' => 'user', 'text' => 'x']], new ConversationState());
$prefixChars = strlen($req->system) + strlen(json_encode($req->context, JSON_UNESCAPED_UNICODE)) + strlen(json_encode($req->schema));
$prefixTok = (int)round($prefixChars / 4);
$prices = json_decode((string)file_get_contents(__DIR__ . '/prices.json'), true)['models'];

$A = [   // assumptions (all adjustable)
    'turns_per_conversation' => 8, 'guest_msg_tokens' => 20, 'assistant_text_tokens' => 70, 'state_tokens' => 70,
    'output_tokens_per_turn' => 200,          // structured reply (~100) plus an allowance for hidden reasoning at low effort
    'validation_retry_rate' => 0.08,          // share of turns needing a second model call (UNMEASURED; the harness measures it live)
    'cache_ttl_note' => '5-minute prompt cache; later turns of a conversation hit it; the first turn hits it only if another guest used it within the TTL',
];
$scen = ['Low (100 conversations/month)' => [100, 0.10], 'Normal (1,000 conversations/month)' => [1000, 0.50], 'Busy season (5,000 conversations/month)' => [5000, 0.90]];

function perConversation(array $p, array $A, int $prefix, float $warm): float
{
    $cost = 0.0;
    for ($k = 1; $k <= $A['turns_per_conversation']; $k++) {
        $var = $A['state_tokens'] + $k * $A['guest_msg_tokens'] + ($k - 1) * $A['assistant_text_tokens'];
        $calls = 1 + $A['validation_retry_rate'];
        if ($k === 1) { $prefixCost = $warm * $p['cached_input'] + (1 - $warm) * $p['cache_write']; }
        else { $prefixCost = $p['cached_input']; }
        $cost += $calls * (($prefix * $prefixCost + $var * $p['input'] + $A['output_tokens_per_turn'] * $p['output']) / 1e6);
    }
    return $cost;
}
echo "Measured prompt prefix (system + approved catalogue + schema): $prefixChars chars = ~$prefixTok tokens (chars/4 estimate)\n";
echo "Assumptions: " . json_encode($A) . "\n\n";
printf("| Model | %s |\n|---|%s|\n", implode(' | ', array_keys($scen)), implode('|', array_fill(0, count($scen), '---:')));
foreach ($prices as $key => $p) {
    $cells = [];
    foreach ($scen as [$n, $warm]) { $cells[] = '$' . number_format(perConversation($p, $A, $prefixTok, $warm) * $n, $n >= 1000 ? 2 : 3); }
    printf("| %s (%s) | %s |\n", $key, $p['model'], implode(' | ', $cells));
}
echo "\nPer 100 / 1,000 / 5,000 conversations at the SAME warm-cache assumption (0.5), for direct comparison:\n";
printf("| Model | 100 | 1,000 | 5,000 |\n|---|---:|---:|---:|\n");
foreach ($prices as $key => $p) {
    $c = perConversation($p, $A, $prefixTok, 0.5);
    printf("| %s | $%s | $%s | $%s |\n", $key, number_format($c * 100, 3), number_format($c * 1000, 2), number_format($c * 5000, 2));
}
// Worst case the APPLICATION ALLOWS: every call cold-cached, maximum history (12 messages of 1,000 chars), maximum output.
$cap = $cfg->int('monthly_request_cap'); $maxIn = $prefixTok + 70 + (int)(12 * 1000 / 4); $maxOut = 1024;
echo "\nWorst case the application allows (monthly_request_cap = $cap calls, every call uncached, 12 messages of 1,000 characters, $maxOut output tokens):\n";
printf("| Model | Per call | Per month at the cap |\n|---|---:|---:|\n");
foreach ($prices as $key => $p) {
    $call = ($maxIn * $p['cache_write'] + $maxOut * $p['output']) / 1e6;
    printf("| %s | $%s | $%s |\n", $key, number_format($call, 4), number_format($call * $cap, 2));
}
echo "\nDaily cap (daily_request_cap = " . $cfg->int('daily_request_cap') . ") bounds a single day at that many calls; the monthly cap bounds the month. These are APPLICATION limits. The provider's own spend limit is a separate control that only exists once an account does.\n";
