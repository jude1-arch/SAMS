<?php

namespace Core\Controllers;

use Core\Exceptions\PageExpiredException;

class CsrfController
{
    public function generateCsrfToken()
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return [
            "csrfToken" => $token,
        ];
    }

    public function removeCsrfToken()
    {
        unset($_SESSION['csrf_token']);
    }

    public function validateCsrfToken(string|null $csrfToken)
    {
        $isValidCsrfToken = false;
        if ($csrfToken !== null) {
            $isValidCsrfToken = isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $csrfToken);
        }
        if (!$isValidCsrfToken) {
            throw new PageExpiredException();
        }
    }
}
