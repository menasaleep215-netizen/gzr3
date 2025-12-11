<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EducationalStage;

class EducationalStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            [
                'name' => 'رياض الأطفال',
                'name_en' => 'Kindergarten',
                'description' => 'مرحلة رياض الأطفال من سن 3 إلى 6 سنوات',
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'المرحلة الابتدائية',
                'name_en' => 'Primary School',
                'description' => 'المرحلة الابتدائية من الصف الأول إلى السادس',
                'order' => 2,
                'is_active' => true
            ],
            [
                'name' => 'المرحلة المتوسطة',
                'name_en' => 'Middle School',
                'description' => 'المرحلة المتوسطة من الصف السابع إلى التاسع',
                'order' => 3,
                'is_active' => true
            ],
            [
                'name' => 'المرحلة الثانوية',
                'name_en' => 'High School',
                'description' => 'المرحلة الثانوية من الصف العاشر إلى الثاني عشر',
                'order' => 4,
                'is_active' => true
            ]
        ];

        foreach ($stages as $stage) {
            EducationalStage::create($stage);
        }
    }
}