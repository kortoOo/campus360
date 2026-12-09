<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>

<p><a class="btn btn-maroon" href="<?= site_url('custodian/scan') ?>">▮▯▮ Scan items to add stock</a></p>

<section class="stats">
    <div class="stat"><span>Pieces in stock</span><strong id="statTotal">–</strong></div>
    <div class="stat"><span>Item / size lines</span><strong id="statLines">–</strong></div>
    <div class="stat"><span>Low stock</span><strong id="statLow">–</strong></div>
    <div class="stat"><span>Out of stock</span><strong id="statOut">–</strong></div>
</section>

<section class="panel">
    <h2 class="h2">Add uniform item</h2>
    <form id="addForm" class="toolbar">
        <label>Item<input name="item" required maxlength="40" placeholder="Ex. Polo shirt"></label>
        <label>Barcode (optional)<input name="barcode" maxlength="40" placeholder="Scan or type"></label>
        <label>Size<select name="size"><option>S</option><option selected>M</option><option>L</option><option>XL</option><option>XXL</option></select></label>
        <label>Quantity<input name="stock" type="number" min="0" value="10" required></label>
        <label>Reorder level<input name="reorder" type="number" min="0" value="10" required></label>
        <button class="btn btn-maroon" type="submit">Add item</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="h2">Stock levels</h2>
        <input id="search" class="search" type="search" placeholder="Search item or size" aria-label="Search uniforms">
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Item</th><th>Size</th><th>Barcode</th><th>In stock</th><th>Reorder level</th><th>Status</th><th>Adjust</th></tr></thead>
        <tbody id="stockBody" data-item-url="<?= site_url('custodian/item') ?>">
        <?php foreach ($uniforms as [$item, $size, $stock, $reorder, $barcode]): ?>
            <tr data-stock="<?= $stock ?>" data-reorder="<?= $reorder ?>" data-code="<?= esc($barcode) ?>">
                <td><?= esc($item) ?></td><td><?= esc($size) ?></td>
                <td><a href="<?= site_url('custodian/item/' . rawurlencode($barcode)) ?>"><?= esc($barcode) ?></a></td>
                <td class="n"><?= $stock ?></td><td><?= $reorder ?></td>
                <td class="st"></td>
                <td class="qty"><button type="button" class="btn-sm" data-adj="-1" aria-label="Issue one">−</button>
                    <button type="button" class="btn-sm" data-adj="1" aria-label="Receive one">+</button>
                    <button type="button" class="btn-sm" data-adj="10">+10</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="note">Demo mode: changes are kept on this page only and reset when you refresh.</p>
</section>

<section class="panel">
    <h2 class="h2">Recent movements</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>When</th><th>Item</th><th>Movement</th><th>Qty</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach ($movements as [$when, $item, $move, $qty, $note]): ?>
            <tr><td><?= esc($when) ?></td><td><?= esc($item) ?></td>
                <td><span class="badge <?= $move === 'Received' ? 'good' : 'info' ?>"><?= esc($move) ?></span></td>
                <td><?= $qty ?></td><td><?= esc($note) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?= $this->endSection() ?>