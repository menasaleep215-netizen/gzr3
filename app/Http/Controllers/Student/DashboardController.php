<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\CourseSubscription;
use App\Models\Quiz;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        
        // جلب الدورات المشترك فيها الطالب
        $subscribedSubjects = Course::whereHas('subscriptions', function($query) use ($student) {
            $query->where('student_id', $student->id)
                  ->where('status', 'approved');
        })->with(['lessons' => function($query) {
            $query->where('is_published', true)->orderBy('order');
        }])->get();

        // حساب معرفات الدورات والدروس المنشورة المرتبطة بها
        $courseIds = $subscribedSubjects->pluck('id');
        $publishedLessonIds = Lesson::whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->pluck('id');

        // دروس تحتوي على أسئلة (اختبارات)
        $quizLessonIds = DB::table('lesson_questions')
            ->whereIn('lesson_id', $publishedLessonIds)
            ->select('lesson_id')
            ->distinct()
            ->pluck('lesson_id')
            ->toArray();

        // عدد الأسئلة الإجبارية لكل درس
        $requiredCountsByLesson = DB::table('lesson_questions')
            ->whereIn('lesson_id', $quizLessonIds)
            ->where('is_required', true)
            ->select('lesson_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('lesson_id')
            ->pluck('cnt', 'lesson_id')
            ->toArray();

        // عدد الأسئلة الإجبارية المجابة من الطالب لكل درس
        $answeredRequiredByLesson = DB::table('student_question_answers as sqa')
            ->join('lesson_questions as lq', function($join) {
                $join->on('sqa.lesson_id', '=', 'lq.lesson_id')
                     ->on('sqa.question_id', '=', 'lq.question_id');
            })
            ->where('sqa.student_id', $student->id)
            ->whereIn('sqa.lesson_id', $quizLessonIds)
            ->where('lq.is_required', true)
            ->select('sqa.lesson_id', DB::raw('COUNT(DISTINCT sqa.question_id) as cnt'))
            ->groupBy('sqa.lesson_id')
            ->pluck('cnt', 'sqa.lesson_id')
            ->toArray();

        // أي درس تم الإجابة على أي سؤال فيه
        $anyAnsweredLessons = DB::table('student_question_answers')
            ->where('student_id', $student->id)
            ->whereIn('lesson_id', $quizLessonIds)
            ->select('lesson_id')
            ->distinct()
            ->pluck('lesson_id')
            ->toArray();

        // تحديد الدروس المكتملة (اعتبر مكتمل بمجرد الإجابة على أي سؤال)
        // مع معالجة حالة عدم وجود اشتراكات: نستخدم الدروس التي أجاب عليها الطالب كقاعدة
        $baseLessonIdsForQuizzes = !empty($quizLessonIds) ? $quizLessonIds : $anyAnsweredLessons;

        $completedLessonIds = array_values(array_intersect($baseLessonIdsForQuizzes, $anyAnsweredLessons));
        $completedQuizzesCount = count($completedLessonIds);

        // الدروس المعلقة: الدروس التي تحتوي أسئلة ولم يُجب عليها الطالب بعد
        $pendingLessonIds = array_values(array_diff($baseLessonIdsForQuizzes, $completedLessonIds));
        $pendingQuizzesCount = count($pendingLessonIds);

        // إحصائيات الطالب
        $stats = [
            'total_subjects' => $subscribedSubjects->count(),
            'total_lessons' => Lesson::whereIn('course_id', $courseIds)
                ->where('is_published', true)
                ->count(),
            'completed_quizzes' => $completedQuizzesCount,
            'pending_quizzes' => $pendingQuizzesCount,
        ];

        // آخر الدروس المضافة
        $recentLessons = Lesson::whereIn('course_id', $courseIds)
          ->where('is_published', true)
          ->with(['course', 'teacher'])
          ->orderBy('created_at', 'desc')
          ->limit(5)
          ->get();

        // الاختبارات المعلقة: عرض الدروس التي تحتوي اختبارات ولم تُكمل
        $pendingQuizzes = Lesson::whereIn('id', $pendingLessonIds)
          ->with(['course'])
          ->limit(5)
          ->get();

        // اشتراكات الطالب (المقبولة أو الموقوفة مؤقتًا) لعرض المدة والمتبقي
        $subscriptions = CourseSubscription::where('student_id', $student->id)
            ->whereIn('status', ['approved', 'paused'])
            ->with(['course'])
            ->latest()
            ->get();

        return view('student.dashboard', compact(
            'student',
            'subscribedSubjects', 
            'stats',
            'recentLessons',
            'pendingQuizzes',
            'subscriptions'
        ));
    }
}
