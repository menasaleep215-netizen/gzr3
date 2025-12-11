<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Subject;

try {
    $subject = new Subject();
    $subject->name = 'مادة اختبار الحقول الجديدة';
    $subject->name_en = 'Test Subject New Fields';
    $subject->description = '<p>هذا وصف تجريبي للمادة مع <strong>تنسيق غني</strong></p>';
    $subject->requirements = '<p>المتطلبات: <ul><li>معرفة أساسية بالبرمجة</li><li>جهاز كمبيوتر</li></ul></p>';
    $subject->code = 'TEST' . time();
    $subject->credit_hours = 3;
    $subject->price = 150.00;
    $subject->level = 'مبتدئ';
    $subject->hours_count = 40;
    $subject->lessons_count = 12;
    $subject->students_count = 25;
    $subject->order = 1;
    $subject->is_active = true;
    
    $subject->save();
    
    echo "Subject created successfully with ID: " . $subject->id . "\n";
    echo "Name: " . $subject->name . "\n";
    echo "Description: " . $subject->description . "\n";
    echo "Requirements: " . $subject->requirements . "\n";
    echo "Lessons Count: " . $subject->lessons_count . "\n";
    echo "Students Count: " . $subject->students_count . "\n";
    echo "Price: " . $subject->price . "\n";
    echo "Level: " . $subject->level . "\n";
    echo "Hours Count: " . $subject->hours_count . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}