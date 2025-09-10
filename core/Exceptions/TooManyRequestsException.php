<?php

namespace Core\Exceptions;

use Exception;

class TooManyRequestsException extends Exception
{
    public function __construct(string $message = "Too many frequent requests. Please try again later.", int $code = 429)
    {
        parent::__construct($message, $code);
    }
}
