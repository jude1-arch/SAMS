<?php

namespace Core\Exceptions;

use Exception;

class DuplicateEntryException extends Exception
{
    public function __construct(string $message = "Duplicate entry", int $code = 409)
    {
        parent::__construct($message, $code);
    }
}
