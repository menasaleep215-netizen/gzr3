<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionPauseRequest extends Model
{
    protected $fillable = [
        'course_subscription_id',
        'days',
        'reason',
        'status', // pending, approved, rejected
        'approved_at',
        'rejected_at',
        'reviewed_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(CourseSubscription::class, 'course_subscription_id');
    }
}