<?php
/** Shared table. Pass: $table = ['title' => ..., 'cols' => [...], 'rows' => [[...]]] */
$tones = [
    'good' => ['Arrived', 'Exited', 'Sent', 'Closed', 'Cleared by guard', 'Claimed', 'Normal', 'In stock', 'Present'],
    'warn' => ['Pending', 'Warning', 'Low stock'],
    'bad'  => ['Failed', 'Denied', 'Detected', 'Escalated to security'],
];
$tone = static function (string $v) use ($tones): string {
    foreach ($tones as $t => $words) {
        if (in_array($v, $words, true)) {
            return $t;
        }
    }
    return '';
};
?>
<section class="panel">
    <h2 class="h2"><?= esc($table['title']) ?></h2>
    <div class="table-wrap">
        <table>
            <thead><tr><?php foreach ($table['cols'] as $col): ?><th><?= esc($col) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($table['rows'] as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): $t = $tone((string) $cell); ?>
                        <td><?= $t ? '<span class="badge ' . $t . '">' . esc($cell) . '</span>' : esc($cell) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>