<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use App\Http\Resources\AttendanceResource;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    // Bulk Attendance
    public function storeBulk(Request $request)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:Present,Absent,Late',
            'attendances.*.note' => 'nullable|string',
        ]);

        $this->attendanceService->recordBulk($request->attendances, auth()->user()->name);

        return response()->json(['message' => 'Attendance recorded successfully']);
    }

    // Monthly Report
    public function monthlyReport($month, $class)
    {
        $report = $this->attendanceService->getMonthlyReport($month, $class);
        return AttendanceResource::collection($report);
    }
}
