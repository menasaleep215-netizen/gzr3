<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الحصول على المراحل والصفوف
        $kindergarten = EducationalStage::where('name', 'رياض الأطفال')->first();
        $primary = EducationalStage::where('name', 'المرحلة الابتدائية')->first();
        $middle = EducationalStage::where('name', 'المرحلة المتوسطة')->first();
        $high = EducationalStage::where('name', 'المرحلة الثانوية')->first();

        $students = [
            // طلاب رياض الأطفال
            [
                'student_id' => 'KG001',
                'name' => 'أحمد محمد علي',
                'name_en' => 'Ahmed Mohamed Ali',
                'email' => null,
                'phone' => null,
                'birth_date' => Carbon::parse('2019-03-15'),
                'gender' => 'male',
                'address' => 'القاهرة، مصر',
                'guardian_name' => 'محمد علي أحمد',
                'guardian_phone' => '01234567890',
                'guardian_email' => 'mohamed.ali@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'national_id' => null,
                'photo' => null,
                'educational_stage_id' => $kindergarten->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $kindergarten->id)->where('name', 'التمهيدي الأول')->first()->id,
                'is_active' => true
            ],
            [
                'student_id' => 'KG002',
                'name' => 'فاطمة حسن محمود',
                'name_en' => 'Fatma Hassan Mahmoud',
                'email' => null,
                'phone' => null,
                'birth_date' => Carbon::parse('2018-07-22'),
                'gender' => 'female',
                'address' => 'الجيزة، مصر',
                'guardian_name' => 'حسن محمود فاطمة',
                'guardian_phone' => '01234567891',
                'guardian_email' => 'hassan.mahmoud@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'national_id' => null,
                'photo' => null,
                'educational_stage_id' => $kindergarten->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $kindergarten->id)->where('name', 'التمهيدي الثاني')->first()->id,
                'is_active' => true
            ],
            // طلاب المرحلة الابتدائية
            [
                'student_id' => 'PRI001',
                'name' => 'محمد عبد الرحمن',
                'name_en' => 'Mohamed Abdel Rahman',
                'email' => 'mohamed.student@email.com',
                'phone' => '01234567892',
                'birth_date' => Carbon::parse('2015-11-10'),
                'gender' => 'male',
                'address' => 'الإسكندرية، مصر',
                'guardian_name' => 'عبد الرحمن محمد',
                'guardian_phone' => '01234567893',
                'guardian_email' => 'abdel.rahman@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2022-09-01'),
                'status' => 'active',
                'national_id' => '30511101234567',
                'photo' => null,
                'educational_stage_id' => $primary->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $primary->id)->where('name', 'الصف الثالث الابتدائي')->first()->id,
                'is_active' => true
            ],
            [
                'student_id' => 'PRI002',
                'name' => 'سارة أحمد إبراهيم',
                'name_en' => 'Sara Ahmed Ibrahim',
                'email' => 'sara.student@email.com',
                'phone' => '01234567894',
                'birth_date' => Carbon::parse('2014-05-18'),
                'gender' => 'female',
                'address' => 'القاهرة، مصر',
                'guardian_name' => 'أحمد إبراهيم سارة',
                'guardian_phone' => '01234567895',
                'guardian_email' => 'ahmed.ibrahim@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'national_id' => '30405181234567',
                'photo' => null,
                'educational_stage_id' => $primary->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $primary->id)->where('name', 'الصف الخامس الابتدائي')->first()->id,
                'is_active' => true
            ],
            // طلاب المرحلة الإعدادية
            [
                'student_id' => 'MID001',
                'name' => 'خالد محمود سعد',
                'name_en' => 'Khaled Mahmoud Saad',
                'email' => 'khaled.student@email.com',
                'phone' => '01234567896',
                'birth_date' => Carbon::parse('2011-12-03'),
                'gender' => 'male',
                'address' => 'الجيزة، مصر',
                'guardian_name' => 'محمود سعد خالد',
                'guardian_phone' => '01234567897',
                'guardian_email' => 'mahmoud.saad@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2024-09-01'),
                'status' => 'active',
                'national_id' => '30112031234567',
                'photo' => null,
                'educational_stage_id' => $middle->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $middle->id)->where('name', 'الصف الأول المتوسط')->first()->id,
                'is_active' => true
            ],
            [
                'student_id' => 'MID002',
                'name' => 'نورا عبد الله',
                'name_en' => 'Nora Abdullah',
                'email' => 'nora.student@email.com',
                'phone' => '01234567898',
                'birth_date' => Carbon::parse('2010-09-25'),
                'gender' => 'female',
                'address' => 'القاهرة، مصر',
                'guardian_name' => 'عبد الله نورا',
                'guardian_phone' => '01234567899',
                'guardian_email' => 'abdullah.nora@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2023-09-01'),
                'status' => 'active',
                'national_id' => '30009251234567',
                'photo' => null,
                'educational_stage_id' => $middle->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $middle->id)->where('name', 'الصف الثاني المتوسط')->first()->id,
                'is_active' => true
            ],
            // طلاب المرحلة الثانوية
            [
                'student_id' => 'HIGH001',
                'name' => 'يوسف عمر حسن',
                'name_en' => 'Youssef Omar Hassan',
                'email' => 'youssef.student@email.com',
                'phone' => '01234567800',
                'birth_date' => Carbon::parse('2007-04-12'),
                'gender' => 'male',
                'address' => 'الإسكندرية، مصر',
                'guardian_name' => 'عمر حسن يوسف',
                'guardian_phone' => '01234567801',
                'guardian_email' => 'omar.hassan@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2022-09-01'),
                'status' => 'active',
                'national_id' => '30704121234567',
                'photo' => null,
                'educational_stage_id' => $high->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $high->id)->where('name', 'الصف الثاني الثانوي')->first()->id,
                'is_active' => true
            ],
            [
                'student_id' => 'HIGH002',
                'name' => 'مريم سامي أحمد',
                'name_en' => 'Mariam Samy Ahmed',
                'email' => 'mariam.student@email.com',
                'phone' => '01234567802',
                'birth_date' => Carbon::parse('2006-08-30'),
                'gender' => 'female',
                'address' => 'القاهرة، مصر',
                'guardian_name' => 'سامي أحمد مريم',
                'guardian_phone' => '01234567803',
                'guardian_email' => 'samy.ahmed@email.com',
                'medical_notes' => null,
                'enrollment_date' => Carbon::parse('2021-09-01'),
                'status' => 'active',
                'national_id' => '30608301234567',
                'photo' => null,
                'educational_stage_id' => $high->id,
                'school_class_id' => SchoolClass::where('educational_stage_id', $high->id)->where('name', 'الصف الثالث الثانوي')->first()->id,
                'is_active' => true
            ]
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}