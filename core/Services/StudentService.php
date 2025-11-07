<?php

namespace Core\Services;

require_once BASE_PATH . '/vendor/autoload.php';

use Core\Exceptions\DuplicateEntryException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    public function getStudentById($id)
    {
        $student = $this->studentRepo->findOneById($id);
        if (!$student) {
            return [
                'error' => 'Student not found',
            ];
        }
        return [
            'idNo' => $student->id_number,
            'firstName' => $student->first_name,
            'middleName' => $student->middle_name,
            'lastName' => $student->last_name,
            'yearLevel' => $student->year_level,
            'campus' => $student->campus_id,
            'department' => $student->department_id,
            'program' => $student->program_id,
        ];
    }

    public function createStudent(array $data)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $existingIdNumber = $studentRepo->existByIdNumber($data['id-number']);
        if ($existingIdNumber) {
            throw new DuplicateEntryException('ID Number already exists.');
        }
        $existingStudent = $studentRepo->existsByUniqueFields($data['id-number'], $data['first-name'], $data['last-name']);
        if ($existingStudent) {
            return [
                'success' => false,
                'message' => 'Student with the same ID number and name already exists.'
            ];
        }
        $studentId = $studentRepo->createStudent($data);
        if (!$studentId) {
            return [
                'success' => false,
                'message' => 'Failed to create student.'
            ];
        }
        $activityLogService = new ActivityLogService();
        $activityLogService->log('CREATE', 'Student', (int)$studentId, 'Created new student profile', $data, session('user,id'));
        return [
            'success' => true,
        ];
    }

    public function updateStudent($id, array $data)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $idNumber = $studentRepo->findIdNumberById($id);
        $existingStudent = $studentRepo->existsByUniqueFieldsExcludingId($id, $idNumber, $data['e-first-name'], $data['e-last-name']);
        if ($existingStudent) {
            return [
                'success' => false,
                'message' => 'Another student with the same ID number and name already exists.'
            ];
        }
        $updated = $studentRepo->updateStudent($id, $data);
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Failed to update student.'
            ];
        }
        $activityLogService = new ActivityLogService();
        $activityLogService->log('UPDATE', 'Student', (int)$id, 'Updated student profile', $data, session('user,id'));
        return [
            'success' => true,
        ];
    }

    public function deleteStudent($id)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $deleted = $studentRepo->deleteStudent($id);
        if (!$deleted) {
            return [
                'success' => false,
                'message' => 'Failed to delete student.'
            ];
        }
        $activityLogService = new ActivityLogService();
        $activityLogService->log('DELETE', 'Student', (int)$id, 'Deleted student profile', null, session('user,id'));
        return [
            'success' => true,
        ];
    }

    public function toggleStudentStatus($id)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $currentStatus = $studentRepo->getStudentStatus($id);
        $newStatus = !$currentStatus;
        $toggled = $studentRepo->toggleActiveStatus($id, $newStatus);
        if (!$toggled) {
            return [
                'success' => false,
                'message' => 'Failed to update student status.'
            ];
        }
        $activityLogService = new ActivityLogService();
        $action = $newStatus ? 'Activated' : 'Deactivated';
        $activityLogService->log('STATUS_TOGGLE', 'Student', (int)$id, "{$action} student profile", ['new_status' => $newStatus], session('user,id'));
        return [
            'success' => true,
        ];
    }

    public function resetStudentPassword($id)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $defaultPassword = 'student123';
        $hashedPassword = password_hash($defaultPassword, PASSWORD_BCRYPT);
        $reset = $studentRepo->resetPassword($id, $hashedPassword);
        if (!$reset) {
            return [
                'success' => false,
                'message' => 'Failed to reset student password.'
            ];
        }
        $activityLogService = new ActivityLogService();
        $activityLogService->log('PASSWORD_RESET', 'Student', (int)$id, 'Reset student password to ' . $defaultPassword, null, session('user,id'));
        return [
            'success' => true,
        ];
    }

    public function bulkImportStudents(array|null $studentsData)
    {
        $studentRepo = new \Core\Repositories\StudentRepo();
        $importedCount = 0;
        $failedData = [];
        $expectedHeaders = [
            'ID Number',
            'First Name',
            'Middle Name',
            'Last Name',
            'Suffix',
            'Sex (Male/Female)',
            'Date of Birth (YYYY-MM-DD)',
            'Age',
            'Year Level (1st/2nd/3rd/4th/Graduate)',
            'Email',
            'Contact Number',
            'Citizenship (Filipino/Dual Citizenship/Foreigner)',
            'Address',
            'Is Active (1 for Active, 0 for Inactive)',
            'Civil Status ID',
            'Campus ID',
            'Department ID',
            'Program ID',
            'Sibling Order ID',
            'Indigenous Affiliation ID',
            'Parents Monthly Income ID',
            'Religion ID',
        ];

        $actualHeaders = array_keys($studentsData[0]);
        if ($actualHeaders !== $expectedHeaders) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid file format.',
                'imported_count' => 0,
                'failed_data' => $failedData,
                'total_count' => 0,
            ]);
        }

        if (count($studentsData) === 1 && empty(array_filter($studentsData[0]))) {
            echo json_encode([
                'success' => false,
                'message' => 'No student data to import.',
                'imported_count' => 0,
                'failed_data' => $failedData,
                'total_count' => 0,
            ]);
        }

        $totalCount = count($studentsData);
        foreach ($studentsData as $data) {
            $refCode = generateRefCode();
            try {
                $existingIdNumber = $studentRepo->existByIdNumber($data['ID Number']);
                $existingStudent = $studentRepo->existsByUniqueFields($data['ID Number'], $data['First Name'], $data['Last Name']);
                if ($existingIdNumber || $existingStudent) {
                    $studentRepo->updateStudentProfile($data, $data['ID Number']);
                }
                $studentId = $studentRepo->createStudentProfile($data);
                if ($studentId) {
                    $importedCount++;
                } else {
                    $failedData[] = array_merge($data, ['error' => 'Failed to create student.']);
                }

                usleep(100000);
            } catch (DuplicateEntryException $e) {
                $failedData[] = array_merge($data, ['error' => $e->getMessage()]);
            } catch (\Exception $e) {
                logError($e->getMessage() . ' | RefCode: ' . $refCode);
                $failedData[] = array_merge($data, ['error' => 'An unexpected error occurred.' . ' RefCode: ' . $refCode]);
            }
        }
        $activityLogService = new ActivityLogService();
        $activityLogService->log('BULK_IMPORT', 'Student', null, 'Bulk imported students', [
            'imported_count' => $importedCount,
            'failed_count' => count($failedData),
            'total_count' => $totalCount,
            'failed_data' => $failedData,
        ], session('user,id'));
        echo json_encode([
            'success' => true,
            'progress' => 100,
            'imported_count' => $importedCount,
            'failed_data' => $failedData,
            'total_count' => $totalCount,
        ]);
    }

    public function downloadStudentTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headers = [
            'ID Number',
            'First Name',
            'Middle Name',
            'Last Name',
            'Suffix',
            'Sex (Male/Female)',
            'Date of Birth (YYYY-MM-DD)',
            'Age',
            'Year Level (1st/2nd/3rd/4th/Graduate)',
            'Email',
            'Contact Number',
            'Citizenship (Filipino/Dual Citizenship/Foreigner)',
            'Address',
            'Is Active (1 for Active, 0 for Inactive)',
            'Civil Status ID',
            'Campus ID',
            'Department ID',
            'Program ID',
            'Sibling Order ID',
            'Indigenous Affiliation ID',
            'Parents Monthly Income ID',
            'Religion ID',
        ];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:Z1')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            ]
        ]);
        foreach (range('A', 'Z') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filePath = sys_get_temp_dir() . '/student_import_template.xlsx';
        $writer->save($filePath);
        $activityLogService = new ActivityLogService();
        $activityLogService->log('DOWNLOAD_TEMPLATE', 'Student', null, 'Downloaded student import template', null, session('user,id'));
        return $filePath;
    }

    public function downloadReferenceTables()
    {
        $civilStatusRepo = new \Core\Repositories\CivilStatusRepo();
        $campusRepo = new \Core\Repositories\CampusRepo();
        $departmentRepo = new \Core\Repositories\DepartmentRepo();
        $programRepo = new \Core\Repositories\ProgramRepo();
        $siblingOrderRepo = new \Core\Repositories\SiblingOrderRepo();
        $indigenousAffiliationRepo = new \Core\Repositories\IndigenousAffiliationRepo();
        $parentsMonthlyIncomeRepo = new \Core\Repositories\ParentMonthlyIncomeRepo();
        $religionRepo = new \Core\Repositories\ReligionRepo();

        $civilStatuses = $civilStatusRepo->selectAll();
        $campuses = $campusRepo->selectAll();
        $departments = $departmentRepo->selectAll();
        $programs = $programRepo->selectAll();
        $siblingOrders = $siblingOrderRepo->selectAll();
        $indigenousAffiliations = $indigenousAffiliationRepo->selectAll();
        $parentsMonthlyIncomes = $parentsMonthlyIncomeRepo->selectAll();
        $religions = $religionRepo->selectAll();

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);
        $sheetsData = [
            'Civil Statuses' => $civilStatuses,
            'Campuses' => $campuses,
            'Departments' => $departments,
            'Programs' => $programs,
            'Sibling Orders' => $siblingOrders,
            'Indigenous Affiliations' => $indigenousAffiliations,
            'Parents Monthly Incomes' => $parentsMonthlyIncomes,
            'Religions' => $religions,
        ];
        foreach ($sheetsData as $sheetName => $data) {
            $sheet = new Worksheet($spreadsheet, $sheetName);
            $spreadsheet->addSheet($sheet);
            $sheet->fromArray(array_keys((array)$data[0]), null, 'A1');
            $sheet->getStyle('A1:Z1')->applyFromArray([
                'font' => [
                    'bold' => true
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                ]
            ]);
            $sheet->fromArray(array_map(function ($item) {
                return (array)$item;
            }, $data), null, 'A2');
            foreach (range('A', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
        }

        $writer = new Xlsx($spreadsheet);
        $filePath = sys_get_temp_dir() . '/student_reference_tables.xlsx';
        $writer->save($filePath);
        $activityLogService = new ActivityLogService();
        $activityLogService->log('DOWNLOAD_REFERENCE_TABLES', 'Student', null, 'Downloaded student reference tables', null, session('user,id'));
        return $filePath;
    }
}
