<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'folder_id')) {
                $table->foreignId('folder_id')
                    ->nullable()
                    ->constrained('question_bank_folders')
                    ->nullOnDelete()
                    ->after('lesson_id');
                $table->index('folder_id');
            }
        });

        // Backfill folder_id from pivot table if present
        if (Schema::hasTable('question_bank_folder_items')) {
            $items = DB::table('question_bank_folder_items')
                ->select('question_id', DB::raw('MIN(question_bank_folder_id) as folder_id'))
                ->groupBy('question_id')
                ->get();

            foreach ($items as $item) {
                DB::table('questions')
                    ->where('id', $item->question_id)
                    ->whereNull('folder_id')
                    ->update(['folder_id' => $item->folder_id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (Schema::hasColumn('questions', 'folder_id')) {
                $table->dropForeign(['folder_id']);
                $table->dropIndex(['folder_id']);
                $table->dropColumn('folder_id');
            }
        });
    }
};