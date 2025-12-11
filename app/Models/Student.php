<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Student extends Authenticatable
{
    use HasFactory,  Notifiable;

    protected $fillable = [
        'student_id',
        'name',
        'name_en',
        'username',
        'email',
        'phone',
        'birth_date',
        'gender',
        'address',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'medical_notes',
        'enrollment_date',
        'status',
        'national_id',
        'photo',
        'educational_stage_id',
        'school_class_id',
        'is_active',
        'password'
    ];






protected $hidden = [
'password', 'remember_token',
];

/**
 * العلاقة مع مجلدات الأسئلة
 */
public function questionFolders()
{
    return $this->hasMany(QuestionFolder::class);
}






    protected $casts = [
        'birth_date' => 'date',
        'enrollment_date' => 'date',
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',

    ];

    /**
     * العلاقة مع المرحلة الدراسية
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
     * العلاقة مع المدرسين (many-to-many)
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'student_teacher')
                    ->withPivot(['course', 'course_en', 'assigned_date', 'end_date', 'status', 'notes', 'grade'])
                    ->withTimestamps();
    }

    /**
     * المدرسين النشطين فقط
     */
    public function activeTeachers(): BelongsToMany
    {
        return $this->teachers()->wherePivot('status', 'active');
    }

    /**
     * المدرسين حسب الدورة
     */
    public function teachersByCourse(string $course): BelongsToMany
    {
        return $this->teachers()->wherePivot('course', $course);
    }

    /**
     * إعجابات الدروس لهذا الطالب
     */
    public function lessonLikes()
    {
        return $this->hasMany(LessonLike::class);
    }

    /**
     * تعليقات الدروس لهذا الطالب
     */
    public function lessonComments()
    {
        return $this->hasMany(LessonComment::class);
    }

    /**
     * نطاق للطلاب النشطين
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }

    /**
     * نطاق للطلاب حسب المرحلة
     */
    public function scopeByStage($query, $stageId)
    {
        return $query->where('educational_stage_id', $stageId);
    }

    /**
     * نطاق للطلاب حسب الصف
     */
    public function scopeByClass($query, $classId)
    {
        return $query->where('school_class_id', $classId);
    }

    /**
     * نطاق للطلاب حسب الجنس
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * نطاق للطلاب حسب الحالة
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * الحصول على الاسم الكامل
     */
    public function getFullNameAttribute(): string
    {
        return $this->name . ($this->name_en ? ' (' . $this->name_en . ')' : '');
    }

    /**
     * الحصول على العمر
     */
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    /**
     * الحصول على عدد المدرسين النشطين
     */
    public function getActiveTeachersCountAttribute(): int
    {
        return $this->activeTeachers()->count();
    }

    /**
     * الحصول على حالة الطالب مترجمة
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'graduated' => 'متخرج',
            'transferred' => 'محول',
            default => $this->status
        };
    }

    /**
     * الحصول على الجنس مترجم
     */
    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male' ? 'ذكر' : 'أنثى';
    }

    /**
     * الحصول على معلومات الصف والمرحلة
     */
    public function getClassInfoAttribute(): string
    {
        return $this->schoolClass->name . ' - ' . $this->educationalStage->name;
    }
    public function zoomLectures(): BelongsToMany
    {
        return $this->belongsToMany(ZoomLecture::class, 'zoom_lecture_student', 'student_id', 'zoom_lecture_id')
                     ->withTimestamps();
    }

    /**
     * إجابات الطالب على الأسئلة
     */
    public function questionAnswers(): HasMany
    {
        return $this->hasMany(StudentQuestionAnswer::class);
    }

    /**
     * ملاحظات الطالب على الأسئلة
     */
    public function questionNotes(): HasMany
    {
        return $this->hasMany(StudentQuestionNote::class);
    }

    public function courseSubscriptions(): HasMany
    {
        return $this->hasMany(CourseSubscription::class, 'student_id');
    }
}
