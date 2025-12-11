<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Question;

class QuestionBankFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'description',
        'order',
        'depth',
    ];

    public function parent()
    {
        return $this->belongsTo(QuestionBankFolder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(QuestionBankFolder::class, 'parent_id')->orderBy('order');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'folder_id');
    }
}