<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Budi Santoso',
            'student_id_number' => '00012026',
            'email' => 'budi@example.com',
            'phone_number' => '081234567890',
            'birth_date' => '2004-05-15',
            'gender' => 'Male',
            'status' => 'Active',
            'major_id' => 1,
        ]);

        Student::create([
            'name' => 'Siti Aminah',
            'student_id_number' => '00022026',
            'email' => 'siti@example.com',
            'phone_number' => '089876543210',
            'birth_date' => '2005-08-20',
            'gender' => 'Female',
            'status' => 'Active',
            'major_id' => 2,
        ]);
    }
}