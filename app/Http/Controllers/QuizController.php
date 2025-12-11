<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use App\Models\Folder;
use App\Models\QuestionFolder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\StudentQuestionAnswer;
use App\Models\StudentQuizAttempt;

class QuizController extends Controller {


    public function show($id) {
        $lesson = Lesson::findOrFail($id);
        $mode = request()->query('mode');
        $origin = request()->query('origin');

        if ($mode === 'banks') {
            $questions = $this->buildRandomQuestionsFromFolder($lesson);
            if ($questions->isEmpty()) { $questions = collect(); }
        } else {
            $questions = $lesson->lessonQuestions()->with('question.options')->orderBy('order')->get()
                ->filter(function($lq){ return !is_null($lq->question); })
                ->values();
        }
        // مدة الاختبار
        $durationSetting = (int) (DB::table('settings')->where('key','quiz_duration_minutes')->value('value') ?? 0);
        $durationMinutes = null;
        if ($origin === 'folder' && empty(request()->query('preview'))) {
            $durationMinutes = (int) (optional($lesson->quiz)->duration ?? $durationSetting ?: 20);
        }
        $lessonPolicy = (string) (DB::table('settings')->where('key','lesson_quiz_submit_policy')->value('value') ?? 'any');
        $folderPolicy = (string) (DB::table('settings')->where('key','folder_quiz_submit_policy')->value('value') ?? 'any');
        $requireAllAnswered = (($origin === 'folder') ? $folderPolicy : $lessonPolicy) === 'all';
        $student = Auth::guard('student')->user();
        $maxAttemptsSetting = (int) (DB::table('settings')->where('key','quiz_max_attempts')->value('value') ?? 0);
        $maxAttempts = $maxAttemptsSetting > 0 ? $maxAttemptsSetting : 1;
        $attemptsCount = ($student) ? StudentQuizAttempt::where('student_id', $student->id)->where('lesson_id', $lesson->id)->count() : 0;
        $maxAttemptsReached = ($student) ? ($attemptsCount >= $maxAttempts) : false;
        $folders = $student ? QuestionFolder::where('student_id', $student->id)->get() : collect();
        return view('student.quiz', compact('lesson', 'questions', 'folders', 'durationMinutes', 'requireAllAnswered', 'maxAttemptsReached', 'attemptsCount', 'maxAttempts'));
    }


    
    public function showByLesson($lessonId, $questionIndex = 0)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $mode = request()->query('mode');
        $origin = request()->query('origin');
        if ($mode === 'banks') {
            $questions = $this->buildRandomQuestionsFromFolder($lesson);
        } else {
            $questions = $lesson->lessonQuestions()
                ->with(['question' => function($query) { $query->select('*')->with('options'); }])
                ->orderBy('order')
                ->get()
                ->filter(function($lessonQuestion) { return !is_null($lessonQuestion->question); })
                ->values();
        }
    
    if ($questions->isEmpty()) {
        $durationSetting = (int) (DB::table('settings')->where('key','quiz_duration_minutes')->value('value') ?? 0);
        $durationMinutes = null;
        if (($origin === 'folder') && empty(request()->query('preview'))) {
            $durationMinutes = (int) (optional($lesson->quiz)->duration ?? $durationSetting ?: 20);
        }
        $lessonPolicy = (string) (DB::table('settings')->where('key','lesson_quiz_submit_policy')->value('value') ?? 'any');
        $folderPolicy = (string) (DB::table('settings')->where('key','folder_quiz_submit_policy')->value('value') ?? 'any');
        $requireAllAnswered = (($origin === 'folder') ? $folderPolicy : $lessonPolicy) === 'all';
        return view('student.quiz', [
            'lesson' => $lesson,
            'questions' => collect(),
            'error_message' => 'لا يوجد اختبار لهذا الدرس',
            'durationMinutes' => $durationMinutes,
            'requireAllAnswered' => $requireAllAnswered,
        ]);
    }
    
    // التأكد من أن الفهرس ضمن النطاق الصحيح
    $questionIndex = max(0, min($questionIndex, $questions->count() - 1));
    
    // جلب السؤال الحالي بعد التنقية
    $currentQuestion = $questions[$questionIndex];
    
    // تحضير بيانات العرض للأسئلة
    foreach ($questions as $question) {
        $question->display_points = $question->points ?? $question->question->marks ?? 1;
    }
    
    // جلب الإجابات المحفوظة من الجلسة
    $answers = session("quiz_answers_{$lessonId}", []);
    $student = Auth::guard('student')->user();
    $maxAttemptsSetting = (int) (DB::table('settings')->where('key','quiz_max_attempts')->value('value') ?? 0);
    $maxAttempts = $maxAttemptsSetting > 0 ? $maxAttemptsSetting : 1;
    $attemptsCount = ($student) ? StudentQuizAttempt::where('student_id', $student->id)->where('lesson_id', $lesson->id)->count() : 0;
    $maxAttemptsReached = ($student) ? ($attemptsCount >= $maxAttempts) : false;
    $folders = $student ? QuestionFolder::where('student_id', $student->id)->get() : collect();
    $durationSetting = (int) (DB::table('settings')->where('key','quiz_duration_minutes')->value('value') ?? 0);
    $durationMinutes = null;
    if (($origin === 'folder') && empty(request()->query('preview'))) {
        $durationMinutes = (int) (optional($lesson->quiz)->duration ?? $durationSetting ?: 20);
    }
    $lessonPolicy = (string) (DB::table('settings')->where('key','lesson_quiz_submit_policy')->value('value') ?? 'any');
    $folderPolicy = (string) (DB::table('settings')->where('key','folder_quiz_submit_policy')->value('value') ?? 'any');
    $requireAllAnswered = (($origin === 'folder') ? $folderPolicy : $lessonPolicy) === 'all';

    return view('student.quiz', compact(
        'lesson',
        'questions',
        'currentQuestion',
        'questionIndex', // هذا هو المتغير المفقود
        'answers',
        'folders',
        'durationMinutes',
        'requireAllAnswered',
        'maxAttemptsReached',
        'attemptsCount',
        'maxAttempts'
    ));
}




    public function listAttempts()
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login');
        }

        $attempts = StudentQuizAttempt::where('student_id', $student->id)
            ->with('lesson')
            ->orderByDesc('attempted_at')
            ->paginate(15);

        return view('student.quizzes.index', compact('attempts'));
    }

    public function deleteAttempt($attemptId)
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login');
        }
        $attempt = StudentQuizAttempt::where('id', $attemptId)
            ->where('student_id', $student->id)
            ->first();
        if (!$attempt) {
            return redirect()->route('student.quizzes.index')->with('error', 'المحاولة غير موجودة');
        }
        try {
            $attempt->delete();
            return redirect()->route('student.quizzes.index')->with('success', 'تم حذف المحاولة');
        } catch (\Throwable $e) {
            return redirect()->route('student.quizzes.index')->with('error', 'تعذر حذف المحاولة');
        }
    }

    public function available()
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login');
        }

        $courseIds = Course::whereHas('subscriptions', function($q) use ($student) {
                $q->where('student_id', $student->id)
                  ->whereIn('status', ['approved', 'pending', 'paused']);
            })
            ->pluck('id');

        $publishedLessonIds = Lesson::whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->pluck('id');

        $quizLessonIds = DB::table('lesson_questions')
            ->whereIn('lesson_id', $publishedLessonIds)
            ->select('lesson_id')
            ->distinct()
            ->pluck('lesson_id');

        $answeredLessonIds = DB::table('student_question_answers')
            ->where('student_id', $student->id)
            ->whereIn('lesson_id', $quizLessonIds)
            ->select('lesson_id')
            ->distinct()
            ->pluck('lesson_id')
            ->toArray();

        $lessons = Lesson::whereIn('id', $quizLessonIds)
            ->with(['course'])
            ->orderBy('order')
            ->paginate(12);

        $questionCounts = DB::table('lesson_questions')
            ->whereIn('lesson_id', $quizLessonIds)
            ->select('lesson_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('lesson_id')
            ->pluck('cnt', 'lesson_id')
            ->toArray();

        return view('student.quizzes.available', compact('lessons', 'answeredLessonIds', 'questionCounts'));
    }

    public function teacherAttempts(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $teacher = \App\Models\Teacher::where('email', $user->email)
            ->orWhere('name', $user->name)
            ->first();

        $teacherId = $teacher ? $teacher->id : null;

        $lessonQuery = Lesson::query();
        if ($teacherId) {
            $lessonQuery->where('teacher_id', $teacherId);
        } else {
            $lessonQuery->whereRaw('1 = 0');
        }

        if ($request->filled('course_id')) {
            $lessonQuery->where('course_id', (int) $request->course_id);
        }

        $teacherLessonIds = $lessonQuery->pluck('id');

        $attemptsQuery = ($teacherLessonIds->count() > 0)
            ? StudentQuizAttempt::whereIn('lesson_id', $teacherLessonIds)
            : StudentQuizAttempt::query();

        if ($request->filled('lesson_id')) {
            $attemptsQuery->where('lesson_id', (int) $request->lesson_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $attemptsQuery->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        $attempts = $attemptsQuery
            ->with(['lesson.course', 'student'])
            ->orderByDesc('attempted_at')
            ->paginate(20)
            ->withQueryString();

        $courseIdsQuery = Lesson::query();
        if ($teacherId) {
            $courseIdsQuery->where('teacher_id', $teacherId);
        }
        $courseIds = $courseIdsQuery->pluck('course_id')->filter()->unique();

        $courses = \App\Models\Course::whereIn('id', $courseIds)
            ->orderBy('name')
            ->get(['id', 'name']);
        // fallback: إن لم توجد دورات، اعرض كل الدورات النشطة
        if ($courses->isEmpty()) {
            $courses = \App\Models\Course::orderBy('name')->get(['id','name']);
        }

        $lessons = Lesson::query()
            ->when($teacherId, fn($q) => $q->where('teacher_id', $teacherId))
            ->orderBy('order')
            ->get(['id', 'title']);

        return view('teachers.quiz_attempts.index', compact('attempts', 'courses', 'lessons'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        if (!$user) {
            return new StreamedResponse(function(){});
        }
        $teacher = \App\Models\Teacher::where('email', $user->email)
            ->orWhere('name', $user->name)
            ->first();
        $teacherId = $teacher ? $teacher->id : null;

        $lessonQuery = Lesson::query();
        if ($teacherId) { $lessonQuery->where('teacher_id', $teacherId); }
        if ($request->filled('course_id')) { $lessonQuery->where('course_id', (int)$request->course_id); }
        $teacherLessonIds = $lessonQuery->pluck('id');

        $attemptsQuery = ($teacherLessonIds->count() > 0)
            ? StudentQuizAttempt::whereIn('lesson_id', $teacherLessonIds)
            : StudentQuizAttempt::query();
        if ($request->filled('lesson_id')) { $attemptsQuery->where('lesson_id', (int)$request->lesson_id); }
        if ($request->filled('search')) {
            $search = $request->search;
            $attemptsQuery->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        $attempts = $attemptsQuery->with(['lesson.course','student'])->orderByDesc('attempted_at')->get();

        $response = new StreamedResponse(function() use ($attempts) {
            echo "\xEF\xBB\xBF"; // UTF-8 BOM لتحسين قراءة العربية في Excel
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student','Course','Lesson','Score','Max Score','Percentage','Correct/Total','Attempted At']);
            foreach ($attempts as $a) {
                fputcsv($handle, [
                    optional($a->student)->name,
                    optional(optional($a->lesson)->course)->name,
                    optional($a->lesson)->title,
                    (int)$a->score,
                    (int)$a->max_score,
                    (int)($a->percentage ?? 0),
                    ((int)$a->correct_answers).' / '.((int)$a->total_questions),
                    optional($a->attempted_at)->format('Y-m-d H:i'),
                ]);
            }
            fclose($handle);
        });
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="quiz_attempts.csv"');
        return $response;
    }

    public function showAttempt($attemptId)
    {
        $attempt = StudentQuizAttempt::with(['student', 'lesson.course'])->findOrFail($attemptId);

        $answers = StudentQuestionAnswer::where('student_id', $attempt->student_id)
            ->where('lesson_id', $attempt->lesson_id)
            ->whereDate('attempted_at', optional($attempt->attempted_at)->toDateString())
            ->orderByDesc('attempted_at')
            ->with(['question.options', 'option'])
            ->get();

        $questions = $attempt->lesson
            ? $attempt->lesson->lessonQuestions()->with('question.options')->orderBy('order')->get()
            : collect();

        return view('teachers.quiz_attempts.show', compact('attempt', 'answers', 'questions'));
    }

    public function exportPrint(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $teacher = \App\Models\Teacher::where('email', $user->email)
            ->orWhere('name', $user->name)
            ->first();
        $teacherId = $teacher ? $teacher->id : null;

        $lessonQuery = Lesson::query();
        if ($teacherId) { $lessonQuery->where('teacher_id', $teacherId); }
        if ($request->filled('course_id')) { $lessonQuery->where('course_id', (int)$request->course_id); }
        $teacherLessonIds = $lessonQuery->pluck('id');

        $attemptsQuery = ($teacherLessonIds->count() > 0)
            ? StudentQuizAttempt::whereIn('lesson_id', $teacherLessonIds)
            : StudentQuizAttempt::query();
        if ($request->filled('lesson_id')) { $attemptsQuery->where('lesson_id', (int)$request->lesson_id); }
        if ($request->filled('search')) {
            $search = $request->search;
            $attemptsQuery->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
            });
        }
        $attempts = $attemptsQuery->with(['lesson.course','student'])->orderByDesc('attempted_at')->get();
        return view('teachers.quiz_attempts.print', compact('attempts'));
    }


    public function submit(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
        $student = Auth::guard('student')->user();
        $maxAttemptsSetting = (int) (DB::table('settings')->where('key','quiz_max_attempts')->value('value') ?? 0);
        $maxAttempts = $maxAttemptsSetting > 0 ? $maxAttemptsSetting : 1;
        if ($student) {
            $attemptsCount = StudentQuizAttempt::where('student_id', $student->id)->where('lesson_id', $lesson->id)->count();
            if ($attemptsCount >= $maxAttempts) {
                return redirect()->route('student.lesson.quiz', $lesson->id)->with('error', 'لقد وصلت إلى الحد الأقصى لمحاولات هذا الاختبار');
            }
        }

        $ids = (array) $request->input('question_ids', []);
        $ids = array_values(array_unique(array_filter($ids)));
        $questions = \App\Models\Question::whereIn('id', $ids)->with(['options'])->get();

        $origin = (string) $request->input('origin');
        $autoSubmit = (string) $request->input('auto_submit', '0') === '1';
        $lessonPolicy = (string) (DB::table('settings')->where('key','lesson_quiz_submit_policy')->value('value') ?? 'any');
        $folderPolicy = (string) (DB::table('settings')->where('key','folder_quiz_submit_policy')->value('value') ?? 'any');
        if (!$autoSubmit) {
            $requireAll = (($origin === 'folder') ? $folderPolicy : $lessonPolicy) === 'all';
            if ($requireAll) {
                $unanswered = [];
                foreach ($questions as $question) {
                    $val = $request->input('question_'.$question->id);
                    $has = false;
                    if ($question->isMultipleChoice() || $question->isTrueFalse()) {
                        $has = !!$val;
                    } else {
                        $has = is_string($val) && trim($val) !== '';
                    }
                    if (!$has) { $unanswered[] = $question->id; }
                }
                if (count($unanswered) > 0) {
                    return redirect()->route('student.lesson.quiz', $lesson->id)->with('error', 'يجب الإجابة على جميع الأسئلة قبل التسليم');
                }
            }
        }

        $score = 0;
        $totalMarks = 0;
        $correctAnswers = 0;
        $userAnswers = [];

        foreach ($questions as $question) {
            $questionPoints = $question->points ?? 1;
            $totalMarks += $questionPoints;

            $userAnswer = $request->input('question_'.$question->id);
            $userAnswers[$question->id] = $userAnswer;

            $isCorrect = false;
            if ($userAnswer && $question->options()->where('id', $userAnswer)->where('is_correct', 1)->exists()) {
                $score += $questionPoints;
                $correctAnswers++;
                $isCorrect = true;
            }

            if ($student) {
                $selectedOptionId = null;
                $answerText = null;
                if ($question->isMultipleChoice() || $question->isTrueFalse()) {
                    $selectedOptionId = $userAnswer ? (int) $userAnswer : null;
                } else {
                    $answerText = is_string($userAnswer) ? $userAnswer : null;
                }

                StudentQuestionAnswer::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'question_id' => $question->id,
                        'lesson_id' => $lesson->id,
                    ],
                    [
                        'option_id' => $selectedOptionId,
                        'answer_text' => $answerText,
                        'is_correct' => $isCorrect,
                        'attempted_at' => now(),
                    ]
                );
            }
        }

        $totalQuestions = $questions->count();
        $maxScore = $totalMarks;
        $percentage = $totalMarks > 0 ? round(($score / $totalMarks) * 100, 2) : 0;

        // تخزين نتيجة/محاولة الاختبار
        if ($student) {
            StudentQuizAttempt::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'lesson_id' => $lesson->id,
                ],
                [
                    'score' => (int) $score,
                    'max_score' => (int) $maxScore,
                    'percentage' => (int) $percentage,
                    'correct_answers' => (int) $correctAnswers,
                    'total_questions' => (int) $totalQuestions,
                    'attempted_at' => now(),
                ]
            );
        }

        return view('student.quiz_result', compact(
            'lesson', 
            'score', 
            'maxScore', 
            'percentage', 
            'totalQuestions', 
            'correctAnswers', 
            'questions', 
            'userAnswers'
        ));
    }

    /**
     * فتح اختبار المجلد: إيجاد أول درس داخل المجلد لديه اختبار/أسئلة ثم إعادة التوجيه لاختبار الدرس مع الاحتفاظ بسياق المجلد.
     */
    public function folderQuiz($folderId)
    {
        $folder = Folder::with(['lessons' => function($q){ $q->orderBy('order'); }])->findOrFail($folderId);
        $lesson = $folder->lessons->first(function ($l) {
            try {
                $hasStatic = ($l->quiz()->exists() || $l->lessonQuestions()->exists());
                $hasFolderPool = $l->folder && $l->folder->questions()->exists();
                return ($hasStatic || $hasFolderPool);
            } catch (\Throwable $e) {
                return false;
            }
        });

        if (!$lesson) {
            return redirect()->back()->with('error', 'لا يوجد اختبار مناسب لهذا المجلد');
        }

        $mode = request()->query('mode');
        $count = request()->query('count');
        $suffix = '?origin=folder'
            . ($mode ? '&mode='.$mode : '')
            . ($count ? '&count='.$count : '');
        return redirect()->to(route('student.lesson.quiz', $lesson->id) . $suffix);
    }








// public function submit(Request $request, Lesson $lesson)
// {
//     $questions = $lesson->questions;
//     $totalQuestions = $questions->count();
//     $correctAnswers = 0;
//     $score = 0;
//     $maxScore = $questions->sum('points');

//     foreach ($questions as $question) {
//         $answer = $request->input('question_'.$question->id);
//         if ($answer && $question->options()->where('id', $answer)->where('is_correct', 1)->exists()) {
//             $correctAnswers++;
//             $score += $question->points;
//         }
//     }

//     $percentage = $maxScore > 0 ? round(($score / $maxScore) * 100, 2) : 0;

//     return view('student.quiz_result', compact(
//         'lesson', 'totalQuestions', 'correctAnswers', 'score', 'maxScore', 'percentage'
//     ));
// }







    public function preview($lessonId) {
        $lesson = Lesson::findOrFail($lessonId);
        $mode = request()->query('mode');
        if ($mode === 'banks') {
            $questions = $this->buildRandomQuestionsFromFolder($lesson);
        } else {
            $questions = $lesson->lessonQuestions()
                ->with(['question.options'])
                ->orderBy('order')
                ->get()
                ->filter(function($lessonQuestion) { return !is_null($lessonQuestion->question); })
                ->values();
        }
        $durationSetting = (int) (DB::table('settings')->where('key','quiz_duration_minutes')->value('value') ?? 0);
        $durationMinutes = null;
        if (empty(request()->query('preview'))) {
            $durationMinutes = (int) (optional($lesson->quiz)->duration ?? $durationSetting ?: 20);
        }
        $folders = collect();
        $previewMode = true;
        $lessonPolicy = (string) (DB::table('settings')->where('key','lesson_quiz_submit_policy')->value('value') ?? 'any');
        $requireAllAnswered = ($lessonPolicy === 'all');
        return view('student.quiz', compact('lesson', 'questions', 'folders', 'previewMode', 'durationMinutes', 'requireAllAnswered'));
    }

    private function buildRandomQuestionsFromFolder(Lesson $lesson)
    {
        try {
            if (!$lesson->folder_id) { return collect(); }
            $folder = $lesson->folder;
            if (!$folder) { return collect(); }
            $pool = $folder->questions()
                ->with(['options'])
                ->get();
            if ($pool->isEmpty()) { return collect(); }
            $byBank = $pool->groupBy(function($q){ return $q->folder_id; });
            $selected = collect();
            $countOverride = (int) (request()->query('count', 0));
            foreach ($byBank as $bankId => $questions) {
                if (empty($bankId)) { continue; }
                $countSetting = (int) (DB::table('settings')->where('key','quiz_bank_count')->value('value') ?? 0);
                $perBank = $countOverride > 0 ? $countOverride : ($countSetting > 0 ? $countSetting : 5);
                $take = min($perBank, $questions->count());
                $sample = $questions->shuffle()->take($take);
                $selected = $selected->concat($sample);
            }
            if ($selected->isEmpty()) { return collect(); }
            $result = $selected->map(function($q, $idx) use ($lesson) {
                $lq = new \App\Models\LessonQuestion([
                    'lesson_id' => $lesson->id,
                    'question_id' => $q->id,
                    'order' => $idx + 1,
                    'points' => $q->points ?? 1,
                    'is_required' => false,
                ]);
                $lq->setRelation('question', $q);
                return $lq;
            });
            return $result->shuffle()->values();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
