<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CheckUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "المستخدمون الموجودون:\n";
        
        $users = User::all();
        
        if ($users->count() > 0) {
            foreach ($users as $user) {
                echo "- {$user->email} ({$user->user_type})\n";
            }
        } else {
            echo "لا يوجد مستخدمون في قاعدة البيانات\n";
        }
    }
}