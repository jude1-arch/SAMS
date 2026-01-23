<?php

namespace Core\Repositories;

use Core\Database;
use Core\Services\ActivityLogService;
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
        $requirements,
        $isRenewal = 0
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
                                        school_year_id,
                                        is_renewal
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
                                        :school_year_id,
                                        :isRenewal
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
            $existingInPreviousStmt = "SELECT MAX(current_id) as curid FROM previous_scholarship_ids WHERE previous_id = :scholarship_id LIMIT 1";
            $existingInPrevious = $db->prepare($existingInPreviousStmt);
            $existingInPrevious->bindValue(":scholarship_id", $scholarship_id);
            $existingInPrevious->execute();
            $res = $existingInPrevious->fetch();
            if ($res && isset($res->curid) && !empty($res->curid) && $isRenewal == 1) {
                $scholarship_id = $res->curid;
                if (!$_SESSION['renewal_application_id']) {
                    throw new Exception("Renewal application ID is missing in session.");
                }
                $insertPreviousSql = "INSERT INTO renewed_application_ids (application_id, student_id_no) VALUES (:application_id, :student_id_no)";
                $insertPreviousStmt = $db->prepare($insertPreviousSql);
                $insertPreviousStmt->bindValue(":application_id", $_SESSION['renewal_application_id']);
                $insertPreviousStmt->bindValue(":student_id_no", $student_id_no);
                $insertPreviousStmt->execute();
                unset($_SESSION['renewal_application_id']);
            }
            $applicationStmt->bindValue(":scholarship_id", $scholarship_id);
            $applicationStmt->bindValue(":school_year_id", $school_year_id);
            $applicationStmt->bindValue(":isRenewal", $isRenewal);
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
            $activityLogService = new ActivityLogService();
            $activityLogService->log(
                'APPLICATION_SUBMISSION',
                'Application',
                null,
                "Submitted scholarship application for {$student_first_name} {$student_last_name}",
                [
                    'application_id' => $applicationId,
                    'student_id_no' => $student_id_no,
                    'status' => 'Pending',
                    'is_renewal' => $isRenewal,
                    'student_first_name' => $student_first_name,
                    'student_last_name' => $student_last_name,
                    'scholarship_id' => $scholarship_id
                ]
            );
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
                                a.status,
                                a.is_renewal,
                                CASE
                                    WHEN b.is_renewable = 1
                                        AND a.status = 'approved'
                                        AND NOT EXISTS (
                                            SELECT 1
                                            FROM previous_scholarship_ids psi
                                            WHERE psi.current_id = b.id
                                            AND psi.application_id = a.id
                                        )
                                        AND b.semester_id != (
                                            SELECT ss.id
                                            FROM semesters ss
                                            WHERE ss.is_active = 1
                                            LIMIT 1
                                        )
                                    THEN 1
                                    ELSE 0
                                END AS due_for_renewal,
                                IF(a.school_year_id != (
                                            SELECT ss.id
                                            FROM semesters ss
                                            WHERE ss.is_active = 1
                                            LIMIT 1
                                        ), 1, 0) AS is_past_ay,
                                b.id AS scholarship_id
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            WHERE a.student_id_no = :studentIdNo
                            AND NOT EXISTS (
                                SELECT 1
                                FROM renewed_application_ids rai
                                WHERE rai.application_id = a.id
                            )
                            -- AND b.id NOT IN (
                            --     SELECT
                            --         a2.id
                            --     FROM
                            --         previous_scholarship_ids psi
                            --     JOIN scholarships a2 ON a2.id = psi.current_id
                            --     WHERE
                            --         psi.application_id = a.id AND
                            --         a2.deadline IS NOT NULL
                            -- )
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
                    b.created_at,
                    a.semester_id,
                    c.semester,
                    c.start_year,
                    c.end_year,
                    CASE
                        WHEN a.is_renewable = 1
                            AND b.status = 'approved'
                            AND NOT EXISTS (
                                SELECT 1
                                FROM previous_scholarship_ids psi
                                WHERE psi.current_id = a.id
                                AND psi.application_id = b.id
                            )
                            AND a.semester_id != (
                                SELECT ss.id
                                FROM semesters ss
                                WHERE ss.is_active = 1
                                LIMIT 1
                            )
                        THEN 1
                        ELSE 0
                    END AS due_for_renewal,
                    b.id AS application_id,
                    IF(b.school_year_id != (
                            SELECT ss.id
                            FROM semesters ss
                            WHERE ss.is_active = 1
                            LIMIT 1
                        ), 1, 0) AS is_past_ay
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

    public function findRequirementsByScholarshipId(int $scholarshipId)
    {
        $sql = "SELECT
                    e.id,
                    e.name
                FROM scholarship_requirements d
                JOIN requirement_types e ON e.id = d.requirement_type_id
                WHERE d.scholarship_id = :scholarshipId";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":scholarshipId", $scholarshipId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAllPreviousApplicationByApplicationId(int $applicationId)
    {
        $sql = "SELECT
                    a.id,
                    a.status,
                    IF(a.is_renewal = 1, 'Renewal', 'New Application') application_type,
                    CONCAT(c.semester, ' semester, Academic Year ', c.start_year, '-', c.end_year) ay,
                    a.created_at
                FROM applications a
                JOIN scholarships b ON b.id = a.scholarship_id
                JOIN semesters c ON c.id = b.semester_id
                JOIN previous_scholarship_ids psi ON psi.application_id = a.id
                WHERE psi.previous_id = :applicationId
                ORDER BY a.created_at DESC";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":applicationId", $applicationId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findOneById(int $id)
    {
        $sql = "SELECT
                    a.name scholarship,
                    DATE_FORMAT(a.deadline, '%M %e, %Y') deadline,
                    a.amount,
                    a.type,
                    a.offer_type funding,
                    b.student_id_no idNo,
                    b.student_first_name firstName,
                    b.student_middle_name middleName,
                    b.student_last_name lastName,
                    b.student_year_level yearLevel,
                    b.student_department department,
                    b.student_program program,
                    b.student_age age,
                    b.student_contact_number contactNumber,
                    g.name civilStatus,
                    k.name siblingOrder,
                    l.name indigenousAffiliation,
                    m.range monthlyIncome,
                    n.name religion,
                    CONCAT(c.semester, ' semester, Academic Year ', c.start_year, '-', c.end_year) ay,
                    req.requirements,
                    up.uploadedRequirements,
                    up.file,
                    up.fileType
                FROM db_sams.scholarships a
                JOIN db_sams.applications b ON b.scholarship_id = a.id
                JOIN db_sams.semesters c ON c.id = a.semester_id
                LEFT JOIN db_sams.civil_statuses g ON g.id = b.student_civil_status
                LEFT JOIN db_sams.sibling_orders k ON k.id = b.student_sibling_order
                LEFT JOIN db_sams.indigenous_affiliations l ON l.id = b.student_indigenous_affiliation
                LEFT JOIN db_sams.parents_monthly_incomes m ON m.id = b.student_monthly_income_of_parents
                LEFT JOIN db_sams.religions n ON n.id = b.student_religion
                LEFT JOIN (
                    SELECT d.scholarship_id,
                        GROUP_CONCAT(DISTINCT e.name SEPARATOR '|') AS requirements
                    FROM db_sams.scholarship_requirements d
                    JOIN db_sams.requirement_types e ON e.id = d.requirement_type_id
                    GROUP BY d.scholarship_id
                ) req ON req.scholarship_id = a.id
                LEFT JOIN (
                    SELECT f.application_id,
                        GROUP_CONCAT(f.file_name SEPARATOR '|') AS uploadedRequirements,
                        GROUP_CONCAT(f.normalized_filename SEPARATOR '|') AS file,
                        GROUP_CONCAT(f.file_type SEPARATOR '|') AS fileType
                    FROM db_sams.uploaded_requirements f
                    GROUP BY f.application_id
                ) up ON up.application_id = b.id
                WHERE b.id = :id
                GROUP BY b.id";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findAllPending(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0)
    {
        $db = $this->db();
        $allowedSort = ['student_id_no', 'name'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'student_id_no';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        if ($sortColumn === 'name') {
            $sortColumn = "fullname";
        }
        if ($sortColumn === 'student_id_no') {
            $sortColumn = "a.student_id_no";
        }
        $whereClause = "(b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?) AND a.status = 'Pending' AND a.archived_at IS NULL";
        if ($applicationType > 0) {
            $whereClause .= " AND a.is_renewal = ?";
        }
        if ($scholarshipId > 0) {
            $whereClause .= " AND b.id = ?";
        }
        if ($campusId > 0) {
            $whereClause .= " AND b.campus_id = ?";
        }
        if ($departmentId > 0) {
            $whereClause .= " AND e.code = ?";
        }
        if ($programId > 0) {
            $whereClause .= " AND f.code = ?";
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
                                e.code student_department,
                                f.code student_program,
                                a.status,
                                IF(a.is_renewal = 1, 'Renewal Application', 'New Application') application_type,
                                b.name scholarship,
                                DATE_FORMAT(a.created_at, '%Y-%m-%d') submitted_at
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            JOIN campuses c ON c.id = b.campus_id
                            JOIN students_masterlist d ON d.id_number = a.student_id_no
                            JOIN departments e ON e.id = d.department_id
                            JOIN programs f ON f.id = d.program_id
                            WHERE $whereClause
                            ORDER BY $sortColumn $sortOrder
                            LIMIT ? OFFSET ?");
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $bindIndex = 4;
        if ($applicationType > 0) {
            $stmt->bindValue($bindIndex++, $applicationType, PDO::PARAM_INT);
        }
        if ($scholarshipId > 0) {
            $stmt->bindValue($bindIndex++, $scholarshipId, PDO::PARAM_INT);
        }
        if ($campusId > 0) {
            $stmt->bindValue($bindIndex++, $campusId, PDO::PARAM_INT);
        }
        if ($departmentId > 0) {
            $stmt->bindValue($bindIndex++, $departmentId, PDO::PARAM_INT);
        }
        if ($programId > 0) {
            $stmt->bindValue($bindIndex++, $programId, PDO::PARAM_INT);
        }
        $stmt->bindValue($bindIndex++, $limit, PDO::PARAM_STR);
        $stmt->bindValue($bindIndex++, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findAllPendingByCampusId(
    int $limit, 
    int $offset, 
    string $search, 
    string $sortColumn, 
    string $sortOrder, 
    int $campusId
) {
    // Ensure that campusId is an integer
    $campusId = (int)$campusId;  // This ensures we handle unexpected string inputs

    $db = $this->db();

    // Define allowed columns to prevent SQL injection for sorting
    $allowedSort = ['student_id_no', 'fullname', 'submitted_at'];
    
    // Validate if the sortColumn is valid
    if (!in_array($sortColumn, $allowedSort)) {
        $sortColumn = 'student_id_no';  // Default to 'student_id_no' if invalid column
    }

    // Ensure sortOrder is either 'ASC' or 'DESC'
    $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';

    // Prepare the SQL query
    $stmt = $db->prepare("
        SELECT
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
            IF(a.is_renewal = 1, 'Renewal', 'New Application') AS application_type,
            b.name AS scholarship,
            DATE_FORMAT(a.created_at, '%Y-%m-%d') AS submitted_at
        FROM applications a
        JOIN scholarships b ON b.id = a.scholarship_id
        WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
            CONCAT_WS(' ', a.student_first_name, 
                NULLIF(a.student_middle_name, ''), 
                a.student_last_name
            ) LIKE ?) 
            AND a.status = 'Pending' 
            AND a.archived_at IS NULL 
            AND b.campus_id = ?
        ORDER BY $sortColumn $sortOrder
        LIMIT ? OFFSET ?");

    // Bind values to the prepared statement
    $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);  // Search term
    $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);  // Search term
    $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);  // Search term
    $stmt->bindValue(4, $campusId, PDO::PARAM_INT);  // Campus ID
    $stmt->bindValue(5, (int)$limit, PDO::PARAM_INT);  // Limit should be an integer
    $stmt->bindValue(6, (int)$offset, PDO::PARAM_INT);  // Offset should be an integer

    // Execute the query and return results
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function countPending(string $search, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0): int
    {
        $sql = "SELECT COUNT(a.id) as total FROM applications a JOIN scholarships b ON b.id = a.scholarship_id
                            JOIN students_masterlist d ON d.id_number = a.student_id_no
                            JOIN departments e ON e.id = d.department_id
                            JOIN programs f ON f.id = d.program_id
                WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?)
                 AND a.status = 'Pending' AND a.archived_at IS NULL";
        if ($applicationType > 0) {
            $sql .= " AND a.is_renewal = ?";
        }
        if ($scholarshipId > 0) {
            $sql .= " AND b.id = ?";
        }
        if ($campusId > 0) {
            $sql .= " AND b.campus_id = ?";
        }
        if ($departmentId > 0) {
            $sql .= " AND e.code = ?";
        }
        if ($programId > 0) {
            $sql .= " AND f.code = ?";
        }
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $bindIndex = 4;
        if ($applicationType > 0) {
            $stmt->bindValue($bindIndex++, $applicationType, PDO::PARAM_INT);
        }
        if ($scholarshipId > 0) {
            $stmt->bindValue($bindIndex++, $scholarshipId, PDO::PARAM_INT);
        }
        if ($campusId > 0) {
            $stmt->bindValue($bindIndex++, $campusId, PDO::PARAM_INT);
        }
        if ($departmentId > 0) {
            $stmt->bindValue($bindIndex++, $departmentId, PDO::PARAM_INT);
        }
        if ($programId > 0) {
            $stmt->bindValue($bindIndex++, $programId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countPendingByCampusId(string $search, $applicationType = 0, $scholarshipId = 0, $departmentId = 0, $programId = 0): int
{
    // Start the query
    $sql = "SELECT COUNT(a.id) as total FROM applications a 
            JOIN scholarships b ON b.id = a.scholarship_id
            JOIN students_masterlist d ON d.id_number = a.student_id_no
            JOIN departments e ON e.id = d.department_id
            JOIN programs f ON f.id = d.program_id
            WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                    CONCAT_WS(' ',
                        a.student_first_name, 
                        NULLIF(a.student_middle_name, ''), 
                        a.student_last_name
                    ) LIKE ?)
            AND a.status = 'Pending' AND a.archived_at IS NULL";
    
    // Apply the additional filters if provided
    if ($applicationType > 0) {
        $sql .= " AND a.is_renewal = ?";
    }
    if ($scholarshipId > 0) {
        $sql .= " AND b.id = ?";
    }
    if ($departmentId > 0) {
        $sql .= " AND e.code = ?";
    }
    if ($programId > 0) {
        $sql .= " AND f.code = ?";
    }

    // Prepare the query and bind the values
    $db = $this->db();
    $stmt = $db->prepare($sql);
    
    // Log SQL query for debugging purposes
    error_log("SQL Query: " . $sql);

    // Bind the basic search parameters
    $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);

    // Bind additional filters if present
    $bindIndex = 4;
    if ($applicationType > 0) {
        $stmt->bindValue($bindIndex++, $applicationType, PDO::PARAM_INT);
    }
    if ($scholarshipId > 0) {
        $stmt->bindValue($bindIndex++, $scholarshipId, PDO::PARAM_INT);
    }
    if ($departmentId > 0) {
        $stmt->bindValue($bindIndex++, $departmentId, PDO::PARAM_INT);
    }
    if ($programId > 0) {
        $stmt->bindValue($bindIndex++, $programId, PDO::PARAM_INT);
    }

    // Execute and fetch the result
    $stmt->execute();
    
    // Log the executed parameters for debugging
    error_log("Bindings: Search: $search, ApplicationType: $applicationType, ScholarshipId: $scholarshipId, DepartmentId: $departmentId, ProgramId: $programId");

    return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
}


    public function getStudentProfileByIdAndIsPending(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                student_id_no,
                                student_first_name,
                                student_middle_name,
                                student_last_name
                            FROM applications
                            WHERE id = :id AND status = 'Pending'");
        $stmt->bindValue(":id", $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getStudent(int $id)
    {
        $now = time();
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET status = 'Approved', approved_at = :approvedAt WHERE id = :id");
        $stmt->bindValue(":approvedAt", $now);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function approve(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET status = 'Approved', approved_at = :approvedAt WHERE id = :id");
        $stmt->bindValue(":approvedAt", date('Y-m-d H:i:s', strtotime('now')));
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function reject(int $id, string $remarks)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET status = 'Rejected', rejected_at = :rejectedAt, rejection_remarks = :remarks WHERE id = :id");
        $stmt->bindValue(":rejectedAt", date('Y-m-d H:i:s', strtotime('now')));
        $stmt->bindValue(":remarks", $remarks);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getDashboardStats()
    {
        $isCampusAdmin = session('user,role') === 'campus_admin';
        $campusId = session('user,campus_id') ?? null;
        $db = $this->db();
        $db->prepare("SET @current_semester_id = (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1)")->execute();
        if ($isCampusAdmin) {
            $stmt = $db->prepare("SELECT
                                (SELECT COUNT(id) FROM applications WHERE school_year_id = @current_semester_id AND scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId)) AS total_applications,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Approved' AND school_year_id = @current_semester_id AND scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId2)) AS approved_scholars,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Pending' AND school_year_id = @current_semester_id AND scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId3)) AS pending_applications,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Rejected' AND school_year_id = @current_semester_id AND scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId4)) AS rejected_applications
                            ");
            $stmt->bindValue(":campusId", $campusId);
            $stmt->bindValue(":campusId2", $campusId);
            $stmt->bindValue(":campusId3", $campusId);
            $stmt->bindValue(":campusId4", $campusId);
        } else {
            $stmt = $db->prepare("SELECT
                                (SELECT COUNT(id) FROM applications WHERE school_year_id = @current_semester_id) AS total_applications,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Approved' AND school_year_id = @current_semester_id) AS approved_scholars,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Pending' AND school_year_id = @current_semester_id) AS pending_applications,
                                (SELECT COUNT(id) FROM applications WHERE status = 'Rejected' AND school_year_id = @current_semester_id) AS rejected_applications
                            ");
        }
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        return $stats;
    }

    public function getTotalApprovedScholarsByCampusId(int $campusId, int $semesterId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id_number,
                                a.last_name,
                                a.first_name,
                                a.middle_name,
                                a.sex,
                                e.description program,
                                b.student_year_level yearLevel,
                                d.code department,
                                c.name scholarship,
                                c.`type` scholarshipType,
                                c.offer_type funding
                            FROM students_masterlist a
                            JOIN applications b ON b.student_id_no = a.id_number
                            JOIN scholarships c ON c.id = b.scholarship_id
                            JOIN departments d ON d.id = a.department_id
                            JOIN programs e ON e.id = a.program_id
                            WHERE b.status = 'Approved' AND a.campus_id = :campusId AND b.school_year_id = :semesterId AND a.archived_at IS NULL AND b.archived_at IS NULL
                            ORDER BY a.last_name, a.first_name, e.description, b.student_year_level, d.code");
        $stmt->bindValue(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->bindValue(":semesterId", $semesterId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalApprovedScholars(int $semesterId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id_number,
                                a.last_name,
                                a.first_name,
                                a.middle_name,
                                a.sex,
                                e.description program,
                                b.student_year_level yearLevel,
                                d.code department,
                                c.name scholarship,
                                c.`type` scholarshipType,
                                c.offer_type funding,
                                f.name campus
                            FROM students_masterlist a
                            JOIN applications b ON b.student_id_no = a.id_number
                            JOIN scholarships c ON c.id = b.scholarship_id
                            JOIN departments d ON d.id = a.department_id
                            JOIN programs e ON e.id = a.program_id
                            JOIN campuses f ON f.id = a.campus_id
                            WHERE b.status = 'Approved' AND b.school_year_id = :semesterId AND a.archived_at IS NULL AND b.archived_at IS NULL
                            ORDER BY f.name, a.last_name, a.first_name");
        $stmt->bindValue(":semesterId", $semesterId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllApprovedAcadScholars(int $semesterId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id_number,
                                a.last_name,
                                a.first_name,
                                a.middle_name,
                                a.sex,
                                e.description program,
                                b.student_year_level yearLevel,
                                d.code department,
                                c.name scholarship,
                                c.`type` scholarshipType,
                                c.offer_type funding,
                                f.name campus
                            FROM students_masterlist a
                            JOIN applications b ON b.student_id_no = a.id_number
                            JOIN scholarships c ON c.id = b.scholarship_id
                            JOIN departments d ON d.id = a.department_id
                            JOIN programs e ON e.id = a.program_id
                            JOIN campuses f ON f.id = a.campus_id
                            WHERE b.status = 'Approved' AND b.school_year_id = :semesterId AND c.type = 'Academic' AND a.archived_at IS NULL AND b.archived_at IS NULL
                            ORDER BY f.name, a.last_name, a.first_name");
        $stmt->bindValue(":semesterId", $semesterId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getAllApprovedNonAcadScholars(int $semesterId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id_number,
                                a.last_name,
                                a.first_name,
                                a.middle_name,
                                a.sex,
                                e.description program,
                                b.student_year_level yearLevel,
                                d.code department,
                                c.name scholarship,
                                c.`type` scholarshipType,
                                c.offer_type funding,
                                f.name campus
                            FROM students_masterlist a
                            JOIN applications b ON b.student_id_no = a.id_number
                            JOIN scholarships c ON c.id = b.scholarship_id
                            JOIN departments d ON d.id = a.department_id
                            JOIN programs e ON e.id = a.program_id
                            JOIN campuses f ON f.id = a.campus_id
                            WHERE b.status = 'Approved' AND b.school_year_id = :semesterId AND c.type = 'Non-Academic' AND a.archived_at IS NULL AND b.archived_at IS NULL
                            ORDER BY f.name, a.last_name, a.first_name");
        $stmt->bindValue(":semesterId", $semesterId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getMonthlyApplicationsCountByCurrentSemId()
    {
        $isCampusAdmin = session('user,role') === 'campus_admin';
        $campusId = session('user,campus_id') ?? null;
        $db = $this->db();
        $db->prepare("SET @current_semester_id = (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1)")->execute();
        if ($isCampusAdmin) {
            $stmt = $db->prepare("WITH months AS (
                                    SELECT 1 AS month UNION SELECT 2 UNION SELECT 3 UNION
                                    SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION
                                    SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION
                                    SELECT 10 UNION SELECT 11 UNION SELECT 12
                                )
                                SELECT
                                    m.month,
                                    COUNT(a.id) AS total
                                FROM months m
                                LEFT JOIN applications a ON m.month = MONTH(a.created_at) AND a.school_year_id = @current_semester_id AND a.scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId)
                                GROUP BY month
                                ORDER BY month ASC");
            $stmt->bindValue(":campusId", $campusId);
        } else {
            $stmt = $db->prepare("WITH months AS (
                                    SELECT 1 AS month UNION SELECT 2 UNION SELECT 3 UNION
                                    SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION
                                    SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION
                                    SELECT 10 UNION SELECT 11 UNION SELECT 12
                                )
                                SELECT
                                    m.month,
                                    COUNT(a.id) AS total
                                FROM months m
                                LEFT JOIN applications a ON m.month = MONTH(a.created_at) AND a.school_year_id = @current_semester_id
                                GROUP BY month
                                ORDER BY month ASC");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getApplicationsCountByStatusAndSemesterId()
    {
        $isCampusAdmin = session('user,role') === 'campus_admin';
        $campusId = session('user,campus_id') ?? null;
        $db = $this->db();
        if ($isCampusAdmin) {
            $stmt = $db->prepare("SELECT
                                    status,
                                    COUNT(id) AS total
                                FROM applications
                                WHERE school_year_id = :semesterId AND archived_at IS NULL AND scholarship_id IN (SELECT id FROM scholarships WHERE campus_id = :campusId)
                                GROUP BY status");
            $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
            $currentSemesterStmt->execute();
            $currentSemesterId = $currentSemesterStmt->fetchColumn();
            $stmt->bindValue(":semesterId", $currentSemesterId);
            $stmt->bindValue(":campusId", $campusId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        $stmt = $db->prepare("SELECT
                                status,
                                COUNT(id) AS total
                            FROM applications
                            WHERE school_year_id = :semesterId AND archived_at IS NULL
                            GROUP BY status");
        $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
        $currentSemesterStmt->execute();
        $currentSemesterId = $currentSemesterStmt->fetchColumn();
        $stmt->bindValue(":semesterId", $currentSemesterId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getApplicationsCountByTypeAndSemesterId()
    {
        $isCampusAdmin = session('user,role') === 'campus_admin';
        $campusId = session('user,campus_id') ?? null;
        $db = $this->db();
        if ($isCampusAdmin) {
            $stmt = $db->prepare("SELECT
                                    b.type,
                                    COUNT(a.id) AS total
                                FROM applications a
                                JOIN scholarships b ON b.id = a.scholarship_id
                                WHERE a.school_year_id = :semesterId AND b.campus_id = :campusId AND a.archived_at IS NULL
                                GROUP BY b.type");
            $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
            $currentSemesterStmt->execute();
            $currentSemesterId = $currentSemesterStmt->fetchColumn();
            $stmt->bindValue(":semesterId", $currentSemesterId);
            $stmt->bindValue(":campusId", $campusId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        $stmt = $db->prepare("SELECT
                                b.type,
                                COUNT(a.id) AS total
                            FROM applications a
                            JOIN scholarships b ON b.id = a.scholarship_id
                            WHERE a.school_year_id = :semesterId AND a.archived_at IS NULL
                            GROUP BY b.type");
        $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
        $currentSemesterStmt->execute();
        $currentSemesterId = $currentSemesterStmt->fetchColumn();
        $stmt->bindValue(":semesterId", $currentSemesterId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficiariesCountBySemesterIdGroupedByYearLevelAndDepartment($departmentCodes = [])
    {
        $isCampusAdmin = session('user,role') === 'campus_admin';
        $campusId = session('user,campus_id') ?? null;
        $db = $this->db();
        if ($isCampusAdmin) {
            $withDepartmentsCondition = "";
            $params = [];
            if (!empty($departmentCodes)) {
                $placeholders = [];
                foreach ($departmentCodes as $i => $code) {
                    $placeholder = ":deptCode$i";
                    $placeholders[] = $placeholder;
                    $params[$placeholder] = $code;
                }

                $withDepartmentsCondition = "AND code IN (" . implode(',', $placeholders) . ")";
            }
            $stmt = $db->prepare("WITH departments AS (
                                    SELECT d.id, d.code FROM departments d JOIN campuses c ON c.id = d.campus_id WHERE c.id = :campusId $withDepartmentsCondition
                                ),
                                year_levels AS (
                                    SELECT '1st' AS student_year_level UNION
                                    SELECT '2nd' AS student_year_level UNION
                                    SELECT '3rd' AS student_year_level UNION
                                    SELECT '4th' AS student_year_level UNION
                                    SELECT 'Graduate' AS student_year_level
                                )
                                SELECT
                                    dl.student_year_level,
                                    d.code AS department_code,
                                    COUNT(a.id) AS total
                                FROM year_levels dl
                                CROSS JOIN departments d
                                LEFT JOIN students_masterlist sml ON sml.year_level = dl.student_year_level
                                    AND sml.department_id = d.id AND sml.archived_at IS NULL
                                    AND sml.campus_id = :campusId2
                                LEFT JOIN applications a ON a.student_id_no = sml.id_number
                                    AND a.school_year_id = :semesterId
                                    AND a.status = 'Approved' AND a.archived_at IS NULL
                                GROUP BY dl.student_year_level, d.code
                                ORDER BY dl.student_year_level, d.code");
            $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
            $currentSemesterStmt->execute();
            $currentSemesterId = $currentSemesterStmt->fetchColumn();
            $stmt->bindValue(":campusId", $campusId);
            $stmt->bindValue(":campusId2", $campusId);
            $stmt->bindValue(":semesterId", $currentSemesterId);
            foreach ($params as $placeholder => $value) {
                $stmt->bindValue($placeholder, $value);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        $withDepartmentsCondition = "";
        $params = [];
        if (!empty($departmentCodes)) {
            $placeholders = [];
            foreach ($departmentCodes as $i => $code) {
                $placeholder = ":deptCode$i";
                $placeholders[] = $placeholder;
                $params[$placeholder] = $code;
            }

            $withDepartmentsCondition = "WHERE code IN (" . implode(',', $placeholders) . ")";
        }
        $stmt = $db->prepare("WITH departments AS (
                                SELECT id, code FROM departments $withDepartmentsCondition
                            ),
                            year_levels AS (
                                SELECT '1st' AS student_year_level UNION
                                SELECT '2nd' AS student_year_level UNION
                                SELECT '3rd' AS student_year_level UNION
                                SELECT '4th' AS student_year_level UNION
                                SELECT 'Graduate' AS student_year_level
                            )
                            SELECT
                                dl.student_year_level,
                                d.code AS department_code,
                                COUNT(a.id) AS total
                            FROM year_levels dl
                            CROSS JOIN departments d
                            LEFT JOIN students_masterlist sml ON sml.year_level = dl.student_year_level
                                AND sml.department_id = d.id AND sml.archived_at IS NULL
                            LEFT JOIN applications a ON a.student_id_no = sml.id_number
                                AND a.school_year_id = :semesterId
                                AND a.status = 'Approved' AND a.archived_at IS NULL
                            GROUP BY dl.student_year_level, d.code
                            ORDER BY dl.student_year_level, d.code");
        $currentSemesterStmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1 LIMIT 1");
        $currentSemesterStmt->execute();
        $currentSemesterId = $currentSemesterStmt->fetchColumn();
        $stmt->bindValue(":semesterId", $currentSemesterId);
        foreach ($params as $placeholder => $value) {
            $stmt->bindValue($placeholder, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function archiveAllPendingApplications()
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET archived_at = NOW() WHERE status = 'Pending' AND archived_at IS NULL");
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function archiveAllApprovedApplications()
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET archived_at = NOW() WHERE status = 'Approved' AND archived_at IS NULL");
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function rejectAllPendingApplications()
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE applications SET status = 'Rejected', rejection_remarks = :rejectionRemarks WHERE status = 'Pending' AND archived_at IS NULL");
        $stmt->bindValue(":rejectionRemarks", "Automatically rejected due to deadline for application submission has passed");
        $stmt->execute();
        return $stmt->rowCount();
    }
}
