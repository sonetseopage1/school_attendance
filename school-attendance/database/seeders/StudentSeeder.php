<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Fahim',
            'student_id' => '1001',
            'class' => 'Five',
            'section' => 'A',
        ]);

        Student::create([
            'name' => 'Sakib',
            'student_id' => '1002',
            'class' => 'Five',
            'section' => 'B',
        ]);
    }
}
