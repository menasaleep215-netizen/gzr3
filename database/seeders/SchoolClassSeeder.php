<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SchoolClass;
use App\Models\EducationalStage;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الحصول على المراحل الدراسية
        $kindergarten = EducationalStage::where('name', 'رياض الأطفال')->first();
        $primary = EducationalStage::where('name', 'المرحلة الابتدائية')->first();
        $middle = EducationalStage::where('name', 'المرحلة المتوسطة')->first();
        $high = EducationalStage::where('name', 'المرحلة الثانوية')->first();

        $classes = [
            // رياض الأطفال
            [
                'name' => 'التمهيدي الأول',
                'name_en' => 'Pre-K 1',
                'description' => 'الصف التمهيدي الأول',
                'educational_stage_id' => $kindergarten->id,
                'order' => 1,
                'capacity' => 25,
                'is_active' => true
            ],
            [
                'name' => 'التمهيدي الثاني',
                'name_en' => 'Pre-K 2',
                'description' => 'الصف التمهيدي الثاني',
                'educational_stage_id' => $kindergarten->id,
                'order' => 2,
                'capacity' => 25,
                'is_active' => true
            ],
            [
                'name' => 'التمهيدي الثالث',
                'name_en' => 'Pre-K 3',
                'description' => 'الصف التمهيدي الثالث',
                'educational_stage_id' => $kindergarten->id,
                'order' => 3,
                'capacity' => 25,
                'is_active' => true
            ],

            // المرحلة الابتدائية
            [
                'name' => 'الصف الأول الابتدائي',
                'name_en' => 'Grade 1',
                'description' => 'الصف الأول الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 1,
                'capacity' => 30,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثاني الابتدائي',
                'name_en' => 'Grade 2',
                'description' => 'الصف الثاني الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 2,
                'capacity' => 30,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثالث الابتدائي',
                'name_en' => 'Grade 3',
                'description' => 'الصف الثالث الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 3,
                'capacity' => 30,
                'is_active' => true
            ],
            [
                'name' => 'الصف الرابع الابتدائي',
                'name_en' => 'Grade 4',
                'description' => 'الصف الرابع الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 4,
                'capacity' => 30,
                'is_active' => true
            ],
            [
                'name' => 'الصف الخامس الابتدائي',
                'name_en' => 'Grade 5',
                'description' => 'الصف الخامس الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 5,
                'capacity' => 30,
                'is_active' => true
            ],
            [
                'name' => 'الصف السادس الابتدائي',
                'name_en' => 'Grade 6',
                'description' => 'الصف السادس الابتدائي',
                'educational_stage_id' => $primary->id,
                'order' => 6,
                'capacity' => 30,
                'is_active' => true
            ],

            // المرحلة المتوسطة
            [
                'name' => 'الصف الأول المتوسط',
                'name_en' => 'Grade 7',
                'description' => 'الصف الأول المتوسط',
                'educational_stage_id' => $middle->id,
                'order' => 1,
                'capacity' => 35,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثاني المتوسط',
                'name_en' => 'Grade 8',
                'description' => 'الصف الثاني المتوسط',
                'educational_stage_id' => $middle->id,
                'order' => 2,
                'capacity' => 35,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثالث المتوسط',
                'name_en' => 'Grade 9',
                'description' => 'الصف الثالث المتوسط',
                'educational_stage_id' => $middle->id,
                'order' => 3,
                'capacity' => 35,
                'is_active' => true
            ],

            // المرحلة الثانوية
            [
                'name' => 'الصف الأول الثانوي',
                'name_en' => 'Grade 10',
                'description' => 'الصف الأول الثانوي',
                'educational_stage_id' => $high->id,
                'order' => 1,
                'capacity' => 40,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثاني الثانوي',
                'name_en' => 'Grade 11',
                'description' => 'الصف الثاني الثانوي',
                'educational_stage_id' => $high->id,
                'order' => 2,
                'capacity' => 40,
                'is_active' => true
            ],
            [
                'name' => 'الصف الثالث الثانوي',
                'name_en' => 'Grade 12',
                'description' => 'الصف الثالث الثانوي',
                'educational_stage_id' => $high->id,
                'order' => 3,
                'capacity' => 40,
                'is_active' => true
            ]
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }
    }
}