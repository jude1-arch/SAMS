<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class BeneficiaryRepo extends Database
{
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

    public function findAllApproved(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0)
    {
        $db = $this->db();
        $allowedSort = ['campus'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'campus';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        if ($sortColumn === 'campus') {
            $sortColumn = "c.name";
        }
        $whereClause = "(b.name LIKE ? OR a.student_id_no LIKE ? OR
                                    CONCAT_WS(' ',
                                        a.student_first_name, 
                                        NULLIF(a.student_middle_name, ''), 
                                        a.student_last_name
                                    ) LIKE ?) AND a.status = 'Approved' AND a.archived_at IS NULL";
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
    public function findAllApprovedByCampusId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $db = $this->db();
        $allowedSort = ['student_id_no'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'student_id_no';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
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
            AND a.status = 'Approved' 
            AND a.archived_at IS NULL 
            AND b.campus_id = ?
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

    public function countApproved(string $search, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0): int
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
                 AND a.status = 'Approved' AND a.archived_at IS NULL";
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

    public function countApprovedByCampusId(string $search, $applicationType = 0, $scholarshipId = 0, $campusId = 0, $departmentId = 0, $programId = 0): int
{
    $sql = "SELECT COUNT(a.id) as total 
            FROM applications a 
            JOIN scholarships b ON b.id = a.scholarship_id
            JOIN students_masterlist d ON d.id_number = a.student_id_no
            JOIN departments e ON e.id = d.department_id
            JOIN programs f ON f.id = d.program_id
            WHERE (b.name LIKE ? OR a.student_id_no LIKE ? OR
                   CONCAT_WS(' ', a.student_first_name, NULLIF(a.student_middle_name, ''), a.student_last_name) LIKE ?)
            AND a.status = 'Approved' 
            AND a.archived_at IS NULL";
    
    // Add conditions based on the parameters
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

    // Prepare and bind the parameters
    $db = $this->db();
    $stmt = $db->prepare($sql);
    
    // Binding the search value for all conditions
    $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
    
    // Bind the additional parameters if they are provided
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

    // Execute the query and return the count
    $stmt->execute();
    return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
}
}
