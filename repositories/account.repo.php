<?php

/**
 * Fetch ng isang account base sa username
 */
function getOneAccountByUsername(mysqli | false $conn, string $username): mysqli_result|false
{
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE Username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}
