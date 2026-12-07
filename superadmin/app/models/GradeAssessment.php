<?php

namespace App\Models;

use App\Core\Model;
use PDO;
use Exception;

class GradeAssessment extends Model
{
    protected $tableName = 'rgr_grade_submissions';
    protected $primaryKey = 'id';

    /**
     * Get submission information.
     */
    protected function getSubmission(int $submissionId): ?array
    {
        $sql = "
            SELECT
                gs.id AS submission_id,
                gs.schedule_id,
                gs.status,
                gs.submitted_at,
                gs.verified_at,
                gs.remarks,

                cs.day_of_week,
                cs.start_time,
                cs.end_time,

                rs.code,
                rs.name,

                sec.section_code,

                sy.name,
                sem.name

            FROM rgr_grade_submissions gs

            INNER JOIN cc_schedule cs
                ON cs.id = gs.schedule_id

            LEFT JOIN rgr_subjects rs
                ON rs.id = cs.subject_id

            LEFT JOIN cc_sections sec
                ON sec.id = cs.section_id

            LEFT JOIN rgr_school_years sy
                ON sy.id = cs.school_year_id

            LEFT JOIN rgr_semesters sem
                ON sem.id = cs.semester_id

            WHERE gs.id = ?
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$submissionId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Get all student grades for this submission.
     */
    protected function getSubmissionGrades(int $submissionId): array
    {
        $sql = "
            SELECT
                e.enrollment_id,
                st.student_id,
                st.student_number,

                CONCAT_WS(
                    ' ',
                    a.first_name,
                    a.middle_name,
                    a.surname
                ) AS student_name,

                g.id AS grade_id,
                g.prelim,
                g.midterm,
                g.finals,
                g.final_grade,
                g.remarks AS grade_remarks,
                g.status AS grade_status

            FROM rgr_grade_submissions gs

            INNER JOIN enr_enrollments e
                ON e.schedule_id = gs.schedule_id

            INNER JOIN enr_students st
                ON st.student_id = e.student_id

            INNER JOIN enr_applicants a
                ON a.applicant_id = st.applicant_id

            LEFT JOIN rgr_grades g
                ON g.enrollment_id = e.enrollment_id

            WHERE gs.id = ?

            ORDER BY st.student_number ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$submissionId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get assessment history.
     */
    protected function getAssessmentHistory(int $submissionId): array
    {
        $sql = "
            SELECT
                h.*,
                u.first_name,
                u.last_name,
                u.username

            FROM rgr_grade_assessment_history h

            LEFT JOIN rgr_users u
                ON u.id = h.assessed_by

            WHERE h.submission_id = ?

            ORDER BY h.assessed_at DESC, h.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$submissionId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Verify or return a submitted grade submission.
     */
    protected function assess(
        int $submissionId,
        int $assessedBy,
        string $action,
        ?string $remarks
    ): bool {

        if (!in_array($action, ['verified', 'returned'], true)) {
            throw new Exception('Invalid assessment action.');
        }

        if ($action === 'returned' && trim($remarks ?? '') === '') {
            throw new Exception('Please provide a reason for returning the grades.');
        }

        $this->pdo->beginTransaction();

        try {

            // Lock submission to prevent simultaneous assessment.
            $stmt = $this->pdo->prepare("
                SELECT id, status
                FROM rgr_grade_submissions
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->execute([$submissionId]);
            $submission = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$submission) {
                throw new Exception('Grade submission not found.');
            }

            $previousStatus = $submission['status'];

            if ($previousStatus !== 'submitted') {
                throw new Exception(
                    'Only submitted grade records can be assessed.'
                );
            }

            // Update submission.
            $newStatus = $action;

            $stmt = $this->pdo->prepare("
                UPDATE rgr_grade_submissions
                SET
                    status = ?,
                    remarks = ?,
                    verified_at = CASE
                        WHEN ? = 'verified' THEN NOW()
                        ELSE NULL
                    END,
                    updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([
                $newStatus,
                $remarks,
                $newStatus,
                $submissionId
            ]);

            // Update student grade status only when verified.
            if ($action === 'verified') {

                $stmt = $this->pdo->prepare("
                    UPDATE rgr_grades g

                    INNER JOIN enr_enrollments e
                        ON e.enrollment_id = g.enrollment_id

                    INNER JOIN rgr_grade_submissions gs
                        ON gs.schedule_id = e.schedule_id

                    SET g.status = 'verified'

                    WHERE gs.id = ?
                ");

                $stmt->execute([$submissionId]);
            }

            // Record assessment history.
            $stmt = $this->pdo->prepare("
                INSERT INTO rgr_grade_assessment_history (
                    submission_id,
                    assessed_by,
                    action,
                    previous_status,
                    new_status,
                    remarks
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $submissionId,
                $assessedBy,
                $action,
                $previousStatus,
                $newStatus,
                $remarks
            ]);

            $this->pdo->commit();

            return true;

        } catch (Exception $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    
     public static function __callStatic($name, $arguments)
    {
            $instance = new self();     
            return $instance->$name(...$arguments);
    }
}
