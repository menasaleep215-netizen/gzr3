<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Subject;

try {
    // إنشاء مادة تجريبية جديدة
    $subject = Subject::create([
        'name' => 'مادة تجريبية',
        'name_en' => 'Test Subject',
        'description' => 'هذه مادة تجريبية لاختبار الحقول الجديدة',
        'code' => 'TEST001',
        'color' => '#28a745',
        'icon' => 'fas fa-flask',
        'image' => 'https://via.placeholder.com/300x200/28a745/ffffff?text=Test+Subject',
        'price' => 99.99,
        'level' => 'متوسط',
        'hours_count' => 25,
        'credit_hours' => 3,
        'order' => 999,
        'is_active' => true
    ]);

    echo "تم إنشاء المادة بنجاح!\n";
    echo "ID: " . $subject->id . "\n";
    echo "الاسم: " . $subject->name . "\n";
    echo "السعر: " . $subject->formatted_price . "\n";
    echo "المستوى: " . $subject->level . "\n";
    echo "عدد الساعات: " . $subject->formatted_hours . "\n";
    echo "رابط الصورة: " . $subject->image_url . "\n";

} catch (Exception $e) {
    echo "خطأ في إنشاء المادة: " . $e->getMessage() . "\n";
}