<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\UnableToProcessException;
use Core\Repositories\CampusRepo;

class CampusService
{
    private CampusRepo $campusRepo;
    public function __construct()
    {
        $this->campusRepo = new CampusRepo();
    }

    public function getCampuses(int $page, int $limit, string $search, string $sortColumn, string $sortOrder)
    {
        $offset = $page * $limit;
        $campuses = $this->campusRepo->findAll($limit, $offset, $search, $sortColumn, $sortOrder);
        $total = $this->campusRepo->count($search);

        return [
            "data" => $campuses,
            "total" => $total
        ];
    }

    public function getCampusById(int $id)
    {
        $campus = $this->campusRepo->findOneById($id);
        if (!$campus) {
            throw new NotFoundException("Campus not found");
        }
        return $campus;
    }

    public function createCampus(string $name, string $address): int
    {
        $exists = $this->campusRepo->existsByName($name);
        if ($exists) {
            throw new DuplicateEntryException("Campus already exists");
        }
        $insertId = $this->campusRepo->create($name, $address);
        if ($insertId <= 0) {
            throw new UnableToProcessException();
        }
        return (int)$insertId;
    }

    public function updateCampus(int $id, string $name, string $address)
    {
        $existing = $this->campusRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Campus not found");
        }
        $exists = $this->campusRepo->existsByNameExcludingId($name, $id);
        if ($exists > 0) {
            throw new DuplicateEntryException("Campus already exists");
        }
        return $this->campusRepo->update($id, $name, $address);
    }

    public function deleteCampus(int $id)
    {
        $existing = $this->campusRepo->existsById($id);
        if ($existing === 0) {
            throw new NotFoundException("Campus not found");
        }
        return $this->campusRepo->deleteById($id);
    }

    public function getAllCampuses()
    {
        return $this->campusRepo->getIdNamesForSelect();
    }
}
