<?php
declare(strict_types=1);

/*
 * Public entry point (NOT deployed in Task 42). On the host it would be public_html/api/concierge.php, while src/,
 * kb/ and the real config file sit in a private folder ABOVE public_html (see docs/experiences-phase5-task42-architecture.md).
 *
 * PRIVATE_BASE is the folder that holds src/, kb/ and config/. Locally that is the concierge/ folder itself.
 * The config path may be overridden with the GROTTA_CONCIERGE_CONFIG environment variable (tests and local runs).
 */
$privateBase = getenv('GROTTA_CONCIERGE_BASE') ?: dirname(__DIR__);
require $privateBase . '/src/autoload.php';

use Grotta\Concierge\Config;
use Grotta\Concierge\EntryPoint;

$configPath = getenv('GROTTA_CONCIERGE_CONFIG') ?: $privateBase . '/config/config.php';
$cfg = Config::load($configPath);

$body = file_get_contents('php://input', false, null, 0, $cfg->int('max_body_bytes') + 1);   // never read more than the limit
[$status, $headers, $json] = EntryPoint::run($cfg, $_SERVER, $body === false ? '' : $body);

http_response_code($status);
foreach ($headers as $k => $v) {
    header($k . ': ' . $v);
}
echo $json;
