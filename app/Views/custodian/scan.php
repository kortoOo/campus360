<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>

<section class="panel scan-box">
    <div class="scan-icon" aria-hidden="true">▮▯▮▮▯▮</div>
    <h2>Scan items to add stock</h2>
    <p>Every scan adds <strong>1 piece</strong> to the Uniform Inventory automatically. The scanner types the code and presses Enter; nothing else to click.</p>
    <form id="scanForm" autocomplete="off">
        <input id="scanInput" class="scan-input" type="text" placeholder="Waiting for scan…" aria-label="Barcode" autofocus>
    </form>
    <div id="scanResult" class="scan-result" role="status" aria-live="polite">Ready. Scan the first item.</div>

    <!-- Shown only for a barcode the system has never seen. Filled in once, then the item is known forever. -->
    <form id="registerForm" class="toolbar reg" hidden>
        <label>Item name<input name="item" required maxlength="40" placeholder="Ex. Polo shirt"></label>
        <label>Size<select name="size"><option>S</option><option selected>M</option><option>L</option><option>XL</option><option>XXL</option></select></label>
        <label>Reorder level<input name="reorder" type="number" min="0" value="10"></label>
        <label>Pieces to add<input name="stock" type="number" min="0" value="1"></label>
        <button class="btn btn-maroon" type="submit">Register &amp; add</button>
        <button class="btn-sm" type="button" id="regCancel">Cancel</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="h2">Scanned in this session <span id="scanCount" class="badge good">0</span></h2>
        <a class="btn-sm" href="<?= site_url('custodian/uniforms') ?>">View inventory →</a>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Time</th><th>Item</th><th>Size</th><th>Added</th><th>Now in stock</th></tr></thead>
        <tbody id="scanLog"><tr class="empty"><td colspan="5">Nothing scanned yet.</td></tr></tbody>
    </table></div>
</section>

<?= $this->endSection() ?>