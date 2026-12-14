<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<section class="panel">
    <h2 class="h2">Students List</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>School ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Email Address</th>
                    <th>Parent Contact</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="10" style="text-align:center;">No students found</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                    <tr data-id="<?= esc($u['student_id']) ?>">
                        <td><?= esc($u['school_id'] ?? '-') ?></td>
                        <td><?= esc(trim(($u['first_name'] ?? '') . ' ' . ($u['middle_name'] ?? '') . ' ' . ($u['last_name'] ?? ''))) ?></td>
                        <td><?= esc($u['gender'] ?? '-') ?></td>
                        <td><?= esc($u['course'] ?? '-') ?></td>
                        <td><?= esc($u['year_level'] ?? '-') ?></td>
                        <td><?= esc($u['email'] ?? '-') ?></td>
                        <td><?= esc($u['parents_contact'] ?? '-') ?></td>
                        <td><?= esc($u['address'] ?? '-') ?></td>
                        <td>
                            <span class="status-badge <?= ($u['status'] ?? 'active') === 'active' ? 'active' : 'inactive' ?>">
                                <?= esc(ucfirst($u['status'] ?? 'active')) ?>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn-sm toggle-status" data-id="<?= esc($u['student_id']) ?>" data-table="student" data-status="<?= esc($u['status'] ?? 'active') ?>">
                                <?= ($u['status'] ?? 'active') === 'active' ? 'Deactivate' : 'Activate' ?>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
document.querySelectorAll('.toggle-status').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const table = btn.dataset.table;
        const currentStatus = btn.dataset.status;
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = newStatus === 'active' ? 'activate' : 'deactivate';

        if (confirm(`Are you sure you want to ${action} this ${table === 'student' ? 'student' : 'staff member'}?`)) {
            fetch(`<?= site_url('admin/toggle-status') ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id=${id}&table=${table}&status=${newStatus}&${csrf_token()}=${csrf_hash()}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to update status');
                }
            })
            .catch(() => alert('Network error'));
        }
    });
});
</script>

<?= $this->endSection() ?>