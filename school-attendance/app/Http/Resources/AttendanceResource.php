<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'student_id' => $this->student->student_id,
                'class' => $this->student->class,
                'section' => $this->student->section,
            ],
            'date' => $this->date,
            'status' => $this->status,
            'note' => $this->note,
            'recorded_by' => $this->recorded_by,
        ];
    }
}
