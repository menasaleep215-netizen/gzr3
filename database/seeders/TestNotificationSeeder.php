<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Notifications\SubscriptionStatusChanged;

class TestNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'user@example.com')->first();
        
        if ($user) {
            // إشعار طلب الاشتراك (pending)
            $user->notify(new SubscriptionStatusChanged('pending', [
                'subject_name' => 'الرياضيات',
                'subject_id' => 1,
                'course_url' => '/student/subjects/1'
            ]));
            
            echo "تم إرسال إشعار طلب الاشتراك للمستخدم\n";
        } else {
            echo "لم يتم العثور على المستخدم\n";
        }
    }
}