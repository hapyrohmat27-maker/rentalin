<?php
/** Variabel dari halaman: $pageTitle, $activeMenu */
$pageTitle  = $pageTitle  ?? 'RENTALIN';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<div class="layout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="main">
        <?php require __DIR__ . '/navbar.php'; ?>
        <main class="content">
            <?php foreach (flash_ambil() as $f): ?>
                <div class="alert alert-<?= e($f['tipe']) ?>" role="alert"><?= e($f['pesan']) ?></div>
            <?php endforeach; ?>
