<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\ScholarshipRepo;

class ScholarshipService
{
    private ScholarshipRepo $scholarshipRepo;
    public function __construct()
    {
        $this->scholarshipRepo = new ScholarshipRepo();
    }

    public function getScholarships(array $request, string $semester = 'current', $campusId = null)
    {
        return $this->scholarshipRepo->findAll($request, $semester, $campusId);
    }

    public function getScholarshipById(int $id)
    {
        $scholarship = $this->scholarshipRepo->findOneById($id);
        if (!$scholarship) {
            throw new NotFoundException("Scholarship not found");
        }
        return $scholarship;
    }

    public function createScholarship(string $name, string $description, string $details, string $deadline, string $amount, string $sponsor, string $type, int $isRenewable, int $isExclusive, string $offerType, int $campusId, array $requirements)
    {
        $exists = $this->scholarshipRepo->existsByUniqueFieldsAndCampusId($name, $type, $offerType, $campusId);
        if ($exists) {
            throw new DuplicateEntryException("Scholarship already exists");
        }
        $insert = $this->scholarshipRepo->create($name,  $description,  $details,  $deadline,  $amount,  $sponsor,  $type,  $isRenewable,  $isExclusive,  $offerType,  $campusId,  $requirements);
        if ($insert !== true) {
            throw new UnableToProcessException();
        }
    }

    public function updateScholarship(string $name, string $description, string $details, string $deadline, string $amount, string $sponsor, string $type, int $isRenewable, int $isExclusive, string $offerType, int $campusId, array $requirements, int $id)
    {
        $existing = $this->scholarshipRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Scholarship not found");
        }
        $exists = $this->scholarshipRepo->existsByUniqueFieldsAndCampusIdExclId($name, $type, $offerType, $id, $campusId);
        if ($exists) {
            throw new DuplicateEntryException("Scholarship already exists");
        }
        return $this->scholarshipRepo->update($id, $name, $description, $details, $deadline, $amount, $sponsor, $type, $isRenewable, $isExclusive, $offerType, $campusId, $requirements);
    }

    public function activateScholarship(int $id)
    {
        $existing = $this->scholarshipRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Scholarship not found");
        }
        return $this->scholarshipRepo->activate($id);
    }

    public function deactivateScholarship(int $id)
    {
        $existing = $this->scholarshipRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Scholarship not found");
        }
        return $this->scholarshipRepo->deactivate($id);
    }

    public function getAllScholarshipsIdName()
    {
        return $this->scholarshipRepo->findAllIdName();
    }

    public function getAllScholarshipsIdNameByCampusId(int $campusId)
    {
        return $this->scholarshipRepo->findAllIdNameByCampusId($campusId);
    }
}
