<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chatter_type',
        'chatter_id',
        'lesson_id',
        'folder_id',
        'message',
        'type', // 'lesson', 'folder', or 'general'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the chat message (polymorphic relationship).
     */
    public function chatter()
    {
        return $this->morphTo();
    }

    /**
     * Get the user that owns the chat message (backward compatibility).
     */
    public function user()
    {
        // إذا كان هناك chatter_type و chatter_id، استخدمهما
        if ($this->chatter_type && $this->chatter_id) {
            return $this->chatter();
        }
        
        // وإلا استخدم العلاقة القديمة
        return $this->belongsTo(User::class);
    }

    /**
     * Get the lesson that this chat belongs to.
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the folder that this chat belongs to.
     */
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    /**
     * Scope a query to only include lesson chats.
     */
    public function scopeLessonChats($query, $lessonId)
    {
        return $query->where('type', 'lesson')
                    ->where('lesson_id', $lessonId)
                    ->with('user')
                    ->orderBy('created_at', 'asc');
    }

    /**
     * Scope a query to only include folder chats.
     */
    public function scopeFolderChats($query, $folderId)
    {
        return $query->where('type', 'folder')
                    ->where('folder_id', $folderId)
                    ->with('user')
                    ->orderBy('created_at', 'asc');
    }

    /**
     * Scope a query to only include general chats.
     */
    public function scopeGeneralChats($query)
    {
        return $query->where('type', 'general')
                    ->with('user')
                    ->orderBy('created_at', 'asc');
    }
}