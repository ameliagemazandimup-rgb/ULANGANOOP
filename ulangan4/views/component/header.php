<?php
$cdn = 'https://cdn.' . 'jsdelivr.net/npm/';
$bsCss = $cdn . 'bootstrap@5.3.3/dist/css/bootstrap.min.css';
$biCss = $cdn . 'bootstrap-icons@1.11.3/font/bootstrap-icons.min.css';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= defined('APP_NAME') ? APP_NAME : 'Klinik Amelia' ?></title>
    <link rel="stylesheet" href="<?= $bsCss ?>">
    <link rel="stylesheet" href="<?= $biCss ?>">
</head>
<body class="bg-light">
