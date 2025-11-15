<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function storeBulk(Request $request)
    {
        $data = $request->validate([
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:Present,Absent,Late',
            'attendances.*.note' => 'nullable|string',
        ]);

        foreach ($data['attendances'] as $att) {
            Attendance::updateOrCreate(
                ['student_id' => $att['student_id'], 'date' => now()->toDateString()],
                ['status' => $att['status'], 'note' => $att['note'], 'recorded_by' => auth()->user()->name]
            );
        }

        return response()->json(['message' => 'Attendance recorded']);
    }

}
