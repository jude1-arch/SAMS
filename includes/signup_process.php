<?php
include('../includes/config.php');

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $repeat_password = trim($_POST['repeatpassword']);
    $campus_id = intval($_POST['campus_id']);

    // Basic info
    $student_number = trim($_POST['student_number']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $year_level = trim($_POST['year_level']);
    $sex = trim($_POST['sex']);
    $birthdate = $_POST['birthdate'];
    $age = intval($_POST['age']);

    // Password match check
    if ($password !== $repeat_password) {
        header("Location: ../signup_form.php?status=Password mismatch");
        exit();
    }

    // Duplicate check
    $checkQuery = $conn->prepare("SELECT * FROM accounts WHERE Username = ? OR Email = ?");
    $checkQuery->bind_param("ss", $username, $email);
    $checkQuery->execute();
    $checkResult = $checkQuery->get_result();
    if ($checkResult->num_rows > 0) {
        header("Location: ../signup_form.php?status=Username or Email already exists");
        exit();
    }
    $checkQuery->close();

    // Insert into accounts
    // $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Remove this line
$account_type = 'student';

// Insert password as plain text (not secure)
$insertAccount = $conn->prepare("INSERT INTO accounts (Username, Password, Account_type, Email, Campus_ID) VALUES (?, ?, ?, ?, ?)");
$insertAccount->bind_param("ssssi", $username, $password, $account_type, $email, $campus_id);


    if ($insertAccount->execute()) {
        $account_id = $insertAccount->insert_id;
        $insertAccount->close();

        // Insert basic info into applicants
        $insertApplicant = $conn->prepare("
            INSERT INTO applicants 
            (Account_ID, ID_Number, First_Name, Middle_Name, Last_Name, Year_Level, Sex, Birthdate, Age, Campus_ID) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insertApplicant->bind_param(
            "issssssssi",
            $account_id,
            $student_number,
            $first_name,
            $middle_name,
            $last_name,
            $year_level,
            $sex,
            $birthdate,
            $age,
            $campus_id
        );

        if ($insertApplicant->execute()) {
            header("Location: ../signup_form.php?status=Signup successful!");
        } else {
            header("Location: ../signup_form.php?status=Error saving applicant info");
        }
        $insertApplicant->close();
    } else {
        header("Location: ../signup_form.php?status=Signup failed. Try again.");
    }

    $conn->close();
} else {
    header("Location: ../signup_form.php?status=Invalid request");
    exit();
}
?>
