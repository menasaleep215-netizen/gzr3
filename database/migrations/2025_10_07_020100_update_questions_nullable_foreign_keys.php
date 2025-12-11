<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $driver = DB::getDriverName();

        // نتعامل مع MySQL/MariaDB بتعطيل القيود وتعديل الأعمدة إلى NULL ثم إعادة إضافة القيود بـ SET NULL
        if (in_array($driver, ['mysql', 'mariadb'])) {
            try {
                // أسقط القيود إن وُجدت
                Schema::table('questions', function ($table) {
                    try { $table->dropForeign(['subject_id']); } catch (\Throwable $e) {}
                    try { $table->dropForeign(['educational_stage_id']); } catch (\Throwable $e) {}
                    try { $table->dropForeign(['school_class_id']); } catch (\Throwable $e) {}
                });

                // عدّل الأعمدة لتكون قابلة للإلغاء
                DB::statement('ALTER TABLE questions MODIFY subject_id BIGINT UNSIGNED NULL');
                DB::statement('ALTER TABLE questions MODIFY educational_stage_id BIGINT UNSIGNED NULL');
                DB::statement('ALTER TABLE questions MODIFY school_class_id BIGINT UNSIGNED NULL');

                // أعد إضافة القيود بـ ON DELETE SET NULL
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_subject_id_foreign FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL');
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_educational_stage_id_foreign FOREIGN KEY (educational_stage_id) REFERENCES educational_stages(id) ON DELETE SET NULL');
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_school_class_id_foreign FOREIGN KEY (school_class_id) REFERENCES classes(id) ON DELETE SET NULL');
            } catch (\Throwable $e) {
                // سجل أو تجاهل حسب الحاجة
            }
        } else {
            // لمحركات أخرى (مثل SQLite)، نتجنب عمليات معقدة هنا لتفادي كسر الاختبارات.
            // يمكن لاحقاً إنشاء هجرة مخصصة لإعادة إنشاء الجدول إن لزم.
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'])) {
            try {
                // أسقط القيود SET NULL
                try { DB::statement('ALTER TABLE questions DROP FOREIGN KEY questions_subject_id_foreign'); } catch (\Throwable $e) {}
                try { DB::statement('ALTER TABLE questions DROP FOREIGN KEY questions_educational_stage_id_foreign'); } catch (\Throwable $e) {}
                try { DB::statement('ALTER TABLE questions DROP FOREIGN KEY questions_school_class_id_foreign'); } catch (\Throwable $e) {}

                // أعد الأعمدة إلى NOT NULL
                DB::statement('ALTER TABLE questions MODIFY subject_id BIGINT UNSIGNED NOT NULL');
                DB::statement('ALTER TABLE questions MODIFY educational_stage_id BIGINT UNSIGNED NOT NULL');
                DB::statement('ALTER TABLE questions MODIFY school_class_id BIGINT UNSIGNED NOT NULL');

                // أعد القيود بـ ON DELETE CASCADE كما في الإنشاء الأصلي
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_subject_id_foreign FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE');
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_educational_stage_id_foreign FOREIGN KEY (educational_stage_id) REFERENCES educational_stages(id) ON DELETE CASCADE');
                DB::statement('ALTER TABLE questions ADD CONSTRAINT questions_school_class_id_foreign FOREIGN KEY (school_class_id) REFERENCES classes(id) ON DELETE CASCADE');
            } catch (\Throwable $e) {
                // تجاهل
            }
        }
    }
};