<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\SemesterRepo;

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
        return $this->semesterRepo->activate($id);
    }
}
