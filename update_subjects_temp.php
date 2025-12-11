<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Subject;

// تحديث المواد ببيانات تجريبية
$subjects = Subject::take(5)->get();

$sampleData = [
    [
        'price' => 150.00,
        'level' => 'متوسط',
        'hours_count' => 40,
        'image' => 'https://via.placeholder.com/400x200/4F46E5/FFFFFF?text=Math'
    ],
    [
        'price' => 0.00,
        'level' => 'مبتدئ',
        'hours_count' => 25,
        'image' => 'https://via.placeholder.com/400x200/10B981/FFFFFF?text=Arabic'
    ],
    [
        'price' => 200.00,
        'level' => 'متقدم',
        'hours_count' => 60,
        'image' => 'https://via.placeholder.com/400x200/F59E0B/FFFFFF?text=English'
    ],
    [
        'price' => 120.00,
        'level' => 'متوسط',
        'hours_count' => 35,
        'image' => 'https://via.placeholder.com/400x200/8B5CF6/FFFFFF?text=Science'
    ],
    [
        'price' => 0.00,
        'level' => 'مبتدئ',
        'hours_count' => 30,
        'image' => 'https://via.placeholder.com/400x200/EF4444/FFFFFF?text=History'
    ]
];

foreach ($subjects as $index => $subject) {
    if (isset($sampleData[$index])) {
        $subject->update($sampleData[$index]);
        echo "Updated subject: {$subject->name}\n";
    }
}

echo "All subjects updated successfully!\n";