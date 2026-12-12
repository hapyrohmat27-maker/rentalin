<header class="topbar">
    <button class="icon-btn" id="menuToggle" type="button" aria-label="Buka menu"><?= icon('menu', 22) ?></button>
    <div class="topbar-title"><?= e($pageTitle) ?></div>
    <div class="topbar-right">
        <span class="topbar-date"><?= e(tanggal_id(date('Y-m-d'))) ?></span>
        <span class="avatar" title="Admin">A</span>
    </div>
</header>
