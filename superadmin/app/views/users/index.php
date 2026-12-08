
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$e = fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');

$stats = $stats ?? [];
$users = $users ?? [];
$roles = $roles ?? [];
?>

<?php include __DIR__ . '/../partials/sidebar.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<main class="main-content bg-light min-vh-100">
    <div class="container-fluid px-4 py-4">

        <!-- Page heading -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">User Management</h3>
                <p class="text-muted mb-0">Manage registrar system accounts and access.</p>
            </div>

            <button type="button" class="btn btn-primary" id="addUserBtn">
                <i class="fa-solid fa-user-plus me-2"></i> Add User
            </button>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible fade show">
                <?= $e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <?php
            $cards = [
                ['Total Users', 'total_users', 'users', 'primary'],
                ['Active Users', 'active_users', 'user-check', 'success'],
                ['Inactive Users', 'inactive_users', 'user-clock', 'secondary'],
                ['Suspended Users', 'suspended_users', 'user-slash', 'danger']
            ];
            ?>

            <?php foreach ($cards as [$label, $key, $icon, $color]): ?>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small"><?= $e($label) ?></div>
                                <h3 class="fw-bold mb-0">
                                    <?= (int)($stats[$key] ?? 0) ?>
                                </h3>
                            </div>
                            <div class="rounded-3 bg-<?= $color ?>-subtle text-<?= $color ?> p-3">
                                <i class="fa-solid fa-<?= $icon ?> fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- User table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-5">
                        <h6 class="fw-bold mb-0">System Users</h6>
                        <small class="text-muted">View and manage registered accounts</small>
                    </div>

                    <div class="col-lg-7">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fa-solid fa-search text-muted"></i>
                                    </span>
                                    <input type="search" id="userSearch"
                                           class="form-control"
                                           placeholder="Search users...">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <select id="roleFilter" class="form-select">
                                    <option value="">All roles</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= (int)$role['role_id'] ?>">
                                            <?= $e($role['role_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select id="statusFilter" class="form-select">
                                    <option value="">All statuses</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">User</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="usersTableBody">
                    <?php foreach ($users as $user): ?>
                        <?php
                        $fullName = trim(
                            $user['first_name'] . ' ' .
                            ($user['middle_name'] ?? '') . ' ' .
                            $user['last_name']
                        );

                        $statusColor = match ($user['status']) {
                            'active' => 'success',
                            'inactive' => 'secondary',
                            'suspended' => 'danger',
                            default => 'secondary'
                        };
                        ?>

                        <tr class="user-row"
                            data-search="<?= $e(strtolower($fullName . ' ' . $user['username'] . ' ' . $user['email'])) ?>"
                            data-role="<?= (int)$user['role_id'] ?>"
                            data-status="<?= $e($user['status']) ?>">

                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary
                                                d-flex align-items-center justify-content-center"
                                         style="width:40px;height:40px;">
                                        <span class="fw-bold">
                                            <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= $e($fullName) ?></div>
                                        <small class="text-muted">ID: <?= (int)$user['id'] ?></small>
                                    </div>
                                </div>
                            </td>

                            <td><?= $e($user['username']) ?></td>
                            <td><?= $e($user['email']) ?></td>

                            <td>
                                <span class="badge bg-primary-subtle text-primary">
                                    <?= $e($user['role_name'] ?? 'No role') ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-<?= $statusColor ?>-subtle text-<?= $statusColor ?>">
                                    <?= ucfirst($e($user['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= !empty($user['last_login'])
                                    ? $e(date('M d, Y h:i A', strtotime($user['last_login'])))
                                    : '<span class="text-muted">Never</span>' ?>
                            </td>

                            <td class="text-end pe-3">
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary edit-user-btn"
                                    title="Edit user"
                                    data-id="<?= (int)$user['id'] ?>"
                                    data-first-name="<?= $e($user['first_name']) ?>"
                                    data-middle-name="<?= $e($user['middle_name']) ?>"
                                    data-last-name="<?= $e($user['last_name']) ?>"
                                    data-email="<?= $e($user['email']) ?>"
                                    data-username="<?= $e($user['username']) ?>"
                                    data-role-id="<?= (int)$user['role_id'] ?>"
                                    data-status="<?= $e($user['status']) ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-outline-danger delete-user-btn"
                                    title="Delete user"
                                    data-id="<?= (int)$user['id'] ?>"
                                    data-name="<?= $e($fullName) ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <tr id="noUsersFound" class="<?= empty($users) ? '' : 'd-none' ?>">
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fa-solid fa-users-slash fs-2 d-block mb-2"></i>
                            No users found.
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white text-muted small">
                Displaying <span id="visibleUserCount"><?= count($users) ?></span>
                of <?= count($users) ?> user(s)
            </div>
        </div>
    </div>
</main>

<!-- Add / Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="userForm" method="POST" action="<?= BASE_URL ?>/users/store">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="userModalTitle">Add User</h5>
                        <small class="text-muted">Enter the account information below.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="userId">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" id="firstName"
                                   class="form-control" required maxlength="100">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" id="middleName"
                                   class="form-control" maxlength="100">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" id="lastName"
                                   class="form-control" required maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email"
                                   class="form-control" required maxlength="150">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" id="username"
                                   class="form-control" required maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" id="passwordLabel">Password *</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                       class="form-control" minlength="8"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button"
                                        id="togglePassword">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted" id="passwordHelp">
                                Minimum 8 characters.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Role *</label>
                            <select name="role_id" id="roleId" class="form-select" required>
                                <option value="">Select role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= (int)$role['role_id'] ?>">
                                        <?= $e($role['role_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Account Status *</label>
                            <select name="status" id="userStatus" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveUserBtn">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <form id="deleteUserForm" method="POST">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-circle-exclamation fa-3x"></i>
                    </div>
                    <h5 class="fw-bold">Delete User?</h5>
                    <p class="text-muted mb-0">
                        Are you sure you want to delete
                        <strong id="deleteUserName"></strong>?
                    </p>
                    <p class="small text-danger mt-2">This action cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0">
                    <button type="button" class="btn btn-light border"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        Delete User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>
<script src="<?= BASE_URL ?>/js/users.js"></script>

<?php include __DIR__ . '/../partials/footer.php'; ?>