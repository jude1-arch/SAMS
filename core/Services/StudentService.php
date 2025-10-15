<?php

namespace Core\Services;

class StudentService
{
    private \Core\Repositories\StudentRepo $studentRepo;

    public function __construct()
    {
        $this->studentRepo = new \Core\Repositories\StudentRepo();
    }

    public function getStudents(array $request)
    {
        if (session('user,role') === 'campus_admin') {
            $campusId = session('user,campus_id');
            $request['campus_id'] = $campusId;
        }
        return $this->studentRepo->getAllServerSide($request);
    }
}
