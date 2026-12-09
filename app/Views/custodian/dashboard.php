<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>
<?php
$total = array_sum(array_column($uniforms, 2));
$low   = array_filter($uniforms, fn($u) => $u[2] < $u[3]);
$todo  = array_filter($renewals, fn($r) => in_array($r[6], ['Pending', 'Ready for pickup'], true));
$count = fn($s) => count(array_filter($renewals, fn($r) => $r[6] === $s));
?>
<?php if ($alertCount): ?>
<a class="banner" href="<?= site_url('custodian/alerts') ?>" role="alert">
    <h2>⚠ <?= $alertCount ?> active safety alert<?= $alertCount > 1 ? 's' : '' ?> (smoke / metal detector)</h2>
    <p>Tap to see the details and what to do.</p>
</a>
<?php endif; ?>
<p><a class="btn btn-maroon" href="<?= site_url('custodian/scan') ?>">▮▯▮ Scan items to add stock</a></p>
<section class="stats">
    <div class="stat"><span>Uniform pieces in stock</span><strong><?= $total ?></strong></div>
    <div class="stat"><span>Low / out of stock</span><strong><?= count($low) ?></strong></div>
    <div class="stat"><span>ID requests pending</span><strong><?= $count('Pending') ?></strong></div>
    <div class="stat"><span>IDs ready for pickup</span><strong><?= $count('Ready for pickup') ?></strong></div>
</section>

<section class="panel">
    <h2 class="h2">Uniforms to restock</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Item</th><th>Size</th><th>In stock</th><th>Reorder level</th></tr></thead>
        <tbody>
        <?php foreach ($low as [$item, $size, $stock, $reorder]): ?>
            <tr><td><?= esc($item) ?></td><td><?= esc($size) ?></td>
                <td><span class="badge <?= $stock === 0 ? 'bad' : 'warn' ?>"><?= $stock ?></span></td><td><?= $reorder ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="note"><a href="<?= site_url('custodian/uniforms') ?>">Open Uniform Inventory →</a></p>
</section>

<section class="panel">
    <h2 class="h2">ID renewals that need action</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Request</th><th>Student</th><th>Reason</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($todo as $r): ?>
            <tr><td><?= esc($r[0]) ?></td><td><?= esc($r[1]) ?></td><td><?= esc($r[3]) ?></td>
                <td><span class="badge <?= $r[6] === 'Pending' ? 'warn' : 'good' ?>"><?= esc($r[6]) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="note"><a href="<?= site_url('custodian/id-renewals') ?>">Open ID Renewal →</a></p>
</section>
<?= $this->endSection() ?>