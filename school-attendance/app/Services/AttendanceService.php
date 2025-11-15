<?php

namespace App\Services;

use App\Models\Attendance;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AttendanceService
{
    public function recordBulk(array $attendances, string $recordedBy)
    {
        foreach ($attendances as $att) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $att['student_id'],
                    'date' => now()->toDateString()
                ],
                [
                    'status' => $att['status'],
                    'note' => $att['note'] ?? null,
                    'recorded_by' => $recordedBy
                ]
            );
        }

        // Optional: Cache stats
        Cache::forget('attendance_stats_' . now()->toDateString());
    }

    public function getMonthlyReport($month, $class)
    {
        return Attendance::with('student')
            ->whereMonth('date', $month)
            ->whereHas('student', fn($q) => $q->where('class', $class))
            ->get();
    }

    public function getTodayStats()
    {
        $today = now()->toDateString();

        return Cache::remember("attendance_stats_$today", 3600, function () use ($today) {
            $total = Attendance::where('date', $today)->count();
            $present = Attendance::where('date', $today)->where('status', 'Present')->count();
            return [
                'total' => $total,
                'present' => $present,
                'percentage' => $total ? round(($present / $total) * 100, 2) : 0
            ];
        });
    }
}
