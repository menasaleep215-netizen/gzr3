<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionNoteReply;
use App\Models\StudentQuestionNote;
use App\Notifications\QuestionNoteReplied;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionNoteReplyController extends Controller
{
    public function show(StudentQuestionNote $note)
    {
        $teacher = Auth::user();
        $student = Auth::guard('student')->user();

        // السماح فقط لصاحب الملاحظة (الطالب) أو أي معلم
        if (!$teacher && (!$student || $student->id !== $note->student_id)) {
            abort(403);
        }

        // تحميل الردود مع العلاقات، وترتيبها من الأحدث إلى الأقدم
        $note->load([
            'student',
            'question',
            'replies' => function($query) {
                $query->orderByDesc('created_at')->with(['teacher', 'student']);
            },
        ]);
        $question = $note->question;

        // عند فتح صفحة المحادثة، علّم إشعارات الرد على هذه الملاحظة كمقروءة للطالب
        if ($student) {
            try {
                $student->unreadNotifications
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->each(function($notification) use ($note) {
                        $data = $notification->data ?? [];
                        if (($data['note_id'] ?? null) === $note->id) {
                            $notification->markAsRead();
                        }
                    });
            } catch (\Throwable $e) {
                // نتجاهل مشاكل الإشعارات حتى لا تعيق العرض
            }
        }

        // وكذلك علّم إشعارات المعلم كمقروءة إذا كان هو من فتح المحادثة
        if ($teacher) {
            try {
                $teacher->unreadNotifications
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->each(function($notification) use ($note) {
                        $data = $notification->data ?? [];
                        if (($data['note_id'] ?? null) === $note->id) {
                            $notification->markAsRead();
                        }
                    });
            } catch (\Throwable $e) {
                // نتجاهل مشاكل الإشعارات حتى لا تعيق العرض
            }
        }

        return view('question_notes.show', compact('note', 'question', 'teacher', 'student'));
    }

    public function store(Request $request, StudentQuestionNote $note)
    {
        $teacher = Auth::user();
        $student = Auth::guard('student')->user();

        if (!$teacher && (!$student || $student->id !== $note->student_id)) {
            abort(403);
        }

        $data = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('question_notes/replies', 'public');
        }

        $reply = new QuestionNoteReply([
            'note_id' => $note->id,
            'content' => $data['content'],
            'sender_type' => $teacher ? 'teacher' : 'student',
            'user_id' => $teacher ? $teacher->id : null,
            'student_id' => $student ? $student->id : null,
            'image_path' => $imagePath,
        ]);

        $reply->save();

        // إشعار الطرف الآخر
        try {
            if ($teacher) {
                // أشعر الطالب
                if ($note->student) {
                    $note->student->notify(new QuestionNoteReplied($note, $reply));
                }
            } else {
                // الطالب يرد: أشعر معلم السؤال إن وجد
                $question = $note->question()->with('creator')->first();
                if ($question && $question->creator) {
                    $question->creator->notify(new QuestionNoteReplied($note, $reply));
                }
            }
        } catch (\Throwable $e) {
            // نتجاهل الأخطاء في الإشعارات حتى لا تعيق الحفظ
        }

        return redirect()->route('question-notes.show', $note->id)->with('status', __('تم إرسال الرد بنجاح'));
    }
}