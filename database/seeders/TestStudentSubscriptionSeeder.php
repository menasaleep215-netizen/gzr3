<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectSubscription;

class TestStudentSubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // العثور على الطالب التجريبي
        $student = Student::where('email', 'test@student.com')->first();
        
        // العثور على مادة الرياضيات
        $mathSubject = Subject::where('code', 'MATH')->first();
        
        if ($student && $mathSubject) {
            // إنشاء اشتراك مفعل للطالب في مادة الرياضيات
            SubjectSubscription::create([
                'student_id' => $student->id,
                'subject_id' => $mathSubject->id,
                'status' => 'approved',
                'approved_at' => now(),
            ]);
            
            echo "تم إنشاء اشتراك للطالب التجريبي في مادة الرياضيات بنجاح\n";
        } else {
            echo "لم يتم العثور على الطالب التجريبي أو مادة الرياضيات\n";
        }
    }
}