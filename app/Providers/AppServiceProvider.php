<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Schema\Blueprint;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Development guard: ensure sqlite schema is present before route model binding
        try {
            if (App::environment('local') && config('database.default') === 'sqlite') {
                // If core tables are missing, attempt to run migrations once
                $required = ['migrations', 'courses', 'folders', 'questions'];
                $missing = false;
                foreach ($required as $tbl) {
                    if (!Schema::hasTable($tbl)) { $missing = true; break; }
                }
                if ($missing) {
                    Artisan::call('migrate', ['--force' => true]);
                }
                // Stronger fallback: create essential tables if still missing
                $this->ensureCoreTables();
            }
        } catch (\Throwable $e) {
            // Avoid breaking the app if migrations cannot run in web context
            // logger()->warning('Auto-migrate skipped: '.$e->getMessage());
        }

        // تمرير إشعارات الطالب للترويسة إذا كان مسجلاً
        View::composer('student.include.navbar', function ($view) {
            $student = Auth::guard('student')->user();
            $notifications = collect();
            $unreadCount = 0;
            if ($student) {
                // جلب آخر 10 إشعارات
                $notifications = $student->notifications()->latest()->take(10)->get();
                $unreadCount = $student->unreadNotifications()->count();
            }
            $view->with([
                'studentNotifications' => $notifications,
                'studentUnreadCount' => $unreadCount,
            ]);
        });
    }

    /**
     * Ensure essential sqlite tables exist for local development.
     * Mirrors app expectations to prevent "no such table" errors during route model binding.
     */
    private function ensureCoreTables(): void
    {
        // courses
        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('name_en')->nullable();
                $table->text('description')->nullable();
                $table->string('code')->unique();
                $table->string('color', 7)->default('#007bff');
                $table->string('icon')->nullable();
                $table->integer('credit_hours')->default(1);
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->text('requirements')->nullable();
                $table->string('video_url')->nullable();
                $table->string('image')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->string('level')->default('مبتدئ');
                $table->integer('hours_count')->default(0);
                $table->integer('lessons_count')->default(0);
                $table->integer('students_count')->default(0);
                $table->timestamps();
            });
        }

        // folders (align with model: course_id)
        if (!Schema::hasTable('folders')) {
            Schema::create('folders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('order')->default(0);
                $table->unsignedInteger('depth')->default(0);
                $table->timestamps();

                $table->foreign('parent_id')->references('id')->on('folders')->cascadeOnDelete();
                $table->index(['course_id', 'parent_id']);
            });
        } elseif (!Schema::hasColumn('folders', 'course_id')) {
            // Existing schema may use subject_id; add course_id column to satisfy app expectations
            Schema::table('folders', function (Blueprint $table) {
                $table->unsignedBigInteger('course_id')->nullable()->after('id');
                $table->index(['course_id']);
            });
        }

        // questions (minimal columns to support UI)
        if (!Schema::hasTable('questions')) {
            Schema::create('questions', function (Blueprint $table) {
                $table->id();
                $table->text('question_text');
                $table->string('type');
                $table->string('difficulty_level')->default('medium');
                $table->integer('points')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->index(['type']);
                $table->index(['is_active', 'difficulty_level']);
            });
        }
    }
}
