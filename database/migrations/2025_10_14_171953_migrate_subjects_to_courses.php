<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // نقل البيانات من جدول subjects إلى courses
        if (Schema::hasTable('subjects')) {
            $subjects = DB::table('subjects')->get();
            
            foreach ($subjects as $subject) {
                // التحقق من عدم وجود الدورة مسبقاً
                $existingCourse = DB::table('courses')->where('id', $subject->id)->first();
                if (!$existingCourse) {
                    DB::table('courses')->insert([
                        'id' => $subject->id,
                        'name' => $subject->name,
                        'name_en' => $subject->name_en,
                        'description' => $subject->description,
                        'requirements' => $subject->requirements ?? null,
                        'code' => $subject->code,
                        'color' => $subject->color,
                        'video_url' => $subject->video_url ?? null,
                        'image' => $subject->image ?? null,
                        'price' => $subject->price ?? 0,
                        'level' => $subject->level ?? 'مبتدئ',
                        'hours_count' => $subject->hours_count ?? 0,
                        'lessons_count' => $subject->lessons_count ?? 0,
                        'students_count' => $subject->students_count ?? 0,
                        'credit_hours' => $subject->credit_hours,
                        'order' => $subject->order,
                        'is_active' => $subject->is_active,
                        'created_at' => $subject->created_at,
                        'updated_at' => $subject->updated_at,
                    ]);
                }
            }
        }

        // نقل البيانات من جدول subject_subscriptions إلى course_subscriptions
        if (Schema::hasTable('subject_subscriptions')) {
            $subscriptions = DB::table('subject_subscriptions')->get();
            
            foreach ($subscriptions as $subscription) {
                // التحقق من عدم وجود الاشتراك مسبقاً
                $existingSubscription = DB::table('course_subscriptions')->where('id', $subscription->id)->first();
                if (!$existingSubscription) {
                    DB::table('course_subscriptions')->insert([
                        'id' => $subscription->id,
                        'student_id' => $subscription->student_id,
                        'course_id' => $subscription->subject_id, // subject_id يصبح course_id
                        'status' => $subscription->status,
                        'message' => $subscription->message,
                        'teacher_notes' => $subscription->teacher_notes,
                        'approved_at' => $subscription->approved_at,
                        'approved_by' => $subscription->approved_by,
                        'created_at' => $subscription->created_at,
                        'updated_at' => $subscription->updated_at,
                    ]);
                }
            }
        }

        // تحديث جدول lessons لاستخدام course_id بدلاً من subject_id
        if (Schema::hasColumn('lessons', 'subject_id')) {
            DB::statement('UPDATE lessons SET course_id = subject_id WHERE subject_id IS NOT NULL');
        }

        // تحديث جدول folders لاستخدام course_id بدلاً من subject_id
        if (Schema::hasColumn('folders', 'subject_id')) {
            DB::statement('UPDATE folders SET course_id = subject_id WHERE subject_id IS NOT NULL');
        }

        // تحديث جدول student_teacher لاستخدام course بدلاً من subject
        if (Schema::hasTable('student_teacher')) {
            // إضافة عمود course إذا لم يكن موجوداً
            if (!Schema::hasColumn('student_teacher', 'course')) {
                Schema::table('student_teacher', function (Blueprint $table) {
                    $table->string('course')->nullable()->after('subject');
                });
            }
            
            // نسخ البيانات من subject إلى course
            DB::statement('UPDATE student_teacher SET course = subject WHERE subject IS NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف البيانات من الجداول الجديدة
        DB::table('course_subscriptions')->truncate();
        DB::table('courses')->truncate();
        
        // إعادة تعيين course_id في lessons
        if (Schema::hasColumn('lessons', 'course_id')) {
            DB::statement('UPDATE lessons SET course_id = NULL');
        }
        
        // إعادة تعيين course_id في folders
        if (Schema::hasColumn('folders', 'course_id')) {
            DB::statement('UPDATE folders SET course_id = NULL');
        }
        
        // إعادة تعيين course في student_teacher
        if (Schema::hasColumn('student_teacher', 'course')) {
            DB::statement('UPDATE student_teacher SET course = NULL');
        }
    }
};