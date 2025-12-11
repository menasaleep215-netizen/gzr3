<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'question_id',
        'order',
        'points',
        'is_required'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'order' => 'integer',
        'points' => 'integer'
    ];

    /**
     * علاقة مع الدرس
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * علاقة مع السؤال
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}