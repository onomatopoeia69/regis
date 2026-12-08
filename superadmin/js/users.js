
document.addEventListener('DOMContentLoaded', () => {
    const userModalElement = document.getElementById('userModal');
    const deleteModalElement = document.getElementById('deleteUserModal');

    const userModal = bootstrap.Modal.getOrCreateInstance(userModalElement);
    const deleteModal = bootstrap.Modal.getOrCreateInstance(deleteModalElement);

    const userForm = document.getElementById('userForm');
    const deleteUserForm = document.getElementById('deleteUserForm');

    const userSearch = document.getElementById('userSearch');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');

    const rows = [...document.querySelectorAll('.user-row')];

    // Reset form for creating a new user
    document.getElementById('addUserBtn').addEventListener('click', () => {
        userForm.reset();

        document.getElementById('userModalTitle').textContent = 'Add User';
        document.getElementById('saveUserBtn').innerHTML =
            '<i class="fa-solid fa-floppy-disk me-2"></i> Create User';

        document.getElementById('userId').value = '';
        document.getElementById('password').required = true;
        document.getElementById('passwordLabel').textContent = 'Password *';
        document.getElementById('passwordHelp').textContent =
            'Minimum 8 characters.';

        userForm.action = `${BASE_URL}/users/store`;

        userModal.show();
    });

    // Populate modal for editing
    document.querySelectorAll('.edit-user-btn').forEach(button => {
        button.addEventListener('click', () => {
            const data = button.dataset;

            userForm.reset();

            document.getElementById('userModalTitle').textContent = 'Edit User';
            document.getElementById('saveUserBtn').innerHTML =
                '<i class="fa-solid fa-floppy-disk me-2"></i> Save Changes';

            document.getElementById('userId').value = data.id;
            document.getElementById('firstName').value = data.firstName;
            document.getElementById('middleName').value = data.middleName;
            document.getElementById('lastName').value = data.lastName;
            document.getElementById('email').value = data.email;
            document.getElementById('username').value = data.username;
            document.getElementById('roleId').value = data.roleId;
            document.getElementById('userStatus').value = data.status;

            const password = document.getElementById('password');
            password.value = '';
            password.required = false;

            document.getElementById('passwordLabel').textContent = 'New Password';
            document.getElementById('passwordHelp').textContent =
                'Leave blank to keep the current password.';

            userForm.action = `${BASE_URL}/users/update/${data.id}`;

            userModal.show();
        });
    });

    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');

        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !isPassword);
        icon.classList.toggle('fa-eye-slash', isPassword);
    });

    // Client-side search and filtering
    function filterUsers() {
        const search = userSearch.value.trim().toLowerCase();
        const role = roleFilter.value;
        const status = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(row => {
            const matchesSearch = row.dataset.search.includes(search);
            const matchesRole = !role || row.dataset.role === role;
            const matchesStatus = !status || row.dataset.status === status;

            const visible = matchesSearch && matchesRole && matchesStatus;

            row.classList.toggle('d-none', !visible);

            if (visible) visibleCount++;
        });

        document.getElementById('visibleUserCount').textContent = visibleCount;

        document.getElementById('noUsersFound')
            .classList.toggle('d-none', visibleCount !== 0);
    }

    userSearch.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
    statusFilter.addEventListener('change', filterUsers);

    // Delete confirmation
    document.querySelectorAll('.delete-user-btn').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const name = button.dataset.name;

            document.getElementById('deleteUserName').textContent = name;
            deleteUserForm.action = `${BASE_URL}/users/delete/${id}`;

            deleteModal.show();
        });
    });

    // Client-side validation
    userForm.addEventListener('submit', event => {
        if (!userForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        userForm.classList.add('was-validated');
    });

    // Reset validation when modal closes
    userModalElement.addEventListener('hidden.bs.modal', () => {
        userForm.classList.remove('was-validated');

        const password = document.getElementById('password');
        password.type = 'password';

        const icon = document.querySelector('#togglePassword i');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    });
});