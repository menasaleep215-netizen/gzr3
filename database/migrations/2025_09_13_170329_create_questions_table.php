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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text'); // نص السؤال بالعربية
            $table->text('question_text_en')->nullable(); // نص السؤال بالإنجليزية
            $table->enum('type', ['multiple_choice', 'true_false', 'short_answer', 'essay']); // نوع السؤال
            $table->enum('difficulty_level', ['easy', 'medium', 'hard'])->default('medium'); // مستوى الصعوبة
            $table->integer('points')->default(1); // النقاط
            $table->text('explanation')->nullable(); // شرح الإجابة بالعربية
            $table->text('explanation_en')->nullable(); // شرح الإجابة بالإنجليزية
            
            // العلاقات مع الجداول الأخرى
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->onDelete('set null');
            $table->foreignId('educational_stage_id')->constrained('educational_stages')->onDelete('cascade');
            $table->foreignId('school_class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            
            $table->boolean('is_active')->default(true); // حالة السؤال
            $table->timestamps();
            $table->softDeletes(); // للحذف الناعم
            
            // فهارس لتحسين الأداء
            $table->index(['subject_id', 'type']);
            $table->index(['educational_stage_id', 'school_class_id']);
            $table->index(['is_active', 'difficulty_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
