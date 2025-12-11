<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * عرض صفحة إشعارات الطالب
     */
    public function index()
    {
        $student = Auth::guard('student')->user();
        $notifications = $student ? $student->notifications()->latest()->paginate(10) : collect();
        $unreadCount = $student ? $student->unreadNotifications()->count() : 0;

        return view('student.notifications', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * تعليم كل الإشعارات كمقروءة
     */
    public function markAllRead(Request $request)
    {
        $student = Auth::guard('student')->user();
        if ($student) {
            $student->unreadNotifications->markAsRead();
        }
        return redirect()->route('student.notifications')->with('success', 'تم تعليم جميع الإشعارات كمقروءة');
    }
}