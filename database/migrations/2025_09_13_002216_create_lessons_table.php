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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الدرس
            $table->string('title_en')->nullable(); // عنوان الدرس بالإنجليزية
            $table->text('description')->nullable(); // وصف الدرس
            $table->text('content')->nullable(); // محتوى الدرس
            $table->string('video_url')->nullable(); // رابط الفيديو
            $table->json('attachments')->nullable(); // المرفقات
            $table->integer('duration')->nullable(); // مدة الدرس بالدقائق
            $table->integer('order')->default(0); // ترتيب الدرس
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium'); // مستوى الصعوبة
            $table->boolean('is_published')->default(false); // حالة النشر
            $table->boolean('is_free')->default(false); // مجاني أم لا
            
            // العلاقات
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade'); // المادة
            $table->foreignId('educational_stage_id')->nullable()->constrained('educational_stages')->onDelete('set null'); // المرحلة الدراسية
            $table->foreignId('school_class_id')->nullable()->constrained('classes')->onDelete('set null'); // الصف الدراسي
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('set null'); // المعلم
            
            $table->timestamps();
            
            // فهارس
            $table->index(['subject_id', 'educational_stage_id']);
            $table->index(['is_published', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
