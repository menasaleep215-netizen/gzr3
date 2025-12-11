<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Hash;

class TestStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء مرحلة تعليمية إذا لم تكن موجودة
        $educationalStage = EducationalStage::firstOrCreate([
            'name' => 'المرحلة الثانوية',
            'name_en' => 'High School',
        ], [
            'description' => 'المرحلة الثانوية',
            'order' => 1,
            'is_active' => true
        ]);

        // إنشاء صف دراسي إذا لم يكن موجود
        $schoolClass = SchoolClass::firstOrCreate([
            'name' => 'الصف الأول الثانوي',
            'educational_stage_id' => $educationalStage->id,
        ], [
            'name_en' => 'First Grade High School',
            'description' => 'الصف الأول الثانوي',
            'order' => 1,
            'capacity' => 30,
            'is_active' => true
        ]);

        // إنشاء طالب تجريبي
        Student::firstOrCreate([
            'email' => 'test@student.com',
        ], [
            'student_id' => 'STU001',
            'name' => 'أحمد محمد علي',
            'name_en' => 'Ahmed Mohamed Ali',
            'username' => 'ahmed_test',
            'phone' => '01234567890',
            'birth_date' => '2005-01-15',
            'gender' => 'male',
            'address' => 'القاهرة، مصر',
            'guardian_name' => 'محمد علي',
            'guardian_phone' => '01234567891',
            'guardian_email' => 'guardian@test.com',
            'enrollment_date' => now(),
            'status' => 'active',
            'national_id' => '12345678901234',
            'educational_stage_id' => $educationalStage->id,
            'school_class_id' => $schoolClass->id,
            'is_active' => true,
            'password' => Hash::make('123456'),
        ]);

        echo "تم إنشاء طالب تجريبي بنجاح!\n";
        echo "البريد الإلكتروني: test@student.com\n";
        echo "كلمة المرور: 123456\n";
    }
}