<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentQuestionNote extends Model
{
    protected $fillable = [
        'student_id',
        'question_id',
        'content',
        'visible_to_teacher',
        'privacy',
        'image_path',
    ];

    protected $casts = [
        'visible_to_teacher' => 'boolean',
        'privacy' => 'string',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function replies()
    {
        return $this->hasMany(QuestionNoteReply::class, 'note_id')->orderByDesc('created_at');
    }
}