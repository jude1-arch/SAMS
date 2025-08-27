<?php
if (!isset($_SESSION['username'])) {
    errorPage(403);
}
if (!session_destroy()) {
    echo "failed";
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Logged Out</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Logged Out',
            text: 'You have successfully logged out.',
            showConfirmButton: false,
            timer: 1000
        }).then(() => {
            window.location.href = '<?= BASE_URL ?>/auth/login';
        });
    </script>
</body>

</html>