<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionFolder;
use App\Models\QuestionFolderItem;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentQuestionAnswer;
use App\Models\StudentQuestionNote;
use App\Models\CourseSubscription;
use App\Notifications\PublicNoteAdded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionFolderController extends Controller
{
    /**
     * عرض مجلدات الأسئلة للطالب
     */
    public function index(Request $request)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        $selectedCourseId = $request->query('course_id');

        // دورات الطالب المعتمدة لاستخدامها في الفلتر والإنشاء
        $courses = Course::whereHas('subscriptions', function ($q) use ($student) {
                $q->where('student_id', $student->id)
                  ->whereIn('status', ['approved', 'pending']);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'name_en']);

        // في حال لا توجد دورات مرتبطة باشتراكات الطالب (قد يكون جديدًا)، اعرض الدورات النشطة كخيار
        if ($courses->isEmpty()) {
            $courses = Course::active()
                ->orderBy('name')
                ->get(['id', 'name', 'name_en']);
        }

        $folders = QuestionFolder::where('student_id', $student->id)
            ->when($selectedCourseId, function ($q) use ($selectedCourseId) {
                $q->where('course_id', $selectedCourseId);
            })
            ->with(['items', 'course'])
            ->orderByDesc('created_at')
            ->get();

        return view('student.question_folders.index', compact('folders', 'courses', 'selectedCourseId'));
    }

    /**
     * إنشاء مجلد أسئلة جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
        ]);

        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        $course = Course::findOrFail($request->course_id);

        QuestionFolder::create([
            'name' => trim($request->name . ' - ' . $course->name),
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);

        return redirect()->route('student.question-folders.index')
            ->with('success', 'تم إنشاء المجلد بنجاح');
    }

    /**
     * تحديث اسم مجلد الأسئلة
     */
    public function update(Request $request, QuestionFolder $question_folder)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $question_folder->update([
            'name' => $request->name,
        ]);

        return redirect()->route('student.question-folders.index')
            ->with('success', 'تم تحديث المجلد بنجاح');
    }

    /**
     * حذف مجلد الأسئلة
     */
    public function destroy(QuestionFolder $question_folder)
    {
        $question_folder->delete();

        return redirect()->route('student.question-folders.index')
            ->with('success', 'تم حذف المجلد بنجاح');
    }

    /**
     * عرض الأسئلة داخل مجلد معين
     */
    public function show(QuestionFolder $question_folder)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        if ($question_folder->student_id !== $student->id) {
            abort(403, 'غير مصرح لك بالوصول لهذا المجلد');
        }

        $questions = $question_folder->items()
            ->with(['question' => function($query) {
                $query->select('id', 'question_text', 'type', 'difficulty_level', 'video_url');
            }])
            ->get();

        return view('student.question_folders.show', compact('question_folder', 'questions'));
    }

    /**
     * ربط سؤال بمجلد للطالب الحالي عبر AJAX
     */
    public function linkQuestion(Request $request)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول كطالب'], 401);
        }

        $validated = $request->validate([
            'folder_id' => ['required', 'integer', 'exists:question_folders,id'],
            'question_id' => ['required', 'integer', 'exists:questions,id'],
        ]);

        $folder = QuestionFolder::where('id', $validated['folder_id'])
            ->where('student_id', $student->id)
            ->first();

        if (!$folder) {
            return response()->json(['success' => false, 'message' => 'هذا المجلد غير متاح لك'], 403);
        }

        $item = QuestionFolderItem::firstOrCreate([
            'folder_id' => $validated['folder_id'],
            'question_id' => $validated['question_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ السؤال في المجلد',
            'item_id' => $item->id,
        ]);
    }

    /**
     * إزالة سؤال من المجلد
     */
    public function removeQuestion(QuestionFolder $folder, Question $question)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        if ($folder->student_id !== $student->id) {
            abort(403, 'غير مصرح لك بالوصول لهذا المجلد');
        }

        QuestionFolderItem::where('folder_id', $folder->id)
            ->where('question_id', $question->id)
            ->delete();

        return redirect()->route('student.question-folders.show', $folder->id)
            ->with('success', 'تم إزالة السؤال من المجلد بنجاح');
    }

    /**
     * عرض تفاصيل سؤال معين للطالب
     */
    public function showQuestion(Question $question)
    {
        // تحميل العلاقات اللازمة لعرض التفاصيل
        $question->load([
            'subject',
            'lesson',
            'educationalStage',
            'schoolClass',
            'creator',
            'options' => function($query) { $query->ordered(); },
        ]);

        $student = Auth::guard('student')->user();
        $studentAnswer = null;
        $notes = collect();
        $publicNotes = collect();
        $unreadNoteIds = collect();
        if ($student) {
            $studentAnswer = StudentQuestionAnswer::where('student_id', $student->id)
                ->where('question_id', $question->id)
                ->orderByDesc('attempted_at')
                ->first();

            $notes = StudentQuestionNote::where('student_id', $student->id)
                ->where('question_id', $question->id)
                ->latest()
                ->with(['student'])
                ->withCount('replies')
                ->get();

            // Other students' public notes for this question
            $publicNotes = StudentQuestionNote::where('question_id', $question->id)
                ->where('student_id', '!=', $student->id)
                ->where('privacy', 'public')
                ->latest()
                ->with(['student'])
                ->withCount('replies')
                ->get();

            // اجلب معرفات الملاحظات التي لديها إشعارات رد غير مقروءة
            try {
                $unreadNoteIds = $student->unreadNotifications()
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->get()
                    ->pluck('data.note_id')
                    ->filter()
                    ->unique();
            } catch (\Throwable $e) {
                $unreadNoteIds = collect();
            }
        }

        $correctOption = $question->options()->where('is_correct', 1)->first();

        return view('student.questions.show', compact('question', 'studentAnswer', 'correctOption', 'notes', 'publicNotes', 'unreadNoteIds'));
    }

    /**
     * حفظ ملاحظة الطالب المرتبطة بالسؤال
     */
    public function storeNote(Request $request, Question $question)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'privacy' => ['nullable', 'in:private,shared,public'],
            'visible_to_teacher' => ['nullable', 'boolean'], // backward compat
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('question_notes/notes', 'public');
        }

        // Determine privacy, default to private if not provided
        $privacy = $validated['privacy'] ?? ($request->boolean('visible_to_teacher', true) ? 'shared' : 'private');

        $note = StudentQuestionNote::create([
            'student_id' => $student->id,
            'question_id' => $question->id,
            'content' => $validated['content'],
            'privacy' => $privacy,
            'visible_to_teacher' => in_array($privacy, ['shared','public']),
            'image_path' => $imagePath,
        ]);

        // إذا كانت الملاحظة عامة، أرسل إشعارًا لجميع الطلاب المشتركين في الدورة
        if ($note && $note->privacy === 'public') {
            try {
                // احصل على رقم الدورة عبر الدرس المرتبط بالسؤال
                $question->loadMissing('lesson');
                $courseId = optional($question->lesson)->course_id;
                if ($courseId) {
                    // جلب طلبات الاشتراك المعتمدة
                    $subscriptions = CourseSubscription::where('course_id', $courseId)
                        ->where('status', 'approved')
                        ->with('student')
                        ->get();

                    foreach ($subscriptions as $subscription) {
                        $recipient = $subscription->student;
                        if ($recipient && $recipient->id !== $student->id) {
                            $recipient->notify(new PublicNoteAdded($note->loadMissing(['student', 'question.lesson'])));
                        }
                    }
                }
            } catch (\Throwable $e) {
                // نتجاهل أية أخطاء في الإشعارات حتى لا تعيق إنشاء الملاحظة
            }
        }

        return redirect()->route('student.questions.show', $question)
            ->with('success', 'تم حفظ الملاحظة');
    }

    /**
     * المجلد الافتراضي: عرض الملاحظات العامة من جميع الطلاب ضمن دورات الطالب
     */
    public function publicIndex()
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            abort(403, 'يجب تسجيل الدخول كطالب');
        }

        // جلب جميع الملاحظات العامة من جميع الطلاب (بدون تقييد بالدورات)
        $publicNotes = StudentQuestionNote::where('privacy', 'public')
            ->with(['student', 'question'])
            ->withCount('replies')
            ->latest()
            ->get();

        // تجميع حسب السؤال لعرض محتوى منظم
        $notesByQuestion = $publicNotes->groupBy('question_id');

        return view('student.question_folders.public', compact('notesByQuestion'));
    }
}