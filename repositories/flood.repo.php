<?php

/**
 * Fetch or create ng flood record sa flood table
 */
function getFloodRecord(mysqli|false $conn, int $userId, string $ipAddress): array | false | null
{
    $stmt = $conn->prepare("SELECT * FROM flood WHERE User_id = ? OR IP_address = ? LIMIT 1");
    $stmt->bind_param("is", $userId, $ipAddress);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    return $result->num_rows > 0 ? $result->fetch_assoc() : null;
}

/**
 * Reset/delete ang flood record sa flood table
 */
function resetFlood(mysqli|false $conn, int $userId, string $ipAddress): bool
{
    $stmt = $conn->prepare("DELETE FROM flood WHERE User_id = ? OR IP_address = ?");
    $stmt->bind_param("is", $userId, $ipAddress);
    $stmt->execute();
    $isDeleted = $stmt->affected_rows > 0;
    $stmt->close();
    return $isDeleted;
}

/**
 * Increment ang flood count
 */
function updateFlood(mysqli|false $conn, int $floodId, string $expiresAt): bool
{
    $stmt = $conn->prepare("UPDATE flood SET Failed_count = Failed_count + 1, Expires_at = ? WHERE ID = ?");
    $stmt->bind_param("si", $expiresAt, $floodId);
    $stmt->execute();
    $isUpdated = $stmt->affected_rows > 0;
    $stmt->close();
    return $isUpdated;
}

/**
 * Create flood record
 */
function createFlood(mysqli|false $conn, int $userId, string $ipAddress, string $expiresAt): bool
{
    $stmt = $conn->prepare("INSERT INTO flood (User_id, IP_address, Failed_count, Expires_at) VALUES (?, ?, 1, ?)");
    $stmt->bind_param("iss", $userId, $ipAddress, $expiresAt);
    $stmt->execute();
    $isCreated = $stmt->affected_rows > 0;
    $stmt->close();
    return $isCreated;
}
