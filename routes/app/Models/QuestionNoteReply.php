<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionNoteReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'note_id',
        'sender_type',
        'user_id',
        'student_id',
        'content',
        'image_path',
    ];

    public function note()
    {
        return $this->belongsTo(StudentQuestionNote::class, 'note_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}