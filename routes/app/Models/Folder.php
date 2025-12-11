<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Lesson;
use App\Models\Question;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'parent_id',
        'name',
        'description',
        'order',
        'depth',
    ];

    protected $casts = [
        'order' => 'integer',
        'depth' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Folder::class, 'parent_id')->orderBy('order');
    }

    /**
     * الدروس المرتبطة بهذا المجلد
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * الأسئلة المرتبطة بهذا المجلد (علاقة many-to-many عبر pivot folder_questions)
     */
    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'folder_questions')
            ->withPivot(['order', 'points', 'is_required'])
            ->withTimestamps();
    }
}