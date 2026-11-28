<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__, 2));
date_default_timezone_set('Asia/Ho_Chi_Minh');
spl_autoload_register(function ($class) {
    if (str_starts_with($class, 'App\\')) {
        $f = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($f)) {
            require $f;
        }
    }
});
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

require_once BASE_PATH . '/app/Support/helpers.php';
require_once BASE_PATH . '/app/Support/icons.php';
