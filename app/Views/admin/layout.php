<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · Campus360 Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        <a class="<?= $active === 'dashboard' ? 'on' : '' ?>" href="<?= site_url('admin') ?>">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            Dashboard
        </a>
        <p class="side-h">User Management</p>
        <a class="<?= $active === 'students' ? 'on' : '' ?>" href="<?= site_url('admin/students') ?>">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Students
        </a>
        <a class="<?= $active === 'staff' ? 'on' : '' ?>" href="<?= site_url('admin/staff') ?>">
            <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Property Custodian
        </a>
        <?php foreach ($groups as $key => $label): ?>
            <p class="side-h"><?= esc($label) ?></p>
            <?php foreach ($devices as $slug => $d): if ($d['group'] !== $key) continue; ?>
                <a class="<?= $active === $slug ? 'on' : '' ?>" href="<?= site_url('admin/' . $slug) ?>">
                    <?php if($slug === 'qr-arrival'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><rect x="7" y="7" width="3" height="3"/><rect x="14" y="7" width="3" height="3"/><rect x="7" y="14" width="3" height="3"/><path d="M14 14h3v3h-3z"/></svg>
                    <?php elseif($slug === 'entrance-barrier'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><path d="M5 22V10"/><path d="M19 22V10"/><path d="M2 10h20"/><path d="M20 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/><path d="M4 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/></svg>
                    <?php elseif($slug === 'metal-detector'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
                    <?php elseif($slug === 'rfid-claiming'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <?php elseif($slug === 'fire-smoke'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.292 1-3a2.5 2.5 0 0 0 2.5 2.5Z"/></svg>
                    <?php elseif($slug === 'uniform-inventory'): ?>
                        <svg class="dev-svg" viewBox="0 0 24 24"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                    <?php else: ?>
                        <span style="font-size:1.1rem;margin-right:.2rem;display:inline-block;width:1.25rem"><?= $d['icon'] ?></span>
                    <?php endif; ?>
                    <?= esc($d['short']) ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>
    <div class="side-foot">
        <a href="<?= site_url('logout') ?>">Log out</a>
    </div>
</aside>

<div class="main">
    <header class="top">
        <h1><?= esc($title) ?></h1>
        <div class="top-user"><span><?= esc($user['name']) ?></span></div>
    </header>
    <main class="content"><?= $this->renderSection('content') ?></main>
</div>

<div id="toast" role="status" aria-live="polite"></div>
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>