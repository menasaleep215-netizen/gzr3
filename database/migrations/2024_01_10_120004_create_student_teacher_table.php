<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('student_teacher', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            $table->string('subject')->nullable(); // المادة التي يدرسها المدرس للطالب
            $table->string('subject_en')->nullable(); // المادة بالإنجليزية
            $table->date('assigned_date'); // تاريخ تعيين المدرس للطالب
            $table->date('end_date')->nullable(); // تاريخ انتهاء التدريس (اختياري)
            $table->enum('status', ['active', 'inactive', 'completed'])->default('active'); // حالة العلاقة
            $table->text('notes')->nullable(); // ملاحظات
            $table->decimal('grade', 5, 2)->nullable(); // الدرجة (إذا كانت متاحة)
            $table->timestamps();
            
            // فهارس مركبة للبحث السريع
            $table->unique(['student_id', 'teacher_id', 'subject']); // منع التكرار لنفس المادة
            $table->index(['student_id', 'status']);
            $table->index(['teacher_id', 'status']);
            $table->index('assigned_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_teacher');
    }
};