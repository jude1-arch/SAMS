<?php

namespace Core\Exceptions;

use Exception;

class RestrictedScholarshipApplicationException extends Exception
{
    public function __construct(string $message = "Pending application", int $code = 409)
    {
        parent::__construct($message, $code);
    }
}
