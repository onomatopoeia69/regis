<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class GradeSubmissions extends Model
{
    public $tableName = 'rgr_grade_submissions';
    public $primaryKey = 'id';

    protected function allRegistrarGrades($paginate = true)
    {
        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $perPage = max(1, min(100, (int)($_GET['limit'] ?? 10)));
        $page = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        $order = strtolower($_GET['order'] ?? 'desc');

        $order = in_array($order, ['asc', 'desc'], true)
            ? strtoupper($order)
            : 'DESC';

        /*
        |--------------------------------------------------------------------------
        | Search and Filters
        |--------------------------------------------------------------------------
        */

        $search = trim($_GET['search'] ?? '');

        $schoolYear = $_GET['school_year'] ?? '';
        $semester = $_GET['semester'] ?? '';
        $section = $_GET['section'] ?? '';
        $subject = $_GET['subject'] ?? '';

        $where = " WHERE 1=1 ";
        $params = [];

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {

            $where .= " AND (
                ccfac.first_name LIKE :search1
                OR ccfac.last_name LIKE :search2
                OR ccsec.section_code LIKE :search3
                OR rsub.code LIKE :search4
                OR rsub.name LIKE :search5
                OR rgs.status LIKE :search6
            )";

            $searchValue = "%{$search}%";

            $params[':search1'] = $searchValue;
            $params[':search2'] = $searchValue;
            $params[':search3'] = $searchValue;
            $params[':search4'] = $searchValue;
            $params[':search5'] = $searchValue;
            $params[':search6'] = $searchValue;
        }

        /*
        |--------------------------------------------------------------------------
        | School Year Filter
        |--------------------------------------------------------------------------
        */

        if ($schoolYear !== '') {
            $where .= " AND ccs.school_year_id = :school_year";
            $params[':school_year'] = $schoolYear;
        }

        /*
        |--------------------------------------------------------------------------
        | Semester Filter
        |--------------------------------------------------------------------------
        */

        if ($semester !== '') {
            $where .= " AND ccs.semester_id = :semester";
            $params[':semester'] = $semester;
        }

        /*
        |--------------------------------------------------------------------------
        | Section Filter
        |--------------------------------------------------------------------------
        */

        if ($section !== '') {
            $where .= " AND ccs.section_id = :section";
            $params[':section'] = $section;
        }

        /*
        |--------------------------------------------------------------------------
        | Subject Filter
        |--------------------------------------------------------------------------
        */

        if ($subject !== '') {
            $where .= " AND ccs.subject_id = :subject";
            $params[':subject'] = $subject;
        }

        /*
        |--------------------------------------------------------------------------
        | Shared JOINs
        |--------------------------------------------------------------------------
        */

        $joins = "
            FROM {$this->tableName} rgs

            INNER JOIN cc_schedule ccs
                ON ccs.id = rgs.schedule_id

            INNER JOIN cc_sections ccsec
                ON ccsec.id = ccs.section_id

            INNER JOIN cc_faculty ccfac
                ON ccfac.id = ccs.faculty_id

            INNER JOIN rgr_subjects rsub
                ON rsub.id = ccs.subject_id
        ";

        /*
        |--------------------------------------------------------------------------
        | Count Query
        |--------------------------------------------------------------------------
        */

        $countSql = "
            SELECT COUNT(*) AS total
            {$joins}
            {$where}
        ";

        $countStmt = $this->pdo->prepare($countSql);

        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value);
        }

        $countStmt->execute();

        $total = (int) $countStmt->fetchColumn();

        /*
        |--------------------------------------------------------------------------
        | Data Query
        |--------------------------------------------------------------------------
        */

        $dataSql = "
            SELECT
                rgs.id AS submission_id,
                rgs.schedule_id,
                rgs.status AS submission_status,
                rgs.created_at,

                ccfac.first_name,
                ccfac.last_name,

                ccsec.section_code AS section,

                rsub.code AS subject,
                rsub.name AS subject_name

            {$joins}

            {$where}

            ORDER BY rgs.created_at {$order}
        ";

        if ($paginate) {
            $dataSql .= " LIMIT :limit OFFSET :offset";
        }

        $dataStmt = $this->pdo->prepare($dataSql);

        foreach ($params as $key => $value) {
            $dataStmt->bindValue($key, $value);
        }

        if ($paginate) {
            $dataStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $dataStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }

        $dataStmt->execute();

        $data = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        /*
        |--------------------------------------------------------------------------
        | Return Without Pagination
        |--------------------------------------------------------------------------
        */

        if (!$paginate) {
            return $data;
        }

        /*
        |--------------------------------------------------------------------------
        | Return Paginated Results
        |--------------------------------------------------------------------------
        */

        return [
            'data' => $data,
            'total' => $total,
            'current_page' => $page,
            'last_page' => max(1, (int)ceil($total / $perPage))
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Static Method Support
    |--------------------------------------------------------------------------
    */

    public static function __callStatic($name, $arguments)
    {
        $instance = new self();

        return $instance->$name(...$arguments);
    }
}
