<?php

namespace Core\Exceptions;

use Exception;

class UnableToProcessException extends Exception
{
    public function __construct(string $message = "Unable to process the request at the moment. Please try again later.", int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
