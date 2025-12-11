<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseSubscription extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'message',
        'duration_days',
        'teacher_notes',
        'approved_at',
        'approved_by',
        'starts_at',
        'ends_at',
        'paused_at',
        'pause_count'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'paused_at' => 'datetime'
    ];

    /**
     * العلاقة مع الطالب
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * العلاقة مع الدورة
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * العلاقة مع المدرس الذي وافق على الطلب
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * التحقق من حالة الاشتراك
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    /**
     * طلبات الإيقاف المؤقت المرتبطة بالاشتراك
     */
    public function pauseRequests()
    {
        return $this->hasMany(SubscriptionPauseRequest::class, 'course_subscription_id');
    }

    /**
     * الأيام المتبقية للاشتراك
     */
    public function getRemainingDaysAttribute(): ?int
    {
        if (!$this->ends_at || !$this->duration_days) {
            return null;
        }

        // استخدم مقارنة زمنية واضحة، واحتسب الأيام بشكل شامل لليوم الحالي
        $end = $this->ends_at->copy();
        $base = ($this->isPaused() && $this->paused_at) ? $this->paused_at->copy() : now();

        // إذا انتهى الاشتراك بالفعل
        if ($base->greaterThanOrEqualTo($end)) {
            return 0;
        }

        // احسب الأيام المتبقية بشكل شامل لليوم الحالي
        // الفرق بالأيام + 1 ليُحسب اليوم الجاري ضمن المتبقي
        $diffDays = $base->diffInDays($end);
        return max($diffDays + 1, 1);
    }

    /**
     * الإيقافات المتبقية للطالب (حد أقصى 5)
     */
    public function getRemainingPausesAttribute(): int
    {
        $count = (int) ($this->pause_count ?? 0);
        return max(5 - $count, 0);
    }
}

