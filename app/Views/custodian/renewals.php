<?= $this->extend('custodian/layout') ?>
<?= $this->section('content') ?>

<section class="stats">
    <div class="stat"><span>Pending</span><strong id="cPending">–</strong></div>
    <div class="stat"><span>Approved</span><strong id="cApproved">–</strong></div>
    <div class="stat"><span>Ready for pickup</span><strong id="cReady">–</strong></div>
    <div class="stat"><span>Released</span><strong id="cReleased">–</strong></div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="h2">ID renewal requests</h2>
        <label class="filter">Show
            <select id="statusFilter">
                <option value="">All</option><option>Pending</option><option>Approved</option>
                <option>Ready for pickup</option><option>Released</option><option>Rejected</option>
            </select>
        </label>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Request</th><th>Student</th><th>School ID</th><th>Reason</th><th>Date</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
        <tbody id="renewBody">
        <?php foreach ($renewals as [$no, $name, $sid, $reason, $date, $paid, $status]): ?>
            <tr data-status="<?= esc($status) ?>" data-paid="<?= $paid ?>">
                <td><?= esc($no) ?></td><td><?= esc($name) ?></td><td><?= esc($sid) ?></td>
                <td><?= esc($reason) ?></td><td><?= esc($date) ?></td>
                <td><span class="badge <?= $paid ? 'good' : 'warn' ?>"><?= $paid ? 'Paid' : 'Unpaid' ?></span></td>
                <td class="st"></td><td class="act"></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="note">Flow: Pending → Approved → Ready for pickup → Released. Unpaid requests cannot be approved. Demo mode: changes reset on refresh.</p>
</section>
<?= $this->endSection() ?>