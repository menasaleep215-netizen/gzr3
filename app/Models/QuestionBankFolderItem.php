<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBankFolderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_bank_folder_id',
        'question_id',
    ];

    public function folder()
    {
        return $this->belongsTo(QuestionBankFolder::class, 'question_bank_folder_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}