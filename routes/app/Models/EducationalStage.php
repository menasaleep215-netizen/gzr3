<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EducationalStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'description',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * علاقة مع الصفوف الدراسية
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class)->orderBy('order');
    }

    /**
     * الحصول على الصفوف النشطة فقط
     */
    public function activeClasses(): HasMany
    {
        return $this->classes()->where('is_active', true);
    }

    /**
     * علاقة مع الطلاب
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * الحصول على الطلاب النشطين فقط
     */
    public function activeStudents(): HasMany
    {
        return $this->students()->where('is_active', true)->where('status', 'active');
    }

    /**
     * Scope للمراحل النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope للترتيب
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}