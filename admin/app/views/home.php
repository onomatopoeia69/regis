
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>

<?php
$totalUsers = (int) ($stats['total_users'] ?? 0);
$activeUsers = (int) ($stats['active_users'] ?? 0);
$inactiveUsers = (int) ($stats['inactive_users'] ?? 0);
$suspendedUsers = (int) ($stats['suspended_users'] ?? 0);
?>

<main class="main-content bg-light pb-5">
    <div class="container-fluid px-4">

        <!-- Dashboard Header -->
        <div class="py-4">
            <div id="dashboard-title">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">
                    Admin Dashboard
                </h1>
                <p class="text-muted small mb-0">
                    Welcome back! Here's an overview of your system users and accounts.
                </p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row g-4 mb-4">

            <!-- Total Users -->
            <div class="col-xl-3 col-md-6" id="card-1">
                <div class="card border-0 border-start border-primary border-4 shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                    Total Users
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">
                                    <?= number_format($totalUsers) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                        <small class="text-muted">Registered system accounts</small>
                    </div>
                </div>
            </div>

            <!-- Active Users -->
            <div class="col-xl-3 col-md-6" id="card-2">
                <div class="card border-0 border-start border-success border-4 shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                    Active Users
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">
                                    <?= number_format($activeUsers) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                        <small class="text-muted">Accounts currently active</small>
                    </div>
                </div>
            </div>

            <!-- Inactive Users -->
            <div class="col-xl-3 col-md-6" id="card-3">
                <div class="card border-0 border-start border-warning border-4 shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                    Inactive Users
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">
                                    <?= number_format($inactiveUsers) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                        <small class="text-muted">Inactive accounts</small>
                    </div>
                </div>
            </div>

            <!-- Suspended Users -->
            <div class="col-xl-3 col-md-6" id="card-4">
                <div class="card border-0 border-start border-danger border-4 shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                    Suspended Users
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">
                                    <?= number_format($suspendedUsers) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-slash fa-2x text-gray-300"></i>
                            </div>
                        </div>
                        <small class="text-muted">Restricted accounts</small>
                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Users + User Roles -->
        <div class="row d-flex align-items-stretch">

            <!-- Recent Users -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="m-0 fw-bold text-primary">
                                Recently Added Users
                            </h6>
                            <small class="text-muted">
                                Latest registered system accounts
                            </small>
                        </div>

                        <a href="<?= BASE_URL ?>/users"
                           class="small text-decoration-none">
                            View All Users
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">User</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Date Added</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php if (empty($recentUsers)): ?>

                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-users fa-2x mb-2"></i>
                                            <p class="mb-0">No user accounts found.</p>
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($recentUsers as $user): ?>

                                        <?php
                                        $fullName = trim(
                                            $user['first_name'] . ' ' .
                                            ($user['middle_name'] ?? '') . ' ' .
                                            $user['last_name']
                                        );

                                        $statusClass = match ($user['status']) {
                                            'active' => 'success',
                                            'inactive' => 'secondary',
                                            'suspended' => 'danger',
                                            default => 'dark'
                                        };
                                        ?>

                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-semibold">
                                                    <?= htmlspecialchars($fullName) ?>
                                                </div>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($user['email']) ?>
                                                </small>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($user['username']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($user['role_name'] ?? 'Unassigned') ?>
                                            </td>

                                            <td>
                                                <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                                    <?= htmlspecialchars(ucfirst($user['status'])) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <small class="text-muted">
                                                    <?= !empty($user['created_at'])
                                                        ? date('M d, Y', strtotime($user['created_at']))
                                                        : 'N/A' ?>
                                                </small>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Role Distribution -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            User Role Distribution
                        </h6>
                    </div>

                    <div class="card-body">

                        <?php if (empty($roles)): ?>

                            <div class="text-center text-muted py-4">
                                No roles found.
                            </div>

                        <?php else: ?>

                            <?php foreach ($roles as $role): ?>

                                <?php
                                $roleCount = (int) $role['total_users'];

                                $percentage = $totalUsers > 0
                                    ? ($roleCount / $totalUsers) * 100
                                    : 0;
                                ?>

                                <div class="mb-4">

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="fw-semibold">
                                            <?= htmlspecialchars($role['role_name']) ?>
                                        </span>

                                        <span class="text-muted">
                                            <?= $roleCount ?> users
                                        </span>
                                    </div>

                                    <div class="progress" style="height: 8px;">
                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            style="width: <?= round($percentage, 2) ?>%;"
                                            aria-valuenow="<?= round($percentage) ?>"
                                            aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                        <a href="<?= BASE_URL ?>/roles"
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-shield-alt me-1"></i>
                            Manage Roles
                        </a>

                    </div>
                </div>
            </div>

        </div>

        <!-- Account Overview + System Information -->
        <div class="row d-flex align-items-stretch">

            <!-- Account Overview -->
            <div class="col-lg-8 mb-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            Account Overview
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small mb-2">
                                        Active Accounts
                                    </div>
                                    <h4 class="fw-bold text-success mb-1">
                                        <?= number_format($activeUsers) ?>
                                    </h4>
                                    <small class="text-muted">
                                        <?= $totalUsers > 0
                                            ? round(($activeUsers / $totalUsers) * 100, 1)
                                            : 0 ?>% of all accounts
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small mb-2">
                                        Inactive Accounts
                                    </div>
                                    <h4 class="fw-bold text-secondary mb-1">
                                        <?= number_format($inactiveUsers) ?>
                                    </h4>
                                    <small class="text-muted">
                                        Accounts not currently active
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-muted small mb-2">
                                        Suspended Accounts
                                    </div>
                                    <h4 class="fw-bold text-danger mb-1">
                                        <?= number_format($suspendedUsers) ?>
                                    </h4>
                                    <small class="text-muted">
                                        Restricted system access
                                    </small>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    User Account Management
                                </h6>
                                <p class="text-muted small mb-0">
                                    Review and maintain registered accounts.
                                </p>
                            </div>

                            <a href="<?= BASE_URL ?>/users"
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-users-cog me-1"></i>
                                Manage Accounts
                            </a>
                        </div>

                    </div>
                </div>

            </div>

            <!-- System Information -->
            <div class="col-lg-4 mb-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            Administration
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="d-flex align-items-start mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                <i class="fas fa-users-cog"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    User Management
                                </h6>
                                <p class="text-muted small mb-2">
                                    Create, update, and manage system users.
                                </p>
                                <a href="<?= BASE_URL ?>/users"
                                   class="small text-decoration-none">
                                    Manage Users →
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                <i class="fas fa-user-tag"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Role Management
                                </h6>
                                <p class="text-muted small mb-2">
                                    Manage administrator and staff roles.
                                </p>
                                <a href="<?= BASE_URL ?>/roles"
                                   class="small text-decoration-none">
                                    Manage Roles →
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Access Control
                                </h6>
                                <p class="text-muted small mb-2">
                                    Review account statuses and system access.
                                </p>
                                <a href="<?= BASE_URL ?>/users"
                                   class="small text-decoration-none">
                                    Review Accounts →
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

        <!-- Quick Actions -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">
                    Quick Actions
                </h6>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <!-- Create User -->
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="<?= BASE_URL ?>/users/create"
                           class="text-decoration-none">

                            <div class="card h-100 text-center shadow-sm border-0">
                                <div class="card-body py-3">

                                    <div class="bg-light text-primary mb-2 mx-auto d-inline-block p-3 rounded-circle">
                                        <i class="fas fa-user-plus fa-lg"></i>
                                    </div>

                                    <h6 class="fw-bold mb-1 text-dark">
                                        Create User
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Register a new account
                                    </p>

                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Manage Users -->
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="<?= BASE_URL ?>/users"
                           class="text-decoration-none">

                            <div class="card h-100 text-center shadow-sm border-0">
                                <div class="card-body py-3">

                                    <div class="bg-light text-success mb-2 mx-auto d-inline-block p-3 rounded-circle">
                                        <i class="fas fa-users fa-lg"></i>
                                    </div>

                                    <h6 class="fw-bold mb-1 text-dark">
                                        Manage Users
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        View and update accounts
                                    </p>

                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Manage Roles -->
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="<?= BASE_URL ?>/roles"
                           class="text-decoration-none">

                            <div class="card h-100 text-center shadow-sm border-0">
                                <div class="card-body py-3">

                                    <div class="bg-light text-warning mb-2 mx-auto d-inline-block p-3 rounded-circle">
                                        <i class="fas fa-user-tag fa-lg"></i>
                                    </div>

                                    <h6 class="fw-bold mb-1 text-dark">
                                        Manage Roles
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Configure user roles
                                    </p>

                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Review Accounts -->
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="<?= BASE_URL ?>/users"
                           class="text-decoration-none">

                            <div class="card h-100 text-center shadow-sm border-0">
                                <div class="card-body py-3">

                                    <div class="bg-light text-danger mb-2 mx-auto d-inline-block p-3 rounded-circle">
                                        <i class="fas fa-user-shield fa-lg"></i>
                                    </div>

                                    <h6 class="fw-bold mb-1 text-dark">
                                        Review Accounts
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Check user account status
                                    </p>

                                </div>
                            </div>
                        </a>
                    </div>

                </div>

            </div>
        </div>

    </div>
</main>

<!-- Dashboard Libraries -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js"></script>

<script>
    // Dashboard animation
    if (typeof gsap !== 'undefined') {
        const tl = gsap.timeline();

        tl.from(
            ["#card-1", "#card-2", "#card-3", "#card-4"],
            {
                y: -10,
                opacity: 0,
                duration: 0.8,
                stagger: 0.2,
                ease: "power2.out"
            }
        );
    }
</script>

<!-- Driver.js (optional, retain if used for dashboard tours) -->
<script src="https://cdn.jsdelivr.net/npm/driver.js@latest/dist/driver.js.iife.js"></script>
<script src="<?= BASE_URL ?>/js/driver.js"></script>

<?php include __DIR__ . '/partials/footer.php'; ?>
