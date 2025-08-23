<?php
session_start();

// Force pages to expire and not cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Session expired!',
                text: 'Please log in to continue.',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.location.href = '../index.php';
            });
        </script>
    </body>
    </html>
    ";
    exit();
}
?>
