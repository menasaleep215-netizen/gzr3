<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use App\Models\Teacher;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // التأكد من وجود البيانات المطلوبة
        $mathSubject = Subject::where('code', 'MATH')->first();
        $arabicSubject = Subject::where('code', 'ARAB')->first();
        $englishSubject = Subject::where('code', 'ENG')->first();
        $scienceSubject = Subject::where('code', 'SCI')->first();
        
        $primaryStage = EducationalStage::first();
        $firstClass = SchoolClass::first();
        $firstTeacher = Teacher::first();
        
        if (!$mathSubject || !$primaryStage || !$firstClass || !$firstTeacher) {
            $this->command->warn('تأكد من تشغيل seeders للمواد والمراحل والصفوف والمدرسين أولاً');
            return;
        }

        $lessons = [
            // دروس الرياضيات
            [
                'title' => 'مقدمة في الأرقام',
                'title_en' => 'Introduction to Numbers',
                'subject_id' => $mathSubject->id,
                'educational_stage_id' => $primaryStage->id,
                'school_class_id' => $firstClass->id,
                'teacher_id' => $firstTeacher->id,
                'description' => 'تعلم الأرقام من 1 إلى 10 وكيفية كتابتها وقراءتها',
                'content' => 'في هذا الدرس سنتعلم الأرقام الأساسية من 1 إلى 10. سنتعرف على شكل كل رقم وكيفية كتابته بطريقة صحيحة.',
                'video_url' => 'https://www.youtube.com/watch?v=example1',
                'duration' => 30,
                'order' => 1,
                'difficulty' => 'easy',
                'is_published' => true,
                'is_free' => true,
            ],
            [
                'title' => 'عمليات الجمع البسيطة',
                'title_en' => 'Simple Addition',
                'subject_id' => $mathSubject->id,
                'educational_stage_id' => $primaryStage->id,
                'school_class_id' => $firstClass->id,
                'teacher_id' => $firstTeacher->id,
                'description' => 'تعلم عملية الجمع للأرقام الصغيرة',
                'content' => 'سنتعلم في هذا الدرس كيفية جمع الأرقام الصغيرة باستخدام الأصابع والأدوات المساعدة.',
                'video_url' => 'https://www.youtube.com/watch?v=example2',
                'duration' => 25,
                'order' => 2,
                'difficulty' => 'easy',
                'is_published' => true,
                'is_free' => false,
            ],
            [
                'title' => 'عمليات الطرح البسيطة',
                'title_en' => 'Simple Subtraction',
                'subject_id' => $mathSubject->id,
                'educational_stage_id' => $primaryStage->id,
                'school_class_id' => $firstClass->id,
                'teacher_id' => $firstTeacher->id,
                'description' => 'تعلم عملية الطرح للأرقام الصغيرة',
                'content' => 'في هذا الدرس سنتعلم عملية الطرح وكيفية حل المسائل البسيطة.',
                'video_url' => null,
                'duration' => 20,
                'order' => 3,
                'difficulty' => 'medium',
                'is_published' => true,
                'is_free' => false,
            ],
        ];

        // إضافة دروس اللغة العربية إذا كانت متوفرة
        if ($arabicSubject) {
            $lessons = array_merge($lessons, [
                [
                    'title' => 'الحروف الهجائية',
                    'title_en' => 'Arabic Alphabet',
                    'subject_id' => $arabicSubject->id,
                    'educational_stage_id' => $primaryStage->id,
                    'school_class_id' => $firstClass->id,
                    'teacher_id' => $firstTeacher->id,
                    'description' => 'تعلم الحروف الهجائية العربية',
                    'content' => 'سنتعلم في هذا الدرس جميع الحروف الهجائية العربية وأشكالها المختلفة.',
                    'video_url' => 'https://www.youtube.com/watch?v=example3',
                    'duration' => 35,
                    'order' => 1,
                    'difficulty' => 'easy',
                    'is_published' => true,
                    'is_free' => true,
                ],
                [
                    'title' => 'تكوين الكلمات',
                    'title_en' => 'Word Formation',
                    'subject_id' => $arabicSubject->id,
                    'educational_stage_id' => $primaryStage->id,
                    'school_class_id' => $firstClass->id,
                    'teacher_id' => $firstTeacher->id,
                    'description' => 'تعلم كيفية تكوين الكلمات من الحروف',
                    'content' => 'في هذا الدرس سنتعلم كيفية ربط الحروف لتكوين كلمات بسيطة.',
                    'video_url' => null,
                    'duration' => 30,
                    'order' => 2,
                    'difficulty' => 'medium',
                    'is_published' => true,
                    'is_free' => false,
                ],
            ]);
        }

        // إضافة دروس اللغة الإنجليزية إذا كانت متوفرة
        if ($englishSubject) {
            $lessons = array_merge($lessons, [
                [
                    'title' => 'الحروف الإنجليزية',
                    'title_en' => 'English Alphabet',
                    'subject_id' => $englishSubject->id,
                    'educational_stage_id' => $primaryStage->id,
                    'school_class_id' => $firstClass->id,
                    'teacher_id' => $firstTeacher->id,
                    'description' => 'تعلم الحروف الإنجليزية الكبيرة والصغيرة',
                    'content' => 'سنتعلم في هذا الدرس الحروف الإنجليزية من A إلى Z.',
                    'video_url' => 'https://www.youtube.com/watch?v=example4',
                    'duration' => 25,
                    'order' => 1,
                    'difficulty' => 'easy',
                    'is_published' => true,
                    'is_free' => true,
                ],
            ]);
        }

        // إضافة دروس العلوم إذا كانت متوفرة
        if ($scienceSubject) {
            $lessons = array_merge($lessons, [
                [
                    'title' => 'الكائنات الحية وغير الحية',
                    'title_en' => 'Living and Non-living Things',
                    'subject_id' => $scienceSubject->id,
                    'educational_stage_id' => $primaryStage->id,
                    'school_class_id' => $firstClass->id,
                    'teacher_id' => $firstTeacher->id,
                    'description' => 'التمييز بين الكائنات الحية وغير الحية',
                    'content' => 'في هذا الدرس سنتعلم الفرق بين الكائنات الحية والأشياء غير الحية.',
                    'video_url' => null,
                    'duration' => 40,
                    'order' => 1,
                    'difficulty' => 'easy',
                    'is_published' => true,
                    'is_free' => true,
                ],
            ]);
        }

        foreach ($lessons as $lesson) {
            Lesson::create($lesson);
        }
    }
}