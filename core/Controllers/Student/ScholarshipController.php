<?php

namespace Core\Controllers\Student;

use Core\Middlewares\StudentAuthGuard;
use Core\Renderer;
use Core\Repositories\CivilStatusRepo;
use Core\Repositories\IndigenousAffiliationRepo;
use Core\Repositories\ParentMonthlyIncomeRepo;
use Core\Repositories\ReligionRepo;
use Core\Repositories\ScholarshipRepo;
use Core\Repositories\SemesterRepo;
use Core\Repositories\SiblingOrderRepo;
use Core\Repositories\StudentRepo;
use Core\Services\ApplicationService;

class ScholarshipController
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

        $scholarshipRepo = new ScholarshipRepo();
        $studentIdNo = session('user,studentIdNo');
        $scholarships = $scholarshipRepo->studentVFindAllByCampusId($this->campusId, $studentIdNo);

        $title = "Scholarships";
        Renderer::view("scholarships/index", [
            "title" => $title,
            "scholarships" => $scholarships
        ], 'student-layout', ['student/scholarships', 'scroll']);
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
        Renderer::view("scholarships/details", [
            "title" => $title,
            "scholarshipDetail" => $scholarshipDetail
        ], 'student-layout', ['scroll']);
    }

    public function apply($id)
    {
        $authGuard = new StudentAuthGuard();
        if (!$authGuard->hasAccess()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }

        $scholarshipRepo = new ScholarshipRepo();
        $studentRepo = new StudentRepo();
        $civilStatusRepo = new CivilStatusRepo();
        $religionRepo = new ReligionRepo();
        $indigenousAffilationRepo = new IndigenousAffiliationRepo();
        $parentMonthlyIncomeRepo = new ParentMonthlyIncomeRepo();
        $siblingOrderRepo = new SiblingOrderRepo();
        $isActive = isset($_GET['renew']) && $_GET['renew'] == 1 ? true : false;

        $scholarshipDetail = $scholarshipRepo->studentVFindOneById($id, $isActive);
        $studentProfile = $studentRepo->findProfileByUsername(session('user,username'));
        $civilStatuses = $civilStatusRepo->findAll();
        $religions = $religionRepo->findAll();
        $indigenousAffilations = $indigenousAffilationRepo->findAll();
        $parentMonthlyIncomes = $parentMonthlyIncomeRepo->findAll();
        $siblingOrders = $siblingOrderRepo->findAll();
        if (!$scholarshipDetail) {
            errorPage(404);
        }
        $title = $scholarshipDetail->name;
        Renderer::view("scholarships/apply", [
            "title" => $title,
            "scholarshipDetail" => $scholarshipDetail,
            "studentProfile" => $studentProfile,
            "civilStatuses" => $civilStatuses,
            "religions" => $religions,
            "indigenousAffilations" => $indigenousAffilations,
            "parentMonthlyIncomes" => $parentMonthlyIncomes,
            "siblingOrders" => $siblingOrders
        ], 'student-layout', ['scroll', 'application']);
    }

    public function submitNewApplication($id)
    {
        $contactNumber = trim($_POST['contact-number'] ?? "");
        $maritalStatus = trim($_POST['marital-status'] ?? "");
        $religion = trim($_POST['religion'] ?? "");
        $siblingOrder = trim($_POST['sibling-order'] ?? "");
        $indigenousAffiliation = trim($_POST['indigenous-affiliation'] ?? "");
        $monthlyIncomeOfParents = trim($_POST['monthly-income-of-parents'] ?? "");
        $citizenship = trim($_POST['citizenship'] ?? "");
        $address = trim($_POST['address'] ?? "");
        $yearLevel = trim($_POST['year-level'] ?? "");
        $currentStep = trim($_POST['current-step'] ?? "");
        $isRenewal = isset($_POST['isRenewal']) && $_POST['isRenewal'] == 1 ? 1 : 0;
        $requirements = $_FILES['requirements'];
        $fieldErrors = [];
        if ($currentStep == 0) {
            if ($contactNumber === "") {
                $fieldErrors['contact-number-err'] = 'This field is required';
            } else if (strlen($contactNumber) != 11) {
                $fieldErrors['contact-number-err'] = 'This field is invalid';
            }
            if ($maritalStatus === "") {
                $fieldErrors['marital-status-err'] = 'This field is required';
            }
            if ($religion === "") {
                $fieldErrors['religion-err'] = 'This field required';
            }
            if ($siblingOrder === "") {
                $fieldErrors['sibling-order-err'] = 'This field is required';
            }
            if ($indigenousAffiliation === "") {
                $fieldErrors['indigenous-affiliation-err'] = 'This field is required';
            }
            if ($monthlyIncomeOfParents === "") {
                $fieldErrors['monthly-income-of-parents-err'] = 'This field is required';
            }
            if ($citizenship === "") {
                $fieldErrors['citizenship-err'] = 'This field required';
            }
            if ($address === "") {
                $fieldErrors['address-err'] = 'This field is required';
            }
            if ($yearLevel === "") {
                $fieldErrors['year-level-err'] = 'This field is required';
            }
            if (count($fieldErrors) > 0) {
                http_response_code(422);
                echo json_encode([
                    "success" => false,
                    "error" => "Validation error. Please check your form and try again",
                    "field_errors" => $fieldErrors,
                    "step" => $currentStep,
                ]);
                exit;
            }
            echo json_encode([
                "success" => true,
                "step" => 1,
            ]);
        } else if ($currentStep == 1) {
            $allowedFileTypesArr = explode(";", ALLOWED_FILE_TYPES);
            foreach ($requirements['name'] as $key => $r) {
                $tmpName = $requirements['tmp_name'][$key];
                $size = $requirements['size'][$key];
                $type = $requirements['type'][$key];

                if (empty($tmpName)) {
                    $fieldErrors["requirement-err-$key"] = 'This field is required';
                    continue;
                }
                if (!in_array($type, $allowedFileTypesArr)) {
                    $allowedFormats = strtoupper(str_replace(['application/', 'image/'], '', implode(", ", $allowedFileTypesArr)));
                    $fieldErrors["requirement-err-$key"] = 'Allowed file formats are ' . $allowedFormats;
                    continue;
                }
                if ($size > MAX_ALLOWED_FILE_SIZE) {
                    $fieldErrors["requirement-err-$key"] = 'File exceeds 5MB in size';
                }
            }
            if (count($fieldErrors) > 0) {
                http_response_code(422);
                echo json_encode([
                    "success" => false,
                    "error" => "Validation error. Please check your form and try again",
                    "field_errors" => $fieldErrors,
                    "step" => $currentStep,
                ]);
                exit;
            }
            echo json_encode([
                "success" => true,
                "step" => 2,
                "data" => [
                    "contactNumber" => $contactNumber,
                    "maritalStatus" => $maritalStatus,
                    "religion" => $religion,
                    "siblingOrder" => $siblingOrder,
                    "indigenousAffiliation" => $indigenousAffiliation,
                    "monthlyIncomeOfParents" => $monthlyIncomeOfParents,
                    "citizenship" => $citizenship,
                    "address" => $address,
                    "yearLevel" => $yearLevel,
                    "currentStep" => $currentStep,
                    "requirements" => $requirements['name'],
                ]
            ]);
        } else if ($currentStep == 2) {
            $applicationService = new ApplicationService();
            $studentRepo = new StudentRepo();
            $semesterRepo = new SemesterRepo();
            $activeSemId = $semesterRepo->getIdOfActive();
            $studentProfile = $studentRepo->findProfileByUsername(session('user,username'));
            $applicationService->submitApplication(
                $studentProfile->id_number,
                $studentProfile->first_name,
                $studentProfile->middle_name,
                $studentProfile->last_name,
                $studentProfile->suffix,
                $studentProfile->sex,
                $studentProfile->birthdate,
                $studentProfile->age,
                $contactNumber,
                $maritalStatus,
                $religion,
                $siblingOrder,
                $indigenousAffiliation,
                $monthlyIncomeOfParents,
                $citizenship,
                $address,
                $yearLevel,
                $studentProfile->department,
                $studentProfile->program,
                $id,
                $activeSemId,
                $requirements,
                $this->campusId,
                $isRenewal
            );
            echo json_encode([
                "success" => true,
                "message" => "Successfully applied to the scholarship",
            ]);
        } else {
            errorPage(400);
        }
    }
}
