<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // في حال تم إنشاء الجدول جزئياً قبل فشل الهجرة، نتأكد من إسقاطه أولاً
        Schema::dropIfExists('question_bank_folder_items');

        Schema::create('question_bank_folder_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_bank_folder_id');
            $table->unsignedBigInteger('question_id');
            $table->timestamps();

            $table->foreign('question_bank_folder_id')->references('id')->on('question_bank_folders')->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
            // اسم الفهرس الافتراضي قد يكون طويلاً في MySQL، نحدد اسماً أقصر
            $table->unique(['question_bank_folder_id', 'question_id'], 'qbf_items_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bank_folder_items');
    }
};