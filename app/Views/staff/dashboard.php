<?= $this->extend('portal/layout') ?>
<?= $this->section('content') ?>

<section class="stats">
    <?php foreach ($stats as [$label, $value]): ?>
        <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
    <?php endforeach; ?>
</section>

<section>
    <h2 class="h2">My work</h2>
    <div class="dev-grid">
        <?php foreach ($pages as $slug => $p): ?>
            <a class="dev-card" href="<?= site_url('staff/' . $slug) ?>">
                <div class="dev-head"><span class="dev-icon"><?= $p['icon'] ?></span><span class="badge <?= esc($p['status'][1]) ?>"><?= esc($p['status'][0]) ?></span></div>
                <h3><?= esc($p['title']) ?></h3>
                <p><?= esc($p['stats'][0][0]) ?>: <strong><?= esc($p['stats'][0][1]) ?></strong></p>
                <span class="dev-link">Open →</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2 class="h2">Recent alerts</h2>
    <ul class="alerts">
        <?php foreach ($alerts as [$time, $label, $msg, $tone, $slug]): ?>
            <li><span class="badge <?= esc($tone) ?>"><?= esc($label) ?></span>
                <span class="alert-msg"><?= esc($msg) ?></span>
                <time><?= esc($time) ?></time>
                <a href="<?= site_url('staff/' . $slug) ?>">View</a></li>
        <?php endforeach; ?>
    </ul>
</section>

<?= $this->endSection() ?>