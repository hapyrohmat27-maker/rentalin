<?php
$menu = [
    'dashboard'   => ['Dashboard',   'pages/dashboard.php',            'dashboard'],
    'alat'        => ['Data Alat',   'pages/alat/index.php',           'alat'],
    'penyewaan'   => ['Penyewaan',   'pages/penyewaan/index.php',      'sewa'],
    'pengembalian'=> ['Pengembalian','pages/pengembalian/index.php',   'kembali'],
    'riwayat'     => ['Riwayat',     'pages/riwayat/index.php',        'riwayat'],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <span class="brand-mark"><?= icon('box', 20) ?></span>
        <span class="brand-name"><?= e(APP_NAME) ?></span>
    </div>
    <nav class="nav">
        <?php foreach ($menu as $kunci => [$label, $link, $ikon]): ?>
            <a href="<?= e(url($link)) ?>" class="nav-link<?= $activeMenu === $kunci ? ' active' : '' ?>">
                <?= icon($ikon) ?><span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">Mode: <?= e(APP_ENV) ?></div>
</aside>
<div class="scrim" id="scrim"></div>
