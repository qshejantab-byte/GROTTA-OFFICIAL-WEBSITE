<?php
declare(strict_types=1);

/*
 * AOS / cPanel host check for the Grotta concierge. COMMAND LINE ONLY.
 *
 * How to run (cPanel > Terminal, or SSH):
 *     php /home/ACCOUNT/grotta-private/concierge/tools/aos-hostcheck.php /home/ACCOUNT/grotta-private/concierge
 *     (delete the file afterwards; it must never sit under public_html)
 *
 * What it does: reports PHP facts and makes two harmless outbound HTTPS requests (no key, no guest data) to prove
 * the host can reach the provider APIs and verify their certificates. It writes and removes one small temporary
 * file in the folder you give it, to prove the private folder is writable and to show the resulting permissions.
 *
 * IMPORTANT LIMIT: the command line can use a different php.ini and PHP version from the website. Also confirm the
 * WEB handler version in cPanel > MultiPHP Manager and the web limits in MultiPHP INI Editor. Paste the output back;
 * it contains no secrets.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$dir = $argv[1] ?? '';
$rows = []; $fail = 0;
function row(string $name, string $value, string $verdict): void { global $rows, $fail; $rows[] = [$name, $value, $verdict]; if ($verdict === 'FAIL') { $fail++; } }
function ini_bytes(string $v): int { $v = trim($v); if ($v === '-1') { return PHP_INT_MAX; } $n = (int)$v; return match (strtolower(substr($v, -1))) { 'g' => $n << 30, 'm' => $n << 20, 'k' => $n << 10, default => $n }; }

row('PHP version (CLI)', PHP_VERSION, version_compare(PHP_VERSION, '8.1.0', '>=') ? 'PASS' : 'FAIL');
row('PHP SAPI', PHP_SAPI . ' (web handler: check MultiPHP Manager)', 'INFO');
foreach (['curl', 'openssl', 'json', 'mbstring', 'ctype', 'pcre', 'hash'] as $ext) { row('extension ' . $ext, extension_loaded($ext) ? 'loaded' : 'missing', extension_loaded($ext) ? 'PASS' : 'FAIL'); }
if (extension_loaded('curl')) { $v = curl_version(); row('cURL / TLS library', ($v['version'] ?? '?') . ' / ' . ($v['ssl_version'] ?? '?'), !empty($v['features']) && ($v['features'] & CURL_VERSION_SSL) ? 'PASS' : 'FAIL'); }
$mem = ini_bytes((string)ini_get('memory_limit')); row('memory_limit', (string)ini_get('memory_limit'), $mem >= (64 << 20) ? 'PASS' : 'FAIL');
row('max_execution_time (CLI is usually 0; check the web value in MultiPHP INI Editor, need >= 30)', (string)ini_get('max_execution_time'), 'INFO');
row('post_max_size (need >= 64K)', (string)ini_get('post_max_size'), ini_bytes((string)ini_get('post_max_size')) >= 65536 ? 'PASS' : 'FAIL');
row('display_errors (gateway forces off; host should be off too)', (string)ini_get('display_errors') === '' ? '(off)' : (string)ini_get('display_errors'), 'INFO');
row('error_log', (string)(ini_get('error_log') ?: '(not set: see cPanel > Errors)'), 'INFO');
row('open_basedir', (string)(ini_get('open_basedir') ?: '(none)'), 'INFO');
row('disable_functions', (string)(ini_get('disable_functions') ?: '(none)'), preg_match('/curl_exec|curl_init|file_get_contents|flock|random_bytes/', (string)ini_get('disable_functions')) ? 'FAIL' : 'PASS');
row('server clock (UTC)', gmdate('Y-m-d H:i:s'), 'INFO');

foreach (['https://api.anthropic.com/' => 'Anthropic API host', 'https://api.openai.com/' => 'OpenAI API host'] as $url => $label) {
    if (!extension_loaded('curl')) { row('outbound HTTPS ' . $label, 'curl missing', 'FAIL'); continue; }
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_NOBODY => false, CURLOPT_TIMEOUT => 12, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_FOLLOWLOCATION => false, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_USERAGENT => 'grotta-host-check']);
    $t = microtime(true); $out = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_errno($ch) ? curl_error($ch) : ''; $ms = (int)round((microtime(true) - $t) * 1000); curl_close($ch);
    // Any HTTP status (even 401/403/404) proves DNS, firewall and certificate verification work. 0 means it did not.
    row('outbound HTTPS ' . $label, $code > 0 ? "HTTP $code in {$ms} ms (TLS verified)" : 'no response: ' . $err, $code > 0 ? 'PASS' : 'FAIL');
}

if ($dir !== '' && is_dir($dir)) {
    $f = rtrim($dir, '/') . '/.hostcheck-' . bin2hex(random_bytes(4));
    $ok = @file_put_contents($f, 'x') === 1 && @chmod($f, 0600);
    clearstatcache(); $perm = $ok ? substr(sprintf('%o', fileperms($f)), -4) : 'n/a';
    $fp = @fopen($f, 'c'); $lock = $fp && flock($fp, LOCK_EX); if ($fp) { fclose($fp); }
    @unlink($f);
    row('private folder writable, chmod 0600, flock', $ok ? "yes (mode $perm, lock " . ($lock ? 'ok' : 'FAILED') . ')' : 'cannot write ' . $dir, $ok && $lock ? 'PASS' : 'FAIL');
    row('private folder inside a web root?', (stripos($dir, 'public_html') !== false || stripos($dir, '/www') !== false) ? 'LOOKS PUBLIC: move it' : 'no (path has no public_html)', (stripos($dir, 'public_html') !== false) ? 'FAIL' : 'PASS');
    row('folder mode', substr(sprintf('%o', fileperms($dir)), -4) . ' (want 0700, or 0750 if the handler needs it)', 'INFO');
} else {
    row('private folder', 'pass the folder path as the first argument', 'INFO');
}

$w = max(array_map(fn($r) => strlen($r[0]), $rows));
foreach ($rows as [$n, $v, $verdict]) { printf("%-5s %-{$w}s  %s\n", $verdict, $n, $v); }
echo "\n" . ($fail === 0 ? 'RESULT: no failures. Also confirm HTTPS redirect, web PHP handler/limits and backups (see the launch report).' : "RESULT: $fail FAILURE(S). Do not enable live AI.") . "\n";
exit($fail === 0 ? 0 : 1);
