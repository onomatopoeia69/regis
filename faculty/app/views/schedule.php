<?php

$name = $name ?? 'Faculty';
$first_two = $first_two ?? 'FA';

$period = $period ?? null;
$schedules = $schedules ?? [];
$summary = $summary ?? [];
$scheduleError = $scheduleError ?? null;

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$formatTime = static function ($time): string {
    return !empty($time) ? date('h:i A', strtotime($time)) : '--:--';
};

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$groupedSchedules = array_fill_keys($days, []);

foreach ($schedules as $schedule) {
    $day = $schedule['day_of_week'] ?? '';
    if (isset($groupedSchedules[$day])) {
        $groupedSchedules[$day][] = $schedule;
    }
}


?>

<?php include __DIR__ .'/partials/sidebar.php'; ?>

<?php include __DIR__ .'/partials/header.php'; ?>

<main class="main-content bg-light pb-5">
    <div class="container-fluid px-4">

        <div class="py-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">My Class Schedule</h1>
                <p class="text-muted small mb-0">Your weekly teaching timetable for the active academic period.</p>
            </div>

            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Schedule
            </button>
        </div>

        <?php if ($scheduleError): ?>
            <div class="alert alert-warning" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $e($scheduleError) ?>
            </div>
        <?php endif; ?>

        <?php if ($period): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-2">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Academic Period</div>
                        <div class="fw-bold fs-5">
                            <?= $e($period['school_year']) ?> - <?= $e($period['semester']) ?>
                        </div>
                    </div>
                    <span class="badge bg-success align-self-md-center px-3 py-2">Active Period</span>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <?php
            $cards = [
                ['label' => 'Class Sessions', 'value' => $summary['total_classes'] ?? 0, 'icon' => 'fa-chalkboard-teacher', 'color' => 'primary'],
                ['label' => 'Subjects', 'value' => $summary['total_subjects'] ?? 0, 'icon' => 'fa-book', 'color' => 'info'],
                ['label' => 'Sections', 'value' => $summary['total_sections'] ?? 0, 'icon' => 'fa-users', 'color' => 'success'],
                ['label' => 'Teaching Days', 'value' => $summary['teaching_days'] ?? 0, 'icon' => 'fa-calendar-week', 'color' => 'warning'],
            ];
            ?>
            <?php foreach ($cards as $card): ?>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 border-start border-<?= $e($card['color']) ?> border-4 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-bold text-<?= $e($card['color']) ?> text-uppercase mb-1"><?= $e($card['label']) ?></div>
                                    <div class="h4 mb-0 fw-bold text-dark"><?= number_format((int) $card['value']) ?></div>
                                </div>
                                <i class="fas <?= $e($card['icon']) ?> fa-2x text-secondary opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold text-primary">Weekly Timetable</h6>
                    <small class="text-muted">Classes and break periods assigned to you</small>
                </div>
                <span class="badge bg-light text-dark border"><?= count($schedules) ?> schedule entries</span>
            </div>

            <div class="card-body">
                <?php if (empty($schedules)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h6 class="fw-bold">No schedule found</h6>
                        <p class="text-muted small mb-0">You do not have any schedule entries for the active school year and semester.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($days as $day): ?>
                            <div class="col-12 col-lg-6 col-xxl-4">
                                <div class="border rounded h-100">
                                    <div class="bg-light border-bottom px-3 py-2 d-flex justify-content-between align-items-center">
                                        <span class="fw-bold"><?= $e($day) ?></span>
                                        <span class="badge bg-secondary"><?= count($groupedSchedules[$day]) ?></span>
                                    </div>

                                    <div class="p-3">
                                        <?php if (empty($groupedSchedules[$day])): ?>
                                            <div class="text-muted small text-center py-3">No classes scheduled</div>
                                        <?php else: ?>
                                            <?php foreach ($groupedSchedules[$day] as $item): ?>
                                                <?php
                                                $isBreak = ($item['schedule_type'] ?? '') === 'Break Time';
                                                $isCancelled = ($item['status'] ?? '') === 'Cancelled';
                                                $panelClass = $isBreak ? 'border-warning bg-warning bg-opacity-10' : ($isCancelled ? 'border-danger bg-danger bg-opacity-10' : 'border-primary bg-primary bg-opacity-10');
                                                ?>
                                                <div class="border-start border-4 <?= $panelClass ?> rounded p-3 mb-3">
                                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                                        <div class="fw-bold small">
                                                            <?= $e($formatTime($item['start_time'] ?? null)) ?>
                                                            <span class="text-muted">to</span>
                                                            <?= $e($formatTime($item['end_time'] ?? null)) ?>
                                                        </div>
                                                        <span class="badge <?= $isBreak ? 'bg-warning text-dark' : ($isCancelled ? 'bg-danger' : (($item['status'] ?? '') === 'Completed' ? 'bg-success' : 'bg-primary')) ?>">
                                                            <?= $e($item['status'] ?? 'Scheduled') ?>
                                                        </span>
                                                    </div>

                                                    <?php if ($isBreak): ?>
                                                        <div class="fw-bold">Break Time</div>
                                                    <?php else: ?>
                                                        <div class="fw-bold mb-1">
                                                            <?= $e($item['subject_code'] ?? 'Subject TBA') ?>
                                                            <?php if (!empty($item['subject_name'])): ?>
                                                                - <?= $e($item['subject_name']) ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="small text-muted mb-1">
                                                            <i class="fas fa-users me-1"></i><?= $e($item['section_code'] ?? 'Section TBA') ?>
                                                            <?php if (!empty($item['grade_level'])): ?>
                                                                <span class="mx-1">·</span><?= $e($item['grade_level']) ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fas fa-door-open me-1"></i>
                                                            <?= $e($item['room_code'] ?? 'Room TBA') ?>
                                                            <?php if (!empty($item['building'])): ?>
                                                                <span class="mx-1">·</span><?= $e($item['building']) ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="alert alert-info small mb-4">
            <i class="fas fa-info-circle me-2"></i>
            This page displays the timetable assigned to the currently logged-in faculty member. Schedule changes must be made by the authorized scheduling or registrar staff.
        </div>

    </div>
</main>

<style>
@media print {
    .sidebar, .main-header, header, footer, .btn, .no-print { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; background: #fff !important; }
    .container-fluid { padding: 0 !important; }
    .card { box-shadow: none !important; break-inside: avoid; }
    body { background: #fff !important; }
}
</style>

<?php include __DIR__ . '/partials/footer.php'; ?>
