<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/staff.css') ?>">

<section class="panel">
    <div class="panel-head">
        <h2 class="h2">Property Custodian</h2>
        <button type="button" class="btn-sm" id="addStaffBtn">Add New Staff</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Staff ID</th>
                    <th>Name</th>
                    <th>Contact No.</th>
                    <th>Email Address</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">No staff members found</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                    <tr data-id="<?= esc($u['staff_id']) ?>"
                        data-fname="<?= esc($u['first_name'] ?? '') ?>"
                        data-mname="<?= esc($u['middle_name'] ?? '') ?>"
                        data-lname="<?= esc($u['last_name'] ?? '') ?>"
                        data-email="<?= esc($u['email'] ?? '') ?>"
                        data-mobile="<?= esc($u['contact_number'] ?? '') ?>"
                        data-address="<?= esc($u['address'] ?? '') ?>"
                        data-status="<?= esc($u['status'] ?? 'active') ?>">
                        <td>STF-<?= str_pad((string)$u['staff_id'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td><?= esc(trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''))) ?></td>
                        <td><?= esc($u['contact_number'] ?? '-') ?></td>
                        <td><?= esc($u['email'] ?? '-') ?></td>
                        <td><?= esc($u['address'] ?? '-') ?></td>
                        <td>
                            <span class="status-badge <?= ($u['status'] ?? 'active') === 'active' ? 'active' : 'inactive' ?>">
                                <?= esc(ucfirst($u['status'] ?? 'active')) ?>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn-sm edit-staff" data-id="<?= $u['staff_id'] ?>">Update</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal -->
<div id="staffModal" class="modal" hidden>
    <div class="modal-content">
        <button type="button" class="close-modal">&times;</button>
        <h3>Property Custodian Staff</h3>
        <form action="<?= site_url('admin/staff/save') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="staffId">
            <!-- New staff fields are editable; updating existing staff has read-only constraints -->
            <div style="display:flex; gap:10px; align-items:center;">
                <label style="flex:1;">First Name: <input type="text" name="first_name" id="fName" required></label>
                <label style="flex:1;">Middle Name: <input type="text" name="middle_name" id="mName"></label>
                <label style="flex:1;">Last Name: <input type="text" name="last_name" id="lName" required></label>
            </div>
            <label>Address: <input type="text" name="address" id="address"></label>
            <label>Contact No.: <input type="text" name="contact_number" id="mobile" required></label>
            <label>Email Address: <input type="email" name="email" id="email" required></label>
            <div style="margin-top: 10px;">
                <label>Password: <input type="password" name="password" id="password"></label>
                <button type="button" class="btn-sm" style="margin-left: 5px;" onclick="togglePasswordVisibility()">Show</button>
            </div>
            <div style="margin-top: 15px;">
                <label>Status:
                    <select name="status" id="status">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </label>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-sm" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn-sm btn-maroon" style="background:var(--maroon);color:#fff;border-color:var(--maroon)">Save Staff</button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const passField = document.getElementById('password');
    const type = passField.getAttribute('type') === 'password' ? 'text' : 'password';
    passField.setAttribute('type', type);
}
</script>

<script src="<?= base_url('assets/js/staff.js') ?>"></script>

<?= $this->endSection() ?>