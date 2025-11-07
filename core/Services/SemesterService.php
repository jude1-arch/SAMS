<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\InAppNotificationRepo;
use Core\Repositories\ScholarshipRepo;
use Core\Repositories\SemesterRepo;
use Core\Repositories\UserRepo;

class SemesterService
{
    private SemesterRepo $semesterRepo;
    public function __construct()
    {
        $this->semesterRepo = new SemesterRepo();
    }

    public function getSemesters(int $page, int $limit, string $search, string $sortColumn, string $sortOrder)
    {
        $offset = $page * $limit;
        $semesters = $this->semesterRepo->findAll($limit, $offset, $search, $sortColumn, $sortOrder);
        $total = $this->semesterRepo->count($search);

        return [
            "data" => $semesters,
            "total" => $total
        ];
    }

    public function getSemesterById(int $id)
    {
        $semester = $this->semesterRepo->findOneById($id);
        if (!$semester) {
            throw new NotFoundException("Semester not found");
        }
        return $semester;
    }

    public function createSemester(string $semester, int $startYear, int $endYear)
    {
        $exists = $this->semesterRepo->existsByUniqueFields($semester, $startYear, $endYear);
        if ($exists) {
            throw new DuplicateEntryException("Semester already exists");
        }
        $insert = $this->semesterRepo->create($semester, $startYear, $endYear);
        if ($insert <= 0) {
            throw new UnableToProcessException();
        }
    }

    public function updateSemester(string $semester, int $startYear, int $endYear, int $id)
    {
        $existing = $this->semesterRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Semester not found");
        }
        $exists = $this->semesterRepo->existsByUniqueFieldsExclId($semester, $startYear, $endYear, $id);
        if ($exists > 0) {
            throw new DuplicateEntryException("Semester already exists");
        }
        return $this->semesterRepo->update($semester, $startYear, $endYear, $id);
    }

    public function activateSemester(int $id)
    {
        $existing = $this->semesterRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Semester not found");
        }
        if (!$this->semesterRepo->activate($id)) {
            throw new UnableToProcessException();
        }
        $scholarshipRepo = new ScholarshipRepo();
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        $applicationRepo->archiveAllApprovedApplications();
        $applicationRepo->rejectAllPendingApplications();
        $scholarshipRepo->reCreateRenewalAndActive();
        $this->sendNewInAppNotificationToCampusAdmin();
        return true;
    }


    private function sendNewInAppNotificationToCampusAdmin()
    {
        $inAppNotifRepo = new InAppNotificationRepo();
        $userRepo = new UserRepo();
        $userIds = $userRepo->getUserIdByRoleName('campus_admin');
        $inAppNotifTitle = "New Semester";
        $inAppNotifMessage = "New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.";
        $inAppNotifLink = "/admin/master-files/scholarship-listings";
        foreach ($userIds as $uid) {
            $inAppNotifRepo->create($inAppNotifTitle, $inAppNotifMessage, $inAppNotifLink, $uid->id);
        }
    }
}
