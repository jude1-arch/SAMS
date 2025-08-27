<?php

/**
 * Fetch lahat ng campuses
 */
function getAllCampuses(mysqli|false $conn): array
{
    $stmt = $conn->prepare("SELECT ID, Campus FROM campuses ORDER BY Campus ASC");
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result->fetch_all(MYSQLI_ASSOC);
}
