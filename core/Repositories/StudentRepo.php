<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class StudentRepo extends Database
{
    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM students_masterlist WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getEmailByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.email
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE b.id = :userId");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getEmailByUserStudentId(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.email
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE a.id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getUserIdByStudentId(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                b.id
                             FROM students_masterlist a
                             JOIN users b ON b.student_id = a.id
                             WHERE a.id_number = :studentIdNo");
        $stmt->bindParam(":studentIdNo", $studentIdNo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function findProfileByUsername(string $username)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id,
                                a.id_number,
                                a.first_name,
                                a.middle_name,
                                a.last_name,
                                a.suffix,
                                a.sex,
                                a.birthdate,
                                a.age,
                                a.year_level,
                                a.email,
                                a.contact_number,
                                a.citizenship,
                                a.address,
                                a.civil_status_id,
                                a.campus_id,
                                a.department_id,
                                a.program_id,
                                a.sibling_order_id,
                                a.indigenous_affiliation_id,
                                a.parents_monthly_income_id,
                                a.religion_id,
                                c.name civil_status,
                                d.name campus,
                                e.description department,
                                f.description program,
                                g.name sibling_order,
                                h.name indigenous_affiliation,
                                i.`range` parents_monthly_income,
                                j.name religion
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            JOIN civil_statuses c ON c.id = a.civil_status_id
                            JOIN campuses d ON d.id = a.campus_id
                            JOIN departments e ON e.id = a.department_id
                            JOIN programs f ON f.id = a.program_id
                            JOIN sibling_orders g ON g.id = a.sibling_order_id
                            JOIN indigenous_affiliations h ON h.id = a.indigenous_affiliation_id
                            JOIN parents_monthly_incomes i ON i.id = a.parents_monthly_income_id
                            JOIN religions j ON j.id = a.religion_id
                            WHERE b.username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByUniqueFields($studentIdNo, $firstName, $lastName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM students_masterlist a
                            WHERE a.id_number = :studentIdNo AND
                            a.first_name = :firstName AND
                            a.last_name = :lastName");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->bindValue(":firstName", $firstName);
        $stmt->bindValue(":lastName", $lastName);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function hasAccount($studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE a.id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findProfileByStudentId($studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                first_name,
                                middle_name,
                                last_name,
                                email
                            FROM students_masterlist
                            WHERE id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetch();
    }
}
