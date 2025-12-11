<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء مستخدم مدرس تجريبي
        User::create([
            'name' => 'أحمد محمد - مدرس',
            'email' => 'teacher@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'email_verified_at' => now(),
        ]);

        // إنشاء مستخدم طالب تجريبي
        User::create([
            'name' => 'سارة علي - طالبة',
            'email' => 'student@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'email_verified_at' => now(),
        ]);

        // إنشاء مستخدم إداري (مدرس)
        User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'email_verified_at' => now(),
        ]);
    }
}
