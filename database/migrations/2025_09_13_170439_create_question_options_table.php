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
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->text('option_text'); // نص الخيار بالعربية
            $table->text('option_text_en')->nullable(); // نص الخيار بالإنجليزية
            $table->boolean('is_correct')->default(false); // هل الخيار صحيح
            $table->integer('order_index')->default(0); // ترتيب الخيار
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index(['question_id', 'order_index']);
            $table->index(['question_id', 'is_correct']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
