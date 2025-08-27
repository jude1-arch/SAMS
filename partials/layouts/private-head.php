<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE_URL ?>/favicon-16x16.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/apple-touch-icon.png">
    <link rel="manifest" href="<?= BASE_URL ?>/site.webmanifest">

    <title><?= join(" | ", array_filter([$title ?? null, APP_NAME])) ?></title>

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <link href="<?= BASE_URL ?>/assets/style.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/custom.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <script src="<?= BASE_URL ?>/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
</head>

<body class="sb-nav-fixed">