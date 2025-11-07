<?php

namespace Core\Exceptions;

use Exception;

class InvalidCredentialsException extends Exception
{
    public function __construct(string $message = "Username or password is incorrect", int $code = 401)
    {
        parent::__construct($message, $code);
    }
}
