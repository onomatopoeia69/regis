  <?php

$students = $students ?? [];

$studentSummary = $studentSummary ?? [
    'total' => 0,
    'enrolled' => 0,
    'other' => 0
];

$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$getInitials = static function ($firstName, $lastName) {
    return strtoupper(
        substr($firstName ?? '', 0, 1) .
        substr($lastName ?? '', 0, 1)
    );
};

$getStatusBadge = static function ($status) {
    return match (strtolower($status ?? '')) {
        'enrolled' => 'success',
        'dropped' => 'danger',
        'completed' => 'primary',
        'on_leave' => 'warning',
        default => 'secondary'
    };
};

?>  
    
    <div class="tab-pane fade" id="students" role="tabpanel">

        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

            <div>
                <h5 class="fw-bold mb-1">Students</h5>
                <div class="text-muted small">
                    Students enrolled in this class
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">

                <!-- Student Count -->
             <span class="badge text-bg-primary px-3 py-2">
            <?= $studentSummary['total'] ?> Students
        </span>

            </div>

        </div>


        <!-- Summary Cards -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted small">
                                    Total Students
                                </div>

                                <h4 class="fw-bold mb-0">
                                     <?= $studentSummary['total'] ?>
                                </h4>
                            </div>

                            <i class="fa-solid fa-users fs-3 text-primary"></i>

                        </div>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted small">
                                    Enrolled
                                </div>

                                <h4 class="fw-bold mb-0">
                                    <?= $studentSummary['enrolled'] ?>
                                </h4>
                            </div>

                            <i class="fa-solid fa-user-check fs-3 text-success"></i>

                        </div>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted small">
                                    Other Status
                                </div>

                                <h4 class="fw-bold mb-0">
                                   <?= (int)$studentSummary['other'] ?>
                                </h4>
                            </div>

                            <i class="fa-solid fa-user-clock fs-3 text-warning"></i>

                        </div>

                    </div>
                </div>
            </div>

        </div>


        <!-- Student List -->
        <div class="card border-0 shadow-sm">

            <!-- Toolbar -->
            <div class="card-body border-bottom">

                <div class="row g-2">

                    <!-- Search -->
                    <div class="col-md-7">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>

                           <input
                                type="search"
                                class="form-control"
                                id="studentSearch"
                                placeholder="Search students..."
                            >
                        </div>

                    </div>


                    <!-- Status Filter -->
                    <div class="col-md-3">

                      <select class="form-select" id="studentStatusFilter">
                        <option value="">All Status</option>
                        <option value="enrolled">Enrolled</option>
                        <option value="dropped">Dropped</option>
                        <option value="completed">Completed</option>
                    </select>


                    </div>


                    <!-- Export -->
                    <div class="col-md-2">

                           <a
                            href="<?= BASE_URL ?>/class/<?= (int) $class_id ?>/students/pdf"
                            class="btn btn-outline-danger btn-sm"
                            target="_blank"
                        >

                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            Export PDF
                        </a>

                       

                     
                           

                    </div>

                </div>

            </div>


            <!-- Table -->
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0" id="studentsTable">

                    <thead class="table-light">

                        <tr>

                            <th style="width: 60px;">
                                #
                            </th>

                            <th>
                                Student No.
                            </th>

                            <th>
                                Student Name
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-end">
                                Action
                            </th>

                        </tr>

                    </thead>


                   
<tbody>

    <?php if (empty($students)): ?>

        <tr>
            <td colspan="5" class="text-center text-muted py-4">
                <i class="fa-solid fa-users fs-3 d-block mb-2"></i>
                No students enrolled in this class.
            </td>
        </tr>

    <?php else: ?>

        <?php foreach ($students as $index => $student): ?>

            <?php
                $fullName = trim(
                    ($student['first_name'] ?? '') . ' ' .
                    ($student['middle_name'] ?? '') . ' ' .
                    ($student['surname'] ?? '')
                );

                $status = strtolower($student['status'] ?? 'unknown');

                $badge = match ($status) {
                    'enrolled' => 'success',
                    'dropped' => 'danger',
                    'completed' => 'primary',
                    'on_leave' => 'warning',
                    default => 'secondary'
                };
            ?>

            <tr>

                <td class="text-muted">
                    <?= $index + 1 ?>
                </td>

                <td>
                    <span class="fw-semibold">
                        <?= $e($student['student_number'] ?? '') ?>
                    </span>
                </td>

                <td>
                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-primary-subtle text-primary
                                    d-flex align-items-center justify-content-center me-2"
                             style="width:38px;height:38px;flex-shrink:0;">

                            <?= $e(
                                strtoupper(
                                    substr($student['first_name'] ?? '', 0, 1) .
                                    substr($student['surname'] ?? '', 0, 1)
                                )
                            ) ?>

                        </div>

                        <div>
                            <div class="fw-semibold">
                                <?= $e($fullName) ?>
                            </div>

                            <small class="text-muted">
                                <?= $e($student['section_code'] ?? 'No section') ?>
                            </small>
                        </div>

                    </div>
                </td>

                <td>
                    <span class="badge text-bg-<?= $badge ?>">
                        <?= $e(ucwords(str_replace('_', ' ', $status))) ?>
                    </span>
                </td>

                <td class="text-end">
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="viewStudent(<?= (int)$student['student_id'] ?>)">
                        <i class="fa-solid fa-eye me-1"></i>
                        View
                    </button>
                </td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</tbody>



                </table>

            </div>


            <!-- Footer / Pagination -->
            <div class="card-body border-top">

               <div class="d-flex justify-content-between align-items-center mt-3">

    <small class="text-muted" id="paginationInfo">
        Showing 0 students
    </small>

    <nav>
        <ul class="pagination pagination-sm mb-0" id="pagination">
        </ul>
    </nav>

</div>

            </div>

        </div>

    </div>