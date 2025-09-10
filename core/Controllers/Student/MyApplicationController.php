<?php

namespace Core\Controllers\Student;

use Core\Middlewares\StudentAuthGuard;
use Core\Renderer;
use Core\Repositories\ScholarshipRepo;

class MyApplicationController
{
    private $userRole = null;
    private $campusId = 0;
    public function __construct()
    {
        $this->userRole = session('user,role');
        $this->campusId = session('user,campus_id');
    }

    public function index()
    {
        $authGuard = new StudentAuthGuard();
        if (!$authGuard->hasAccess()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }

        $title = "Scholarships";
        Renderer::view("my-applications/index", [
            "title" => $title,
            "myApplications" => []
        ], 'student-layout', ['scroll']);
    }


    public function details($id)
    {
        $authGuard = new StudentAuthGuard();
        if (!$authGuard->hasAccess()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $scholarshipRepo = new ScholarshipRepo();
        $scholarshipDetail = $scholarshipRepo->studentVFindOneById($id);
        if (!$scholarshipDetail) {
            errorPage(404);
        }
        $title = $scholarshipDetail->name;
        Renderer::view("my-applications", [
            "title" => $title,
            "scholarshipDetail" => $scholarshipDetail
        ], 'student-layout', ['scroll']);
    }
}
