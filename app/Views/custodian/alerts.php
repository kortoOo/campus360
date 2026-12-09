<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>
<?php
$tones = [
    'good' => ['Normal', 'Cleared by guard'],
    'warn' => ['Warning'],
    'bad'  => ['Detected', 'Escalated to security'],
];
$tone = function (string $v) use ($tones): string {
    foreach ($tones as $t => $words) { if (in_array($v, $words, true)) return $t; }
    return '';
};
$cell = fn($v) => ($t = $tone((string) $v)) ? '<span class="badge ' . $t . '">' . esc($v) . '</span>' : esc($v);
?>

<?php if ($alerts): ?>
<section class="banner" role="alert">
    <h2>⚠ <?= count($alerts) ?> active safety alert<?= count($alerts) > 1 ? 's' : '' ?></h2>
    <ul>
        <?php foreach ($alerts as [$time, $dev, $msg, $tone_]): ?>
            <li><span class="badge <?= esc($tone_) ?>"><?= esc($dev) ?></span> <?= esc($msg) ?> <time><?= esc($time) ?></time></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php else: ?>
<section class="panel"><span class="badge good">All clear</span> No active safety alerts.</section>
<?php endif; ?>

<section class="panel">
    <div class="panel-head"><h2 class="h2">🔥 Smoke sensors</h2><span class="badge <?= esc($sensors['status'][1]) ?>"><?= esc($sensors['status'][0]) ?></span></div>
    <div class="stats">
        <?php foreach ($sensors['stats'] as [$label, $value]): ?>
            <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
        <?php endforeach; ?>
    </div>
    <div class="table-wrap" style="margin-top:1rem"><table>
        <thead><tr><?php foreach ($sensors['table']['cols'] as $c): ?><th><?= esc($c) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($sensors['table']['rows'] as $row): ?>
            <tr><?php foreach ($row as $v): ?><td><?= $cell($v) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>

<section class="panel">
    <div class="panel-head"><h2 class="h2">🛡️ Metal detector</h2><span class="badge <?= esc($detector['status'][1]) ?>"><?= esc($detector['status'][0]) ?></span></div>
    <div class="stats">
        <?php foreach ($detector['stats'] as [$label, $value]): ?>
            <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
        <?php endforeach; ?>
    </div>
    <div class="table-wrap" style="margin-top:1rem"><table>
        <thead><tr><?php foreach ($detector['table']['cols'] as $c): ?><th><?= esc($c) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($detector['table']['rows'] as $row): ?>
            <tr><?php foreach ($row as $v): ?><td><?= $cell($v) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>

<section class="panel">
    <h2 class="h2">What to do</h2>
    <div class="guides">
        <?php foreach ([$guides[0], $guides[2]] as $g): ?>
            <article class="guide"><h3><?= esc($g['title']) ?></h3>
                <ul><?php foreach ($g['steps'] as $s): ?><li><?= esc($s) ?></li><?php endforeach; ?></ul></article>
        <?php endforeach; ?>
    </div>
    <h3 class="sub-title" style="margin:1.5rem 0 .6rem;font-size:1.05rem">Emergency contacts</h3>
    <dl class="contact-list">
        <?php foreach ($contacts as [$who, $num]): ?><dt><?= esc($who) ?></dt><dd><?= esc($num) ?></dd><?php endforeach; ?>
    </dl>
    <p class="note">This page is for monitoring only. The School Administrator manages the devices.</p>
</section>

<?= $this->endSection() ?>