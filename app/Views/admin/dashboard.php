<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<section class="stats">
    <div class="stat"><span>Devices online</span><strong>6 / 6</strong></div>
    <div class="stat"><span>Students on campus</span><strong>791</strong></div>
    <div class="stat"><span>Open alerts</span><strong><?= count($alerts) ?></strong></div>
    <div class="stat"><span>Low-stock uniforms</span><strong>3</strong></div>
</section>

<section>
    <h2 class="h2">Devices</h2>
    <div class="dev-grid">
        <?php foreach ($devices as $slug => $d): ?>
            <a class="dev-card" href="<?= site_url('admin/' . $slug) ?>">
                <div class="dev-head"><span class="dev-icon"><?= $d['icon'] ?></span><span class="badge <?= esc($d['status'][1]) ?>"><?= esc($d['status'][0]) ?></span></div>
                <h3><?= esc($d['short']) ?></h3>
                <p><?= esc($d['stats'][0][0]) ?>: <strong><?= esc($d['stats'][0][1]) ?></strong></p>
                <span class="dev-link">Monitor &amp; manage →</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2 class="h2">Recent alerts</h2>
    <ul class="alerts">
        <?php foreach ($alerts as [$time, $dev, $msg, $tone, $slug]): ?>
            <li><span class="badge <?= esc($tone) ?>"><?= esc($dev) ?></span>
                <span class="alert-msg"><?= esc($msg) ?></span>
                <time><?= esc($time) ?></time>
                <a href="<?= site_url('admin/' . $slug) ?>">View</a></li>
        <?php endforeach; ?>
    </ul>
</section>

<?= $this->endSection() ?>