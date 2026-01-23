<?php

namespace Core\Controllers;

require_once BASE_PATH . '/vendor/autoload.php';
use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use PhpOffice\PhpSpreadsheet\IOFactory;

class StudentController
{
    public function index()
    {
        $campuses = (new \Core\Services\CampusService())->getAllCampuses();
        (new AdminAuthGuard())->check();

        if (session('user,role') == 'head_admin' || session('user,role') == 'superadmin') {
            $departments = (new \Core\Repositories\DepartmentRepo)->selectAll();
        } else {
            $departments = (new \Core\Repositories\DepartmentRepo)->selectAllByCampusId(session('user,campus_id'));
            $campuses = array_map(function ($campus) {
                if (session('user,role') == 'campus_admin' && $campus->id == session('user,campus_id')) {
                    return $campus;
                }
            }, $campuses);
            $campuses = array_values(array_filter($campuses));
        }
        $data = [
            "title" => "Student User Management",
            'description' => 'Manage student accounts',
            "csrfToken" => (new CsrfController())->generateCsrfToken()['csrfToken'],
            "campuses" => $campuses,
            'departments' => $departments
        ];
        $jsFile = 'admin/students/index';
        if (session('user,role') == 'head_admin') {
            $jsFile = 'admin/students/index-head-admin';
        }
        Renderer::view('admin/user-management/students/index', $data, 'private-layout', [$jsFile]);
    }

    public function getStudents()
    {
        (new AdminAuthGuard())->check();
        echo json_encode((new \Core\Services\StudentService())->getStudents($_GET));
    }

    public function getStudentById($id)
    {
        (new AdminAuthGuard())->check();
        echo json_encode([
            'data' => (new \Core\Services\StudentService())->getStudentById($id),
            'success' => true
        ]);
    }

    public function createStudent()
    {
        (new AdminAuthGuard())->check();
        $idNumber = trim($_POST['id-number'] ?? '');
        $firstName = trim($_POST['first-name'] ?? '');
        $middleName = trim($_POST['middle-name'] ?? '');
        $lastName = trim($_POST['last-name'] ?? '');
        $yearLevel = trim($_POST['year-level'] ?? '');
        $campusId = trim($_POST['campus'] ?? '');
        $departmentId = trim($_POST['department'] ?? '');
        $programId = trim($_POST['program'] ?? '');

        $fieldErrors = [];

        if ($idNumber == '') {
            $fieldErrors['id-number-err'] = 'ID Number is required.';
        }
        if ($firstName == '') {
            $fieldErrors['first-name-err'] = 'First Name is required.';
        }
        if ($lastName == '') {
            $fieldErrors['last-name-err'] = 'Last Name is required.';
        }
        if ($yearLevel == '') {
            $fieldErrors['year-level-err'] = 'Year Level is required.';
        }
        if ($campusId == '') {
            $fieldErrors['campus-err'] = 'Campus is required.';
        }
        if ($departmentId == '') {
            $fieldErrors['department-err'] = 'Department is required.';
        }
        if ($programId == '') {
            $fieldErrors['program-err'] = 'Program is required.';
        }
        if (!empty($fieldErrors)) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }
        $result = (new \Core\Services\StudentService())->createStudent($_POST);
        if ($result['success']) {
            echo json_encode(["success" => true, "message" => "Student created successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => $result['message']]);
        }
    }

    public function updateStudent($id)
    {
        (new AdminAuthGuard())->check();
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => "Invalid request",
            ]);
            exit;
        }
        $firstName = trim($data['e-first-name'] ?? '');
        $middleName = trim($data['e-middle-name'] ?? '');
        $lastName = trim($data['e-last-name'] ?? '');
        $yearLevel = trim($data['e-year-level'] ?? '');
        $campusId = trim($data['e-campus'] ?? '');
        $departmentId = trim($data['e-department'] ?? '');
        $programId = trim($data['e-program'] ?? '');

        $fieldErrors = [];
        if (preg_match('/\d/', $firstName)) {
        $fieldErrors['e-first-name-err'] = 'First Name cannot contain numbers.';
    }
    if (preg_match('/\d/', $middleName)) {
        $fieldErrors['e-middle-name-err'] = 'Middle Name cannot contain numbers.';
    }
    if (preg_match('/\d/', $lastName)) {
        $fieldErrors['e-last-name-err'] = 'Last Name cannot contain numbers.';
    }

        if ($firstName == '') {
            $fieldErrors['e-first-name-err'] = 'First Name is required.';
        }
        if ($lastName == '') {
            $fieldErrors['e-last-name-err'] = 'Last Name is required.';
        }
        if ($yearLevel == '') {
            $fieldErrors['e-year-level-err'] = 'Year Level is required.';
        }
        if ($campusId == '') {
            $fieldErrors['e-campus-err'] = 'Campus is required.';
        }
        if ($departmentId == '') {
            $fieldErrors['e-department-err'] = 'Department is required.';
        }
        if ($programId == '') {
            $fieldErrors['e-program-err'] = 'Program is required.';
        }
        if (!empty($fieldErrors)) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }
        $result = (new \Core\Services\StudentService())->updateStudent($id, $data);
        if ($result['success']) {
            echo json_encode(["success" => true, "message" => "Student updated successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => $result['error']]);
        }
    }

    public function toggleStudentStatus($id)
    {
        (new AdminAuthGuard())->check();
        $result = (new \Core\Services\StudentService())->toggleStudentStatus($id);
        if ($result['success']) {
            echo json_encode(["success" => true, "message" => "Student status updated successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => $result['error']]);
        }
    }

    public function deleteStudent($id)
    {
        (new AdminAuthGuard())->check();
        $result = (new \Core\Services\StudentService())->deleteStudent($id);
        if ($result['success']) {
            echo json_encode(["success" => true, "message" => "Student deleted successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => $result['error']]);
        }
    }

    public function resetStudentPassword($id)
    {
        (new AdminAuthGuard())->check();
        $result = (new \Core\Services\StudentService())->resetStudentPassword($id);
        if ($result['success']) {
            echo json_encode(["success" => true, "message" => "Student password reset successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => $result['error']]);
        }
    }

    public function downloadStudentTemplate()
    {
        (new AdminAuthGuard())->check();
        $filePath = (new \Core\Services\StudentService())->downloadStudentTemplate();

        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        readfile($filePath);
        exit;
    }

    public function downloadReferenceTables()
    {
        (new AdminAuthGuard())->check();
        $filePath = (new \Core\Services\StudentService())->downloadReferenceTables();
        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        readfile($filePath);
        exit;
    }

    public function bulkImportStudents()
    {
        (new AdminAuthGuard())->check();
        $studentsData = [];
        if (isset($_FILES['student_file'])) {
            $file = $_FILES['student_file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $filePath = $file['tmp_name'];
                $spreadsheet = IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
                $header = array_shift($rows);
                foreach ($rows as $row) {
                    $studentsData[] = array_combine($header, $row);
                }
            }
        }
        if (empty($studentsData)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => "No student data found in the uploaded file.",
            ]);
            exit;
        }
        (new \Core\Services\StudentService())->bulkImportStudents($studentsData);
    }

    public function getImportProgress()
    {
        (new AdminAuthGuard())->check();
        header('Content-Type: application/json');
        $progressData = $_SESSION['insert_progress'] ?? [
            'progress' => 0,
            'imported_count' => 0,
            'failed_count' => 0,
            'total_count' => 0,
        ];
        echo json_encode($progressData);
    }
}
