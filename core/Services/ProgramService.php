<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\ProgramRepo;

class ProgramService
{
    private ProgramRepo $programRepo;
    public function __construct()
    {
        $this->programRepo = new ProgramRepo();
    }

    public function getPrograms(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId = 0, string $departmentCode = "")
    {
        $offset = $page * $limit;
        $programs = $this->programRepo->findAll($limit, $offset, $search, $sortColumn, $sortOrder, $campusId, $departmentCode);
        $total = $this->programRepo->count($search, $campusId, $departmentCode);

        return [
            "data" => $programs,
            "total" => $total
        ];
    }

    public function getProgramById(int $id)
    {
        $department = $this->programRepo->findOneById($id);
        if (!$department) {
            throw new NotFoundException("Program not found");
        }
        return $department;
    }

    public function getProgramsByDepartmentId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $departmentId)
    {
        $offset = $page * $limit;
        $programs = $this->programRepo->findAllByDepartmentId($limit, $offset, $search, $sortColumn, $sortOrder, $departmentId);
        $total = $this->programRepo->countByDepartmentId($search, $departmentId);

        return [
            "data" => $programs,
            "total" => $total
        ];
    }


    public function getProgramsByCampusId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $offset = $page * $limit;
        $programs = $this->programRepo->findAllByCampusId($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->programRepo->countByCampusId($search, $campusId);

        return [
            "data" => $programs,
            "total" => $total
        ];
    }

    public function createProgram(string $code, string $description, int $departmentId)
    {
        $exists = $this->programRepo->existsByUniqueFields($code, $description, $departmentId);
        if ($exists) {
            throw new DuplicateEntryException("Program already exists");
        }
        $insert = $this->programRepo->create($code, $description, $departmentId);
        if ($insert <= 0) {
            throw new UnableToProcessException();
        }
    }

    public function updateProgram(int $id, string $code, string $description, int $departmentId)
    {
        $existing = $this->programRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Program not found");
        }
        $exists = $this->programRepo->existsByUniqueFieldsExclId($code, $description, $id, $departmentId);
        if ($exists > 0) {
            throw new DuplicateEntryException("Program already exists");
        }
        return $this->programRepo->update($id, $code, $description, $departmentId);
    }

    public function deleteProgram(int $id)
    {
        $existing = $this->programRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Program not found");
        }
        return $this->programRepo->deleteById($id);
    }

<<<<<<< HEAD
     public function selectAllByDepartmentId($departmentId)
=======
    public function selectAllByDepartmentId($departmentId)
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
    {
        return $this->programRepo->selectAllByDepartmentId($departmentId);
    }

    public function selectUniqueCodes()
    {
        return $this->programRepo->selectUniqueCodes();
    }

    public function selectUniqueCodesByCampusId(int $campusId)
    {
        return $this->programRepo->selectUniqueCodesByCampusId($campusId);
    }
}
