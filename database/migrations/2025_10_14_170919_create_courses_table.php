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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الدورة بالعربية
            $table->string('name_en')->nullable(); // اسم الدورة بالإنجليزية
            $table->text('description')->nullable(); // وصف الدورة
            $table->string('code')->unique(); // رمز الدورة
            $table->string('color', 7)->default('#007bff'); // لون الدورة (hex)
            $table->string('icon')->nullable(); // أيقونة الدورة
            $table->integer('credit_hours')->default(1); // عدد الساعات المعتمدة
            $table->integer('order')->default(0); // ترتيب العرض
            $table->boolean('is_active')->default(true); // حالة النشاط
            $table->text('requirements')->nullable(); // متطلبات الدورة
            $table->string('video_url')->nullable(); // رابط فيديو تعريفي
            $table->string('image')->nullable(); // صورة الدورة
            $table->decimal('price', 10, 2)->default(0); // سعر الدورة
            $table->string('level')->default('مبتدئ'); // مستوى الدورة
            $table->integer('hours_count')->default(0); // عدد الساعات
            $table->integer('lessons_count')->default(0); // عدد الدروس
            $table->integer('students_count')->default(0); // عدد الطلاب
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
