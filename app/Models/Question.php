<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'question_text',
        'question_text_en',
        'type',
        'difficulty_level',
        'points',
        'explanation',
        'explanation_en',
        'video_url',
        'video_visibility',
        'correct_answer_image',
        'subject_id',
        'lesson_id',
        'folder_id',
        'educational_stage_id',
        'school_class_id',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'points' => 'integer',
    ];

    // أنواع الأسئلة
    const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    const TYPE_TRUE_FALSE = 'true_false';
    const TYPE_SHORT_ANSWER = 'short_answer';
    const TYPE_ESSAY = 'essay';

    // مستويات الصعوبة
    const DIFFICULTY_EASY = 'easy';
    const DIFFICULTY_MEDIUM = 'medium';
    const DIFFICULTY_HARD = 'hard';

    /**
     * علاقة مع مجلدات بنك الأسئلة
     */
    public function bankFolders(): BelongsToMany
    {
        return $this->belongsToMany(QuestionBankFolder::class, 'question_bank_folder_items')->withTimestamps();
    }

    /**
     * علاقة مباشرة مع مجلد بنك الأسئلة (واحد-لكل سؤال)
     */
    public function bankFolder(): BelongsTo
    {
        return $this->belongsTo(QuestionBankFolder::class, 'folder_id');
    }




    /**
     * الحصول على أنواع الأسئلة
     */
    public static function getTypes()
    {
        return [
            self::TYPE_MULTIPLE_CHOICE => 'اختيار متعدد',
            self::TYPE_TRUE_FALSE => 'صح أو خطأ',
            self::TYPE_SHORT_ANSWER => 'إجابة قصيرة',
            self::TYPE_ESSAY => 'مقالي',
        ];
    }
    public function getTypeLabel(): string  {
        return self::getTypes()[$this->type] ?? $this->type;
    }



    /**
     * الحصول على مستويات الصعوبة
     */
    public static function getDifficultyLevels()
    {
        return [
            self::DIFFICULTY_EASY => 'سهل',
            self::DIFFICULTY_MEDIUM => 'متوسط',
            self::DIFFICULTY_HARD => 'صعب',
        ];
    }
    
    public function getDiffLevelLabel()  {
        return self::getDifficultyLevels()[$this->level] ?? $this->level;
    }

    /**
     * العلاقة مع المادة
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * العلاقة مع الدرس
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * العلاقة مع المرحلة التعليمية
     */
    public function educationalStage(): BelongsTo
    {
        return $this->belongsTo(EducationalStage::class);
    }

    /**
     * العلاقة مع الصف الدراسي
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * العلاقة مع خيارات السؤال
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    /**
     * العلاقة مع منشئ السؤال
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * العلاقة مع الدروس (many-to-many)
     */
    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_questions')
                    ->withPivot(['order', 'points', 'is_required'])
                    ->withTimestamps();
    }

    /**
     * علاقة مع مجلدات الدورات (وليس مجلدات بنك الأسئلة)
     */
    public function folders(): BelongsToMany
    {
        return $this->belongsToMany(Folder::class, 'folder_questions')
            ->withPivot(['order', 'points', 'is_required'])
            ->withTimestamps();
    }

    /**
     * Scope للأسئلة النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope للأسئلة حسب النوع
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope للأسئلة حسب مستوى الصعوبة
     */
    public function scopeOfDifficulty($query, $difficulty)
    {
        return $query->where('difficulty_level', $difficulty);
    }

    /**
     * الحصول على نص نوع السؤال
     */
    public function getTypeTextAttribute()
    {
        return self::getTypes()[$this->type] ?? $this->type;
    }

    /**
     * الحصول على نص مستوى الصعوبة
     */
    public function getDifficultyTextAttribute()
    {
        return self::getDifficultyLevels()[$this->difficulty_level] ?? $this->difficulty_level;
    }

    /**
     * التحقق من كون السؤال اختيار متعدد
     */
    public function isMultipleChoice()
    {
        return $this->type === self::TYPE_MULTIPLE_CHOICE;
    }

    /**
     * التحقق من كون السؤال صح أو خطأ
     */
    public function isTrueFalse()
    {
        return $this->type === self::TYPE_TRUE_FALSE;
    }

    /**
     * العناصر المرتبطة بهذا السؤال في مجلدات الطالب
     */
    public function folderItems(): HasMany
    {
        return $this->hasMany(QuestionFolderItem::class, 'question_id');
    }

    /**
     * إجابات الطلاب المرتبطة بالسؤال
     */
    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentQuestionAnswer::class);
    }

    /**
     * ملاحظات الطلاب المرتبطة بالسؤال
     */
    public function studentNotes(): HasMany
    {
        return $this->hasMany(StudentQuestionNote::class);
    }

    public function getFirstImageUrlAttribute(): ?string
    {
        $html = $this->question_text ?? '';
        if (!$html) {
            return null;
        }
        if (preg_match('/<img[^>]+src=["\']?([^"\'>]+)["\']?/i', $html, $m)) {
            return $m[1] ?? null;
        }
        return null;
    }

    public function getPreviewTextAttribute(): string
    {
        $text = strip_tags($this->question_text ?? '');
        $text = preg_replace('/\s+/u', ' ', trim($text));
        return Str::limit($text, 150);
    }
}
