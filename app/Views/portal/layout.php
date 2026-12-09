<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <title><?= esc($title) ?> · Campus360 <?= esc($portal) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/campus360.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/portal.css') ?>">
</head>
<body class="admin">
<aside class="side">
    <a class="side-brand" href="<?= site_url($base) ?>">
        <img class="brand-logo" src="<?= base_url('assets/img/logo.png') ?>" alt="School seal">
        <span>Campus360<small><?= esc($portal) ?></small></span>
    </a>
    <nav aria-label="<?= esc($portal) ?>">
        <?php foreach ($nav as $item): ?>
            <?php if (isset($item['h'])): ?>
                <p class="side-h"><?= esc($item['h']) ?></p>
            <?php else: [$key, $icon, $label] = $item; ?>
                <a class="<?= $active === $key ? 'on' : '' ?>"
                   href="<?= site_url($key === 'dashboard' ? $base : $base . '/' . $key) ?>"
                   <?= $active === $key ? 'aria-current="page"' : '' ?>><span><?= $icon ?></span> <?= esc($label) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <div class="side-foot">
        <a href="<?= site_url('/') ?>">← View website</a>
        <form method="post" action="<?= site_url('logout') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="linklike">Log out</button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="top">
        <h1><?= esc($title) ?></h1>
        <div class="top-user"><span class="pill"><?= esc(ucfirst($user['role'] ?? 'user')) ?></span><span><?= esc($user['name']) ?></span></div>
    </header>
    <main class="content"><?= $this->renderSection('content') ?></main>
</div>

<div id="toast" role="status" aria-live="polite"></div>
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>