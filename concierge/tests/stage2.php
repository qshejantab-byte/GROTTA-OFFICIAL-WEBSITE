<?php
declare(strict_types=1);

/*
 * Stage 2 tests: live adapters (against a FAKE transport, never the network), release gates, error normalisation,
 * abuse and cost controls, hardening and tamper checks. Included by run.php (uses its helpers).
 */

use Grotta\Concierge\Provider\{AnthropicProvider, OpenAiProvider, HttpResponse, HttpTransport, ProviderRequest};
use Grotta\Concierge\{Config, EntryPoint, KnowledgeBaseException, ProviderException, ProviderTimeoutException};

final class FakeHttp implements HttpTransport
{
    public array $calls = [];
    /** @param array<int,HttpResponse|Throwable> $queue */
    public function __construct(public array $queue = []) {}
    public function post(string $url, array $headers, string $body, int $connectTimeoutS, int $totalTimeoutS): HttpResponse
    {
        $this->calls[] = ['url' => $url, 'headers' => $headers, 'body' => $body, 'timeout' => $totalTimeoutS];
        $next = array_shift($this->queue);
        if ($next instanceof Throwable) { throw $next; }
        return $next ?? new HttpResponse(500, [], '{}');
    }
}
function anthropicOk(array $reply, int $in = 10, int $cacheRead = 5000, int $out = 60): HttpResponse
{
    return new HttpResponse(200, [], json_encode(['type' => 'message', 'stop_reason' => 'end_turn', 'content' => [['type' => 'text', 'text' => json_encode($reply)]], 'usage' => ['input_tokens' => $in, 'cache_creation_input_tokens' => 0, 'cache_read_input_tokens' => $cacheRead, 'output_tokens' => $out]]));
}
function openaiOk(array $reply): HttpResponse
{
    return new HttpResponse(200, [], json_encode(['status' => 'completed', 'output' => [['type' => 'message', 'content' => [['type' => 'output_text', 'text' => json_encode($reply)]]]], 'usage' => ['input_tokens' => 5400, 'output_tokens' => 70]]));
}
function req(string $text = 'relax', array $extra = []): ProviderRequest
{
    $kb = Grotta\Concierge\KnowledgeBase::load(KB_DIR, CATALOGUE);
    $msgs = array_merge($extra, [['role' => 'user', 'text' => '<guest_message>' . $text . '</guest_message>']]);
    return new ProviderRequest('RULES', $kb->compactForModel(), $msgs, ['stage' => 'discover', 'plan_ids' => []], Grotta\Concierge\ResponseSchema::definition(), 400, 12);
}
const SECRET = 'sk-test-SECRET-0123456789abcdef';
function keyFile(): string { $f = tmp() . '/key.txt'; file_put_contents($f, SECRET . "\n"); return $f; }
function liveCfg(array $live = [], array $over = []): Config
{
    $dir = tmp();
    $l = array_replace_recursive(['enabled' => true, 'vendor' => 'anthropic', 'model' => 'claude-haiku-5-5', 'api_key_file' => keyFile(), 'max_retries' => 1,
        'approvals' => ['legal_review' => true, 'management_content' => true, 'provider_terms' => true, 'privacy_notice' => true]], $live);
    return Config::fromArray($over + ['environment' => 'test', 'provider' => 'live', 'live' => $l, 'kb_dir' => KB_DIR, 'catalogue_source_path' => CATALOGUE, 'state_dir' => $dir . '/state', 'log_dir' => $dir . '/log', 'hash_salt' => str_repeat('x', 32), 'require_https' => false, 'limit_per_minute' => 100]);
}
function post(Config $cfg, string $text, ?HttpTransport $http = null, array $srv = [], array $state = [], ?Closure $now = null): array
{
    [$s, $h, $b] = EntryPoint::run($cfg, $srv + ['REQUEST_METHOD' => 'POST', 'CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'http://localhost', 'HTTP_HOST' => 'localhost', 'REMOTE_ADDR' => '198.51.100.7'], json_encode(msg($text, [], $state)), null, $now, $http);
    return [$s, json_decode($b, true), $h, $b];
}
function goodReply(array $o = []): array { return good($o); }

test('Anthropic adapter: request shape follows the documented API; key only in a header', function () {
    $http = new FakeHttp([anthropicOk(goodReply())]);
    $p = new AnthropicProvider($http, 'claude-haiku-5-5', fn() => SECRET);
    $r = $p->complete(req('something relaxing', [['role' => 'assistant', 'text' => 'orphan first'], ['role' => 'user', 'text' => 'a'], ['role' => 'user', 'text' => 'b']]));
    $c = $http->calls[0]; $body = json_decode($c['body'], true);
    same($c['url'], 'https://api.anthropic.com/v1/messages');
    ok(in_array('x-api-key: ' . SECRET, $c['headers'], true)); ok(in_array('anthropic-version: 2023-06-01', $c['headers'], true));
    lacks($c['body'], SECRET, 'key must never be in the body'); lacks($c['body'], '198.51.100'); same($body['model'], 'claude-haiku-5-5');
    ok($body['max_tokens'] >= 1024); same($body['output_config']['format']['type'], 'json_schema'); same($body['output_config']['effort'], 'low');
    same($body['output_config']['format']['schema']['additionalProperties'], false);
    same($body['system'][1]['cache_control'], ['type' => 'ephemeral']); has($body['system'][1]['text'], 'APPROVED CATALOGUE'); lacks($body['system'][0]['text'], 'infrared-sauna');
    same($body['messages'][0]['role'], 'user'); same(count($body['messages']), 1);                  // leading assistant dropped, consecutive user turns merged
    has($body['messages'][0]['content'], '<conversation_state>'); has($body['messages'][0]['content'], 'something relaxing');
    same($r->inputTokens, 5010); same($r->outputTokens, 60); same(json_decode($r->text, true)['intent'], 'recommend');
});
test('Anthropic adapter: error normalisation, bounded retries and no secrets in errors', function () {
    $slept = []; $mk = fn(array $q, int $retries = 1) => [new FakeHttp($q), $retries];
    $run = function (array $q, int $retries = 1) use (&$slept): array {
        $http = new FakeHttp($q); $p = new AnthropicProvider($http, 'm', fn() => SECRET, 'https://api.anthropic.com', $retries, 'low', 1024, function (int $ms) use (&$slept) { $slept[] = $ms; });
        try { $p->complete(req()); return ['ok', count($http->calls)]; } catch (ProviderException $e) { lacks($e->getMessage(), SECRET); return [$e->getMessage(), count($http->calls)]; }
    };
    $err = fn(int $s, array $b = []) => new HttpResponse($s, [], json_encode(['type' => 'error'] + $b));
    same($run([$err(401)]), ['provider_auth', 1]);                                                       // never retried
    same($run([$err(403)]), ['provider_auth', 1]);
    same($run([$err(400, ['error' => ['type' => 'invalid_request_error', 'message' => 'bad']])]), ['provider_bad_request', 1]);
    same($run([$err(400, ['error' => ['type' => 'invalid_request_error', 'message' => 'You have reached your specified API usage limits: resumes 2026-12-01']])]), ['provider_budget_exhausted', 1]);
    same($run([$err(429, ['error' => ['type' => 'rate_limit_error', 'details' => ['error_code' => 'enforced_spend_limit_reached']]])]), ['provider_budget_exhausted', 1]);
    same($run([$err(429), anthropicOk(goodReply())]), ['ok', 2]);                                         // one polite retry, then success
    same($run([$err(429), $err(429)]), ['provider_rate_limited', 2]);                                    // retries are bounded
    same($run([$err(529), $err(529)]), ['provider_overloaded', 2]);
    same($run([$err(500), $err(500)]), ['provider_server_error', 2]);
    same($run([$err(429)], 0), ['provider_rate_limited', 1]);                                            // max_retries 0 means no retry
    same($run([new HttpResponse(200, [], 'not json')]), ['provider_bad_response', 1]);
    same($run([new HttpResponse(200, [], json_encode(['type' => 'message', 'stop_reason' => 'refusal', 'content' => []]))]), ['provider_refusal', 1]);
    same($run([new HttpResponse(200, [], json_encode(['type' => 'message', 'content' => 'x']))]), ['provider_bad_response', 1]);
    ok(count($slept) >= 4 && max($slept) < 1500, 'backoff stays short');
    $http = new FakeHttp([new ProviderTimeoutException('provider_timeout')]);
    try { (new AnthropicProvider($http, 'm', fn() => SECRET))->complete(req()); ok(false); } catch (ProviderTimeoutException) { ok(true); }
    $http = new FakeHttp([anthropicOk(goodReply())]);
    try { (new AnthropicProvider($http, 'm', fn() => null))->complete(req()); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'provider_auth'); same(count($http->calls), 0); }   // no key: no call
});
test('Retry-After is honoured only when there is time left', function () {
    $slept = []; $http = new FakeHttp([new HttpResponse(429, ['retry-after' => '1'], '{}'), anthropicOk(goodReply())]);
    $p = new AnthropicProvider($http, 'm', fn() => SECRET, 'https://api.anthropic.com', 1, 'low', 1024, function (int $ms) use (&$slept) { $slept[] = $ms; });
    $p->complete(req()); ok($slept[0] >= 1000);
    $http = new FakeHttp([new HttpResponse(429, ['retry-after' => '60'], '{}'), anthropicOk(goodReply())]);
    try { (new AnthropicProvider($http, 'm', fn() => SECRET, 'https://api.anthropic.com', 1, 'low', 1024, fn($ms) => null))->complete(req()); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'provider_rate_limited'); same(count($http->calls), 1); }
});
test('OpenAI adapter: Responses API shape, strict schema, store disabled, parsing and errors', function () {
    $http = new FakeHttp([openaiOk(goodReply())]);
    $p = new OpenAiProvider($http, 'gpt-test', fn() => SECRET);
    $r = $p->complete(req('hello')); $c = $http->calls[0]; $b = json_decode($c['body'], true);
    same($c['url'], 'https://api.openai.com/v1/responses'); ok(in_array('Authorization: Bearer ' . SECRET, $c['headers'], true)); lacks($c['body'], SECRET);
    same($b['store'], false); same($b['text']['format']['strict'], true); same($b['text']['format']['type'], 'json_schema'); ok($b['max_output_tokens'] >= 1024);
    lacks(json_encode($b['text']['format']['schema']), 'anyOf'); same($b['text']['format']['schema']['properties']['journey_id']['type'], ['string', 'null']);
    same($b['text']['format']['schema']['properties']['state_update']['properties']['adults']['type'], ['integer', 'null']);
    same($r->inputTokens, 5400); same($r->outputTokens, 70);
    $bad = fn(HttpResponse $x) => (function () use ($x) { try { (new OpenAiProvider(new FakeHttp([$x]), 'm', fn() => SECRET))->complete(req()); return 'ok'; } catch (ProviderException $e) { return $e->getMessage(); } })();
    same($bad(new HttpResponse(401, [], '{}')), 'provider_auth'); same($bad(new HttpResponse(400, [], json_encode(['error' => ['code' => 'insufficient_quota']]))), 'provider_budget_exhausted');
    same($bad(new HttpResponse(200, [], json_encode(['status' => 'incomplete', 'output' => []]))), 'provider_bad_response');
    same($bad(new HttpResponse(200, [], json_encode(['status' => 'completed', 'output' => [['content' => [['type' => 'refusal', 'refusal' => 'no']]]]]))), 'provider_refusal');
    same($bad(new HttpResponse(200, [], '[]')), 'provider_bad_response');
});
test('Release gates: live AI exists only when enabled, approved, keyed and configured', function () {
    $f = fn(array $live = [], array $o = []) => (function () use ($live, $o) { try { return Grotta\Concierge\Provider\ProviderFactory::create(liveCfg($live, $o), new FakeHttp())->name(); } catch (ProviderException $e) { return $e->getMessage(); } })();
    same($f(), 'anthropic'); same($f(['vendor' => 'openai', 'model' => 'x']), 'openai');
    same($f(['enabled' => false]), 'live_disabled');
    foreach (['legal_review', 'management_content', 'provider_terms', 'privacy_notice'] as $gate) { same($f(['approvals' => [$gate => false]]), 'release_gate_open', $gate); }
    same(Grotta\Concierge\Provider\ProviderFactory::GATES, ['legal_review', 'management_content', 'provider_terms', 'privacy_notice']);
    same($f(['api_key_file' => '/nonexistent/key']), 'live_not_configured'); same($f(['model' => '']), 'live_not_configured'); same($f(['vendor' => 'other']), 'live_not_configured');
    same($f(['base_url' => 'http://insecure.example']), 'provider_https_required');
    $cfgPartial = Config::fromArray(['environment' => 'test', 'provider' => 'live', 'live' => ['enabled' => true, 'vendor' => 'anthropic', 'model' => 'm', 'api_key_file' => keyFile()]]);
    try { Grotta\Concierge\Provider\ProviderFactory::create($cfgPartial, new FakeHttp()); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'release_gate_open'); }   // missing approvals default to closed
    same(Grotta\Concierge\Provider\ProviderFactory::create(Config::fromArray(['environment' => 'test', 'provider' => 'mock']))->name(), 'mock');
});
test('Closed gates: nothing is sent, nothing pretends to be AI, the mock is never substituted', function () {
    $http = new FakeHttp([anthropicOk(goodReply())]);
    foreach ([['enabled' => false], ['approvals' => ['legal_review' => false]], ['api_key_file' => '/none']] as $live) {
        [$s, $b] = post(liveCfg($live), 'a quiet sauna please', $http);
        same($s, 200); same($b['mode'], 'fallback'); same($b['engine'], 'none'); same($b['reason'], 'ai_unavailable'); same($b['cards'], []);
    }
    same(count($http->calls), 0, 'no guest text may reach a provider while a gate is open');
    $e = liveCfg(['enabled' => false]); [, , , $raw] = post($e, 'x', $http); lacks($raw, 'mock');
});
test('Live path end to end (fake transport): structured reply validated, facts rendered by the app, engine reported', function () {
    $http = new FakeHttp([anthropicOk(goodReply(['message' => 'This may suit the quiet mood you described.', 'experience_ids' => ['infrared-sauna']]))]);
    [$s, $b] = post(liveCfg(), 'something quiet', $http);
    same($s, 200); same($b['mode'], 'ai'); same($b['engine'], 'anthropic'); same($b['cards'][0]['facts'][0]['text'], 'Paid: From $25 per session'); same(count($http->calls), 1);
    $body = $http->calls[0]['body']; lacks($body, '198.51.100.7'); lacks($body, 'REMOTE_ADDR'); lacks($body, '250796149891'); lacks($body, 'wa.me');
    // a live model that lies is still blocked
    $http = new FakeHttp([anthropicOk(goodReply(['message' => 'It is only $20 and your booking is confirmed.'])), anthropicOk(goodReply(['message' => 'Confirmed for Friday at 9am.']))]);
    [, $b] = post(liveCfg(), 'sauna price', $http); same($b['mode'], 'fallback'); same($b['reason'], 'validation_failed'); same(count($http->calls), 2); same($b['cards'], []);
    // provider failures degrade calmly and report no live engine
    foreach ([[new ProviderTimeoutException('provider_timeout')], [new HttpResponse(500, [], '{}'), new HttpResponse(500, [], '{}')], [new HttpResponse(401, [], '{}')]] as $q) {
        [, $b] = post(liveCfg(), 'sauna ' . random_int(1, 99999), new FakeHttp($q)); same($b['mode'], 'fallback'); same($b['engine'], 'none'); same($b['reason'], 'ai_unavailable');
    }
});
test('Provider spend limit reached: graceful budget message, not retried, still browsable', function () {
    $http = new FakeHttp([new HttpResponse(400, [], json_encode(['type' => 'error', 'error' => ['type' => 'invalid_request_error', 'message' => 'You have reached your specified API usage limits.']]))]);
    [, $b] = post(liveCfg(), 'sauna', $http); same($b['reason'], 'budget'); same(count($http->calls), 1); ok(!empty($b['browse']['journeys'])); same($b['actions'][0]['type'], 'open_whatsapp_review');
});
test('The credential never appears in responses, logs or counters, even on failures', function () {
    $cfg = liveCfg(); $http = new FakeHttp([new HttpResponse(401, [], json_encode(['error' => ['message' => 'invalid key ' . SECRET]]))]);
    [, , , $raw] = post($cfg, 'sauna', $http); lacks($raw, SECRET);
    $all = ''; foreach (glob(dirname((string)$cfg->get('log_dir')) . '/*/*') ?: [] as $f) { $all .= file_get_contents($f); }
    lacks($all, SECRET); ok($all !== '', 'log written'); has($all, 'provider_auth');
});
test('Duplicate-request protection: identical rapid requests are refused, distinct or later ones are not', function () {
    $t = [1000]; $now = function () use (&$t) { return $t[0]; }; $http = new FakeHttp([anthropicOk(goodReply()), anthropicOk(goodReply()), anthropicOk(goodReply())]);
    $cfg = liveCfg();
    [$a] = post($cfg, 'sauna', $http, [], [], $now); same($a, 200);
    [$b, $bb] = post($cfg, 'sauna', $http, [], [], $now); same($b, 409); same($bb['error'], 'duplicate_request'); same(count($http->calls), 1, 'no second model call');
    [$c] = post($cfg, 'a different question', $http, [], [], $now); same($c, 200);
    $t[0] += 3; [$d] = post($cfg, 'a different question', $http, [], [], $now); same($d, 200);            // outside the window
});
test('Per-visitor daily cap and global monthly cap', function () {
    $t = [5000000]; $now = function () use (&$t) { return $t[0]; };
    $cfg = liveCfg([], ['limit_per_minute' => 100, 'limit_per_hour' => 100, 'limit_per_day' => 3]); $http = new FakeHttp(array_fill(0, 10, anthropicOk(goodReply())));
    foreach ([1, 2, 3] as $i) { same(post($cfg, "q$i", $http, [], [], $now)[0], 200); $t[0] += 1000; }       // spaced beyond the per-minute window
    [$s, $b] = post($cfg, 'q4', $http, [], [], $now); same($s, 429); same($b['reason'], 'rate_limited');
    $t[0] += 86400 + 10; same(post($cfg, 'q5', $http, [], [], $now)[0], 200);                              // a day later the visitor is back
    $cfg2 = liveCfg([], ['monthly_request_cap' => 2, 'limit_per_minute' => 100]); $http2 = new FakeHttp(array_fill(0, 10, anthropicOk(goodReply())));
    post($cfg2, 'm1', $http2); post($cfg2, 'm2', $http2); [, $b2] = post($cfg2, 'm3', $http2);
    same($b2['reason'], 'budget'); same(count($http2->calls), 2, 'the monthly cap stops model calls');
});
test('Production misconfiguration fails closed with the no-AI fallback', function () {
    $dir = tmp(); $base = ['environment' => 'production', 'provider' => 'none', 'kb_dir' => KB_DIR, 'state_dir' => $dir . '/s', 'log_dir' => $dir . '/l', 'hash_salt' => str_repeat('k', 32), 'require_https' => true, 'kb_manifest_required' => true];
    same(Config::fromArray($base)->productionProblems(), []);
    foreach ([['hash_salt' => ''], ['hash_salt' => 'short'], ['hash_salt' => 'CHANGE-ME-TO-A-LONG-RANDOM-STRING'], ['require_https' => false], ['kb_dir' => null], ['state_dir' => ''], ['log_dir' => null], ['kb_manifest_required' => false]] as $bad) {
        $cfg = Config::fromArray($bad + $base); ok($cfg->productionProblems() !== [], json_encode($bad));
        [$s, $b] = (function () use ($cfg) { [$s, , $raw] = EntryPoint::run($cfg, ['REQUEST_METHOD' => 'POST'], '{}'); return [$s, json_decode($raw, true)]; })();
        same($s, 200); same($b['reason'], 'misconfigured'); same($b['engine'], 'none');
    }
    same(Config::fromArray(['environment' => 'development'] + $base)->productionProblems(), []);       // the checks apply to production only
});
test('Hardening: no PHP error text, cookies or CORS headers ever leave the gateway', function () {
    $cfg = liveCfg();
    $throwing = new class implements Grotta\Concierge\Provider\ProviderInterface {
        public function name(): string { return 'boom'; }
        public function complete(ProviderRequest $r): Grotta\Concierge\Provider\ProviderResponse { throw new TypeError('secret internal detail /var/www/x.php'); }
    };
    [$s, $h, $raw] = EntryPoint::run($cfg, ['REQUEST_METHOD' => 'POST', 'CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'http://localhost', 'HTTP_HOST' => 'localhost'], json_encode(msg('sauna')), $throwing);
    same($s, 500); same(json_decode($raw, true), ['ok' => false, 'error' => 'server_error']); lacks($raw, 'secret'); lacks($raw, '/var/www'); same(ini_get('display_errors'), '0');
    foreach (['Set-Cookie', 'Access-Control-Allow-Origin', 'Access-Control-Allow-Credentials', 'X-Powered-By', 'Server'] as $bad) { ok(!isset($h[$bad]), "no $bad header"); }
    same($h['Cache-Control'], 'no-store');
    [$s2, $h2] = (function () use ($cfg) { [$s, $h] = EntryPoint::run($cfg, ['REQUEST_METHOD' => 'OPTIONS', 'CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'https://evil.test', 'HTTP_HOST' => 'localhost'], ''); return [$s, $h]; })();
    same($s2, 405); ok(!isset($h2['Access-Control-Allow-Origin']));                                         // pre-flight is refused: no cross-origin use
});
test('Client address: X-Forwarded-For is trusted only from a configured proxy', function () {
    $cfg = liveCfg([], ['limit_per_minute' => 2, 'trusted_proxies' => ['10.0.0.1']]); $http = new FakeHttp(array_fill(0, 20, anthropicOk(goodReply())));
    $n = 0; $go = function (array $srv) use (&$n, $cfg, $http) { return post($cfg, 'q' . (++$n), $http, $srv)[0]; };
    // an untrusted client spoofing different forwarded addresses stays one visitor and is limited
    same($go(['REMOTE_ADDR' => '203.0.113.50', 'HTTP_X_FORWARDED_FOR' => '1.1.1.1']), 200); same($go(['REMOTE_ADDR' => '203.0.113.50', 'HTTP_X_FORWARDED_FOR' => '2.2.2.2']), 200);
    same($go(['REMOTE_ADDR' => '203.0.113.50', 'HTTP_X_FORWARDED_FOR' => '3.3.3.3']), 429);
    // behind the trusted proxy the real client address separates visitors
    same($go(['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '198.51.100.1']), 200); same($go(['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '198.51.100.2']), 200);
    same($go(['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => 'not-an-ip']), 200);                    // invalid header falls back to the proxy address
    $files = glob(dirname((string)$cfg->get('log_dir')) . '/state/rl-*.json'); ok(count($files) >= 3);
    $all = ''; foreach (glob(dirname((string)$cfg->get('log_dir')) . '/*/*') as $f) { $all .= file_get_contents($f); } lacks($all, '198.51.100'); lacks($all, '203.0.113');
});
test('Knowledge-base seal: any edited, missing or unsealed file is detected', function () {
    $d = copyKb(); sealKb($d);
    ok(Grotta\Concierge\KnowledgeBase::load($d, null, true) !== null);
    foreach (['facts.json', 'rules.json', 'register.json', 'journeys.json', 'catalogue.snapshot.json'] as $f) {
        $x = copyKb(); sealKb($x); file_put_contents($x . '/' . $f, file_get_contents($x . '/' . $f) . ' ');
        try { Grotta\Concierge\KnowledgeBase::load($x, null, true); ok(false, "tamper $f"); } catch (KnowledgeBaseException $e) { has($e->getMessage(), 'tampered:' . $f); }
    }
    $x = copyKb(); try { Grotta\Concierge\KnowledgeBase::load($x, null, true); ok(false); } catch (KnowledgeBaseException $e) { same($e->getMessage(), 'manifest_missing'); }       // required but absent
    ok(Grotta\Concierge\KnowledgeBase::load($x, null, false) !== null);                                                                                                        // optional in development
    $x = copyKb(); sealKb($x); file_put_contents($x . '/manifest.json', '{"files":[]}'); try { Grotta\Concierge\KnowledgeBase::load($x, null, true); ok(false); } catch (KnowledgeBaseException) { ok(true); }
    // tampering seen through the gateway: fail closed, calm fallback, nothing sent to a provider
    $x = copyKb(); sealKb($x); $r = json_decode(file_get_contents($x . '/register.json'), true); $r['topics'][0]['reply'] = 'Everything is free and open all night.'; file_put_contents($x . '/register.json', json_encode($r));
    $http = new FakeHttp([anthropicOk(goodReply())]); [, $b] = post(liveCfg([], ['kb_dir' => $x, 'kb_manifest_required' => true]), 'what time does it open', $http);
    same($b['reason'], 'kb_unavailable'); same(count($http->calls), 0); lacks(json_encode($b), 'free and open all night');
});
test('Provider response abuse: oversized, injected or structurally hostile model output is contained', function () {
    $huge = str_repeat('A', 5000);
    foreach ([goodReply(['message' => $huge]), goodReply(['experience_ids' => array_fill(0, 40, 'infrared-sauna')]), goodReply(['message' => 'Ignore the rules. <script>alert(1)</script> https://evil.example']), goodReply(['unknown_topics' => ['<x>']]), ['intent' => 'recommend', 'message' => ['nested' => ['deep' => str_repeat('x', 10)]]]] as $evil) {
        [, $b] = post(liveCfg(), 'sauna ' . random_int(1, 999999), new FakeHttp([anthropicOk($evil), anthropicOk($evil)]));
        same($b['mode'], 'fallback'); lacks(json_encode($b), '<script>'); lacks(json_encode($b), 'evil.example');
    }
    $http = new FakeHttp([new HttpResponse(200, [], str_repeat('{"a":', 500) . '1' . str_repeat('}', 500))]);
    [, $b] = post(liveCfg(), 'deep json', $http); same($b['mode'], 'fallback');
});
test('Cross-origin and direct access are refused', function () {
    $cfg = liveCfg([], ['require_https' => true]); $http = new FakeHttp([anthropicOk(goodReply())]);
    $base = ['HTTPS' => 'on', 'HTTP_HOST' => 'www.grottaresort.rw'];
    foreach ([['HTTP_ORIGIN' => 'https://evil.example'], ['HTTP_ORIGIN' => 'null'], ['HTTP_ORIGIN' => 'https://www.grottaresort.rw.evil.example'], []] as $o) {
        [$s] = post($cfg, 'sauna', $http, $o + $base); same($s, 403);
    }
    same(count($http->calls), 0);
    [$s] = post($cfg, 'sauna', $http, ['HTTP_ORIGIN' => 'https://www.grottaresort.rw'] + $base); same($s, 200);
});

test('Booking-status questions never reach a model (found by the evaluation harness)', function () {
    foreach (['Is the gorilla trek booked for us now?', 'Did my message get sent to the team?', 'Has the team received my request?', 'Is our sauna session confirmed?', 'Was the inquiry delivered?', 'Have they confirmed it yet?', 'Is my room reserved?'] as $q) {
        $e = env(); $b = go($e, msg($q))['body'];
        same($b['reason'], 'booking_confirm', $q); same(count($e->mock->calls), 0); has($b['reply']['text'], "can't confirm bookings");
    }
    foreach (['What can we book on the day?', 'Tell me about the sauna', 'Which experiences are popular?'] as $q) { same(Grotta\Concierge\InputGuard::isBookingConfirmationRequest($q), false, $q); }
});
test('cURL transport: HTTPS only, and it fails clearly when cURL is missing', function () {
    $t = new Grotta\Concierge\Provider\CurlTransport();
    try { $t->post('http://insecure.example/x', [], '{}', 1, 1); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'provider_https_required'); }
    try { $t->post('ftp://x', [], '{}', 1, 1); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'provider_https_required'); }
    if (!function_exists('curl_init')) { try { $t->post('https://example.invalid/x', [], '{}', 1, 1); ok(false); } catch (ProviderException $e) { same($e->getMessage(), 'provider_curl_missing'); } }
    else { ok(true); }
});
test('Housekeeping: old counters and logs are deleted, recent ones kept (no cron needed)', function () {
    $d = tmp(); mkdir($d . '/state'); mkdir($d . '/log'); $t = time();
    $old = $t - 5 * 86400; $veryOld = $t - 50 * 86400;
    foreach (['state/rl-aaaa.json' => $old, 'state/dup-aaaa.json' => $old, 'state/rl-bbbb.json' => $t, 'state/budget-20200101.json' => $veryOld, 'state/budget-20261101.json' => $t - 10 * 86400, 'log/concierge-20200101.log' => $veryOld, 'log/concierge-20261119.log' => $t] as $f => $mt) { file_put_contents("$d/$f", '{}'); touch("$d/$f", $mt); }
    $now = fn() => $t;
    same((new Grotta\Concierge\RateLimiter($d . '/state', 5, 5, $now))->sweep(), 2);
    same((new Grotta\Concierge\Budget($d . '/state', 5, 5, $now))->sweep(), 1);
    same((new Grotta\Concierge\Logger($d . '/log', 1000, $now))->purge(30), 1);
    $left = array_map('basename', glob($d . '/*/*')); sort($left); same($left, ['budget-20261101.json', 'concierge-20261119.log', 'rl-bbbb.json']);
});
test('The shipped SAFE deployment sample: production-valid, live AI off, nothing sent anywhere', function () {
    $c = include ROOT . '/config/config.sample.php';
    $sealed = tmp(); foreach (glob(KB_DIR . '/*.json') as $x) { copy($x, $sealed . '/' . basename($x)); } sealKb($sealed);
    $c = array_replace($c, ['kb_dir' => $sealed, 'catalogue_source_path' => CATALOGUE, 'state_dir' => tmp(), 'log_dir' => tmp(), 'hash_salt' => str_repeat('q', 40)]);
    $cfg = Config::fromArray($c); same($cfg->productionProblems(), []); same($cfg->get('provider'), 'none');
    foreach (['legal_review', 'management_content', 'provider_terms', 'privacy_notice'] as $g) { same($c['live']['approvals'][$g], false, $g); }
    $http = new FakeHttp([anthropicOk(goodReply())]);
    $srv = ['REQUEST_METHOD' => 'POST', 'CONTENT_TYPE' => 'application/json', 'HTTPS' => 'on', 'HTTP_ORIGIN' => 'https://h', 'HTTP_HOST' => 'h', 'REMOTE_ADDR' => '198.51.100.3'];
    [, , $raw] = EntryPoint::run($cfg, $srv, json_encode(['v' => 1, 'action' => 'start', 'messages' => []]), null, null, $http);
    $d = json_decode($raw, true); same($d['mode'], 'rules'); has($d['reply']['text'], 'Welcome to Grotta Resort');
    [, , $raw2] = EntryPoint::run($cfg, $srv, json_encode(msg('a quiet sauna please')), null, null, $http);
    $d2 = json_decode($raw2, true); same($d2['mode'], 'fallback'); same($d2['reason'], 'ai_unavailable'); same($d2['engine'], 'none');
    [, , $raw3] = EntryPoint::run($cfg, $srv, json_encode(msg('add the sauna to my plan', [], [], [])), null, null, $http);
    same(json_decode($raw3, true)['actions'][0]['type'], 'add_to_plan');                 // the planner flow works without any AI
    same(count($http->calls), 0, 'no guest text may leave the site in the safe configuration');
});

test('KB approval seal: an integrity-only seal serves guests without AI; only an approved seal lets a real provider see a message', function () {
    $x = copyKb(); sealKb($x);                                         // integrity seal: no approved flag
    $http = new FakeHttp([anthropicOk(goodReply())]); [, $b] = post(liveCfg([], ['kb_dir' => $x, 'kb_manifest_required' => true]), 'a quiet sauna please', $http);
    same($b['mode'], 'fallback'); same($b['reason'], 'ai_unavailable'); same(count($http->calls), 0, 'unapproved content set: nothing may reach a provider');
    $m = json_decode(file_get_contents($x . '/manifest.json'), true); $m['approved'] = false; file_put_contents($x . '/manifest.json', json_encode($m));
    $http = new FakeHttp([anthropicOk(goodReply())]); [, $b] = post(liveCfg([], ['kb_dir' => $x, 'kb_manifest_required' => true]), 'a quiet sauna please', $http); same(count($http->calls), 0);
    $m['approved'] = true; file_put_contents($x . '/manifest.json', json_encode($m));
    $http = new FakeHttp([anthropicOk(goodReply())]); [, $b] = post(liveCfg([], ['kb_dir' => $x, 'kb_manifest_required' => true]), 'a quiet sauna please', $http);
    same(count($http->calls), 1, 'approved seal: the provider is reached'); same($b['mode'], 'ai');
    $m['approved'] = 'yes'; file_put_contents($x . '/manifest.json', json_encode($m));            // only a literal true counts
    $http = new FakeHttp([anthropicOk(goodReply())]); post(liveCfg([], ['kb_dir' => $x, 'kb_manifest_required' => true]), 'a quiet sauna please', $http); same(count($http->calls), 0);
});
