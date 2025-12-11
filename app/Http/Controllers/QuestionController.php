<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Http\Requests\QuestionRequest;
use App\Models\QuestionBankFolder;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $query = Question::with(['subject', 'lesson.course', 'educationalStage', 'schoolClass', 'creator', 'options'])
            ->orderBy('created_at', 'desc');

        // تطبيق الفلاتر
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('educational_stage_id')) {
            $query->where('educational_stage_id', $request->educational_stage_id);
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        // فلترة حسب مجلد بنك الأسئلة (علاقة مباشرة)
        if ($request->filled('folder_id')) {
            $folderId = (int) $request->folder_id;
            $query->where('folder_id', $folderId);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('question_text', 'like', "%{$search}%")
                  ->orWhere('question_text_en', 'like', "%{$search}%");
            });
        }

        $questions = $query->paginate(15);

        // بيانات للفلاتر
        $subjects = Subject::active()->orderBy('name')->get();
        $educationalStages = EducationalStage::active()->orderBy('order')->get();
        $schoolClasses = SchoolClass::active()->orderBy('order')->get();

        return view('questions.index', compact('questions', 'subjects', 'educationalStages', 'schoolClasses'));
    }


    public function create(Request $request) {
        // السماح بإنشاء السؤال فقط عبر صفحة المجلد
        $selectedFolderId = (int) $request->get('folder_id');
        if (empty($selectedFolderId)) {
            return redirect()->route('folder-bank-questions.index')
                ->with('error', 'إنشاء السؤال متاح فقط عبر المجلد. الرجاء اختيار مجلد أولاً.');
        }

        // جلب مجلدات بنك الأسئلة (مستقلة عن المواد)
        $bankFolders = QuestionBankFolder::orderBy('depth')->orderBy('order')->get();
        $lessons = Lesson::active()->orderBy('title')->get();

        return view('questions.create', compact('bankFolders', 'lessons', 'selectedFolderId'));
    }


    public function store(QuestionRequest $request) {
        $validated = $request->validated();
        if (isset($validated['folder_id'])) {
            $validated['folder_id'] = (int) $validated['folder_id'];
        }

        // رفع صورة الإجابة الصحيحة إن وجدت
        if ($request->hasFile('correct_answer_image')) {
            $file = $request->file('correct_answer_image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('questions/correct_answers', $filename, 'public');
            $validated['correct_answer_image'] = $path;
        }

    DB::beginTransaction();
    try {
        // ضبط منشئ السؤال وحالة التفعيل
        $validated['created_by'] = Auth::id();
        // تفعيل السؤال افتراضياً ما لم يُلغى صراحةً
        $validated['is_active'] = $request->boolean('is_active', true);

        $question = Question::create($validated);

        // لم نعد نحتاج لمزامنة مع جدول وسيط، العمود folder_id يربط مباشرة

        // إضافة الخيارات إذا كان السؤال من نوع اختيار متعدد أو صح/خطأ
        if (in_array($question->type, ['multiple_choice', 'true_false']) && isset($validated['options'])) {
            foreach ($validated['options'] as $index => $option) {
                QuestionOption::create([
                    'question_id'    => $question->id,
                    'option_text'    => $option['option_text'] ?? null,
                    //'option_text_en' => $option['option_text_en'] ?? null,
                    'is_correct'     => $option['is_correct'] ?? false,
                    'order_index'    => $index + 1,
                ]);
            }
        }

        DB::commit();
        
        // إذا تم إنشاء السؤال من صفحة مجلد، العودة إلى المجلد
        if (!empty($validated['folder_id']) && $request->has('from_folder')) {
            return redirect()->route('folder-bank-questions.show', $validated['folder_id'])
                ->with('success', 'تم إنشاء السؤال وإضافته للمجلد بنجاح');
        }
        
        return redirect()->route('questions.index')->with('success', 'تم إنشاء السؤال بنجاح');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'حدث خطأ أثناء إنشاء السؤال: ' . $e->getMessage());
    }
}










    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        $question->load([
            'subject',
            'lesson',
            'educationalStage',
            'schoolClass',
            'creator',
            'options' => function($query) { $query->ordered(); },
            'studentNotes' => function($query) {
                $query->where(function($q) {
                    $q->whereIn('privacy', ['shared', 'public'])
                      ->orWhere(function($qq) {
                          $qq->whereNull('privacy')->where('visible_to_teacher', true);
                      });
                })
                ->latest()
                ->with('student')
                ->withCount('replies');
            },
        ]);

        // اجلب معرفات الملاحظات التي تحتوي على ردود غير مقروءة للمعلم
        $unreadNoteIds = collect();
        $teacher = Auth::user();
        if ($teacher) {
            try {
                $unreadNoteIds = $teacher->unreadNotifications()
                    ->where('type', \App\Notifications\QuestionNoteReplied::class)
                    ->get()
                    ->pluck('data.note_id')
                    ->filter()
                    ->unique();
            } catch (\Throwable $e) {
                $unreadNoteIds = collect();
            }
        }

        return view('questions.show', compact('question', 'unreadNoteIds'));
    }
public function update(QuestionRequest $request, $id)
{
    $validated = $request->validated();

    // معالجة رفع صورة الإجابة الصحيحة عند التعديل
    if ($request->hasFile('correct_answer_image')) {
        $file = $request->file('correct_answer_image');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $path = $file->storeAs('questions/correct_answers', $filename, 'public');
        $validated['correct_answer_image'] = $path;
    }

    DB::beginTransaction();
    try {
        $question = Question::findOrFail($id);

        // تحديث بيانات السؤال الأساسية
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['updated_by'] = Auth::id();

        $question->update($validated);

        // تحديث الخيارات فقط إذا كان السؤال من نوع اختيار أو صح/خطأ
        if (in_array($question->type, ['multiple_choice', 'true_false'])) {
            // حذف الخيارات القديمة أولاً لتفادي التكرار
            QuestionOption::where('question_id', $question->id)->delete();

            if (isset($validated['options'])) {
                foreach ($validated['options'] as $index => $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $option['option_text'] ?? null,
                        // 'option_text_en' => $option['option_text_en'] ?? null,
                        'is_correct'  => $option['is_correct'] ?? false,
                        'order_index' => $index + 1,
                    ]);
                }
            }
        }

        DB::commit();

        // إذا تم التحديث من صفحة مجلد، العودة إليها
        if (!empty($validated['folder_id']) && $request->has('from_folder')) {
            return redirect()->route('folder-bank-questions.show', $validated['folder_id'])
                ->with('success', 'تم تحديث السؤال داخل المجلد بنجاح');
        }

        return redirect()->route('questions.index')->with('success', 'تم تحديث السؤال بنجاح');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'حدث خطأ أثناء تحديث السؤال: ' . $e->getMessage());
    }
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        $question->load(['options' => function($query) {
            $query->ordered();
        }]);

        $subjects = Subject::active()->orderBy('name')->get();
        $educationalStages = EducationalStage::active()->orderBy('order')->get();
        $schoolClasses = SchoolClass::active()->orderBy('order')->get();
        $lessons = Lesson::active()->orderBy('title')->get();

        return view('questions.edit', compact('question', 'subjects', 'educationalStages', 'schoolClasses', 'lessons'));
    }
/**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Question $question)
    {
        try {
            $question->delete();
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true]);
            }
            return redirect()->route('questions.index')->with('success', 'تم حذف السؤال بنجاح');
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'error' => 'حدث خطأ أثناء حذف السؤال'], 500);
            }
            return back()->with('error', 'حدث خطأ أثناء حذف السؤال');
        }
    }

    /**
     * تغيير حالة السؤال (نشط/غير نشط)
     */
    public function toggleStatus(Request $request, Question $question)
    {
        $question->update(['is_active' => !$question->is_active]);

        $statusText = $question->is_active ? 'نشط' : 'غير نشط';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool) $question->is_active,
                'status_text' => $statusText,
                'id' => $question->id,
            ]);
        }

        $status = $question->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        return back()->with('success', $status . ' السؤال بنجاح');
    }

    
}
