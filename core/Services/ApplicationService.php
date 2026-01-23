<?php

namespace Core\Services;

use Core\Exceptions\NotFoundException;
use Core\Exceptions\RestrictedScholarshipApplicationException;
use Core\Exceptions\UnableToProcessException;
use Core\Mailer;
use Core\Repositories\ApplicationRepo;
use Core\Repositories\InAppNotificationRepo;
use Core\Repositories\StudentRepo;
use Core\Repositories\UserRepo;
use Exception;

class ApplicationService
{
    private ApplicationRepo $applicationRepo;
    public function __construct()
    {
        $this->applicationRepo = new ApplicationRepo();
    }

    public function submitApplication(
        $student_id_no,
        $student_first_name,
        $student_middle_name,
        $student_last_name,
        $student_suffix,
        $student_sex,
        $student_birthdate,
        $student_age,
        $student_contact_number,
        $student_civil_status,
        $student_religion,
        $student_sibling_order,
        $student_indigenous_affiliation,
        $student_monthly_income_of_parents,
        $student_citizenship,
        $student_address,
        $student_year_level,
        $student_department,
        $student_program,
        $scholarship_id,
        $school_year_id,
        $requirements,
        $campusId,
        $isRenewal
    ) {
        $applicationRepo = $this->applicationRepo;
        $hasPendingApplication = $applicationRepo->existsByStudentIdNoAndIsPending($student_id_no);
        if ($hasPendingApplication) {
            throw new RestrictedScholarshipApplicationException("You already have a pending scholarship application for this semester. Please wait for the campus admin's feedback before submitting another application.");
        }
        $hasExclusiveApplication = $applicationRepo->existsByStudentIdNoAndIsExclusive($student_id_no);
        if ($hasExclusiveApplication) {
            throw new RestrictedScholarshipApplicationException("You already have an approved scholarship for this semester that only allows one application. You cannot apply for another yet.");
        }
        $applicationId = $applicationRepo->create(
            $student_id_no,
            $student_first_name,
            $student_middle_name,
            $student_last_name,
            $student_suffix,
            $student_sex,
            $student_birthdate,
            $student_age,
            $student_contact_number,
            $student_civil_status,
            $student_religion,
            $student_sibling_order,
            $student_indigenous_affiliation,
            $student_monthly_income_of_parents,
            $student_citizenship,
            $student_address,
            $student_year_level,
            $student_department,
            $student_program,
            $scholarship_id,
            $school_year_id,
            $requirements,
            $isRenewal
        );
        $studentFullname = join(" ", array_filter(session('user,profile')));
        $this->sendNewInAppNotificationToAdmin($campusId, $studentFullname);
        $this->sendEmailToStudent('submitted', $applicationId, $studentFullname);
    }

    public function getApplications(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0)
    {
        $offset = $page * $limit;
        $applications = $this->applicationRepo->findAllPending($limit, $offset, $search, $sortColumn, $sortOrder, $applicationType, $scholarshipId, $campusId, $departmentId, $programId);
        $total = $this->applicationRepo->countPending($search, $applicationType, $scholarshipId, $campusId, $departmentId, $programId);

        return [
            "data" => $applications,
            "total" => $total
        ];
    }

    public function getApplicationDetail(int $id)
    {
        $application = $this->applicationRepo->findOneById($id);
        if (!$application) {
            throw new NotFoundException('Application not found');
        }
        return $application;
    }

    public function getApplicationsByCampusId(
    int $page, 
    int $limit, 
    string $search, 
    string $sortColumn, 
    string $sortOrder, 
    $applicationType = 0, 
    $scholarshipId = 0, 
    $departmentId = 0, 
    $programId = 0,
    $campusId = 0 // Add campusId parameter
) {
    // Ensure that campusId is an integer
    $campusId = (int)$campusId; // Casting to int to avoid issues with data types

    $offset = $page * $limit;

    // Now pass campusId as part of the parameters to the repository
    $applications = $this->applicationRepo->findAllPendingByCampusId(
        $limit, 
        $offset, 
        $search, 
        $sortColumn, 
        $sortOrder, 
        $campusId, // Pass the campusId here
        $applicationType, 
        $scholarshipId, 
        $departmentId, 
        $programId
    );
    
    // Fetch the total number of applications
    $total = $this->applicationRepo->countPendingByCampusId(
        $search, 
        $applicationType, 
        $scholarshipId, 
        $departmentId, 
        $programId
    );
    
    return [
        "data" => $applications,
        "total" => $total
    ];
}

    public function approveApplication(int $id)
    {
        $application = $this->applicationRepo->getStudentProfileByIdAndIsPending($id);
        if (!$application) {
            throw new NotFoundException('Application not found or it has been already approved/rejected.');
        }
        if ($this->applicationRepo->approve($id) <= 0) {
            throw new UnableToProcessException();
        }
        $this->sendApprovedInAppNotificationToStudent($application->student_id_no, $id);
        $studentFullname = join(" ", array_filter([$application->student_first_name, $application->student_middle_name, $application->student_last_name]));
        $this->sendEmailToStudent('approved', $id, $studentFullname, $application->student_id_no);
        $activityLogService = new ActivityLogService();
        $activityLogService->logApplicationApproval($id, $studentFullname);
        return true;
    }

    public function rejectApplication(int $id, string $remarks)
    {
        $application = $this->applicationRepo->getStudentProfileByIdAndIsPending($id);
        if (!$application) {
            throw new NotFoundException('Application not found or it has been already approved/rejected.');
        }
        if ($this->applicationRepo->reject($id, $remarks) <= 0) {
            throw new UnableToProcessException();
        }
        $this->sendRejectedInAppNotificationToStudent($application->student_id_no, $id);
        $studentFullname = join(" ", array_filter([$application->student_first_name, $application->student_middle_name, $application->student_last_name]));
        $this->sendEmailToStudent('rejected', $id, $studentFullname, $application->student_id_no, $remarks);
        $activityLogService = new ActivityLogService();
        $activityLogService->logApplicationRejection($id, $studentFullname, $remarks);
        return true;
    }

    private function sendEmailToStudent($template, $applicationId, $fullname, $studentIdNo = null, $remarks = "")
    {
        try {
            $studentRepo = new StudentRepo();
            if (session('user,role') === 'student') {
                $studentEmail = $studentRepo->getEmailByUserId(session('user,id'));
            } else {
                $studentEmail = $studentRepo->getEmailByUserStudentId($studentIdNo);
            }
            $mailer = new Mailer();
            $subject = "Scholarship Application Status";
            $data = [
                "student_name" => $fullname,
                "link" => BASE_URL . '/my-applications/' . $applicationId
            ];
            if ($template === "rejected") {
                $data['remarks'] = $remarks;
            }
            $mailer->sendTemplate(
                $studentEmail,
                $subject,
                $template,
                $data
            );
        } catch (Exception $e) {
            logError(join(" ", [$e->getMessage(), $e->getTraceAsString(), $e->getLine()]));
        }
    }

    private function sendNewInAppNotificationToAdmin($campusId, $studentFullname)
    {
        $inAppNotifRepo = new InAppNotificationRepo();
        $userRepo = new UserRepo();
        $userIds = $userRepo->getUserIdByCampusIdAndRole($campusId, 'campus_admin');
        $inAppNotifTitle = "New Application";
        $inAppNotifMessage = "New scholarship application submitted by $studentFullname. Please review the application.";
        $inAppNotifLink = "/admin/scholarship-management/applications";
        foreach ($userIds as $uid) {
            $inAppNotifRepo->create($inAppNotifTitle, $inAppNotifMessage, $inAppNotifLink, $uid->id);
        }
    }

    private function sendApprovedInAppNotificationToStudent($application, $id)
    {
        $inAppNotifRepo = new InAppNotificationRepo();
        $studentRepo = new StudentRepo();
        $userId = $studentRepo->getUserIdByStudentId($application);
        $inAppNotifTitle = "Application Approved";
        $inAppNotifMessage = "Congratulations! You're scholarship application has been approved.";
        $inAppNotifLink = "/my-applications/" . $id;
        $inAppNotifRepo->create($inAppNotifTitle, $inAppNotifMessage, $inAppNotifLink, $userId);
    }

    private function sendRejectedInAppNotificationToStudent($application, $id)
    {
        $inAppNotifRepo = new InAppNotificationRepo();
        $studentRepo = new StudentRepo();
        $userId = $studentRepo->getUserIdByStudentId($application);
        $inAppNotifTitle = "Application Rejected";
        $inAppNotifMessage = "We regret to inform you that your scholarship application has been rejected.";
        $inAppNotifLink = "/my-applications/" . $id;
        $inAppNotifRepo->create($inAppNotifTitle, $inAppNotifMessage, $inAppNotifLink, $userId);
    }
}
