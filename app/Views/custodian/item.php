<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>

<?php if (! $item): ?>
    <section class="panel scan-box">
        <h2>No item found</h2>
        <p>The code <strong><?= esc($code) ?></strong> is not in the uniform inventory. Check the label, or add the item first.</p>
        <p><a class="btn btn-maroon" href="<?= site_url('custodian/scan') ?>">Scan items</a>
           <a class="btn-sm" href="<?= site_url('custodian/uniforms') ?>">Open inventory</a></p>
    </section>
<?php else: [$name, $size, $stock, $reorder, $barcode] = $item; ?>
    <section class="panel" id="itemBox" data-stock="<?= $stock ?>" data-reorder="<?= $reorder ?>" data-code="<?= esc($barcode) ?>">
        <div class="panel-head">
            <div>
                <h2 class="h2"><?= esc($name) ?> · Size <?= esc($size) ?></h2>
                <p class="note">Barcode: <strong><?= esc($barcode) ?></strong></p>
            </div>
            <span id="itemStatus"></span>
        </div>
        <div class="stats">
            <div class="stat"><span>In stock</span><strong id="itemStock"><?= $stock ?></strong></div>
            <div class="stat"><span>Reorder level</span><strong><?= $reorder ?></strong></div>
        </div>
        <div class="toolbar" style="margin-top:1.2rem">
            <label>Quantity<input id="qtyInput" type="number" min="1" value="1"></label>
            <button type="button" class="btn btn-maroon" data-item-act="issue">Issue to student</button>
            <button type="button" class="btn btn-maroon" data-item-act="receive">Receive stock</button>
            <a class="btn-sm" href="<?= site_url('custodian/uniforms') ?>">← Back to inventory</a>
        </div>
        <p class="note">Demo mode: changes are kept for this login session only.</p>
    </section>

    <?php if ($moves): ?>
    <section class="panel">
        <h2 class="h2">Recent movements for this item</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>When</th><th>Movement</th><th>Qty</th><th>Note</th></tr></thead>
            <tbody>
            <?php foreach ($moves as [$when, $i, $move, $qty, $note]): ?>
                <tr><td><?= esc($when) ?></td><td><span class="badge <?= $move === 'Received' ? 'good' : 'info' ?>"><?= esc($move) ?></span></td><td><?= $qty ?></td><td><?= esc($note) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>