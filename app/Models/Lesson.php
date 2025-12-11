<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'description',
        'content',
        'video_url',
        'video_urls',
        'attachments',
        'duration',
        'order',
        'difficulty',
        'is_published',
        'is_free',
        'course_id',
        'folder_id',
        'educational_stage_id',
        'school_class_id',
        'teacher_id',
        'zoom_url',
        'zoom_meeting_id',
        'zoom_password',
        'starts_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'video_urls' => 'array',
        'is_published' => 'boolean',
        'is_free' => 'boolean',
        'duration' => 'integer',
        'order' => 'integer',
        'starts_at' => 'datetime'
    ];

    /**
     * علاقة مع الدورة
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * علاقة مع المادة
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * علاقة مع المجلد
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    /**
     * علاقة مع أسئلة الدرس
     */
    public function lessonQuestions()
    {
        return $this->hasMany(LessonQuestion::class);
    }

    /**
     * علاقة مع اختبار الدرس
     */
    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    /**
     * علاقة مع المرحلة الدراسية
     */
    public function educationalStage(): BelongsTo
    {
        return $this->belongsTo(EducationalStage::class);
    }

    /**
     * علاقة مع الصف الدراسي
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * علاقة مع المعلم
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * علاقة مع الأسئلة (many-to-many)
     */
    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'lesson_questions')
                    ->withPivot(['order', 'points', 'is_required'])
                    ->withTimestamps()
                    ->orderBy('lesson_questions.order');
    }

    /**
     * الحصول على الأسئلة الإجبارية فقط
     */
    public function requiredQuestions(): BelongsToMany
    {
        return $this->questions()->wherePivot('is_required', true);
    }

    /**
     * الحصول على الأسئلة الاختيارية فقط
     */
    public function optionalQuestions(): BelongsToMany
    {
        return $this->questions()->wherePivot('is_required', false);
    }

    /**
     * الإعجابات المرتبطة بالدرس
     */
    public function likes()
    {
        return $this->hasMany(LessonLike::class);
    }

    /**
     * التعليقات المرتبطة بالدرس
     */
    public function comments()
    {
        return $this->hasMany(LessonComment::class)->latest();
    }

    /**
     * عدّاد الإعجابات
     */
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    /**
     * Scope للدروس المنشورة
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope للدروس النشطة (المنشورة)
     */
    public function scopeActive($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope للدروس المجانية
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * Scope للترتيب
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope للدروس حسب الدورة
     */
    public function scopeByCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Scope للدروس حسب المرحلة
     */
    public function scopeByStage($query, $stageId)
    {
        return $query->where('educational_stage_id', $stageId);
    }

    /**
     * Scope للدروس حسب الصف
     */
    public function scopeByClass($query, $classId)
    {
        return $query->where('school_class_id', $classId);
    }

    /**
     * الحصول على مدة الدرس مُنسقة
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) {
            return null;
        }

        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;

        if ($hours > 0) {
            return $hours . ' ساعة ' . ($minutes > 0 ? $minutes . ' دقيقة' : '');
        }

        return $minutes . ' دقيقة';
    }

    /**
     * الحصول على مستوى الصعوبة مُترجم
     */
    public function getDifficultyLabelAttribute()
    {
        return match($this->difficulty) {
            'easy' => 'سهل',
            'medium' => 'متوسط',
            'hard' => 'صعب',
            default => 'متوسط'
        };
    }
}
