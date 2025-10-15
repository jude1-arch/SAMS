<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;

class StudentController
{
    public function index()
    {
        (new AdminAuthGuard())->check();
        $data = [
            "title" => "Student User Management",
            'description' => 'Manage student accounts',
            "csrfToken" => (new CsrfController())->generateCsrfToken()['csrfToken'],
            "campuses" => [],
        ];
        Renderer::view('admin/user-management/students/index', $data, 'private-layout', ['admin/students/index']);
    }

    public function getStudents()
    {
        (new AdminAuthGuard())->check();
        echo json_encode((new \Core\Services\StudentService())->getStudents($_GET));
    }
}
