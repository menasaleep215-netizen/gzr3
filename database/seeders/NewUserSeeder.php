<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class NewUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء مستخدم جديد
        $user = User::create([
            'name' => 'مستخدم جديد',
            'email' => 'user@example.com',
            'username' => 'newuser',
            'user_type' => 'teacher',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);

        echo "تم إنشاء المستخدم بنجاح - ID: {$user->id}\n";
        echo "البريد الإلكتروني: {$user->email}\n";
        echo "اسم المستخدم: {$user->username}\n";
        echo "كلمة المرور: 12345678\n";
    }
}