<?php

namespace Core\Middlewares;

use Core\Services\AuthService;
use Core\Repositories\StudentRepo;
use Core\Repositories\AdminProfileRepo;

class RememberMeMiddleware
{
    public function handle()
    {
        if (session('user,id')) {
            return;
        }

        $authService = new AuthService();
        $user = $authService->checkRememberToken();

        if (!$user) {
            return;
        }

        $userRole = $user->role;
        if ($userRole === 'student') {
            $studentRepo = new StudentRepo();
            $profile = $studentRepo->findOneById($user->student_id);
        } else {
            $adminProfileRepo = new AdminProfileRepo();
            $profile = $adminProfileRepo->findOneByUserId($user->id);
        }

        if ($profile) {
            $authService->generateSession(
                $user->username,
                $user->id,
                $profile->first_name,
                $profile->middle_name,
                $profile->last_name,
                $userRole,
                $user->campus_id ?? null,
                $user->campus ?? null,
                $profile->id_number ?? null,
                $profile->avatar ?? null
            );

            $authService->setRememberMeCookie($user->id, true);
        }
    }
}
