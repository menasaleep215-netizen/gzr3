<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Question;

// Find questions with HTML entities
$questions = Question::where('question_text', 'like', '%&lt;%')
    ->orWhere('question_text', 'like', '%&gt;%')
    ->get();

echo "Found " . $questions->count() . " questions with HTML entities\n";

foreach ($questions as $question) {
    $originalText = $question->question_text;
    $decodedText = html_entity_decode($originalText);
    
    if ($originalText !== $decodedText) {
        $question->question_text = $decodedText;
        $question->save();
        echo "Updated question ID: " . $question->id . "\n";
    }
}

echo "All questions updated successfully!\n";