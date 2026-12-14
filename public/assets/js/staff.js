const modal = document.getElementById('staffModal');
const addBtn = document.getElementById('addStaffBtn');

if (addBtn) {
    addBtn.addEventListener('click', () => {
        document.getElementById('staffId').value = '';
        const mId = document.getElementById('mName');
        if (mId) mId.value = '';
        document.getElementById('fName').value = '';
        document.getElementById('lName').value = '';
        document.getElementById('mobile').value = '';
        document.getElementById('email').value = '';
        document.getElementById('address').value = '';
        const passField = document.getElementById('password');
        if (passField) {
            passField.value = '';
            passField.required = true;
        }
        modal.removeAttribute('hidden');
    });
}

document.querySelectorAll('.edit-staff').forEach(btn => {
    btn.addEventListener('click', () => {
        const tr = btn.closest('tr');
        document.getElementById('staffId').value = btn.dataset.id;
        const mId = document.getElementById('mName');
        if (mId) mId.value = tr.dataset.mname || '';
        document.getElementById('fName').value = tr.dataset.fname;
        document.getElementById('lName').value = tr.dataset.lname;
        document.getElementById('mobile').value = tr.dataset.mobile;
        document.getElementById('email').value = tr.dataset.email;
        document.getElementById('address').value = tr.dataset.address;

        // Set status from row data
        const statusSelect = document.getElementById('status');
        if (statusSelect) {
            statusSelect.value = tr.dataset.status || 'active';
        }

        const passField = document.getElementById('password');
        if (passField) {
            passField.value = '';
            passField.required = false; // Optional when updating
            // Password should be editable when updating existing staff
            passField.readOnly = false;
        }
        // Set field readonly based on whether this is new or existing staff
        // Only personal info fields (text inputs, email) are read-only for existing staff
        // Password and status select remain editable
        const isNewStaff = !btn.dataset.id;
        document.querySelectorAll('#staffModal input[type="text"], #staffModal input[type="email"]').forEach(field => {
            field.readOnly = !isNewStaff;
        });
        modal.removeAttribute('hidden');
    });
});

document.querySelectorAll('.close-modal, [data-dismiss="modal"]').forEach(el => {
    el.addEventListener('click', () => {
        modal.setAttribute('hidden', '');
    });
});

window.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.setAttribute('hidden', '');
    }
});