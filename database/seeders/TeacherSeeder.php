<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;
use Carbon\Carbon;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'أحمد محمد علي',
                'name_en' => 'Ahmed Mohamed Ali',
                'email' => 'ahmed.ali@school.edu',
                'phone' => '01234567890',
                'specialization' => 'الرياضيات',
                'specialization_en' => 'Mathematics',
                'bio' => 'مدرس رياضيات متخصص في التعليم الابتدائي والإعدادي',
                'hire_date' => Carbon::parse('2020-09-01'),
                'salary' => 5000.00,
                'status' => 'active',
                'address' => 'القاهرة، مصر',
                'birth_date' => Carbon::parse('1985-03-15'),
                'gender' => 'male',
                'qualification' => 'بكالوريوس تربية رياضيات',
                'experience_years' => 8,
                'is_active' => true
            ],
            [
                'name' => 'فاطمة حسن محمود',
                'name_en' => 'Fatma Hassan Mahmoud',
                'email' => 'fatma.hassan@school.edu',
                'phone' => '01234567891',
                'specialization' => 'اللغة العربية',
                'specialization_en' => 'Arabic Language',
                'bio' => 'مدرسة لغة عربية متخصصة في تدريس القراءة والكتابة',
                'hire_date' => Carbon::parse('2019-09-01'),
                'salary' => 4800.00,
                'status' => 'active',
                'address' => 'الجيزة، مصر',
                'birth_date' => Carbon::parse('1988-07-22'),
                'gender' => 'female',
                'qualification' => 'بكالوريوس آداب لغة عربية',
                'experience_years' => 6,
                'is_active' => true
            ],
            [
                'name' => 'محمد عبد الرحمن',
                'name_en' => 'Mohamed Abdel Rahman',
                'email' => 'mohamed.abdel@school.edu',
                'phone' => '01234567892',
                'specialization' => 'العلوم',
                'specialization_en' => 'Science',
                'bio' => 'مدرس علوم متخصص في الفيزياء والكيمياء',
                'hire_date' => Carbon::parse('2021-09-01'),
                'salary' => 5200.00,
                'status' => 'active',
                'address' => 'الإسكندرية، مصر',
                'birth_date' => Carbon::parse('1982-11-10'),
                'gender' => 'male',
                'qualification' => 'بكالوريوس علوم فيزياء',
                'experience_years' => 10,
                'is_active' => true
            ],
            [
                'name' => 'سارة أحمد إبراهيم',
                'name_en' => 'Sara Ahmed Ibrahim',
                'email' => 'sara.ahmed@school.edu',
                'phone' => '01234567893',
                'specialization' => 'اللغة الإنجليزية',
                'specialization_en' => 'English Language',
                'bio' => 'مدرسة لغة إنجليزية متخصصة في التعليم التفاعلي',
                'hire_date' => Carbon::parse('2022-09-01'),
                'salary' => 4900.00,
                'status' => 'active',
                'address' => 'القاهرة، مصر',
                'birth_date' => Carbon::parse('1990-05-18'),
                'gender' => 'female',
                'qualification' => 'بكالوريوس آداب إنجليزي',
                'experience_years' => 4,
                'is_active' => true
            ],
            [
                'name' => 'خالد محمود سعد',
                'name_en' => 'Khaled Mahmoud Saad',
                'email' => 'khaled.mahmoud@school.edu',
                'phone' => '01234567894',
                'specialization' => 'التربية البدنية',
                'specialization_en' => 'Physical Education',
                'bio' => 'مدرس تربية بدنية متخصص في الألعاب الرياضية',
                'hire_date' => Carbon::parse('2018-09-01'),
                'salary' => 4500.00,
                'status' => 'active',
                'address' => 'الجيزة، مصر',
                'birth_date' => Carbon::parse('1987-12-03'),
                'gender' => 'male',
                'qualification' => 'بكالوريوس تربية رياضية',
                'experience_years' => 7,
                'is_active' => true
            ],
            [
                'name' => 'نورا عبد الله',
                'name_en' => 'Nora Abdullah',
                'email' => 'nora.abdullah@school.edu',
                'phone' => '01234567895',
                'specialization' => 'التربية الفنية',
                'specialization_en' => 'Art Education',
                'bio' => 'مدرسة تربية فنية متخصصة في الرسم والأشغال اليدوية',
                'hire_date' => Carbon::parse('2020-02-01'),
                'salary' => 4300.00,
                'status' => 'active',
                'address' => 'القاهرة، مصر',
                'birth_date' => Carbon::parse('1992-09-25'),
                'gender' => 'female',
                'qualification' => 'بكالوريوس فنون جميلة',
                'experience_years' => 3,
                'is_active' => true
            ]
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}