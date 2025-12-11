<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Folder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'description',
        'requirements',
        'code',
        'color',
        'video_url',
        'image',
        'price',
        'level',
        'hours_count',
        'lessons_count',
        'students_count',
        'credit_hours',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credit_hours' => 'integer',
        'hours_count' => 'integer',
        'lessons_count' => 'integer',
        'students_count' => 'integer',
        'price' => 'decimal:2',
        'order' => 'integer'
    ];

    /**
     * علاقة مع الدروس
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * علاقة مع المجلدات المتداخلة (جذور فقط)
     */
    public function folders(): HasMany
    {
        return $this->hasMany(Folder::class)->whereNull('parent_id')->orderBy('order');
    }

    /**
     * جميع المجلدات عبر المادة
     */
    public function allFolders(): HasMany
    {
        return $this->hasMany(Folder::class)->orderBy('order');
    }

    /**
     * الحصول على الدروس المنشورة فقط
     */
    public function publishedLessons(): HasMany
    {
        return $this->lessons();
        //->where('is_published', true)
    }

    /**
     * Scope للمواد النشطة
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
     * الحصول على عدد الدروس
     */
    public function getLessonsCountAttribute()
    {
        return $this->lessons()->count();
    }

    /**
     * الحصول على عدد الدروس المنشورة
     */
    public function getPublishedLessonsCountAttribute()
    {
        return $this->publishedLessons()->count();
    }

    /**
     * علاقة مع الاشتراكات
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(SubjectSubscription::class);
    }

    /**
     * الحصول على الاشتراكات المعلقة
     */
    public function pendingSubscriptions(): HasMany
    {
        return $this->subscriptions()->where('status', 'pending');
    }

    /**
     * الحصول على الاشتراكات المقبولة
     */
    public function approvedSubscriptions(): HasMany
    {
        return $this->subscriptions()->where('status', 'approved');
    }

    /**
     * الحصول على رابط الصورة
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('assets/images/default-subject.png');
    }

    /**
     * الحصول على السعر مع العملة
     */
    public function getFormattedPriceAttribute()
    {
        if ($this->price == 0) {
            return 'مجاني';
        }
        return number_format($this->price, 2) . ' ريال';
    }

    /**
     * الحصول على لون المستوى
     */
    public function getLevelColorAttribute()
    {
        return match($this->level) {
            'مبتدئ' => 'success',
            'متوسط' => 'warning', 
            'متقدم' => 'danger',
            default => 'primary'
        };
    }

    /**
     * الحصول على عدد الساعات مع النص
     */
    public function getFormattedHoursAttribute()
    {
        return $this->hours_count . ' ساعة';
    }
}
