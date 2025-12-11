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
        Schema::table('subjects', function (Blueprint $table) {
            // Place after existing column to avoid unknown 'image' column
            $table->enum('level', ['مبتدئ', 'متوسط', 'متقدم'])->default('مبتدئ')->after('icon'); // مستوى المادة
            $table->integer('hours_count')->default(0)->after('level'); // عدد الساعات الإجمالية
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['level', 'hours_count']);
        });
    }
};
