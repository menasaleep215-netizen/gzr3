<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // تشغيل سيدرز نظام إدارة المدارس
        $this->call([
            UserSeeder::class,
            EducationalStageSeeder::class,
            SchoolClassSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            StudentTeacherSeeder::class,
            SubjectSeeder::class,
            LessonSeeder::class,
        ]);
    }
}
