<?php
require_once getenv("BASE_PATH") . '/helpers/err-handler.php';
require_once getenv("BASE_PATH") . '/helpers/config.php';
require_once getenv("BASE_PATH") . '/helpers/helper.php';

helper("err-page");
config("constants");
if (getenv("APP_MAINTENANCE") === 'true') {
    errorPage(503);
}

helper("partial");
helper("repository");
helper("flash-message");
helper("ip-address");
helper("ref-code");
helper("path");
helper("session");
helper("timezone");
helper("semester");

if (getenv('APP_DEBUG') === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Core\Middlewares\RememberMeMiddleware;

spl_autoload_register(function ($class) {
    $prefix = 'Core\\';
    $baseDir = __DIR__ . '/core/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$rememberMeMiddleware = new RememberMeMiddleware();
$rememberMeMiddleware->handle();
