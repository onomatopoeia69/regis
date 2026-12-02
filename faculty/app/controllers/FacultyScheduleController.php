<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\FacultySchedule;

class FacultyScheduleController extends Controller
{
    public function index()
    {
        // Get logged-in faculty information.
        $employeeId = Session::get('employee_id');
        $employeeName = Session::get('faculty_username');

        // Prepare faculty name and initials.
        $parts = explode(' ', trim($employeeName ?? 'Faculty'));

        $firstName = $parts[0] ?? 'Faculty';
        $firstTwo = strtoupper(substr($firstName, 0, 2));

        // Common data passed to the view.
        $data = [
            'name' => $firstName,
            'first_two' => $firstTwo,
            'period' => null,
            'schedules' => [],
            'summary' => [],
            'scheduleError' => null,
        ];

        // Check faculty session.
        if (empty($employeeId)) {

            http_response_code(401);

            $data['scheduleError'] =
                'Your faculty session could not be identified. Please log in again.';

            $this->render('/schedule', $data);
            return;
        }

        // Get active academic period.
        $period = FacultySchedule::getActiveAcademicPeriod();

        if (!$period) {

            $data['scheduleError'] =
                'There is no active school year and semester configured.';

            $this->render('/schedule', $data);
            return;
        }

        // Get faculty weekly schedule.
        $schedules = FacultySchedule::getWeeklySchedule(
            $employeeId,
            $period['school_year_id'],
            $period['semester_id']
        );

        // Get schedule summary.
        $summary = FacultySchedule::getScheduleSummary(
            $employeeId,
            $period['school_year_id'],
            $period['semester_id']
        );

        // Update view data.
        $data['period'] = $period;
        $data['schedules'] = $schedules;
        $data['summary'] = $summary;

        // Render view.
        $this->render('/schedule', $data);
    }
}
