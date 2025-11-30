<?php

use Core\Controllers\ApplicationController;
use Core\Controllers\AuthController;
use Core\Controllers\BeneficiaryController;
use Core\Controllers\CampusAdminController;
use Core\Controllers\CampusController;
use Core\Controllers\CsrfController;
use Core\Controllers\DashboardController;
use Core\Controllers\DepartmentController;
use Core\Controllers\HomeController;
use Core\Controllers\ListOfScholarsController;
use Core\Controllers\ProgramController;
use Core\Controllers\RejectedController;
use Core\Controllers\ScholarshipController;
use Core\Controllers\Student\ScholarshipController as StudentScholarshipController;
use Core\Controllers\SemesterController;
use Core\Controllers\Student\MyApplicationController;
use Core\Controllers\Student\MyProfileController;
use Core\Controllers\StudentController;
use Core\Controllers\SummaryReportController;
use Core\Router;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router = new Router(PROJECT_ROOT);

// Student Routes
$router->get('/', [HomeController::class, 'home']);

// Authentication Routes
// Login
$router->get("/auth/login", [AuthController::class, 'login']);
$router->post("/auth/login", [AuthController::class, 'submitLogin']);
// Activate
$router->get("/auth/activate-account", [AuthController::class, 'activate']);
$router->post("/auth/activate-account", [AuthController::class, 'submitActivation']);
// Verify
$router->get("/verify-account", [AuthController::class, 'verifyAccount']);
// Forgot Password
$router->get("/auth/forgot-password", [AuthController::class, 'forgotPassword']);
$router->post("/auth/forgot-password", [AuthController::class, 'submitForgotPassword']);
// Reset Password
$router->get("/auth/reset-password", [AuthController::class, 'resetPassword']);
$router->post("/auth/reset-password", [AuthController::class, 'submitResetPassword']);

// Admin Routes
$router->get("/admin/dashboard", [DashboardController::class, 'dashboard']);
$router->get("/admin/master-files/campuses", [CampusController::class, 'index']);
$router->get("/admin/master-files/departments", [DepartmentController::class, 'index']);
$router->get("/admin/master-files/programs", [ProgramController::class, 'index']);
$router->get("/admin/master-files/semesters", [SemesterController::class, 'index']);
$router->get("/admin/master-files/scholarship-listings", [ScholarshipController::class, 'index']);
$router->get("/admin/scholarship-management/applications", [ApplicationController::class, 'index']);
$router->get("/admin/scholarship-management/beneficiaries", [BeneficiaryController::class, 'index']);
$router->get("/admin/scholarship-management/rejected", [RejectedController::class, 'index']);
$router->get("/admin/user-management/campus-admins", [CampusAdminController::class, 'index']);
$router->get("/admin/user-management/students", [StudentController::class, 'index']);
$router->get("/admin/reports/summary-report", [SummaryReportController::class, 'index']);
$router->get("/admin/reports/list-of-scholars", [ListOfScholarsController::class, 'index']);

// API Admin routes
// Campuses
$router->get("/api/admin/campuses", [CampusController::class, 'getCampuses']);
$router->get("/api/admin/campuses/active", [CampusController::class, 'getAllCampuses']);
$router->get("/api/admin/campuses/{id}", [CampusController::class, 'getCampusById']);
$router->post("/api/admin/campuses", [CampusController::class, 'createCampus']);
$router->put("/api/admin/campuses/{id}", [CampusController::class, 'updateCampus']);
$router->delete("/api/admin/campuses/{id}", [CampusController::class, 'deleteCampus']);
// Departments
$router->get("/api/admin/departments", [DepartmentController::class, 'getDepartments']);
$router->get("/api/admin/departments/{id}", [DepartmentController::class, 'getDepartmentById']);
$router->post("/api/admin/departments", [DepartmentController::class, 'createDepartment']);
$router->put("/api/admin/departments/{id}", [DepartmentController::class, 'updateDepartment']);
$router->delete("/api/admin/departments/{id}", [DepartmentController::class, 'deleteDepartment']);
// Programs
$router->get("/api/admin/programs", [ProgramController::class, 'getPrograms']);
$router->get("/api/admin/programs/{id}", [ProgramController::class, 'getProgramById']);
$router->post("/api/admin/programs", [ProgramController::class, 'createProgram']);
$router->put("/api/admin/programs/{id}", [ProgramController::class, 'updateProgram']);
$router->delete("/api/admin/programs/{id}", [ProgramController::class, 'deleteProgram']);
// Semesters
$router->get("/api/admin/semesters", [SemesterController::class, 'getSemesters']);
$router->get("/api/admin/semesters/{id}", [SemesterController::class, 'getSemesterById']);
$router->post("/api/admin/semesters", [SemesterController::class, 'createSemester']);
$router->put("/api/admin/semesters/{id}", [SemesterController::class, 'updateSemester']);
$router->patch("/api/admin/semesters/{id}", [SemesterController::class, 'activateSemester']);
// Scholarships
$router->get("/api/admin/scholarships", [ScholarshipController::class, 'getScholarships']);
$router->get("/api/admin/scholarships/previous", [ScholarshipController::class, 'getPreviousSemScholarships']);
$router->get("/api/admin/scholarships/{id}", [ScholarshipController::class, 'getScholarshipById']);
$router->post("/api/admin/scholarships", [ScholarshipController::class, 'createScholarship']);
$router->put("/api/admin/scholarships/{id}", [ScholarshipController::class, 'updateScholarship']);
$router->patch("/api/admin/scholarships/{id}", [ScholarshipController::class, 'activateScholarship']);
$router->delete("/api/admin/scholarships/{id}", [ScholarshipController::class, 'deactivateScholarship']);
// Applications
$router->get("/api/admin/applications", [ApplicationController::class, 'getApplications']);
$router->get("/api/admin/applications/{id}", [ApplicationController::class, 'getApplicationDetail']);
$router->patch("/api/admin/applications/{id}", [ApplicationController::class, 'approveApplication']);
$router->put("/api/admin/applications/{id}", [ApplicationController::class, 'rejectApplication']);
// Beneficiaries
$router->get("/api/admin/beneficiaries", [BeneficiaryController::class, 'getBeneficiaries']);
$router->get("/api/admin/beneficiaries/{id}", [BeneficiaryController::class, 'getBeneficiaryDetail']);
// Rejected Applications
$router->get("/api/admin/rejected", [RejectedController::class, 'getRejectedApplications']);
$router->get("/api/admin/rejected/{id}", [RejectedController::class, 'getRejectedDetail']);
// Campus Admins
$router->get("/api/admin/campus-admins", [CampusAdminController::class, 'getCampusAdmins']);
$router->get("/api/admin/campus-admins/{id}", [CampusAdminController::class, 'getCampusAdminById']);
$router->post("/api/admin/campus-admins", [CampusAdminController::class, 'createCampusAdmin']);
$router->put("/api/admin/campus-admins/{id}/activate", [CampusAdminController::class, 'activateCampusAdmin']);
$router->put("/api/admin/campus-admins/{id}/deactivate", [CampusAdminController::class, 'deactivateCampusAdmin']);
$router->put("/api/admin/campus-admins/{id}/reset-password", [CampusAdminController::class, 'resetCampusAdminPassword']);
$router->delete("/api/admin/campus-admins/{id}", [CampusAdminController::class, 'deleteCampusAdmin']);
// Students
$router->get("/api/admin/students", [StudentController::class, 'getStudents']);
$router->get("/api/admin/students/{id}", [StudentController::class, 'getStudentById']);
$router->get("/api/admin/departments/campus/{campusId}", [DepartmentController::class, 'getDepartmentsByCampusId']);
$router->get('/api/admin/programs/department/{departmentId}', [ProgramController::class, 'getProgramsByDepartmentId']);
$router->post("/api/admin/students", [StudentController::class, 'createStudent']);
$router->put("/api/admin/students/{id}", [StudentController::class, 'updateStudent']);
$router->patch("/api/admin/students/{id}", [StudentController::class, 'toggleStudentStatus']);
$router->delete("/api/admin/students/{id}", [StudentController::class, 'deleteStudent']);
$router->put("/api/admin/students/{id}/reset-password", [StudentController::class, 'resetStudentPassword']);
$router->post("/api/admin/students/download/import-template", [StudentController::class, 'downloadStudentTemplate']);
$router->post("/api/admin/students/download/reference-data", [StudentController::class, 'downloadReferenceTables']);
$router->post("/api/admin/students/bulk-import", [StudentController::class, 'bulkImportStudents']);
$router->get("/api/admin/students/import/progress", [StudentController::class, 'getImportProgress']);
// Reports
$router->get("/api/admin/summary-report/{id}", [SummaryReportController::class, 'getSummaryReport']);
$router->get("/api/admin/download/summary-report/{id}", [SummaryReportController::class, 'downloadSummaryReportAsExcel']);
$router->get("/api/admin/download/summary-report-pdf/{id}", [SummaryReportController::class, 'downloadSummaryReportAsPdf']);
$router->get("/api/admin/list-of-scholars/{id}", [ListOfScholarsController::class, 'getListOfScholars']);
$router->get("/api/admin/download/list-of-scholars/{id}", [ListOfScholarsController::class, 'downloadListOfScholarsAsExcel']);
$router->get("/api/admin/download/list-of-scholars-pdf/{id}", [ListOfScholarsController::class, 'downloadListOfScholarsAsPdf']);
$router->get("/api/admin/dashboard/get-monthly-applications", [DashboardController::class, 'getMonthlyApplications']);
$router->get("/api/admin/dashboard/get-application-status-distribution", [DashboardController::class, 'getApplicationStatusDistribution']);
$router->get("/api/admin/dashboard/get-scholarship-type-distribution", [DashboardController::class, 'getScholarshipTypeDistribution']);
$router->get("/api/admin/dashboard/get-scholar-yearlevel-department-distribution", [DashboardController::class, 'getScholarYearLevelPerDepartmentDistribution']);
// Arvhices
$router->get("/admin/archives/applications", [\Core\Controllers\ArchiveController::class, 'archivedApplicationsIndex']);
$router->get("/admin/archives/beneficiaries", [\Core\Controllers\ArchiveController::class, 'archivedBeneficiariesIndex']);
$router->get("/admin/archives/students", [\Core\Controllers\ArchiveController::class, 'archivedStudentsIndex']);
$router->get("/api/admin/archives/applications", [\Core\Controllers\ArchiveController::class, 'getAllArchivedApplications']);
$router->get("/api/admin/archives/beneficiaries", [\Core\Controllers\ArchiveController::class, 'getAllArchivedBeneficiaries']);
$router->get("/api/admin/archives/students", [\Core\Controllers\ArchiveController::class, 'getAllArchivedStudents']);
$router->put("/api/admin/archives/beneficiaries/{id}/restore", [\Core\Controllers\ArchiveController::class, 'restoreArchivedBeneficiary']);
$router->put("/api/admin/archives/students/{id}/restore", [\Core\Controllers\ArchiveController::class, 'restoreArchivedStudent']);
// Activity Logs
$router->get("/admin/activity-logs", [\Core\Controllers\ActivityLogController::class, 'index']);
$router->get("/api/admin/activity-logs", [\Core\Controllers\ActivityLogController::class, 'getActivityLogs']);
$router->get("/api/admin/activity-logs/{id}", [\Core\Controllers\ActivityLogController::class, 'getActivityLogDetails']);
$router->get("/api/admin/activity-logs/export", [\Core\Controllers\ActivityLogController::class, 'exportActivityLogs']);
$router->post("/api/admin/activity-logs/cleanup", [\Core\Controllers\ActivityLogController::class, 'cleanupOldLogs']);
$router->get("/api/admin/activity-logs/filters", [\Core\Controllers\ActivityLogController::class, 'getFilterOptions']);
// Student Routes
// Scholarships
$router->get("/scholarships", [StudentScholarshipController::class, 'index']);
$router->get("/scholarships/{id}", [StudentScholarshipController::class, 'details']);
$router->get("/scholarships/{id}/apply", [StudentScholarshipController::class, 'apply']);
$router->post("/applications/{id}", [StudentScholarshipController::class, 'submitNewApplication']);
// My Applications
$router->get("/my-applications", [MyApplicationController::class, 'index']);
$router->get("/my-applications/{id}", [MyApplicationController::class, 'details']);
// My Profile
$router->get("/my-profile", [\Core\Controllers\Student\MyProfileController::class, 'index']);
$router->post("/api/student/profile/update", [\Core\Controllers\Student\MyProfileController::class, 'updateProfile']);
$router->post("/api/student/profile/upload-avatar", [\Core\Controllers\Student\MyProfileController::class, 'uploadAvatar']);
$router->post("/api/student/profile/delete-avatar", [\Core\Controllers\Student\MyProfileController::class, 'deleteAvatar']);

$router->get("/auth/logout", [AuthController::class, 'logout']);


$router->post("/csrf", [CsrfController::class, 'generateCsrfToken']);

$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
