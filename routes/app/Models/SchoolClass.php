<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name',
        'name_en',
        'description',
        'educational_stage_id',
        'order',
        'capacity',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'capacity' => 'integer',
        'educational_stage_id' => 'integer'
    ];

    /**
     * علاقة مع المرحلة الدراسية
     */
    public function educationalStage(): BelongsTo
    {
        return $this->belongsTo(EducationalStage::class);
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
     * Scope للصفوف النشطة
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

    /**
     * Scope للصفوف حسب المرحلة
     */
    public function scopeByStage($query, $stageId)
    {
        return $query->where('educational_stage_id', $stageId);
    }

    /**
     * الحصول على الاسم الكامل للصف مع المرحلة
     */
    public function getFullNameAttribute()
    {
        return $this->educationalStage->name . ' - ' . $this->name;
    }
}