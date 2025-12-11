<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Folder;
use App\Models\QuestionFolder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentQuestionAnswer;
use App\Models\StudentQuizAttempt;

class QuizController extends Controller {


    public function show($id) {
        $lesson = Lesson::findOrFail($id);
        $questions = $lesson->lessonQuestions()->with('question')->orderBy('order')->get();
        // مجلدات الطالب
        $student = Auth::guard('student')->user();
        $folders = $student ? QuestionFolder::where('student_id', $student->id)->get() : collect();
        return view('student.quiz', compact('lesson', 'questions', 'folders'));
    }


    
    public function showByLesson($lessonId, $questionIndex = 0)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $questions = $lesson->lessonQuestions()
            ->with(['question' => function($query) {
                $query->select('*')->with('options'); // إضافة تحميل الاختيارات
            }])
            ->orderBy('order')
            ->get()
            // استبعاد أي عنصر لا يحتوي على سؤال مرتبط فعليًا
            ->filter(function($lessonQuestion) {
                return !is_null($lessonQuestion->question);
            })
            ->values();
    
    if ($questions->isEmpty()) {
        return view('student.quiz', [
            'lesson' => $lesson,
            'questions' => collect(),
            'error_message' => 'لا يوجد اختبار لهذا الدرس'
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
    // مجلدات الطالب
    $student = Auth::guard('student')->user();
    $folders = $student ? QuestionFolder::where('student_id', $student->id)->get() : collect();

    return view('student.quiz', compact(
        'lesson',
        'questions',
        'currentQuestion',
        'questionIndex', // هذا هو المتغير المفقود
        'answers',
        'folders'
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


    public function submit(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
        $lessonQuestions = $lesson->lessonQuestions()->with(['question.options'])->get();
        
        $score = 0;
        $totalMarks = 0;
        $correctAnswers = 0;
        $userAnswers = [];
        $questions = [];
        
        $student = Auth::guard('student')->user();
        foreach ($lessonQuestions as $lessonQuestion) {
            $question = $lessonQuestion->question;
            if (!$question) {
                // تجاوز عناصر الربط التي لا تحتوي سؤالًا فعليًا
                continue;
            }
            $questions[] = $question;
            
            $questionPoints = $lessonQuestion->points ?? $question->marks ?? 1;
            $totalMarks += $questionPoints;
            
            $userAnswer = $request->input('question_'.$question->id);
            $userAnswers[$question->id] = $userAnswer;
            
            // Check if answer is correct
            $isCorrect = false;
            if ($userAnswer && $question->options()->where('id', $userAnswer)->where('is_correct', 1)->exists()) {
                $score += $questionPoints;
                $correctAnswers++;
                $isCorrect = true;
            }

            // Persist student's answer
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
        
        $totalQuestions = $lessonQuestions->count();
        // عدّ الأسئلة الفعلية فقط
        $totalQuestions = count($questions);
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
                return ($l->quiz()->exists() || $l->lessonQuestions()->exists());
            } catch (\Throwable $e) {
                return false;
            }
        });

        if (!$lesson) {
            return redirect()->back()->with('error', 'لا يوجد اختبار مناسب لهذا المجلد');
        }

        return redirect()->to(route('student.lesson.quiz', $lesson->id) . '?origin=folder');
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
        $questions = $lesson->lessonQuestions()
            ->with(['question.options'])
            ->orderBy('order')
            ->get()
            ->filter(function($lessonQuestion) {
                return !is_null($lessonQuestion->question);
            })
            ->values();
        $folders = collect();
        $previewMode = true;
        return view('student.quiz', compact('lesson', 'questions', 'folders', 'previewMode'));
    }
}