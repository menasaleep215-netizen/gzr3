<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionFolderItem extends Model
{
    protected $fillable = [
        'folder_id',
        'question_id',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(QuestionFolder::class, 'folder_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}