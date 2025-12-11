<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lesson;

class CheckLessonsSeeder extends Seeder
{
    public function run()
    {
        $lessons = Lesson::all();
        
        echo "عدد الدروس: " . $lessons->count() . "\n";
        
        foreach ($lessons as $lesson) {
            echo "ID: {$lesson->id}, العنوان: {$lesson->title}\n";
        }
        
        if ($lessons->count() == 0) {
            echo "لا توجد دروس في قاعدة البيانات. سيتم إنشاء درس تجريبي...\n";
            
            // إنشاء درس تجريبي
            $lesson = Lesson::create([
                'title' => 'درس تجريبي',
                'title_en' => 'Test Lesson',
                'description' => 'هذا درس تجريبي لاختبار الدردشة',
                'content' => 'محتوى الدرس التجريبي',
                'is_published' => true,
                'order' => 1,
                'subject_id' => 1, // افتراض وجود مادة بـ ID=1
                'educational_stage_id' => 1,
                'school_class_id' => 1,
                'teacher_id' => 1
            ]);
            
            echo "تم إنشاء درس تجريبي بـ ID: {$lesson->id}\n";
        }
    }
}