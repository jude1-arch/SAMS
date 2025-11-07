<?php

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\TooManyFailedLoginsException;
use Core\Exceptions\InvalidCredentialsException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\PageExpiredException;
use Core\Exceptions\RestrictedScholarshipApplicationException;
use Core\Exceptions\TooManyRequestsException;
use Core\Exceptions\UnableToProcessException;

define('ERROR_PAGE', getenv("BASE_PATH") . '/error-pages/500.php');
define('ERROR_LOG_FILE', getenv("BASE_PATH") . '/logs/error.log');
require_once getenv("BASE_PATH") . '/helpers/ref-code.php';
/**
 * Log ng error details as error.log na file under ng logs directory
 */
function logError($message)
{
    $date = date("Y-m-d H:i:s");
    error_log("[$date] $message\n", 3, ERROR_LOG_FILE);
}

/**
 * Handler at Logger ng runtime errors, warnings, notices at deprecation na mga messages
 * then display ng 500 na error page or ibabato ang message sa header if ever na ang trigger ay mula sa `fetch` api ng JS
 */
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $refCode = generateRefCode();
    logError("PHP Error [$errno]: $errstr in $errfile on line $errline RefCode: $refCode");
    header("x-msg: An internal server error has occured. Please try again later. Ref: $refCode");
    include ERROR_PAGE;
    exit;
});

/**
 * Handler ng mga Exception errors
 */
set_exception_handler(function (Throwable $e) {
    if ($e instanceof TooManyFailedLoginsException || $e instanceof TooManyRequestsException || $e instanceof DuplicateEntryException  || $e instanceof NotFoundException  || $e instanceof UnableToProcessException  || $e instanceof RestrictedScholarshipApplicationException) {
        http_response_code($e->getCode());
        echo json_encode(['error' => $e->getMessage()]);
    } elseif ($e instanceof InvalidCredentialsException) {
        http_response_code(401);
        echo json_encode(['error' => $e->getMessage()]);
    } elseif ($e instanceof PageExpiredException) {
        header("HTTP/1.1 419 Page Expired");
        echo json_encode(['error' => $e->getMessage()]);
    } else {
        $refCode = generateRefCode();
        logError("PHP Error [{$e->getCode()}]: {$e->getMessage()} in {$e->getFile()} on line {$e->getLine()} RefCode: $refCode");
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "error" => "An internal server error has occured. Please try again later. Ref: $refCode"
        ]);
    }
    exit;
});
/**
 * Handler at Logger naman ng mga fatal errors na hindi kayang saluhin ng set_error_handler
 */
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        $refCode = generateRefCode();
        logError("Fatal Error: {$error['message']}  in  {$error['file']}  on  line {$error['line']} RefCode: $refCode");
        http_response_code(500);
        if (!headers_sent()) {
            header("x-msg: An internal server error has occured. Please try again later. Ref: $refCode");
            include ERROR_PAGE;
        }
        exit;
    }
});
