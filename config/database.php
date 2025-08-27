<?php
$servername = DB_HOST;
$username = DB_USER;
$password = DB_PASSWORD;
$database = DB_NAME;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
define("conn", $conn);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
