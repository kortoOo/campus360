<?= $this->extend('portal/layout') ?>
<?= $this->section('content') ?>

<p class="notice <?= esc($notice[1]) ?>"><?= esc($notice[0]) ?></p>

<section class="me">
    <div class="qr-card">
        <h2 class="h2">My gate QR code</h2>
        <?php if ($schoolId): ?>
            <div id="qrBox" class="qr-box" data-qr="<?= esc($schoolId) ?>" aria-label="QR code for School ID <?= esc($schoolId) ?>"></div>
            <p class="qr-id"><?= esc($schoolId) ?></p>
            <p class="note">Show this at the gate. Brightness up helps the scanner read it.</p>
        <?php else: ?>
            <p class="note">No School ID is linked to this account. Please ask the registrar.</p>
        <?php endif; ?>
    </div>

    <div class="today">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="h2">Today</h2>
                    <p><?= esc($today[2]) ?></p>
                </div>
                <span class="badge <?= esc($today[1]) ?>"><?= esc($today[0]) ?></span>
            </div>
            <div class="stats">
                <?php foreach ($stats as [$label, $value]): ?>
                    <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<?= view('portal/table', ['table' => $recent]) ?>
<p class="more"><a href="<?= site_url('student/history') ?>">See full arrival history →</a></p>

<?= view('portal/table', ['table' => $claims]) ?>
<p class="more"><a href="<?= site_url('student/claims') ?>">See all claims →</a></p>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="<?= base_url('assets/js/student.js') ?>"></script>
<?= $this->endSection() ?>