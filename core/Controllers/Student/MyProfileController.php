<?php

namespace Core\Controllers\Student;

use Core\Renderer;
use Core\Repositories\StudentRepo;
use Core\Repositories\CivilStatusRepo;
use Core\Repositories\ReligionRepo;
use Core\Repositories\SiblingOrderRepo;
use Core\Repositories\IndigenousAffiliationRepo;
use Core\Repositories\ParentMonthlyIncomeRepo;
use Core\Services\ActivityLogService;
use Exception;

class MyProfileController
{
    public function index()
    {
        $title = "My Profile";
        $description = "View and update your personal information";

        $studentRepo = new StudentRepo();
        $civilStatusRepo = new CivilStatusRepo();
        $religionRepo = new ReligionRepo();
        $siblingOrderRepo = new SiblingOrderRepo();
        $indigenousRepo = new IndigenousAffiliationRepo();
        $incomeRepo = new ParentMonthlyIncomeRepo();

        $profile = $studentRepo->findProfileByUsername(session('user,username'));
        $civilStatuses = $civilStatusRepo->findAll();
        $religions = $religionRepo->findAll();
        $siblingOrders = $siblingOrderRepo->findAll();
        $indigenousAffiliations = $indigenousRepo->findAll();
        $parentIncomes = $incomeRepo->findAll();

        Renderer::view("my-profile/index", [
            "title" => $title,
            "description" => $description,
            "profile" => $profile,
            "civilStatuses" => $civilStatuses,
            "religions" => $religions,
            "siblingOrders" => $siblingOrders,
            "indigenousAffiliations" => $indigenousAffiliations,
            "parentIncomes" => $parentIncomes,
        ], 'student-layout', ['scroll']);
    }

    public function updateProfile()
    {
        try {
            $userId = session('user,id');
            $studentRepo = new StudentRepo();

            $email = trim($_POST['email']);
            $contactNumber = trim($_POST['contact_number']);
            $address = trim($_POST['address']);
            $civilStatusId = (int)$_POST['civil_status'];
            $religionId = (int)$_POST['religion'];
            $siblingOrderId = (int)$_POST['sibling_order'];
            $indigenousAffiliationId = (int)$_POST['indigenous_affiliation'];
            $parentsMonthlyIncomeId = (int)$_POST['parents_income'];

            $fieldErrors = [];

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $fieldErrors['email-err'] = "Valid email is required";
            }

            if (empty($contactNumber)) {
                $fieldErrors['contact-number-err'] = "Contact number is required";
            }

            if (empty($address)) {
                $fieldErrors['address-err'] = "Address is required";
            }

            if (!empty($fieldErrors)) {
                http_response_code(422);
                echo json_encode([
                    "success" => false,
                    "error" => "Validation error. Please check your form and try again",
                    "field_errors" => $fieldErrors,
                ]);
                return;
            }

            $updated = $studentRepo->updateStudentProfileByUserId($userId, [
                'email' => $email,
                'contact_number' => $contactNumber,
                'address' => $address,
                'civil_status_id' => $civilStatusId,
                'religion_id' => $religionId,
                'sibling_order_id' => $siblingOrderId,
                'indigenous_affiliation_id' => $indigenousAffiliationId,
                'parents_monthly_income_id' => $parentsMonthlyIncomeId,
            ]);

            if (!$updated) {
                echo json_encode([
                    "success" => true,
                    "message" => "No changes have been saved",
                ]);
                return;
            }

            $activityLogService = new ActivityLogService();
            $activityLogService->log('UPDATE', 'StudentProfile', $userId, 'Updated personal profile information', [
                'email' => $email,
                'contact_number' => $contactNumber,
                'address' => $address,
                'civil_status_id' => $civilStatusId,
                'religion_id' => $religionId,
                'sibling_order_id' => $siblingOrderId,
                'indigenous_affiliation_id' => $indigenousAffiliationId,
                'parents_monthly_income_id' => $parentsMonthlyIncomeId,
            ], $userId);

            echo json_encode([
                "success" => true,
                "message" => "Profile updated successfully",
            ]);
        } catch (Exception $e) {
            logError("MyProfileController::updateProfile - " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to update profile. Please try again later.",
            ]);
        }
    }

    public function uploadAvatar()
    {
        try {
            $userId = session('user,id');

            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("No file uploaded or upload error");
            }

            $file = $_FILES['avatar'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024;

            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed");
            }

            if ($file['size'] > $maxSize) {
                throw new Exception("File too large. Maximum size is 5MB");
            }

            $uploadDir = BASE_PATH . '/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $userId . '_' . time() . '.' . $extension;
            $uploadPath = $uploadDir . $filename;

            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                throw new Exception("Failed to move uploaded file");
            }

            $studentRepo = new StudentRepo();
            $oldAvatar = $studentRepo->getAvatarByUserId($userId);

            if ($oldAvatar && file_exists(BASE_PATH . '/uploads/avatars/' . $oldAvatar)) {
                unlink(BASE_PATH . '/uploads/avatars/' . $oldAvatar);
            }

            $updated = $studentRepo->updateAvatar($userId, $filename);

            if (!$updated) {
                unlink($uploadPath);
                throw new Exception("Failed to update avatar in database");
            }

            $activityLogService = new ActivityLogService();
            $activityLogService->logFileUpload($filename, 'StudentAvatar', $userId);

            echo json_encode([
                "success" => true,
                "message" => "Avatar updated successfully",
                "avatar_url" => BASE_URL . "/uploads/avatars/" . $filename
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage(),
            ]);
        }
    }

    public function deleteAvatar()
    {
        try {
            $userId = session('user,id');
            $studentRepo = new StudentRepo();

            $oldAvatar = $studentRepo->getAvatarByUserId($userId);

            if ($oldAvatar && file_exists(BASE_PATH . '/uploads/avatars/' . $oldAvatar)) {
                unlink(BASE_PATH . '/uploads/avatars/' . $oldAvatar);
            }

            $updated = $studentRepo->updateAvatar($userId, null);

            if (!$updated) {
                throw new Exception("Failed to remove avatar from database");
            }

            $activityLogService = new ActivityLogService();
            $activityLogService->log('DELETE', 'StudentAvatar', $userId, 'Removed profile avatar');

            echo json_encode([
                "success" => true,
                "message" => "Avatar removed successfully",
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage(),
            ]);
        }
    }
}
