<?php

namespace Core\Services;

use Core\Exceptions\NotFoundException;
use Core\Repositories\RejectedRepo;


class RejectedService
{
    private RejectedRepo $rejectedRepo;
    public function __construct()
    {
        $this->rejectedRepo = new RejectedRepo();
    }

    public function getRejectedApplications(int $page, int $limit, string $search, string $sortColumn, string $sortOrder)
    {
        $offset = $page * $limit;
        $rejectedApplications = $this->rejectedRepo->findAllRejected($limit, $offset, $search, $sortColumn, $sortOrder);
        $total = $this->rejectedRepo->countRejected($search);

        return [
            "data" => $rejectedApplications,
            "total" => $total
        ];
    }

    public function getRejectedDetail(int $id)
    {
        $rejected = $this->rejectedRepo->findOneById($id);
        if (!$rejected) {
            throw new NotFoundException('Rejected Application not found');
        }
        return $rejected;
    }

    public function getRejectedsByCampusId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $offset = $page * $limit;
        $rejectedApplications = $this->rejectedRepo->findAllRejectedByCampusId($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->rejectedRepo->countRejectedByCampusId($search, $campusId);
        return [
            "data" => $rejectedApplications,
            "total" => $total
        ];
    }
}
