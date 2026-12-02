<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Dashboard extends Model
{
    public $tableName = 'cc_schedule';
    public $primaryKey = 'id';

    public static function __callStatic($name, $arguments)
    {
        $instance = new self();

        return $instance->$name(...$arguments);
    }

    /**
     * Get faculty dashboard summary.
     * $employeeId comes from the login session.
     */
    protected function getOverview($employeeId)
    {
        $sql = "
            SELECT
                COUNT(DISTINCT s.id) AS total_classes,

                COUNT(DISTINCT s.subject_id) AS total_subjects,

                COUNT(DISTINCT e.student_id) AS total_students

            FROM cc_schedule s

            INNER JOIN cc_faculty f
                ON f.id = s.faculty_id

            INNER JOIN rgr_school_years sy
                ON sy.id = s.school_year_id

            INNER JOIN rgr_semesters sem
                ON sem.id = s.semester_id

            LEFT JOIN enr_enrollments e
                ON e.schedule_id = s.id
                AND e.enrollment_status = 'enrolled'

            WHERE f.employee_id = :employee_id

                AND sy.is_active = 1
                AND sem.is_active = 1

                AND s.schedule_type = 'Class'
                AND s.status != 'Cancelled'
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':employee_id',
            $employeeId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get faculty classes scheduled for today.
     */
    protected function getTodaySchedule($employeeId)
    {
        $today = date('l');

        $sql = "
            SELECT
                s.id AS schedule_id,
                s.start_time,
                s.end_time,
                s.day_of_week,

                sub.code AS subject_code,
                sub.name AS subject_name,

                sec.section_code,

                r.room_code,
                r.room_name

            FROM cc_schedule s

            INNER JOIN cc_faculty f
                ON f.id = s.faculty_id

            INNER JOIN rgr_school_years sy
                ON sy.id = s.school_year_id

            INNER JOIN rgr_semesters sem
                ON sem.id = s.semester_id

            LEFT JOIN rgr_subjects sub
                ON sub.id = s.subject_id

            LEFT JOIN cc_sections sec
                ON sec.id = s.section_id

            LEFT JOIN cc_room r
                ON r.id = s.room_id

            WHERE f.employee_id = :employee_id

                AND s.day_of_week = :today

                AND sy.is_active = 1
                AND sem.is_active = 1

                AND s.schedule_type = 'Class'
                AND s.status = 'Scheduled'

            ORDER BY s.start_time ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':employee_id',
            $employeeId,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':today',
            $today,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count students with incomplete or unsubmitted grades.
     */
    protected function getPendingGrades($employeeId)
    {
        $sql = "
            SELECT COUNT(*) AS pending_grades

            FROM cc_schedule s

            INNER JOIN cc_faculty f
                ON f.id = s.faculty_id

            INNER JOIN rgr_school_years sy
                ON sy.id = s.school_year_id

            INNER JOIN rgr_semesters sem
                ON sem.id = s.semester_id

            INNER JOIN enr_enrollments e
                ON e.schedule_id = s.id

            LEFT JOIN rgr_grades g
                ON g.enrollment_id = e.enrollment_id

            WHERE f.employee_id = :employee_id

                AND sy.is_active = 1
                AND sem.is_active = 1

                AND s.schedule_type = 'Class'
                AND s.status != 'Cancelled'

                AND e.enrollment_status = 'enrolled'

                AND (
                    g.id IS NULL
                    OR g.prelim IS NULL
                    OR g.midterm IS NULL
                    OR g.finals IS NULL
                    OR g.status != 'submitted'
                )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':employee_id',
            $employeeId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['pending_grades'] ?? 0);
    }
}
