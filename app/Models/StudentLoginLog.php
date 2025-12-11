<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentLoginLog extends Model
{
    protected $fillable = [
        'student_id',
        'ip_address',
        'user_agent',
        'logged_in_at',
        'logged_out_at',
        'session_id',
    ];

    public $timestamps = false;
}