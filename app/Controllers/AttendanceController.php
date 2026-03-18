<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\AttendanceModel;

class AttendanceController extends BaseController
{
    public function index()
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $date = $this->request->getGet('date') ?? date('Y-m-d');

        $studentModel = new StudentModel();
        $attendanceModel = new AttendanceModel();

        // Get all students
        $students = $studentModel->findAll();

        // Get existing attendance for this date
        $existingRecords = $attendanceModel->where('date', $date)->findAll();

        // Map existing statuses by student_id
        $attendanceMap = [];
        foreach ($existingRecords as $rec) {
            $attendanceMap[$rec['student_id']] = $rec['status'];
        }

        $data = [
            'date' => $date,
            'students' => $students,
            'attendanceMap' => $attendanceMap
        ];

        return view('attendance/index', $data);
    }

    public function save()
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $date = $this->request->getPost('date');
        $attendanceData = $this->request->getPost('attendance'); // array of student_id => status

        if ($date && is_array($attendanceData)) {
            $attendanceModel = new AttendanceModel();

            // Fetch existing attendance records for the selected date
            // to figure out what needs inserting vs updating
            $existingRecords = $attendanceModel->where('date', $date)->findAll();
            $existingMap = []; // student_id => id
            foreach ($existingRecords as $rec) {
                $existingMap[$rec['student_id']] = $rec['id'];
            }

            foreach ($attendanceData as $studentId => $status) {
                if (isset($existingMap[$studentId])) {
                    // Update
                    $attendanceModel->update($existingMap[$studentId], [
                        'status' => $status
                    ]);
                } else {
                    // Insert
                    $attendanceModel->insert([
                        'student_id' => $studentId,
                        'date' => $date,
                        'status' => $status
                    ]);
                }
            }

            return redirect()->to("/attendance?date={$date}")->with('success', 'Attendance recorded successfully!');
        }

        return redirect()->back()->with('error', 'Failed to save attendance.');
    }
}
