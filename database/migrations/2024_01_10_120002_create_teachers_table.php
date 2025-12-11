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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // الاسم بالعربية
            $table->string('name_en')->nullable(); // الاسم بالإنجليزية
            $table->string('email')->unique(); // البريد الإلكتروني
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->string('specialization'); // التخصص
            $table->string('specialization_en')->nullable(); // التخصص بالإنجليزية
            $table->text('bio')->nullable(); // نبذة عن المدرس
            $table->date('hire_date'); // تاريخ التوظيف
            $table->decimal('salary', 10, 2)->nullable(); // الراتب
            $table->enum('status', ['active', 'inactive', 'on_leave'])->default('active'); // حالة المدرس
            $table->string('address')->nullable(); // العنوان
            $table->date('birth_date')->nullable(); // تاريخ الميلاد
            $table->enum('gender', ['male', 'female']); // الجنس
            $table->string('qualification')->nullable(); // المؤهل العلمي
            $table->integer('experience_years')->default(0); // سنوات الخبرة
            $table->boolean('is_active')->default(true); // نشط أم لا
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};