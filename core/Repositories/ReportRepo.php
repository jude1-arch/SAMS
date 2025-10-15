<?php

namespace Core\Repositories;

use Core\Database;

class ReportRepo extends Database
{
    public function getAcademicInternationalGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'International' AND s.type = 'Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'International' AND s.type = 'Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getAcademicInhouseGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Inhouse' AND s.type = 'Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Inhouse' AND s.type = 'Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getAcademicLocalPrivateGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Local-Private' AND s.type = 'Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Local-Private' AND s.type = 'Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getAcademicLocalGovernmentGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Local-Government' AND s.type = 'Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Local-Government' AND s.type = 'Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getNonAcademicInternationalGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'International' AND s.type = 'Non-Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'International' AND s.type = 'Non-Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getNonAcademicInhouseGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Inhouse' AND s.type = 'Non-Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Inhouse' AND s.type = 'Non-Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getNonAcademicLocalPrivateGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Local-Private' AND s.type = 'Non-Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Local-Private' AND s.type = 'Non-Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }
    public function getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id)
    {

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.campus_id = ? AND s.offer_type = 'Local-Government' AND s.type = 'Non-Academic'");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT s.type, s.name, s.campus_id FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND a.status = 'Approved' AND s.offer_type = 'Local-Government' AND s.type = 'Non-Academic'");
            $stmt->execute([$id]);
        }
        return $stmt->fetchAll();
    }

    public function countAllEnrolleesByAcademicPeriod($id)
    {
        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $stmt = $this->db()->prepare("SELECT COUNT(a.id) as total FROM applications a JOIN scholarships s ON a.scholarship_id = s.id WHERE a.school_year_id = ? AND s.campus_id = ?");
            $stmt->execute([$id, $campusId]);
        } else {
            $stmt = $this->db()->prepare("SELECT COUNT(id) as total FROM applications WHERE school_year_id = ?");
            $stmt->execute([$id]);
        }
        return $stmt->fetch()->total ?? 0;
    }
}
