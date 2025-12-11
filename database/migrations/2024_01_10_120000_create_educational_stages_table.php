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
        Schema::create('educational_stages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المرحلة الدراسية
            $table->string('name_en')->nullable(); // الاسم بالإنجليزية
            $table->text('description')->nullable(); // وصف المرحلة
            $table->integer('order')->default(0); // ترتيب المرحلة
            $table->boolean('is_active')->default(true); // حالة المرحلة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educational_stages');
    }
};