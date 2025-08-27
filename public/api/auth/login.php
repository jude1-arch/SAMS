<?php
config("database");
repository("account");
repository("flood");
helper("ip-address");
helper("flood");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['btnLogIn']) && $_POST['btnLogIn'] === 'Login') {
        $username = trim($_POST['txtUname']);
        $pword    = trim($_POST['txtPassword']);

        set_flash_message("username", $username);
        set_flash_message("password", $pword);

        if (empty($username) || empty($pword)) {
            set_flash_message("login-field-errors", [
                "username" => empty($username) ? "Username is required" : "",
                "password" => empty($pword) ? "Password is required" : ""
            ]);
            header("Location: /auth/login", true, 302);
            exit;
        }

        $ipAddress = getClientIp();
        $maxFailedAttempt    = MAX_FAILED_LOGIN_ATTEMPT;
        $failedAttemptExpires = FAILED_LOGIN_ATTEMPT_EXPIRES; // minutes

        $accountByUsername = getOneAccountByUsername(conn, $username);

        $account = $accountByUsername->num_rows === 1 ? $accountByUsername->fetch_assoc() : ["ID" => 0];
        $userId = $account["ID"];
        $flood = getFloodRecord(conn, $userId, $ipAddress);
        $lockedOut = checkLockout($flood, $maxFailedAttempt);
        if ($accountByUsername->num_rows === 1) {
            if (password_verify($pword, $account['Password'])) {
                resetFlood(conn, $userId, $ipAddress);

                $_SESSION['username']   = $account['Username'];
                $_SESSION['userid']     = $account['ID'];
                $_SESSION['useremail']  = $account['Email'];
                $_SESSION['account_id'] = $account['ID'];
                $_SESSION['campus_id']  = $account['Campus_id'];

                unset($_SESSION['admin'], $_SESSION['student']);

                if ($account['Account_type'] === 'head_admin' || $account['Account_type'] === 'campus_admin') {
                    $_SESSION['admin'] = true;
                    $_SESSION['is_head_admin'] = $account['Account_type'] === 'head_admin';
                    header("Location: /admin/dashboard");
                } elseif ($account['Account_type'] === 'student') {
                    $_SESSION['student'] = true;
                    header("Location: /");
                } else {
                    header("Location: /auth/login?status=Unknown account type!");
                }
                exit();
            } else {
                handleFlood(conn, $userId, $ipAddress, $maxFailedAttempt, $failedAttemptExpires, "Incorrect password!");
            }
        } else {
            handleFlood(conn, 0, $ipAddress, $maxFailedAttempt, $failedAttemptExpires, "Username not found!");
        }
    }
    http_response_code(400);
    exit;
} else {
    errorPage(404);
}
