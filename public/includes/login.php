<?php 
ob_start();
session_start();
include('config.php');
if (isset($_SESSION['account_id'])) {
    $redirectUrl = '';
    if (!empty($_SESSION['admin'])) {
        $redirectUrl = '../admin/main.php';
    } elseif (!empty($_SESSION['student'])) {
        $redirectUrl = '../main.php';
    }

    if ($redirectUrl) {
        
        echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Duplicate Application</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'info',
                title: 'Already Logged In',
                text: 'You are already logged in. Redirecting to your dashboard...',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = '$redirectUrl';
            });
        </script>
        </body>
        </html>";
        exit();
    }
}

// Prevent cached page from showing
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

ini_set('display_errors', 1);
error_reporting(E_ALL);



if (isset($_POST['btnLogIn'])) {
    $username = trim($_POST['txtUname']);
    $pword = trim($_POST['txtPassword']);

    if (empty($username) || empty($pword)) {
        header("Location: ../index.php?status=Please input your account details!");
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM accounts WHERE Username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        $storedPassword = trim($row['Password']);
        $accountType = trim($row['Account_type']);

        if ($pword === $storedPassword) {
            $_SESSION['username']   = $row['Username'];
            $_SESSION['userid']     = $row['ID'];
            $_SESSION['useremail']  = $row['Email'];
            $_SESSION['account_id'] = $row['ID'];
            $_SESSION['campus_id']  = $row['Campus_id'];

            unset($_SESSION['admin'], $_SESSION['student']);

            if ($accountType === 'head_admin' || $accountType === 'campus_admin') {
                $_SESSION['admin'] = true;
                $_SESSION['is_head_admin'] = $accountType === 'head_admin';
                header("Location: ../admin/main.php");
            } elseif ($accountType === 'student') {
                $_SESSION['student'] = true;
                
                header("Location: ../main.php");
            } else {
                header("Location: ../index.php?status=Unknown account type!");
            }
            exit();

        } else {
            header("Location: ../index.php?status=Incorrect password!");
            exit();
        }

    } else {
        header("Location: ../index.php?status=Username not found!");
        exit();
    }

} else {
    header("Location: ../index.php?status=Form not submitted.");
    exit();
}

ob_end_flush();
?>
