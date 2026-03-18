<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table = 'attendance';

    protected $allowedFields = [
        'student_id',
        'date',
        'status'
    ];

    protected $useTimestamps = true;

    // Get today's attendance stats
    public function getTodayStats()
    {
        $date = date('Y-m-d');
        
        $stats = $this->select('status, COUNT(*) as total')
                      ->where('date', $date)
                      ->groupBy('status')
                      ->findAll();
                      
        $result = ['Present' => 0, 'Absent' => 0, 'Late' => 0];
        foreach ($stats as $stat) {
            $result[$stat['status']] = $stat['total'];
        }
        return $result;
    }

    // Get attendance trend for the last N days
    public function getAttendanceTrend($days = 10)
    {
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime("-$days days"));

        $trends = $this->select('date, COUNT(*) as total_present')
             ->whereIn('status', ['Present', 'Late']) // Both count as attended for the line chart
             ->where('date >=', $startDate)
             ->where('date <=', $endDate)
             ->groupBy('date')
             ->orderBy('date', 'DESC')
             ->limit($days)
             ->findAll();
             
        // If there are gaps in dates, the array will just skip them which is fine for the chart labels
        return array_reverse($trends); // Order chronological
    }

    // Weekly Absents by day of week
    public function getWeeklyAbsents()
    {
        // Get the past 7 days accurately
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-6 days', strtotime($endDate)));
        
        $absents = $this->select('date, COUNT(*) as total_absent')
                        ->where('status', 'Absent')
                        ->where('date >=', $startDate)
                        ->where('date <=', $endDate)
                        ->groupBy('date')
                        ->orderBy('date', 'ASC')
                        ->findAll();
                        
        $result = array_fill(0, 7, 0); // 0=Sun, 1=Mon...6=Sat
        
        foreach ($absents as $ab) {
            $dayOfWeek = date('w', strtotime($ab['date'])); // 0 (Sun) to 6 (Sat)
            $result[$dayOfWeek] = (int)$ab['total_absent'];
        }
        
        return $result;
    }

    // Top N attendants overall
    public function getTopAttendants($limit = 6)
    {
        return $this->select('students.first_name, students.last_name, COUNT(attendance.id) as presence_count')
                    ->join('students', 'students.id = attendance.student_id')
                    ->where('attendance.status !=', 'Absent')
                    ->groupBy('attendance.student_id')
                    ->orderBy('presence_count', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
