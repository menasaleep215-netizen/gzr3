<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ZoomLecture extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'platform',
        'zoom_url',
        'zoom_meeting_id',
        'zoom_password',
        'teams_url',
        'teams_meeting_id',
        'starts_at',
        'duration',
        'is_published',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'zoom_lecture_student', 'zoom_lecture_id', 'student_id')
            ->withTimestamps();
    }

    public function getJoinUrlAttribute(): ?string
    {
        return match ($this->platform) {
            'teams' => $this->teams_url ?: null,
            default => $this->zoom_url ?: null,
        };
    }

    public function getPlatformLabelAttribute(): string
    {
        return match ($this->platform) {
            'teams' => 'مايكروسوفت تيمز',
            default => 'زووم',
        };
    }
}
