<?php

namespace Core\Services;

use Core\Exceptions\RestrictedScholarshipApplicationException;
use Core\Repositories\ApplicationRepo;
use Core\Repositories\InAppNotificationRepo;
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
        $campusId
    ) {
        $applicationRepo = $this->applicationRepo;
        $hasPendingApplication = $applicationRepo->existsByStudentIdNoAndIsPending($student_id_no);
        if ($hasPendingApplication) {
            throw new RestrictedScholarshipApplicationException("You already have a pending scholarship application for this semester. Please wait for the campus admin's feedback before submitting another application.");
        }
        $hasExclusiveApplication = $applicationRepo->existsByStudentIdNoAndIsExclusive($student_id_no);
        if ($hasExclusiveApplication) {
            throw new RestrictedScholarshipApplicationException("You already have an approved scholarship for this semester that only allows one application. You cannot apply for another.");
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
            $requirements
        );
        $inAppNotifRepo = new InAppNotificationRepo();
        $userRepo = new UserRepo();
        $userIds = $userRepo->getUserIdByCampusIdAndRole($campusId, 'campus_admin');
        $inAppNotifTitle = "New Application";
        $studentFullname = join(" ", array_filter(session('user,profile')));
        $inAppNotifMessage = "New scholarship application submitted by $studentFullname. Please review the application.";
        $inAppNotifLink = "/admin/scholarship-management/applications?applicationId=" . $applicationId;
        foreach ($userIds as $uid) {
            $inAppNotifRepo->create($inAppNotifTitle, $inAppNotifMessage, $inAppNotifLink, $uid->id);
        }
    }

    public function getApplications(int $page, int $limit, string $search, string $sortColumn, string $sortOrder)
    {
        $offset = $page * $limit;
        $applications = $this->applicationRepo->findAllPending($limit, $offset, $search, $sortColumn, $sortOrder);
        $total = $this->applicationRepo->countPending($search);

        return [
            "data" => $applications,
            "total" => $total
        ];
    }

    public function getApplicationsByCampusId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $offset = $page * $limit;
        $applications = $this->applicationRepo->findAllPendingByCampusId($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->applicationRepo->countPendingByCampusId($search, $campusId);

        return [
            "data" => $applications,
            "total" => $total
        ];
    }
}
