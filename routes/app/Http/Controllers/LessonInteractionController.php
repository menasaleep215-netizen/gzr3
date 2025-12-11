<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonLike;
use App\Models\LessonComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonInteractionController extends Controller
{
    public function toggleLike(Request $request, Lesson $lesson)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'unauthenticated'], 401);
            }
            return redirect()->route('student.login')->with('error', 'يجب تسجيل الدخول');
        }

        $existing = LessonLike::where('lesson_id', $lesson->id)
            ->where('student_id', $student->id)
            ->first();

        // إذا كان الطالب قد أعجب بالفعل، لا نقوم بإلغاء الإعجاب
        if ($existing) {
            $likesCount = LessonLike::where('lesson_id', $lesson->id)->count();
            if ($request->expectsJson()) {
                return response()->json([
                    'liked' => true,
                    'likesCount' => $likesCount,
                    'status' => 'already_liked',
                ]);
            }
            return back()->with('status', 'سبق الإعجاب بهذا الدرس');
        }

        LessonLike::create([
            'lesson_id' => $lesson->id,
            'student_id' => $student->id,
        ]);

        $likesCount = LessonLike::where('lesson_id', $lesson->id)->count();
        if ($request->expectsJson()) {
            return response()->json([
                'liked' => true,
                'likesCount' => $likesCount,
                'status' => 'liked',
            ]);
        }
        return back()->with('status', 'تم الإعجاب بالدرس');
    }

    public function storeComment(Request $request, Lesson $lesson)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login')->with('error', 'يجب تسجيل الدخول');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        LessonComment::create([
            'lesson_id' => $lesson->id,
            'student_id' => $student->id,
            'content' => $validated['content'],
        ]);

        return back()->with('status', 'تم إضافة التعليق');
    }

    public function replyComment(Request $request, Lesson $lesson, LessonComment $comment)
    {
        $user = Auth::user();
        if (!$user || $user->user_type !== 'teacher') {
            abort(403, 'غير مصرح لك');
        }

        if ($comment->lesson_id !== $lesson->id) {
            abort(404);
        }

        $validated = $request->validate([
            'reply_content' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([
            'reply_content' => $validated['reply_content'],
            'replied_by' => $user->id,
            'replied_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => 'تم إضافة الرد على الملاحظة',
            ]);
        }

        return back()->with('status', 'تم إضافة الرد على الملاحظة');
    }
}