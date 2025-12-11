<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'الرياضيات',
                'name_en' => 'Mathematics',
                'code' => 'MATH',
                'credit_hours' => 4,
                'order' => 1,
                'color' => '#3B82F6',
                'icon' => 'fa-calculator',
                'description' => 'مادة الرياضيات تشمل الجبر والهندسة والإحصاء',
                'is_active' => true,
            ],
            [
                'name' => 'اللغة العربية',
                'name_en' => 'Arabic Language',
                'code' => 'ARAB',
                'credit_hours' => 4,
                'order' => 2,
                'color' => '#10B981',
                'icon' => 'fa-book',
                'description' => 'مادة اللغة العربية تشمل النحو والصرف والأدب',
                'is_active' => true,
            ],
            [
                'name' => 'اللغة الإنجليزية',
                'name_en' => 'English Language',
                'code' => 'ENG',
                'credit_hours' => 3,
                'order' => 3,
                'color' => '#F59E0B',
                'icon' => 'fa-language',
                'description' => 'مادة اللغة الإنجليزية تشمل القواعد والمحادثة والكتابة',
                'is_active' => true,
            ],
            [
                'name' => 'العلوم',
                'name_en' => 'Science',
                'code' => 'SCI',
                'credit_hours' => 3,
                'order' => 4,
                'color' => '#8B5CF6',
                'icon' => 'fa-flask',
                'description' => 'مادة العلوم تشمل الفيزياء والكيمياء والأحياء',
                'is_active' => true,
            ],
            [
                'name' => 'التاريخ',
                'name_en' => 'History',
                'code' => 'HIST',
                'credit_hours' => 2,
                'order' => 5,
                'color' => '#EF4444',
                'icon' => 'fa-landmark',
                'description' => 'مادة التاريخ تشمل التاريخ الإسلامي والعربي والعالمي',
                'is_active' => true,
            ],
            [
                'name' => 'الجغرافيا',
                'name_en' => 'Geography',
                'code' => 'GEO',
                'credit_hours' => 2,
                'order' => 6,
                'color' => '#06B6D4',
                'icon' => 'fa-globe',
                'description' => 'مادة الجغرافيا تشمل الجغرافيا الطبيعية والبشرية',
                'is_active' => true,
            ],
            [
                'name' => 'التربية الإسلامية',
                'name_en' => 'Islamic Education',
                'code' => 'ISLAM',
                'credit_hours' => 2,
                'order' => 7,
                'color' => '#059669',
                'icon' => 'fa-mosque',
                'description' => 'مادة التربية الإسلامية تشمل القرآن والحديث والفقه',
                'is_active' => true,
            ],
            [
                'name' => 'التربية الفنية',
                'name_en' => 'Art Education',
                'code' => 'ART',
                'credit_hours' => 1,
                'order' => 8,
                'color' => '#EC4899',
                'icon' => 'fa-palette',
                'description' => 'مادة التربية الفنية تشمل الرسم والتصميم والحرف اليدوية',
                'is_active' => true,
            ],
            [
                'name' => 'التربية البدنية',
                'name_en' => 'Physical Education',
                'code' => 'PE',
                'credit_hours' => 1,
                'order' => 9,
                'color' => '#F97316',
                'icon' => 'fa-running',
                'description' => 'مادة التربية البدنية تشمل الألعاب الرياضية واللياقة البدنية',
                'is_active' => true,
            ],
            [
                'name' => 'الحاسوب',
                'name_en' => 'Computer Science',
                'code' => 'CS',
                'credit_hours' => 2,
                'order' => 10,
                'color' => '#6366F1',
                'icon' => 'fa-computer',
                'description' => 'مادة الحاسوب تشمل البرمجة وتطبيقات الحاسوب',
                'is_active' => true,
            ],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}