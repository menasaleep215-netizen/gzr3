<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'student_id',
        'course_id',
    ];

    /**
     * العلاقة مع الطالب
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * العناصر المرتبطة بالمجلد
     */
    public function items()
    {
        return $this->hasMany(QuestionFolderItem::class, 'folder_id');
    }

    /**
     * الأسئلة المرتبطة بالمجلد مباشرة
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class, 'question_folder_items', 'folder_id', 'question_id');
    }

    /**
     * العلاقة مع الدورة
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}