<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\GradeAssessment;
use App\Models\Employee;
use App\Models\Semester;
use App\Models\SchoolYear;
use App\Models\Subject;
use Exception;

class GradeAssessmentController extends Controller
{
  
    /**
     * Display the assessment page.
     */
    public function show(int $id): void
    {

        $user = Employee::find('1014'); 
        $semester = Semester::activeSemester();
        $schoolYear = SchoolYear::activeSchoolYear();
        $sy = SchoolYear::all();
        $subject = Subject::all();

        $submission = GradeAssessment::getSubmission($id);

        if (!$submission) {
            http_response_code(404);
            echo 'Grade submission not found.';
            return;
        }

        $grades = GradeAssessment::getSubmissionGrades($id);

        $history = GradeAssessment::getAssessmentHistory($id);

        $this->render('grades/assessment', [
            'submission' => $submission,
            'grades' => $grades,
            'history' => $history,
            'error' => $_SESSION['assessment_error'] ?? null,
            'success' => $_SESSION['assessment_success'] ?? null,
            'user' => $user,
             'semester' => $semester,
             'schoolYear' => $schoolYear,
             'sy' => $sy,
             'subject' => $subject
        ]);

        unset(
            $_SESSION['assessment_error'],
            $_SESSION['assessment_success']
        );
    }

    /**
     * Process registrar assessment.
     */
    public function assess(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        // Your existing registrar authentication session.
        $assessedBy = (int) ($_SESSION['user_id'] ?? 0);

        if ($assessedBy <= 0) {
            http_response_code(401);
            echo 'Unauthorized. Please log in again.';
            return;
        }

        $action = $_POST['action'] ?? '';
        $remarks = trim($_POST['remarks'] ?? '');

        try {

           GradeAssessment::assess(
                $id,
                $assessedBy,
                $action,
                $remarks
            );

            $_SESSION['assessment_success'] =
                $action === 'verified'
                    ? 'Grade submission successfully verified.'
                    : 'Grade submission returned for correction.';

        } catch (Exception $e) {

            $_SESSION['assessment_error'] = $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/grade-assessment/' . $id);
        exit;
    }
}
