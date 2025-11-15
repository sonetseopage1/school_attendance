<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AttendanceService;

class GenerateAttendanceReport extends Command
{
    protected $signature = 'attendance:generate-report {month} {class}';
    protected $description = 'Generate monthly attendance report';
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        parent::__construct();
        $this->attendanceService = $attendanceService;
    }

    public function handle()
    {
        $month = $this->argument('month');
        $class = $this->argument('class');

        $report = $this->attendanceService->getMonthlyReport($month, $class);

        $this->info("Attendance Report for Class $class, Month $month:");
        foreach ($report as $attendance) {
            $this->line("{$attendance->student->name} ({$attendance->student->student_id}): {$attendance->status}");
        }
    }
}
