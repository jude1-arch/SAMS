<?php

namespace Core\Services;

use Core\Exceptions\NotFoundException;
use Core\Repositories\BeneficiaryRepo;


class BeneficiaryService
{
    private BeneficiaryRepo $beneficiaryRepo;
    public function __construct()
    {
        $this->beneficiaryRepo = new BeneficiaryRepo();
    }

    public function getBeneficiaries(int $page, int $limit, string $search, string $sortColumn, string $sortOrder)
    {
        $offset = $page * $limit;
        $beneficiaries = $this->beneficiaryRepo->findAllApproved($limit, $offset, $search, $sortColumn, $sortOrder);
        $total = $this->beneficiaryRepo->countApproved($search);

        return [
            "data" => $beneficiaries,
            "total" => $total
        ];
    }

    public function getBeneficiaryDetail(int $id)
    {
        $beneficiary = $this->beneficiaryRepo->findOneById($id);
        if (!$beneficiary) {
            throw new NotFoundException('Beneficiary not found');
        }
        return $beneficiary;
    }

    public function getBeneficiarysByCampusId(int $page, int $limit, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $offset = $page * $limit;
        $beneficiaries = $this->beneficiaryRepo->findAllApprovedByCampusId($limit, $offset, $search, $sortColumn, $sortOrder, $campusId);
        $total = $this->beneficiaryRepo->countApprovedByCampusId($search, $campusId);
        return [
            "data" => $beneficiaries,
            "total" => $total
        ];
    }
}
