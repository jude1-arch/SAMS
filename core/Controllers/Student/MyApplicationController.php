<?php

namespace Core\Controllers\Student;

use Core\Middlewares\StudentAuthGuard;
use Core\Renderer;
use Core\Repositories\ApplicationRepo;
use Core\Repositories\InAppNotificationRepo;
use Core\Repositories\SemesterRepo;

class MyApplicationController
{
    private $userRole = null;
    private $campusId = 0;
    private $studentIdNo = 0;
    public function __construct()
    {
        $this->userRole = session('user,role');
        $this->campusId = session('user,campus_id');
        $this->studentIdNo = session('user,studentIdNo');
    }

    public function index()
    {
        $authGuard = new StudentAuthGuard();
        if (!$authGuard->hasAccess()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }

        $applicationRepo = new ApplicationRepo();
        $applications = $applicationRepo->studentVFindAllByStudentIdNo($this->studentIdNo);

        $title = "Scholarships";
        Renderer::view("my-applications/index", [
            "title" => $title,
            "myApplications" => $applications
        ], 'student-layout', ['student/my-applications', 'scroll']);
    }


    public function details($id)
    {
        $authGuard = new StudentAuthGuard();
        if (!$authGuard->hasAccess()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $applicationRepo = new ApplicationRepo();
        $applicationDetail = $applicationRepo->studentVFindOneById($id);
        if (!$applicationDetail) {
            errorPage(404);
        }
        $title = $applicationDetail->name;
        if (!empty($_GET['notif'])) {
            $notifId = $_GET['notif'];
            $inAppNotifRepo = new InAppNotificationRepo();
            $inAppNotifRepo->updateToRead($notifId);
            header('Location: ' . BASE_URL . '/my-applications/' . $id);
        }
        $semesterRepo = new SemesterRepo();
        $activeAYSem = $semesterRepo->getActive();
        $previousApplications = $applicationRepo->findAllPreviousApplicationByApplicationId($id);
        Renderer::view("my-applications/details", [
            "title" => $title,
            "applicationDetail" => $applicationDetail,
            'activeAYSem' => $activeAYSem,
            'previousApplications' => $previousApplications
        ], 'student-layout', ['scroll']);
    }
}
