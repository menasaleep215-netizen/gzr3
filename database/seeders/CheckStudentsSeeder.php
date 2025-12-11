<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class CheckStudentsSeeder extends Seeder
{
    public function run()
    {
        $students = Student::all();
        
        echo "عدد الطلاب: " . $students->count() . "\n";
        
        foreach ($students as $student) {
            echo "ID: {$student->id}, الاسم: {$student->name}, البريد: {$student->email}, اسم المستخدم: {$student->username}\n";
        }
    }
}