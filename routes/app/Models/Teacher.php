<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'email',
        'phone',
        'specialization',
        'specialization_en',
        'bio',
        'hire_date',
        'salary',
        'status',
        'address',
        'birth_date',
        'gender',
        'qualification',
        'experience_years',
        'is_active'
    ];

    protected $casts = [
        'hire_date' => 'date',
        'birth_date' => 'date',
        'salary' => 'decimal:2',
        'experience_years' => 'integer',
        'is_active' => 'boolean'
    ];

    /**
     * العلاقة مع الطلاب (many-to-many)
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_teacher')
                    ->withPivot(['course', 'course_en', 'assigned_date', 'end_date', 'status', 'notes', 'grade'])
                    ->withTimestamps();
    }

    /**
     * الطلاب النشطون فقط
     */
    public function activeStudents(): BelongsToMany
    {
        return $this->students()->wherePivot('status', 'active');
    }

    /**
     * الطلاب حسب الدورة
     */
    public function studentsByCourse(string $course): BelongsToMany
    {
        return $this->students()->wherePivot('course', $course);
    }

    /**
     * نطاق للمدرسين النشطين
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }

    /**
     * نطاق للمدرسين حسب التخصص
     */
    public function scopeBySpecialization($query, $specialization)
    {
        return $query->where('specialization', $specialization);
    }

    /**
     * نطاق للمدرسين حسب الجنس
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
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
     * الحصول على عدد الطلاب النشطين
     */
    public function getActiveStudentsCountAttribute(): int
    {
        return $this->activeStudents()->count();
    }

    /**
     * الحصول على حالة المدرس مترجمة
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'on_leave' => 'في إجازة',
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
}