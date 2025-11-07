<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\DepartmentRepo;

class DepartmentService
{
    private DepartmentRepo $departmentRepo;
    public function __construct()
    {
        $this->departmentRepo = new DepartmentRepo();
    }

    public function getDepartments(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId = 0)
    {
        $offset = $page * $limit;
        $departments = $this->departmentRepo->findAll($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->departmentRepo->count($search, $campusId);

        return [
            "data" => $departments,
            "total" => $total
        ];
    }

    public function getDepartmentById(int $id)
    {
        $campus = $this->departmentRepo->findOneById($id);
        if (!$campus) {
            throw new NotFoundException("Department not found");
        }
        return $campus;
    }

    public function getDepartmentsByCampusId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $offset = $page * $limit;
        $departments = $this->departmentRepo->findAllByCampusId($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->departmentRepo->countByCampusId($search, $campusId);

        return [
            "data" => $departments,
            "total" => $total
        ];
    }


    public function selectAllByCampusId(int $campusId)
    {
        $departments = $this->departmentRepo->selectAllByCampusId($campusId);
        return $departments;
    }

    public function selectIdCode()
    {
        $departments = $this->departmentRepo->selectIdCode();
        return $departments;
    }

    public function selectUniqueCodes()
    {
        $departments = $this->departmentRepo->selectUniqueCodes();
        return $departments;
    }

    public function selectUniqueCodesByCampusId(int $campusId)
    {
        $departments = $this->departmentRepo->selectUniqueCodesByCampusId($campusId);
        return $departments;
    }

    public function createDepartment(string $code, string $description, int $campusId)
    {
        $exists = $this->departmentRepo->existsByUniqueFields($code, $description, $campusId);
        if ($exists) {
            throw new DuplicateEntryException("Department already exists");
        }
        $insert = $this->departmentRepo->create($code, $description, $campusId);
        if ($insert <= 0) {
            throw new UnableToProcessException();
        }
    }

    public function updateDepartment(int $id, string $code, string $description, int $campusId)
    {
        $existing = $this->departmentRepo->existsByIdAndCampusId($id, $campusId);
        if ($existing === 0) {
            throw new NotFoundException("Department not found");
        }
        $exists = $this->departmentRepo->existsByUniqueFieldsExclId($code, $description, $id, $campusId);
        if ($exists > 0) {
            throw new DuplicateEntryException("Department already exists");
        }
        return $this->departmentRepo->update($id, $code, $description);
    }

    public function deleteDepartment(int $id, $campusId)
    {
        $existing = $this->departmentRepo->existsByIdAndCampusId($id, $campusId);
        if ($existing === 0) {
            throw new NotFoundException("Department not found");
        }
        return $this->departmentRepo->deleteById($id);
    }
}
