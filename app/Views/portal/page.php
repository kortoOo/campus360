<?= $this->extend('portal/layout') ?>
<?= $this->section('content') ?>

<section class="panel">
    <div class="panel-head">
        <p><?= esc($page['blurb']) ?></p>
        <?php if (! empty($page['status'])): ?>
            <span id="statusBadge" class="badge <?= esc($page['status'][1]) ?>"><?= esc($page['status'][0]) ?></span>
        <?php endif; ?>
    </div>
    <?php if (! empty($page['stats'])): ?>
        <div class="stats">
            <?php foreach ($page['stats'] as [$label, $value]): ?>
                <div class="stat"><span><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (! empty($page['note'])): ?><p class="note"><?= esc($page['note']) ?></p><?php endif; ?>
</section>

<?php if (! empty($page['controls'])): ?>
<section class="panel">
    <h2 class="h2">Actions</h2>
    <div class="controls">
        <?php foreach ($page['controls'] as $c): ?>
            <button type="button" class="btn btn-maroon <?= esc($c[2] ?? '') ?>"
                    data-msg="<?= esc($c[1]) ?>"
                    <?php if (! empty($c[3])): ?>data-status="<?= esc($c[3]) ?>" data-tone="<?= esc($c[4] ?? 'good') ?>"<?php endif; ?>>
                <?= esc($c[0]) ?>
            </button>
        <?php endforeach; ?>
    </div>
    <p class="note">Demo mode: these buttons show a confirmation only and do not control a real device yet.</p>
</section>
<?php endif; ?>

<?php foreach ($page['tables'] as $table): ?>
    <?= view('portal/table', ['table' => $table]) ?>
<?php endforeach; ?>

<?= $this->endSection() ?>