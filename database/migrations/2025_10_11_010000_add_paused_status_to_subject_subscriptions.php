<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Add 'paused' to the status enum on MySQL. Skip for SQLite.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // Only MySQL needs explicit enum alteration; SQLite uses TEXT under the hood.
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE subject_subscriptions MODIFY COLUMN status ENUM('pending','approved','rejected','paused') NOT NULL DEFAULT 'pending'");
        }
    }

    /**
     * Revert enum to original values. Convert any 'paused' rows to 'pending' before change.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Ensure no invalid enum values remain when reverting
            DB::statement("UPDATE subject_subscriptions SET status = 'pending' WHERE status = 'paused'");
            DB::statement("ALTER TABLE subject_subscriptions MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
        }
    }
};