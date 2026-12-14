<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<section class="stats">
    <div class="stat"><span>Devices online</span><strong>6 / 6</strong></div>
    <div class="stat"><span>Students on campus</span><strong>0</strong></div>
    <div class="stat"><span>Open alerts</span><strong><?= count($alerts) ?></strong></div>
    <div class="stat"><span>Low-stock uniforms</span><strong>0</strong></div>
</section>

<section>
    <h2 class="h2">Devices</h2>
    <div class="dev-grid">
        <?php foreach ($devices as $slug => $d): ?>
            <a class="dev-card" href="<?= site_url('admin/' . $slug) ?>">
                <div class="dev-head">
                    <span class="dev-icon">
                        <?php if($slug === 'qr-arrival'): ?>
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><rect x="7" y="7" width="3" height="3"/><rect x="14" y="7" width="3" height="3"/><rect x="7" y="14" width="3" height="3"/><path d="M14 14h3v3h-3z"/></svg>
                        <?php elseif($slug === 'entrance-barrier'): ?>
                            <svg viewBox="0 0 24 24"><path d="M5 22V10"/><path d="M19 22V10"/><path d="M2 10h20"/><path d="M20 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/><path d="M4 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/></svg>
                        <?php elseif($slug === 'metal-detector'): ?>
                            <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
                        <?php elseif($slug === 'rfid-claiming'): ?>
                            <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <?php elseif($slug === 'fire-smoke'): ?>
                            <svg viewBox="0 0 24 24"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.292 1-3a2.5 2.5 0 0 0 2.5 2.5Z"/></svg>
                        <?php elseif($slug === 'uniform-inventory'): ?>
                            <svg viewBox="0 0 24 24"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                        <?php else: ?>
                            <?= $d['icon'] ?>
                        <?php endif; ?>
                    </span>
                    <span class="badge <?= esc($d['status'][1]) ?>"><?= esc($d['status'][0]) ?></span>
                </div>
                <h3><?= esc($d['short']) ?></h3>
                <p><?= esc($d['stats'][0][0]) ?>: <strong><?= esc($d['stats'][0][1]) ?></strong></p>
                <span class="dev-link">Monitor &amp; manage →</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2 class="h2">Recent alerts</h2>
    <?php if (empty($alerts)): ?>
        <p class="note">No open alerts.</p>
    <?php else: ?>
        <ul class="alerts">
            <?php foreach ($alerts as [$time, $dev, $msg, $tone, $slug]): ?>
                <li><span class="badge <?= esc($tone) ?>"><?= esc($dev) ?></span>
                    <span class="alert-msg"><?= esc($msg) ?></span>
                    <time><?= esc($time) ?></time>
                    <a href="<?= site_url('admin/' . $slug) ?>">View</a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>