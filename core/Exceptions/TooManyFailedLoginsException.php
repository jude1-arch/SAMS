<?php

namespace Core\Exceptions;

use Exception;

class TooManyFailedLoginsException extends Exception
{
    public function __construct(string $message = "Too many failed login attempts", int $code = 429)
    {
        parent::__construct($message, $code);
    }
}
