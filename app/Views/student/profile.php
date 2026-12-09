<?= $this->extend('portal/layout') ?>
<?= $this->section('content') ?>

<section class="panel">
    <h2 class="h2">Account details</h2>
    <dl class="profile">
        <?php foreach ($profile as $label => $value): ?>
            <div><dt><?= esc($label) ?></dt><dd><?= esc($value) ?></dd></div>
        <?php endforeach; ?>
    </dl>
    <p class="note">To change your details, contact the registrar’s office.</p>
</section>

<?= $this->endSection() ?>