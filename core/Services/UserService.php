<?php

namespace Core\Services;

use Core\Repositories\UserRepo;

class UserService
{
    protected UserRepo $userRepo;
    public function __construct()
    {
        $this->userRepo = new UserRepo();
    }

    public function findOneByUsername(string $username)
    {
        return $this->userRepo->findOneByUsername($username);
    }
}
