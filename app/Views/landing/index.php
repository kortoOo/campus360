<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <title><?= esc($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/campus360.css') ?>">
</head>
<body>

<header class="nav" id="top">
    <a class="brand" href="#top">
        <img class="brand-logo" src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc($campus['name']) ?> seal">
        <span class="brand-text">Campus360<small><?= esc($campus['name']) ?></small></span>
    </a>
    <nav class="menu" aria-label="Main">
        <a href="#about">About</a>
        <a href="#features">Features</a>
        <a href="#safety">Safety &amp; Emergency Info</a>
        <?php if ($user): ?>
            <span class="who"><?= esc($user['name']) ?></span>
            <?php if (in_array($user['role'] ?? '', ['student', 'staff'], true)): ?>
                <a class="btn btn-outline" href="<?= site_url($user['role']) ?>">My dashboard</a>
            <?php endif; ?>
            <a class="btn btn-outline" href="<?= site_url('logout') ?>">Log out</a>
        <?php else: ?>
            <button class="btn btn-outline" data-open-auth="login">Log in</button>
            <button class="btn btn-gold" data-open-auth="register">Sign up</button>
        <?php endif; ?>
    </nav>
</header>

<main>
    <!-- HERO -->
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-copy">
                <p class="hero-school"><?= esc($campus['name']) ?></p>
                <h1><?= esc($campus['tagline']) ?></h1>
                <p class="lead"><?= esc($campus['summary']) ?></p>
                <div class="hero-actions">
                    <?php if (! $user): ?>
                        <button class="btn btn-gold" data-open-auth="register">Create an account</button>
                    <?php endif; ?>
                    <a class="btn btn-outline" href="#about">Learn about Campus360</a>
                </div>
                <div class="hero-devices">
                    <p>Powered by six connected IoT devices</p>
                    <ul>
                        <?php foreach ($devices as $d): ?><li><?= esc($d) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">
        <div class="split">
            <div>
                <h2>About Campus360</h2>
                <?php foreach ($intro as $p): ?><p><?= esc($p) ?></p><?php endforeach; ?>
            </div>
            <div class="problem">
                <h3>Problems on a typical campus</h3>
                <ul>
                    <?php foreach ($problems as $item): ?><li><?= esc($item) ?></li><?php endforeach; ?>
                </ul>
            </div>
        </div>

        <h3 class="sub-title">How it works</h3>
        <ol class="steps">
            <?php foreach ($steps as $i => [$title, $text]): ?>
                <li>
                    <span class="step-no"><?= $i + 1 ?></span>
                    <h3><?= esc($title) ?></h3>
                    <p><?= esc($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <!-- FEATURES -->
    <section class="section tint" id="features">
        <h2>Features</h2>
        <p class="sub">Six IoT devices, working together on one dashboard.</p>
        <div class="mod-cols">
            <?php foreach ($features as $group): ?>
                <div class="mod mod-<?= esc($group['class']) ?>">
                    <h3><?= esc($group['name']) ?></h3>
                    <?php foreach ($group['items'] as [$title, $text]): ?>
                        <div class="mod-item"><h4><?= esc($title) ?></h4><p><?= esc($text) ?></p></div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SAFETY & EMERGENCY INFO -->
    <section class="section" id="safety">
        <h2>Safety &amp; Emergency Info</h2>
        <p class="sub">What to do, and who to call, when it matters.</p>

        <div class="guides">
            <?php foreach ($guides as $g): ?>
                <article class="guide">
                    <h3><?= esc($g['title']) ?></h3>
                    <ul>
                        <?php foreach ($g['steps'] as $s): ?><li><?= esc($s) ?></li><?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="contacts">
            <h3>Emergency contacts</h3>
            <dl>
                <?php foreach ($contacts as [$who, $num]): ?>
                    <dt><?= esc($who) ?></dt><dd><?= esc($num) ?></dd>
                <?php endforeach; ?>
            </dl>
        </div>
    </section>
</main>

<footer class="footer">
    <span>© <?= date('Y') ?> Campus360</span>
    <span>An Integrated IoT-Based School Facility and Security Management System</span>
</footer>

<?= view('landing/partials/auth_modal') ?>

<script src="<?= base_url('assets/js/campus360.js') ?>"></script>
</body>
</html>