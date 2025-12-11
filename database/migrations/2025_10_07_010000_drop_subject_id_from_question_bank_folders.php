<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // تأكد من وجود العمود أولاً
        if (Schema::hasColumn('question_bank_folders', 'subject_id')) {
            // إسقاط المفتاح الأجنبي إن وُجد ثم إسقاط العمود
            // محاولة إسقاط أي مفتاح أجنبي متعلق بـ subject_id
            try {
                DB::statement('ALTER TABLE question_bank_folders DROP FOREIGN KEY question_bank_folders_subject_id_foreign');
            } catch (\Throwable $e) {
                // تجاهل الخطأ إذا لم يوجد المفتاح أو الاسم مختلف
            }

            Schema::table('question_bank_folders', function (Blueprint $table) {
                $table->dropColumn('subject_id');
            });
        }
    }

    public function down(): void
    {
        // إعادة إضافة العمود بدون FK لتجنب مشاكل المحركات
        Schema::table('question_bank_folders', function (Blueprint $table) {
            if (!Schema::hasColumn('question_bank_folders', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable();
            }
        });
        // يمكن إعادة إضافة FK إذا لزم لاحقاً
    }
};