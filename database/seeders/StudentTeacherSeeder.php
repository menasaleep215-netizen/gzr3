<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentTeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الحصول على المدرسين والطلاب
        $mathTeacher = Teacher::where('specialization', 'الرياضيات')->first();
        $arabicTeacher = Teacher::where('specialization', 'اللغة العربية')->first();
        $scienceTeacher = Teacher::where('specialization', 'العلوم')->first();
        $englishTeacher = Teacher::where('specialization', 'اللغة الإنجليزية')->first();
        $peTeacher = Teacher::where('specialization', 'التربية البدنية')->first();
        $artTeacher = Teacher::where('specialization', 'التربية الفنية')->first();

        // الحصول على الطلاب
        $primaryStudents = Student::whereHas('educationalStage', function($query) {
            $query->where('name', 'المرحلة الابتدائية');
        })->get();

        $middleStudents = Student::whereHas('educationalStage', function($query) {
            $query->where('name', 'المرحلة المتوسطة');
        })->get();

        $highStudents = Student::whereHas('educationalStage', function($query) {
            $query->where('name', 'المرحلة الثانوية');
        })->get();

        $kindergartenStudents = Student::whereHas('educationalStage', function($query) {
            $query->where('name', 'رياض الأطفال');
        })->get();

        $studentTeacherRelations = [];

        // ربط طلاب رياض الأطفال بالمدرسين
        foreach ($kindergartenStudents as $student) {
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $arabicTeacher->id,
                'subject' => 'اللغة العربية',
                'subject_en' => 'Arabic Language',
                'assigned_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الحروف والكلمات الأساسية',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $artTeacher->id,
                'subject' => 'التربية الفنية',
                'subject_en' => 'Art Education',
                'assigned_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'notes' => 'الرسم والأنشطة الفنية',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // ربط طلاب المرحلة الابتدائية بالمدرسين
        foreach ($primaryStudents as $student) {
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $mathTeacher->id,
                'subject' => 'الرياضيات',
                'subject_en' => 'Mathematics',
                'assigned_date' => Carbon::parse('2022-09-01'),
                'status' => 'active',
                'notes' => 'تعليم العمليات الحسابية الأساسية',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $arabicTeacher->id,
                'subject' => 'اللغة العربية',
                'subject_en' => 'Arabic Language',
                'assigned_date' => Carbon::parse('2022-09-01'),
                'status' => 'active',
                'notes' => 'تعليم القراءة والكتابة',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $englishTeacher->id,
                'subject' => 'اللغة الإنجليزية',
                'subject_en' => 'English Language',
                'assigned_date' => Carbon::parse('2022-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الحروف والكلمات الإنجليزية الأساسية',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // ربط طلاب المرحلة الإعدادية بالمدرسين
        foreach ($middleStudents as $student) {
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $mathTeacher->id,
                'subject' => 'الرياضيات',
                'subject_en' => 'Mathematics',
                'assigned_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الجبر والهندسة',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $scienceTeacher->id,
                'subject' => 'العلوم',
                'subject_en' => 'Science',
                'assigned_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الفيزياء والكيمياء الأساسية',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $englishTeacher->id,
                'subject' => 'اللغة الإنجليزية',
                'subject_en' => 'English Language',
                'assigned_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'notes' => 'تعليم القواعد والمحادثة',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // ربط طلاب المرحلة الثانوية بالمدرسين
        foreach ($highStudents as $student) {
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $mathTeacher->id,
                'subject' => 'الرياضيات',
                'subject_en' => 'Mathematics',
                'assigned_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'notes' => 'تعليم التفاضل والتكامل',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $scienceTeacher->id,
                'subject' => 'الفيزياء',
                'subject_en' => 'Physics',
                'assigned_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الفيزياء المتقدمة',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $scienceTeacher->id,
                'subject' => 'الكيمياء',
                'subject_en' => 'Chemistry',
                'assigned_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الكيمياء المتقدمة',
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $studentTeacherRelations[] = [
                'student_id' => $student->id,
                'teacher_id' => $englishTeacher->id,
                'subject' => 'اللغة الإنجليزية',
                'subject_en' => 'English Language',
                'assigned_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'notes' => 'تعليم الأدب الإنجليزي والكتابة المتقدمة',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // إدراج البيانات في قاعدة البيانات
        DB::table('student_teacher')->insert($studentTeacherRelations);
    }
}