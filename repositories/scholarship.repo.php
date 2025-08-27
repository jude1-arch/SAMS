<?php
require_once BASE_PATH . '/helpers/query-with-optional-filter.php';
function getAllScholarships(mysqli $conn, array $filters): array
{
    return queryWithFilter($conn, "SELECT scholarships.*, c.Campus FROM scholarships LEFT JOIN campuses as c ON scholarships.Campus_ID = c.ID", $filters);
}

function getOneScholarshipByID(mysqli $conn, $id, $campus_id)
{
    $stmt = $conn->prepare("SELECT * FROM scholarships WHERE ID = ? AND Campus_ID = ? LIMIT 1");
    $stmt->execute([$id, $campus_id]);
    $result = $stmt->get_result();
    $stmt->close();
    return $result->fetch_assoc();
}

function getNumberOfScholarshipDuplicate(mysqli $conn, $campus_id, $name, $type, $scholarshipId = -1)
{
    if ($scholarshipId == -1) {
        $stmt = $conn->prepare("SELECT COUNT(ID) as ctr FROM scholarships WHERE Campus_ID = ? AND Scholarship_type = ? AND Type = ?");
        $stmt->execute([$campus_id, $name, $type]);
    } else {
        $stmt = $conn->prepare("SELECT COUNT(ID) as ctr FROM scholarships WHERE Campus_ID = ? AND Scholarship_type = ? AND Type = ? AND ID <> ?");
        $stmt->execute([$campus_id, $name, $type, $scholarshipId]);
    }
    $result = $stmt->get_result();
    $stmt->close();
    return $result->fetch_column();
}

function createOneScholarship(
    mysqli $conn,
    $scholarship_type,
    $description,
    $details,
    $deadline,
    $amount,
    $sponsor,
    $required_document,
    $type,
    $renewable,
    $exclusive,
    $campus_id,
    $offer_type
) {
    $stmt = $conn->prepare("INSERT INTO scholarships 
        (Scholarship_type, Scholarship_description, Details, Deadline, Amount, Sponsor, required_document, Type, Renewable, Exclusive, Campus_ID, Status, Offer_Type) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active', ?)");
    $insert = $stmt->execute(
        [
            $scholarship_type,
            $description,
            $details,
            $deadline,
            $amount,
            $sponsor,
            $required_document,
            $type,
            $renewable,
            $exclusive,
            $campus_id,
            $offer_type
        ]
    );
    $stmt->close();
    return $insert;
}

function updateScholarship(
    mysqli $conn,
    $scholarship_type,
    $description,
    $details,
    $deadline,
    $amount,
    $sponsor,
    $required_document,
    $type,
    $renewable,
    $exclusive,
    $offer_type,
    $sid
) {
    $stmt = $conn->prepare("UPDATE scholarships SET
        Scholarship_type = ?, Scholarship_description = ?, Details = ?, Deadline = ?, Amount = ?, Sponsor = ?, required_document = ?, Type = ?, Renewable = ?, Exclusive = ?, Offer_Type = ?
        WHERE ID = ?");
    $stmt->execute(
        [
            $scholarship_type,
            $description,
            $details,
            $deadline,
            $amount,
            $sponsor,
            $required_document,
            $type,
            $renewable,
            $exclusive,
            $offer_type,
            $sid
        ]
    );
    $isDataChanged = $stmt->affected_rows;
    $stmt->close();
    return $isDataChanged;
}

function updateOneScholarshipStatus(mysqli $conn, $sid, $status)
{
    $stmt = $conn->prepare("UPDATE scholarships SET Status = ? WHERE ID = ?");
    $stmt->execute([$status, $sid]);
    $isDataChanged = $stmt->affected_rows;
    $stmt->close();
    return $isDataChanged;
}

function deleteOneScholarship(mysqli $conn, $sid)
{
    $stmt = $conn->prepare("DELETE FROM scholarships WHERE ID = ?");
    $stmt->execute([$sid]);
    $isDeleted = $stmt->affected_rows;
    $stmt->close();
    return $isDeleted;
}
