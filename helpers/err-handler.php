<?php

/**
 * Set ng taga-handle ng mga errors, warnings, and notices at ilagay sa logs
 */
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $level = match ($errno) {
        E_ERROR, E_USER_ERROR => "ERROR",
        E_WARNING, E_USER_WARNING => "WARNING",
        E_NOTICE, E_USER_NOTICE => "NOTICE",
        default => "INFO"
    };
    $referenceCode = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);
    $message = "[$level] $errstr in $errfile on line $errline [Reference Code: $referenceCode]\n";
    error_log($message, 3, BASE_PATH . "/logs/error.log");
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Sorry, something went wrong on our server. Please try again later. $referenceCode"
    ]);
    exit;
    return true;
});
