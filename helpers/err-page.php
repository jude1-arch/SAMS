<?php

/**
 * Handler ng custom error page sa error-pages using http response code na
 * @var 404 para sa Page not found
 * @var 403 para sa Access forbidden
 * @var 500 para sa Internal server error
 */
function errorPage(int $code)
{
    http_response_code($code);
    $file = BASE_PATH . "/error-pages/{$code}.php";
    if (file_exists($file)) {
        exit(require $file);
    }
    exit("<h1>Error {$code}</h1>");
}
