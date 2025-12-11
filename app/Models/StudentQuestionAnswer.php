<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentQuestionAnswer extends Model
{
    protected $fillable = [
        'student_id',
        'question_id',
        'option_id',
        'answer_text',
        'is_correct',
        'lesson_id',
        'attempted_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'attempted_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class, 'option_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}