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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique(); // رقم الطالب
            $table->string('name'); // الاسم بالعربية
            $table->string('name_en')->nullable(); // الاسم بالإنجليزية
            $table->string('email')->unique()->nullable(); // البريد الإلكتروني
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->date('birth_date'); // تاريخ الميلاد
            $table->enum('gender', ['male', 'female']); // الجنس
            $table->string('address')->nullable(); // العنوان
            $table->string('guardian_name'); // اسم ولي الأمر
            $table->string('guardian_phone'); // هاتف ولي الأمر
            $table->string('guardian_email')->nullable(); // بريد ولي الأمر
            $table->text('medical_notes')->nullable(); // ملاحظات طبية
            $table->date('enrollment_date'); // تاريخ التسجيل
            $table->enum('status', ['active', 'inactive', 'graduated', 'transferred'])->default('active'); // حالة الطالب
            $table->string('national_id')->nullable(); // رقم الهوية
            $table->string('photo')->nullable(); // صورة الطالب
            
            // ربط الطالب بالمرحلة والصف
            $table->foreignId('educational_stage_id')->constrained('educational_stages')->onDelete('cascade');
            $table->foreignId('school_class_id')->constrained('classes')->onDelete('cascade');
            
            $table->boolean('is_active')->default(true); // نشط أم لا
            $table->timestamps();
            
            // فهارس للبحث السريع
            $table->index(['educational_stage_id', 'school_class_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};