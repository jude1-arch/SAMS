<?php
$backLink = "javascript:history.back()";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | <?= getenv("APP_NAME") ?></title>
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE_URL ?>/favicon-16x16.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/apple-touch-icon.png">
    <link rel="manifest" href="<?= BASE_URL ?>/site.webmanifest">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f8f8f8;
            padding: 50px;
            height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .error {
            font-size: 100px;
            color: #a52a2a;
        }

        .message {
            font-size: 18px;
            width: 100%;
            max-width: 500px;
        }

        a {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 20px;
            background: rgb(13, 110, 253);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>