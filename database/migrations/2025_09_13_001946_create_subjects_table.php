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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المادة بالعربية
            $table->string('name_en')->nullable(); // اسم المادة بالإنجليزية
            $table->text('description')->nullable(); // وصف المادة
            $table->string('code')->unique(); // رمز المادة
            $table->string('color', 7)->default('#007bff'); // لون المادة (hex)
            $table->string('icon')->nullable(); // أيقونة المادة
            $table->integer('credit_hours')->default(1); // عدد الساعات المعتمدة
            $table->integer('order')->default(0); // ترتيب العرض
            $table->boolean('is_active')->default(true); // حالة النشاط
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
