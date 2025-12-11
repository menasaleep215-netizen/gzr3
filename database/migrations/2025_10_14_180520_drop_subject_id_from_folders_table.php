<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('folders', 'subject_id')) {
            // حاول إسقاط المفتاح الأجنبي إن وُجد
            try {
                DB::statement('ALTER TABLE folders DROP FOREIGN KEY folders_subject_id_foreign');
            } catch (\Throwable $e) {
                // تجاهل إذا لم يكن المفتاح موجودًا أو الاسم مختلفًا
            }

            // حاول إسقاط الفهرس المركّب إن وُجد
            try {
                DB::statement('ALTER TABLE folders DROP INDEX folders_subject_id_parent_id_index');
            } catch (\Throwable $e) {
                // تجاهل إذا لم يكن الفهرس موجودًا
            }

            // إسقاط العمود
            Schema::table('folders', function (Blueprint $table) {
                $table->dropColumn('subject_id');
            });
        }
    }

    public function down(): void
    {
        // إعادة إضافة العمود بدون مفتاح أجنبي لتجنب مشاكل الإرجاع
        Schema::table('folders', function (Blueprint $table) {
            if (!Schema::hasColumn('folders', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable()->after('id');
            }
        });

        // إعادة إضافة الفهرس إذا رغبت
        try {
            DB::statement('ALTER TABLE folders ADD INDEX folders_subject_id_parent_id_index (subject_id, parent_id)');
        } catch (\Throwable $e) {
            // تجاهل إذا فشل إنشاء الفهرس
        }
    }
};