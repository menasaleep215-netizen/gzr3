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
            $table->integer('lessons_count')->default(0)->after('hours_count'); // عدد الدروس
            $table->integer('students_count')->default(0)->after('lessons_count'); // عدد الطلاب
            $table->longText('requirements')->nullable()->after('description'); // متطلبات المادة
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['lessons_count', 'students_count', 'requirements']);
        });
    }
};
