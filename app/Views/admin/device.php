<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php
$tones = [
    'good' => ['Arrived', 'Exited', 'Sent', 'Closed', 'Cleared by guard', 'Claimed', 'Normal', 'In stock'],
    'warn' => ['Pending', 'Warning', 'Low stock'],
    'bad'  => ['Failed', 'Denied', 'Detected', 'Escalated to security'],
];
$tone = function (string $v) use ($tones): string {
    foreach ($tones as $t => $words) { if (in_array($v, $words, true)) return $t; }
    return '';
};
?>

<section class="panel">
    <div class="panel-head">
        <p><?= esc($device['blurb']) ?></p>
        <span id="statusBadge" class="badge <?= esc($device['status'][1]) ?>"><?= esc($device['status'][0]) ?></span>
    </div>
    <div class="stats">
        <?php foreach ($device['stats'] as [$label, $value]): ?>
            <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel">
    <h2 class="h2">Manage</h2>
    <div class="controls">
        <?php foreach ($device['controls'] as $c): ?>
            <button type="button" class="btn btn-maroon <?= esc($c[2] ?? '') ?>"
                    data-msg="<?= esc($c[1]) ?>"
                    <?php if (! empty($c[3])): ?>data-status="<?= esc($c[3]) ?>" data-tone="<?= esc($c[4] ?? 'good') ?>"<?php endif; ?>>
                <?= esc($c[0]) ?>
            </button>
        <?php endforeach; ?>
    </div>
    <p class="note">Demo mode: these buttons show a confirmation only and do not control a real device yet.</p>
</section>

<section class="panel">
    <h2 class="h2"><?= esc($device['table']['title']) ?></h2>
    <div class="table-wrap">
        <table>
            <thead><tr><?php foreach ($device['table']['cols'] as $col): ?><th><?= esc($col) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($device['table']['rows'] as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): $t = $tone($cell); ?>
                        <td><?= $t ? '<span class="badge ' . $t . '">' . esc($cell) . '</span>' : esc($cell) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?= $this->endSection() ?>