<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class FacultySchedule extends Model
{
    public $tableName = 'cc_schedule';
    public $primaryKey = 'id';

    /**
     * Match the user's static model calling convention.
     */
    public static function __callStatic($name, $arguments)
    {
        $instance = new self();
        return $instance->$name(...$arguments);
    }

    /**
     * Get the active school year and active semester.
     * The semester must belong to the active school year.
     */
    protected function getActiveAcademicPeriod()
    {
        $sql = "
            SELECT
                sy.id AS school_year_id,
                sy.name AS school_year,
                sem.id AS semester_id,
                sem.name AS semester
            FROM rgr_school_years sy
            INNER JOIN rgr_semesters sem
                ON sem.school_year_id = sy.id
            WHERE sy.is_active = 1
              AND sem.is_active = 1
            ORDER BY sy.id DESC, sem.id DESC
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Get the faculty's weekly timetable for the active academic period.
     * Session employee_id is matched to cc_faculty.employee_id.
     * cc_schedule.faculty_id stores cc_faculty.id, not employee_id.
     */
    protected function getWeeklySchedule($employeeId, $schoolYearId, $semesterId)
    {
        $sql = "
            SELECT
                ccs.id AS schedule_id,
                ccs.schedule_type,
                ccs.day_of_week,
                ccs.start_time,
                ccs.end_time,
                ccs.status,
                ccs.faculty_load_id,
                ccs.section_id,
                ccs.subject_id,
                ccs.room_id,
                ccs.school_year_id,
                ccs.semester_id,
                rs.code AS subject_code,
                rs.name AS subject_name,
                rs.units AS subject_units,
                sec.section_code,
                sec.grade_level,
                room.room_code,
                room.room_name,
                room.building,
                room.floor
            FROM cc_schedule ccs
            INNER JOIN cc_faculty cf
                ON cf.id = ccs.faculty_id
            LEFT JOIN rgr_subjects rs
                ON rs.id = ccs.subject_id
            LEFT JOIN cc_sections sec
                ON sec.id = ccs.section_id
            LEFT JOIN cc_room room
                ON room.id = ccs.room_id
            WHERE cf.employee_id = :employee_id
              AND ccs.school_year_id = :school_year_id
              AND ccs.semester_id = :semester_id
            ORDER BY
                FIELD(
                    ccs.day_of_week,
                    'Monday', 'Tuesday', 'Wednesday',
                    'Thursday', 'Friday', 'Saturday'
                ),
                ccs.start_time ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':employee_id', (int) $employeeId, PDO::PARAM_INT);
        $stmt->bindValue(':school_year_id', (int) $schoolYearId, PDO::PARAM_INT);
        $stmt->bindValue(':semester_id', (int) $semesterId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get summary values for the faculty schedule page.
     */
    protected function getScheduleSummary($employeeId, $schoolYearId, $semesterId)
    {
        $sql = "
            SELECT
                COUNT(CASE WHEN ccs.schedule_type = 'Class'
                           AND ccs.status <> 'Cancelled' THEN 1 END) AS total_classes,
                COUNT(DISTINCT CASE WHEN ccs.schedule_type = 'Class'
                                    AND ccs.status <> 'Cancelled'
                                    THEN ccs.subject_id END) AS total_subjects,
                COUNT(DISTINCT CASE WHEN ccs.schedule_type = 'Class'
                                    AND ccs.status <> 'Cancelled'
                                    THEN ccs.section_id END) AS total_sections,
                COUNT(DISTINCT CASE WHEN ccs.schedule_type = 'Class'
                                    AND ccs.status <> 'Cancelled'
                                    THEN ccs.day_of_week END) AS teaching_days
            FROM cc_schedule ccs
            INNER JOIN cc_faculty cf
                ON cf.id = ccs.faculty_id
            WHERE cf.employee_id = :employee_id
              AND ccs.school_year_id = :school_year_id
              AND ccs.semester_id = :semester_id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':employee_id', (int) $employeeId, PDO::PARAM_INT);
        $stmt->bindValue(':school_year_id', (int) $schoolYearId, PDO::PARAM_INT);
        $stmt->bindValue(':semester_id', (int) $semesterId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total_classes' => 0,
            'total_subjects' => 0,
            'total_sections' => 0,
            'teaching_days' => 0,
        ];
    }
}
