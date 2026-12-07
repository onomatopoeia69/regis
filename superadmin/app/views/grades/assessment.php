
<?php include __DIR__ . '/../partials/sidebar.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<?php
$e = fn($value) => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$status = $submission['status'] ?? 'draft';

$statusClass = match ($status) {
    'verified' => 'success',
    'returned' => 'warning',
    'submitted' => 'primary',
    default => 'secondary'
};

$totalStudents = count($grades);

$missingGrades = 0;

foreach ($grades as $grade) {
    if (
        $grade['prelim'] === null ||
        $grade['midterm'] === null ||
        $grade['finals'] === null ||
        $grade['final_grade'] === null
    ) {
        $missingGrades++;
    }
}
?>

<main class="main-content">

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">Grade Assessment</h4>
                <p class="text-muted mb-0">
                    Review and assess faculty-submitted grades.
                </p>
            </div>

            <a href="<?= BASE_URL ?>/grade-submissions"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $e($success) ?>
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $e($error) ?>
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Submission Information -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">

                    <h6 class="fw-bold mb-0">
                        Submission Information
                    </h6>

                    <span class="badge text-bg-<?= $statusClass ?>">
                        <?= ucfirst($e($status)) ?>
                    </span>

                </div>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="text-muted small">Submission ID</div>
                        <div class="fw-semibold">
                            #<?= $e($submission['submission_id']) ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Subject</div>
                        <div class="fw-semibold">
                            <?= $e($submission['code']) ?>
                            - <?= $e($submission['name']) ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Section</div>
                        <div class="fw-semibold">
                            <?= $e($submission['section_code']) ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">School Year</div>
                        <div class="fw-semibold">
                            <?= $e($submission['name']) ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Semester</div>
                        <div class="fw-semibold">
                            <?= $e($submission['name']) ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Submitted At</div>
                        <div class="fw-semibold">
                            <?= $e($submission['submitted_at']) ?>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Summary -->
        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Students</div>
                        <h3 class="fw-bold mb-0">
                            <?= $totalStudents ?>
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">
                            Students with Missing Grades
                        </div>
                        <h3 class="fw-bold mb-0 <?= $missingGrades > 0 ? 'text-danger' : 'text-success' ?>">
                            <?= $missingGrades ?>
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        <!-- Student Grades -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Submitted Student Grades</h6>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student Number</th>
                                <th>Student Name</th>
                                <th>Prelim</th>
                                <th>Midterm</th>
                                <th>Finals</th>
                                <th>Final Grade</th>
                                <th>Remarks</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (empty($grades)): ?>

                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    No student grades found.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($grades as $index => $grade): ?>

                                <?php
                                $hasMissing =
                                    $grade['prelim'] === null ||
                                    $grade['midterm'] === null ||
                                    $grade['finals'] === null ||
                                    $grade['final_grade'] === null;
                                ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= $e($grade['student_number']) ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= $e($grade['student_name']) ?>
                                    </td>

                                    <td><?= $e($grade['prelim'] ?? '-') ?></td>

                                    <td><?= $e($grade['midterm'] ?? '-') ?></td>

                                    <td><?= $e($grade['finals'] ?? '-') ?></td>

                                    <td class="fw-bold">
                                        <?= $e($grade['final_grade'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= ucfirst($e($grade['grade_remarks'] ?? '-')) ?>
                                    </td>

                                    <td>
                                        <?php if ($hasMissing): ?>
                                            <span class="badge text-bg-danger">
                                                Incomplete
                                            </span>
                                        <?php else: ?>
                                            <span class="badge text-bg-success">
                                                Complete
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

        <!-- Registrar Assessment -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Registrar Assessment</h6>
            </div>

            <div class="card-body">

                <?php if ($status === 'submitted'): ?>

                    <form method="POST"
                          action="<?= BASE_URL ?>/grade-assessment/<?= (int) $submission['submission_id'] ?>/assess"
                          id="assessmentForm">

                        <div class="mb-3">

                            <label for="remarks" class="form-label fw-semibold">
                                Assessment Remarks
                            </label>

                            <textarea
                                name="remarks"
                                id="remarks"
                                class="form-control"
                                rows="4"
                                placeholder="Enter remarks or reason for returning the grades..."
                            ></textarea>

                            <div class="form-text">
                                Remarks are required when returning a submission.
                            </div>

                        </div>

                        <?php if ($missingGrades > 0): ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                There are <?= $missingGrades ?> student records
                                with missing grades. Review these records before
                                verifying the submission.
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-end gap-2">

                            <button type="submit"
                                    name="action"
                                    value="returned"
                                    class="btn btn-warning"
                                    id="returnBtn">

                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Return for Correction

                            </button>

                            <button type="submit"
                                    name="action"
                                    value="verified"
                                    class="btn btn-success"
                                    id="verifyBtn">

                                <i class="bi bi-check-circle me-1"></i>
                                Verify Grades

                            </button>

                        </div>

                    </form>

                <?php else: ?>

                    <div class="alert alert-info mb-0">
                        This submission is currently
                        <strong><?= $e($status) ?></strong>.
                        It cannot be assessed again in its current state.
                    </div>

                    <?php if (!empty($submission['remarks'])): ?>
                        <div class="mt-3">
                            <div class="fw-semibold mb-1">Previous Remarks</div>
                            <p class="text-muted mb-0">
                                <?= nl2br($e($submission['remarks'])) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        </div>

        <!-- Assessment History -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Assessment History
                </h6>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Assessed By</th>
                                <th>Action</th>
                                <th>Previous Status</th>
                                <th>New Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (empty($history)): ?>

                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No assessment history yet.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($history as $item): ?>

                                <tr>

                                    <td>
                                        <?= $e($item['assessed_at']) ?>
                                    </td>

                                    <td>
                                        <?= $e(trim(
                                            ($item['first_name'] ?? '') . ' ' .
                                            ($item['last_name'] ?? '')
                                        ) ?: ($item['username'] ?? 'Unknown')) ?>
                                    </td>

                                    <td>
                                        <span class="badge text-bg-<?= $item['action'] === 'verified' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($e($item['action'])) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= ucfirst($e($item['previous_status'])) ?>
                                    </td>

                                    <td>
                                        <?= ucfirst($e($item['new_status'])) ?>
                                    </td>

                                    <td>
                                        <?= nl2br($e($item['remarks'] ?? '-')) ?>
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

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('assessmentForm');

    if (!form) return;

    const remarks = document.getElementById('remarks');

    const returnBtn = document.getElementById('returnBtn');

    const verifyBtn = document.getElementById('verifyBtn');

    returnBtn.addEventListener('click', function (event) {

        if (!remarks.value.trim()) {
            event.preventDefault();
            alert('Please provide a reason for returning this submission.');
            remarks.focus();
            return;
        }

        if (!confirm('Are you sure you want to return this grade submission?')) {
            event.preventDefault();
        }
    });

    verifyBtn.addEventListener('click', function (event) {

        if (!confirm('Are you sure you want to verify this grade submission?')) {
            event.preventDefault();
        }
    });

});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
