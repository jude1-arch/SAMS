<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;

class ArchiveController
{
    public function archivedApplicationsIndex()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $title = "Archived Applications";
        $description = "View archived applications.";

        Renderer::view("admin/archives/applications", [
            "title" => $title,
            "description" => $description,
        ], 'private-layout', ['admin/archives/applications/index-campus-admin']);
    }

    public function archivedBeneficiariesIndex()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $title = "Archived Beneficiaries";
        $description = "View or restore archived beneficiaries.";
        $jsFile = "admin/archives/beneficiaries/index-campus-admin";
        if (session('user,role') === 'super_admin' || session('user,role') === 'head_admin') {
            $jsFile = "admin/archives/beneficiaries/index";
        }
        Renderer::view("admin/archives/beneficiaries", [
            "title" => $title,
            "description" => $description,
        ], 'private-layout', [$jsFile]);
    }

    public function archivedStudentsIndex()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $title = "Archived Students";
        $description = "View archived students.";
        $jsFile = "admin/archives/students/index-campus-admin";
        if (session('user,role') === 'super_admin' || session('user,role') === 'head_admin') {
            $jsFile = "admin/archives/students/index";
        }
        Renderer::view("admin/archives/students", [
            "title" => $title,
            "description" => $description,
        ], 'private-layout', [$jsFile]);
    }

    public function getAllArchivedApplications()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $request = $_GET;
        $archivedRepo = new \Core\Repositories\ArchivedRepo();
        if (session('user,role') === 'campus_admin') {
            $campusId = session('user,campus_id');
            $request['campus_id'] = $campusId;
        }
        $data = $archivedRepo->getAllArchivedApplications($request);

        header('Content-Type: application/json');
        echo json_encode($data);
    }


    public function getAllArchivedBeneficiaries()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $request = $_GET;
        $archivedRepo = new \Core\Repositories\ArchivedRepo();
        if (session('user,role') === 'campus_admin') {
            $campusId = session('user,campus_id');
            $request['campus_id'] = $campusId;
        }
        $data = $archivedRepo->getAllArchivedBeneficiaries($request);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function restoreArchivedBeneficiary($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $archivedRepo = new \Core\Repositories\ArchivedRepo();
        $result = $archivedRepo->restoreArchivedBeneficiary($id);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('RESTORE_ARCHIVED_BENEFICIARY', 'Archive', null, 'Restored archived beneficiary with ID: ' . $id, null, session('user,id'));
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    public function getAllArchivedStudents()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $request = $_GET;
        $archivedRepo = new \Core\Repositories\ArchivedRepo();
        $data = $archivedRepo->getAllArchivedStudents($request);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function restoreArchivedStudent($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $archivedRepo = new \Core\Repositories\ArchivedRepo();
        $result = $archivedRepo->restoreArchivedStudent($id);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('RESTORE_ARCHIVED_STUDENT', 'Archive', null, 'Restored archived student with ID: ' . $id, null, session('user,id'));
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
