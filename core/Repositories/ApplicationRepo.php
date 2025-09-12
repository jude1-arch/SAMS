<?php

namespace Core\Repositories;

use Core\Database;
use Exception;
use PDO;

class ApplicationRepo extends Database
{
    public function create(
        $student_id_no,
        $student_first_name,
        $student_middle_name,
        $student_last_name,
        $student_suffix,
        $student_sex,
        $student_birthdate,
        $student_age,
        $student_contact_number,
        $student_civil_status,
        $student_religion,
        $student_sibling_order,
        $student_indigenous_affiliation,
        $student_monthly_income_of_parents,
        $student_citizenship,
        $student_address,
        $student_year_level,
        $student_department,
        $student_program,
        $scholarship_id,
        $school_year_id,
        $requirements
    ) {
        $db = $this->db();
        try {
            $db->beginTransaction();
            $applicationSql = "INSERT INTO applications
                                        (student_id_no,
                                        student_first_name,
                                        student_middle_name,
                                        student_last_name,
                                        student_suffix,
                                        student_sex,
                                        student_birthdate,
                                        student_age,
                                        student_contact_number,
                                        student_civil_status,
                                        student_religion,
                                        student_sibling_order,
                                        student_indigenous_affiliation,
                                        student_monthly_income_of_parents,
                                        student_citizenship,
                                        student_address,
                                        student_year_level,
                                        student_department,
                                        student_program,
                                        scholarship_id,
                                        school_year_id
                                    )
                                    VALUES
                                    (
                                        :student_id_no,
                                        :student_first_name,
                                        :student_middle_name,
                                        :student_last_name,
                                        :student_suffix,
                                        :student_sex,
                                        :student_birthdate,
                                        :student_age,
                                        :student_contact_number,
                                        :student_civil_status,
                                        :student_religion,
                                        :student_sibling_order,
                                        :student_indigenous_affiliation,
                                        :student_monthly_income_of_parents,
                                        :student_citizenship,
                                        :student_address,
                                        :student_year_level,
                                        :student_department,
                                        :student_program,
                                        :scholarship_id,
                                        :school_year_id
                                    )";

            $applicationStmt = $db->prepare($applicationSql);
            $applicationStmt->bindValue(":student_id_no", $student_id_no);
            $applicationStmt->bindValue(":student_first_name", $student_first_name);
            $applicationStmt->bindValue(":student_middle_name", $student_middle_name);
            $applicationStmt->bindValue(":student_last_name", $student_last_name);
            $applicationStmt->bindValue(":student_suffix", $student_suffix);
            $applicationStmt->bindValue(":student_sex", $student_sex);
            $applicationStmt->bindValue(":student_birthdate", $student_birthdate);
            $applicationStmt->bindValue(":student_age", $student_age);
            $applicationStmt->bindValue(":student_contact_number", $student_contact_number);
            $applicationStmt->bindValue(":student_civil_status", $student_civil_status);
            $applicationStmt->bindValue(":student_religion", $student_religion);
            $applicationStmt->bindValue(":student_sibling_order", $student_sibling_order);
            $applicationStmt->bindValue(":student_indigenous_affiliation", $student_indigenous_affiliation);
            $applicationStmt->bindValue(":student_monthly_income_of_parents", $student_monthly_income_of_parents);
            $applicationStmt->bindValue(":student_citizenship", $student_citizenship);
            $applicationStmt->bindValue(":student_address", $student_address);
            $applicationStmt->bindValue(":student_year_level", $student_year_level);
            $applicationStmt->bindValue(":student_department", $student_department);
            $applicationStmt->bindValue(":student_program", $student_program);
            $applicationStmt->bindValue(":scholarship_id", $scholarship_id);
            $applicationStmt->bindValue(":school_year_id", $school_year_id);
            $applicationStmt->execute();
            $applicationId = $db->lastInsertId();

            $uploadDir = BASE_PATH . "/uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            foreach ($requirements['name'] as $key => $req) {
                $tmpName = $requirements['tmp_name'][$key];
                $size = $requirements['size'][$key];
                $type = $requirements['type'][$key];
                $fileExt = strtolower(pathinfo($req, PATHINFO_EXTENSION));
                $newFileName = time() . '_' . uniqid() . '.' . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;
                if (!move_uploaded_file($tmpName, $targetFilePath)) {
                    throw new Exception("Failed to upload file: " . $newFileName);
                }

                $requirementSql = "INSERT INTO uploaded_requirements (
                                        file_name,
                                        normalized_filename,
                                        file_type,
                                        file_size,
                                        application_id
                                        )
                                    VALUES (
                                        :file_name,
                                        :normalized_filename,
                                        :file_type,
                                        :file_size,
                                        :application_id)";
                $requirementStmt = $db->prepare($requirementSql);
                $requirementStmt->bindValue(":file_name", $req);
                $requirementStmt->bindValue(":normalized_filename", $newFileName);
                $requirementStmt->bindValue(":file_type", $type);
                $requirementStmt->bindValue(":file_size", $size);
                $requirementStmt->bindValue(":application_id", $applicationId);
                $requirementStmt->execute();
            }

            $db->commit();
            return $applicationId;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function existsByStudentIdNoAndIsPending(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            JOIN semesters c ON c.id = a.school_year_id
                            WHERE a.student_id_no = :studentIdNo AND
                            a.status = 'Pending' AND
                            c.is_active = 1");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    public function existsByStudentIdNoAndIsExclusive(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            JOIN semesters c ON c.id = a.school_year_id
                            WHERE a.student_id_no = :studentIdNo AND
                            a.status = 'Approved' AND
                            b.is_exclusive = 1 AND
                            c.is_active = 1");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    public function studentVFindAllByStudentIdNo(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id,
                                b.name,
                                b.description,
                                b.sponsor,
                                b.`type`,
                                b.offer_type,
                                b.deadline,
                                b.display_image_path,
                                a.status
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            WHERE a.student_id_no = :studentIdNo
                            ORDER BY a.created_at DESC");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function studentVFindOneById(int $id)
    {
        $sql = "SELECT
                    a.id,
                    a.name,
                    a.details,
                    a.description,
                    a.deadline,
                    a.amount,
                    a.sponsor,
                    a.`type`,
                    a.is_renewable,
                    a.is_exclusive,
                    a.offer_type,
                    a.display_image_path,
                    CONCAT(c.semester, ' semester, Academic Year ', c.start_year, '-', c.end_year) ay,
                    GROUP_CONCAT(
                        e.name
                        SEPARATOR '|'
                    ) requirements,
                    b.status,
                    b.is_renewal,
                    b.approved_at,
                    b.rejected_at,
                    b.rejection_remarks,
                    b.created_at
                FROM scholarships a
                JOIN applications b ON b.scholarship_id = a.id
                JOIN semesters c ON c.id = a.semester_id
                LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
                LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
                WHERE b.id = :id
                GROUP BY b.id";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findAllPending(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder)
    {
        $db = $this->db();
        $allowedSort = ['campus'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'campus';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        if ($sortColumn === 'campus') {
            $sortColumn = "c.name";
        }
        $stmt = $db->prepare("SELECT
                                a.id,
                                a.student_id_no,
                                CONCAT_WS(' ',
                                    a.student_first_name, 
                                    NULLIF(a.student_middle_name, ''), 
                                    a.student_last_name
                                ) AS fullname,
                                a.student_year_level,
                                c.name campus,
                                a.student_department,
                                a.student_program,
                                a.status,
                                IF(a.is_renewal = 1, 'Renewal', 'New Application') application_type,
                                b.name scholarship
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            JOIN campuses c ON c.id = b.campus_id
                            WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?) AND a.status = 'Pending'
                            ORDER BY $sortColumn $sortOrder
                            LIMIT ? OFFSET ?");
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, $limit, PDO::PARAM_STR);
        $stmt->bindValue(5, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findAllPendingByCampusId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $db = $this->db();
        $allowedSort = ['student_id_no'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'student_id_no';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $stmt = $db->prepare("SELECT
                                a.id,
                                a.student_id_no,
                                CONCAT_WS(' ',
                                    a.student_first_name, 
                                    NULLIF(a.student_middle_name, ''), 
                                    a.student_last_name
                                ) AS fullname,
                                a.student_year_level,
                                a.student_department,
                                a.student_program,
                                a.status,
                                IF(a.is_renewal = 1, 'Renewal', 'New Application') application_type,
                                b.name scholarship
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?) AND a.status = 'Pending' AND b.campus_id = ?
                            ORDER BY $sortColumn $sortOrder
                            LIMIT ? OFFSET ?");
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, $campusId, PDO::PARAM_INT);
        $stmt->bindValue(5, $limit, PDO::PARAM_STR);
        $stmt->bindValue(6, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countPending(string $search): int
    {
        $sql = "SELECT COUNT(a.id) as total FROM applications a JOIN scholarships b ON b.id = a.scholarship_id
                WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?)
                 AND a.status = 'Pending'";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countPendingByCampusId(string $search, int $campusId): int
    {
        $sql = "SELECT COUNT(a.id) as total FROM applications a JOIN scholarships b ON b.id = a.scholarship_id
                WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?)
         AND a.status = 'Pending' AND b.campus_id = ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
