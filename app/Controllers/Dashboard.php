<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\AttendanceModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $studentModel = new StudentModel();
        $attendanceModel = new AttendanceModel();

        // Top line stats
        $totalStudents = $studentModel->getTotalStudents();
        $todayStats = $attendanceModel->getTodayStats();



        // Chart Data: Students by Gender
        $genderData = $studentModel->getStudentsByGender();
        $males = 0;
        $females = 0;
        foreach ($genderData as $g) {
            if ($g['gender'] == 'Male') $males = $g['total'];
            if ($g['gender'] == 'Female') $females = $g['total'];
        }

        // Chart Data: Attendance Trend
        $trendDataRaw = $attendanceModel->getAttendanceTrend(10);
        $trendDates = [];
        $trendCounts = [];
        foreach ($trendDataRaw as $t) {
            $trendDates[] = date('M j', strtotime($t['date']));
            $trendCounts[] = $t['total_present'];
        }

        // Chart Data: Weekly Absents (Radar Chart)
        $weeklyAbsentsRaw = $attendanceModel->getWeeklyAbsents();
        // Shift array so Sun is first
        $weeklyAbsents = array_values($weeklyAbsentsRaw);

        // Top Attendants
        $topAttendants = $attendanceModel->getTopAttendants(6);
        $maxDays = 30; // Max days in our seeder logic

        $data = [
            'totalStudents' => $totalStudents,
            'presentToday'  => $todayStats['Present'] ?? 0,
            'absentToday'   => $todayStats['Absent'] ?? 0,
            'lateToday'     => $todayStats['Late'] ?? 0,

            
            'males'         => $males,
            'females'       => $females,
            'totalGenders'  => $males + $females,
            
            'trendDates'    => json_encode($trendDates),
            'trendCounts'   => json_encode($trendCounts),
            
            'weeklyAbsents' => json_encode($weeklyAbsents),
            
            'topAttendants' => $topAttendants,
            'maxDays'       => $maxDays
        ];

        return view('dashboard', $data);
    }
}