<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <title><?= esc($title) ?> · Campus360 Custodian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/campus360.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin" data-stock-url="<?= site_url('custodian/stock') ?>">
<aside class="side">
    <a class="side-brand" href="<?= site_url('custodian') ?>">
        <img class="brand-logo" src="<?= base_url('assets/img/logo.png') ?>" alt="School seal">
        <span>Campus360<small>Property Custodian</small></span>
    </a>
    <nav aria-label="Property Custodian">
        <a class="<?= $active === 'dashboard' ? 'on' : '' ?>" href="<?= site_url('custodian') ?>"><span>▤</span> Dashboard</a>

        <p class="nav-parent"><span>📦</span> Inventory Management</p>
        <a class="sub <?= $active === 'uniforms' ? 'on' : '' ?>" href="<?= site_url('custodian/uniforms') ?>">Uniform Inventory</a>

        <a class="<?= $active === 'renewals' ? 'on' : '' ?>" href="<?= site_url('custodian/id-renewals') ?>"><span>🪪</span> ID Renewal</a>
        <a class="<?= $active === 'alerts' ? 'on' : '' ?>" href="<?= site_url('custodian/alerts') ?>"><span>🚨</span> Alerts &amp; Safety
            <?php if ($alertCount): ?><em class="nav-badge"><?= $alertCount ?></em><?php endif; ?></a>
    </nav>
    <div class="side-foot">
        <a href="<?= site_url('/') ?>">← View website</a>
        <a href="<?= site_url('logout') ?>">Log out</a>
    </div>
</aside>

<div class="main">
    <header class="top">
        <h1><?= esc($title) ?></h1>
        <div class="top-user"><span class="pill">Demo account</span><span><?= esc($user['name']) ?></span></div>
    </header>
    <main class="content"><?= $this->renderSection('content') ?></main>
</div>

<div id="toast" role="status" aria-live="polite"></div>
<script src="<?= base_url('assets/js/custodian.js') ?>"></script>
</body>
</html>