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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الصف الدراسي
            $table->string('name_en')->nullable(); // الاسم بالإنجليزية
            $table->text('description')->nullable(); // وصف الصف
            $table->foreignId('educational_stage_id')->constrained('educational_stages')->onDelete('cascade'); // ربط بالمرحلة الدراسية
            $table->integer('order')->default(0); // ترتيب الصف داخل المرحلة
            $table->integer('capacity')->nullable(); // سعة الصف (عدد الطلاب المسموح)
            $table->boolean('is_active')->default(true); // حالة الصف
            $table->timestamps();
            
            // فهرس مركب للمرحلة والترتيب
            $table->index(['educational_stage_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};