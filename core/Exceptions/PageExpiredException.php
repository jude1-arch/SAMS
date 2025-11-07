<?php

namespace Core\Exceptions;

use Exception;

class PageExpiredException extends Exception
{
    public function __construct(string $message = "Page expired. Please refresh the page and try again.", int $code = 419)
    {
        parent::__construct($message, $code);
    }
}
