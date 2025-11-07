<?php

namespace Core\Middlewares;

class GuestAuthGuard
{
    public function check(): bool
    {
        $userRole = session('user,role');
        if ($userRole !== null) {
            return false;
        }
        return true;
    }
}
