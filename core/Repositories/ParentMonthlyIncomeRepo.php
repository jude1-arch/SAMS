<?php

namespace Core\Repositories;

use Core\Database;

class ParentMonthlyIncomeRepo extends Database
{

    public function __construct() {}

    public function selectAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                `range`
                            FROM parents_monthly_incomes
                            ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                `range`
                            FROM parents_monthly_incomes
                            ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
