<?php

namespace Core\Repositories;

use Core\Database;
use Exception;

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
            return $db->lastInsertId();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
