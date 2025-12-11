<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Lesson;
use App\Models\Course;
use App\Models\Student;
use App\Models\Quiz;
use App\Models\QuestionBankFolder;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم مع إحصائيات عامة
     */
    public function index()
    {
        // أعداد عامة
        $stats = [
            'questions_total' => Question::count(),
            'questions_active' => Question::where('is_active', true)->count(),
            'lessons_total' => Lesson::count(),
            'lessons_published' => method_exists(Lesson::class, 'boot') ? Lesson::where('is_published', true)->count() : 0,
            'courses_total' => Course::count(),
            'students_total' => Student::count(),
            'quizzes_total' => Quiz::count(),
            'folders_total' => QuestionBankFolder::count(),
        ];

        // توزيع حسب النوع
        $questionTypes = Question::select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->orderBy('count', 'desc')
            ->get();

        // توزيع حسب مستوى الصعوبة
        $difficultyDist = Question::select('difficulty_level', DB::raw('COUNT(*) as count'))
            ->groupBy('difficulty_level')
            ->orderBy('count', 'desc')
            ->get();

        // أحدث العناصر
        $recentQuestions = Question::with('creator')->orderBy('created_at', 'desc')->limit(10)->get();
        $topFolders = QuestionBankFolder::withCount('questions')->orderBy('questions_count', 'desc')->limit(5)->get();
        $recentLessons = Lesson::orderBy('created_at', 'desc')->limit(5)->get();
        $recentQuizzes = Quiz::orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard.index', compact(
            'stats', 'questionTypes', 'difficultyDist', 'recentQuestions', 'topFolders', 'recentLessons', 'recentQuizzes'
        ));
    }
}