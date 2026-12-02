<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Dashboard;

class HomeController extends Controller
{
    public function index()
    {
        $employeeId = Session::get('employee_id');

        $employeeName = Session::get('faculty_username');

        $parts = explode(
            ' ',
            trim($employeeName ?? 'Faculty')
        );

        $firstName = $parts[0] ?? 'Faculty';

        $firstTwo = substr($firstName, 0, 2);

        // Dashboard overview
        $dashboard = Dashboard::getOverview($employeeId);

        // Today's schedule
        $todaySchedule = Dashboard::getTodaySchedule(
            $employeeId
        );

        // Pending grades
        $pendingGrades = Dashboard::getPendingGrades(
            $employeeId
        );

        $this->render('/home', [
            'name' => $firstName,
            'first_two' => $firstTwo,

            'dashboard' => $dashboard,
            'todaySchedule' => $todaySchedule,
            'pendingGrades' => $pendingGrades
        ]);
    }
}
