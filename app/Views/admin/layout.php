<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · Campus360 Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/campus360.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin">
<aside class="side">
    <a class="side-brand" href="<?= site_url('admin') ?>">
        <img class="brand-logo" src="<?= base_url('assets/img/logo.png') ?>" alt="School seal">
        <span>Campus360<small>Administrator</small></span>
    </a>
    <nav aria-label="Administrator">
        <a class="<?= $active === 'dashboard' ? 'on' : '' ?>" href="<?= site_url('admin') ?>"><span>▤</span> Dashboard</a>
        <?php foreach ($groups as $key => $label): ?>
            <p class="side-h"><?= esc($label) ?></p>
            <?php foreach ($devices as $slug => $d): if ($d['group'] !== $key) continue; ?>
                <a class="<?= $active === $slug ? 'on' : '' ?>" href="<?= site_url('admin/' . $slug) ?>"><span><?= $d['icon'] ?></span> <?= esc($d['short']) ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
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
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>