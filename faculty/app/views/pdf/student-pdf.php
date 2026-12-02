
<?php

$escape = static function ($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$subjectName = $subject['name'] ?? 'N/A';
$sectionCode = $section['code'] ?? 'N/A';
$schoolYearName = $schoolYear['name'] ?? 'N/A';
$semesterName = $semester['name'] ?? 'N/A';

$totalStudents = count($students);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Class Students</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .document-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .subtitle {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }

        .details {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .details td {
            padding: 7px 5px;
            border-bottom: 1px solid #ddd;
        }

        .details .label {
            font-weight: bold;
            width: 20%;
        }

        .details .value {
            width: 30%;
        }

        .summary {
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 11px;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table thead {
            display: table-header-group;
        }

        .student-table th {
            background-color: #343a40;
            color: #fff;
            padding: 9px 7px;
            text-align: left;
            font-size: 10px;
        }

        .student-table td {
            padding: 8px 7px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }

        .student-table tbody tr:nth-child(even) {
            background-color: #f5f5f5;
        }

        .center {
            text-align: center;
        }

        .status {
            text-transform: capitalize;
        }

        .no-students {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .footer {
            margin-top: 25px;
            font-size: 9px;
            color: #666;
            text-align: center;
        }

        .signature-section {
            margin-top: 50px;
            width: 100%;
        }

        .signature-section td {
            width: 50%;
            text-align: center;
            padding: 10px;
        }

        .signature-line {
            border-top: 1px solid #333;
            width: 80%;
            margin: 0 auto 5px;
        }
    </style>
</head>

<body>

    <!-- Document Header -->
    <div class="header">

        <div class="school-name">
            SCHOOL NAME
        </div>

        <div class="subtitle">
            Office of the Registrar / Faculty Department
        </div>

        <div class="document-title">
            Class Student Roster
        </div>

        <div class="subtitle">
            Official class enrollment record
        </div>

    </div>

    <!-- Class Information -->
    <table class="details">

        <tr>
            <td class="label">Subject:</td>
            <td class="value">
                <?= $escape($subjectName) ?>
            </td>

            <td class="label">Section:</td>
            <td class="value">
                <?= $escape($sectionCode) ?>
            </td>
        </tr>

        <tr>
            <td class="label">School Year:</td>
            <td class="value">
                <?= $escape($schoolYearName) ?>
            </td>

            <td class="label">Semester:</td>
            <td class="value">
                <?= $escape($semesterName) ?>
            </td>
        </tr>

        <tr>
            <td class="label">Schedule ID:</td>
            <td class="value">
                <?= (int) $schedule['id'] ?>
            </td>

            <td class="label">Date Generated:</td>
            <td class="value">
                <?= date('F d, Y') ?>
            </td>
        </tr>

    </table>

    <!-- Student Summary -->
    <div class="summary">
        Total Students: <?= $totalStudents ?>
    </div>

    <!-- Student List -->
    <table class="student-table">

        <thead>
            <tr>
                <th class="center" style="width: 7%;">No.</th>
                <th style="width: 23%;">Student Number</th>
                <th style="width: 45%;">Student Name</th>
                <th style="width: 25%;">Enrollment Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($students)): ?>

                <tr>
                    <td colspan="4" class="no-students">
                        No students are currently listed
                        in this class.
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

                    $status = ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $student['status'] ?? 'Unknown'
                        )
                    );
                    ?>

                    <tr>

                        <td class="center">
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= $escape($student['student_number'] ?? '') ?>
                        </td>

                        <td>
                            <?= $escape($fullName) ?>
                        </td>

                        <td class="status">
                            <?= $escape($status) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

    <!-- Signature Section -->
    <table class="signature-section">

        <tr>
            <td>
                <div class="signature-line"></div>
                Prepared by
            </td>

            <td>
                <div class="signature-line"></div>
                Faculty Signature
            </td>
        </tr>

    </table>

    <!-- Footer -->
    <div class="footer">
        This document was generated by the
        School Management System.
    </div>

</body>
</html>
