<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Folder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\ZoomLecture;

class Course extends Model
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
     * جميع المجلدات عبر الدورة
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
     * Scope للدورات النشطة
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
        // عدّ الدروس المرتبطة بالدورة عبر course_id مع دعم البيانات القديمة عبر subject_id
        return \App\Models\Lesson::where(function($q) {
            $q->where('course_id', $this->id)
              ->orWhere('subject_id', $this->id);
        })->count();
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
        return $this->hasMany(CourseSubscription::class);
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
        $path = $this->image;
        if ($path) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            $publicFile = public_path($path);
            if (is_file($publicFile)) {
                return asset($path);
            }
            return asset('storage/' . $path);
        }
        return asset('assets/images/default-course.png');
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
    public function zoomLectures(): HasMany
    {
        return $this->hasMany(ZoomLecture::class)->orderBy('starts_at', 'desc');
    }
}

