<?= $this->extend('portal/layout') ?>
<?= $this->section('content') ?>

<div class="guide-grid">
    <?php foreach ($guides as $g): ?>
        <section class="panel">
            <h2 class="h2"><?= esc($g['title']) ?></h2>
            <ol class="guide-steps">
                <?php foreach ($g['steps'] as $step): ?><li><?= esc($step) ?></li><?php endforeach; ?>
            </ol>
        </section>
    <?php endforeach; ?>
</div>

<?= view('portal/table', ['table' => $contacts]) ?>

<?= $this->endSection() ?>