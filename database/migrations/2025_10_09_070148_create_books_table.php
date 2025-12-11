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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الكتاب
            $table->string('title_en')->nullable(); // العنوان بالإنجليزية
            $table->text('description')->nullable(); // وصف الكتاب
            $table->text('description_en')->nullable(); // الوصف بالإنجليزية
            $table->string('author'); // المؤلف
            $table->string('author_en')->nullable(); // المؤلف بالإنجليزية
            $table->string('cover_image')->nullable(); // صورة الغلاف
            $table->string('file_path')->nullable(); // مسار ملف الكتاب
            $table->decimal('price', 8, 2)->default(0); // السعر
            $table->boolean('is_free')->default(false); // مجاني أم لا
            $table->boolean('is_published')->default(true); // منشور أم لا
            $table->integer('pages_count')->nullable(); // عدد الصفحات
            $table->string('language')->default('ar'); // اللغة
            $table->string('category')->nullable(); // التصنيف
            $table->integer('downloads_count')->default(0); // عدد التحميلات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
