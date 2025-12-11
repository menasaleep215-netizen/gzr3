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
        Schema::create('lesson_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->integer('order')->default(1); // ترتيب السؤال في الدرس
            $table->integer('points')->nullable(); // النقاط المخصصة للسؤال في هذا الدرس
            $table->boolean('is_required')->default(true); // هل السؤال إجباري
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->unique(['lesson_id', 'question_id']);
            $table->index(['lesson_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_questions');
    }
};