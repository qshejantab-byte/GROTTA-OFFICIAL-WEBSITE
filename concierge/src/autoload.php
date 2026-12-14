<?php
declare(strict_types=1);

/* Tiny PSR-4 style autoloader. No Composer needed (Composer availability on the host is unconfirmed). */
spl_autoload_register(static function (string $class): void {
    $prefix = 'Grotta\\Concierge\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});
require_once __DIR__ . '/Exceptions.php';
