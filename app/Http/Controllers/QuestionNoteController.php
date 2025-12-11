<?php

namespace App\Http\Controllers;

use App\Models\StudentQuestionNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionNoteController extends Controller
{
    /**
     * عرض قائمة كل ملاحظات الأسئلة مع عدد الردود ومؤشر غير مقروء
     */
    public function index(Request $request)
    {
        $teacher = Auth::user();
        $student = Auth::guard('student')->user();

        if (!$teacher && !$student) {
            abort(403, 'يجب تسجيل الدخول كمعلم أو طالب');
        }

        // جمع معرفات الملاحظات التي لديها ردود غير مقروءة للمستخدم الحالي (قبل الاستعلام لترتيب النتائج)
        $unreadNoteIds = collect();
        try {
            if ($teacher) {
                $unreadNoteIds = $teacher->unreadNotifications()
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->get()
                    ->pluck('data.note_id')
                    ->filter()
                    ->unique();
            } elseif ($student) {
                $unreadNoteIds = $student->unreadNotifications()
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->get()
                    ->pluck('data.note_id')
                    ->filter()
                    ->unique();
            }
        } catch (\Throwable $e) {
            $unreadNoteIds = collect();
        }

        $notesQuery = StudentQuestionNote::query();

        if ($teacher) {
            // ملاحظات يمكن للمعلم رؤيتها: shared/public أو المتوافقة مع الحقل القديم visible_to_teacher
            $notesQuery->where(function ($q) {
                $q->whereIn('privacy', ['shared', 'public'])
                    ->orWhere(function ($qq) {
                        $qq->whereNull('privacy')->where('visible_to_teacher', true);
                    });
            });
        } else {
            // الطالب يرى ملاحظاته فقط
            $notesQuery->where('student_id', $student->id);
        }

        // ترتيب: غير المقروء أولًا ثم المقروء، ثم الأحدث
        if ($unreadNoteIds->count() > 0) {
            $idsList = $unreadNoteIds->map(function ($id) { return (int) $id; })->implode(',');
            $notesQuery->orderByRaw("CASE WHEN id IN ($idsList) THEN 0 ELSE 1 END");
        }
        $notesQuery->orderByDesc('created_at');

        $notes = $notesQuery
            ->with(['student', 'question'])
            ->withCount('replies')
            ->paginate(20)
            ->withQueryString();

        return view('question_notes.index', compact('notes', 'teacher', 'student', 'unreadNoteIds'));
    }
}