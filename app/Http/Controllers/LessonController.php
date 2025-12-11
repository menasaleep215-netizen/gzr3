<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Question;
use App\Rules\YouTubeOrVimeoUrl;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * عرض قائمة الدروس
     */
    public function index(Request $request): View
    {
        $query = Lesson::with(['course', 'educationalStage', 'schoolClass', 'teacher']);

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // فلترة حسب الدورة
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // فلترة حسب المرحلة التعليمية
        if ($request->filled('educational_stage_id')) {
            $query->where('educational_stage_id', $request->educational_stage_id);
        }

        // فلترة حسب الصف
        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        // فلترة حسب المعلم
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        // فلترة حسب حالة النشر
        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $lessons = $query->ordered()->paginate(15);
        
        // البيانات للفلاتر
        $subjects = [];
        $courses = Course::active()->ordered()->get();
        $educationalStages = EducationalStage::active()->ordered()->get();
        $schoolClasses = SchoolClass::active()->ordered()->get();
        $teachers = Teacher::active()->get();

        return view('lessons.index', compact('lessons', 'courses', 'educationalStages', 'schoolClasses', 'teachers'));
    }


    public function create(): View {
        $courses = Course::ordered()->get();
        $educationalStages = EducationalStage::ordered()->get();
        $schoolClasses = SchoolClass::active()->ordered()->get();
        $teachers = Teacher::active()->get();
        return view('lessons.create', compact('courses', 'educationalStages', 'schoolClasses', 'teachers'));
    }


    public function store(Request $request): RedirectResponse {
        // Merge course_id and folder_id from query string if present
        if (!$request->filled('course_id') && $request->query('course_id')) {
            $request->merge(['course_id' => $request->query('course_id')]);
        }
        // Backward compatibility: accept subject_id from old views as course_id
        if (!$request->filled('course_id') && $request->query('subject_id')) {
            $request->merge(['course_id' => $request->query('subject_id')]);
        }
        if (!$request->filled('folder_id') && $request->query('folder_id')) {
            $request->merge(['folder_id' => $request->query('folder_id')]);
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => ['nullable', 'url', new YouTubeOrVimeoUrl()],
            'video_urls' => 'nullable|array',
            'video_urls.*' => ['nullable', 'url', new YouTubeOrVimeoUrl()],
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max per file
            'duration' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'is_published' => 'nullable|boolean',
            'is_free' => 'nullable|boolean',
            'course_id' => 'nullable|exists:courses,id',
            'folder_id' => 'nullable|integer|exists:folders,id',
            //'educational_stage_id' => 'required|exists:educational_stages,id',
            'school_class_id' => 'nullable|exists:classes,id',
            // 'teacher_id' => 'required|exists:teachers,id',
        ]);

        // معالجة المرفقات
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('lessons/attachments', 'public');
                $attachmentPaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType()
                ];
            }
        }

        $validated['attachments'] = $attachmentPaths;
        $validated['is_published'] = $request->has('is_published');
        $validated['is_free'] = $request->has('is_free');

        // التحقق من توافق المجلد مع نفس الدورة إن تم اختياره
        // if (!empty($validated['folder_id'])) {
        //     $folder = \App\Models\Folder::find($validated['folder_id']);
        //     if (!$folder || $folder->course_id !== (int)$validated['course_id']) {
        //         return back()->withErrors(['folder_id' => 'يجب أن يكون المجلد تابعًا لنفس الدورة المختارة.'])->withInput();
        //     }
        // }

        // إنشاء الدرس
        $lesson = Lesson::create($validated);

        // ربط الأسئلة بالدرس
        if ($request->filled('questions') && is_array($request->questions)) {
            $questionsData = [];
            foreach ($request->questions as $questionId => $questionData) {
                $questionsData[$questionId] = [
                    'points' => $questionData['points'] ?? 1,
                    'order' => $questionData['order'] ?? 1,
                    'is_required' => isset($questionData['is_required']) ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $lesson->questions()->attach($questionsData);
        }

        // Redirect to course folders page if possible
        $redirectCourseId = $lesson->course_id;
        if (!$redirectCourseId && $lesson->folder_id) {
            $folder = \App\Models\Folder::find($lesson->folder_id);
            if ($folder) {
                $redirectCourseId = $folder->course_id;
            }
        }

        if ($redirectCourseId) {
            return redirect()->route('courses.folders.index', $redirectCourseId)
                ->with('success', 'تم إنشاء الدرس بنجاح');
        }

        return redirect()->route('lessons.index')
            ->with('success', 'تم إنشاء الدرس بنجاح');
    }


    



    public function show(Lesson $lesson): View {
        $lesson->load(['course', 'educationalStage', 'schoolClass', 'teacher', 'questions', 'comments.student', 'comments.replier']);

        $relatedLessons = Lesson::where('course_id', $lesson->course_id)
            ->where('id', '!=', $lesson->id)
            ->where('is_published', true)
            ->with(['course', 'schoolClass'])
            ->orderBy('order')
            ->limit(10)
            ->get();

        $folderLessons = collect();
        if ($lesson->folder_id) {
            $folderLessons = Lesson::where('folder_id', $lesson->folder_id)
                ->where('id', '!=', $lesson->id)
                ->orderBy('order')
                ->limit(10)
                ->get();
        }

        $classLessons = collect();
        if ($lesson->school_class_id) {
            $classLessons = Lesson::where('school_class_id', $lesson->school_class_id)
                ->where('id', '!=', $lesson->id)
                ->orderBy('order')
                ->limit(10)
                ->get();
        }

        return view('lessons.show', compact('lesson', 'relatedLessons', 'folderLessons', 'classLessons'));
    }

    /**
     * عرض نموذج تعديل درس
     */
    public function edit(Lesson $lesson): View {
        $courses = Course::active()->ordered()->get();
        $educationalStages = EducationalStage::active()->ordered()->get();
        $schoolClasses = SchoolClass::active()->ordered()->get();
        $teachers = Teacher::active()->get();
        return view('lessons.edit', compact('lesson', 'courses', 'educationalStages', 'schoolClasses', 'teachers'));
    }

    /**
     * تحديث درس
     */
    public function update(Request $request, Lesson $lesson): RedirectResponse {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => ['nullable', 'url', new YouTubeOrVimeoUrl()],
            'video_urls' => 'nullable|array',
            'video_urls.*' => ['nullable', 'url', new YouTubeOrVimeoUrl()],
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max per file
            'duration' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'is_published' => 'nullable|boolean',
            'is_free' => 'nullable|boolean',
            'course_id' => 'nullable|exists:courses,id',
            'folder_id' => 'nullable|integer|exists:folders,id',
            'educational_stage_id' => 'nullable|exists:educational_stages,id',
            'school_class_id' => 'nullable|exists:classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        // معالجة المرفقات الجديدة
        $attachmentPaths = $lesson->attachments ?? [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('lessons/attachments', 'public');
                $attachmentPaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType()
                ];
            }
        }

        $validated['attachments'] = $attachmentPaths;
        $validated['is_published'] = $request->has('is_published');
        $validated['is_free'] = $request->has('is_free');

        // التحقق من توافق المجلد مع نفس الدورة إن تم اختياره
        if (!empty($validated['folder_id'])) {
            $folder = \App\Models\Folder::find($validated['folder_id']);
            if (!$folder || $folder->course_id !== (int)$validated['course_id']) {
                return back()->withErrors(['folder_id' => 'يجب أن يكون المجلد تابعًا لنفس الدورة المختارة.'])->withInput();
            }
        }

        // Ensure video_urls is handled correctly
        if (!$request->has('video_urls')) {
            $validated['video_urls'] = [];
        } else {
            // Filter out empty values
            $validated['video_urls'] = array_values(array_filter($request->video_urls, function($value) {
                return !empty($value);
            }));
        }

        // If course_id is changed, ensure folder_id is cleared if not explicitly set
        if (isset($validated['course_id']) && $validated['course_id'] != $lesson->course_id) {
            if (!array_key_exists('folder_id', $validated)) {
                $validated['folder_id'] = null;
            }
        }

        $lesson->update($validated);

        // بعد التحديث، أعد التوجيه إلى صفحة مجلدات الدورة إن أمكن
        $redirectCourseId = $lesson->course_id;
        if (!$redirectCourseId && $lesson->folder_id) {
            $folder = \App\Models\Folder::find($lesson->folder_id);
            if ($folder) {
                $redirectCourseId = $folder->course_id;
            }
        }

        if ($redirectCourseId) {
            return redirect()->route('courses.folders.index', $redirectCourseId)
                ->with('success', 'تم تحديث الدرس بنجاح');
        }

        return redirect()->route('lessons.index')
            ->with('success', 'تم تحديث الدرس بنجاح');
    }

    /**
     * حذف درس
     */
    public function destroy(Lesson $lesson): RedirectResponse
    {
        $redirectCourseId = $lesson->course_id;
        if (!$redirectCourseId && $lesson->folder_id) {
            $folder = \App\Models\Folder::find($lesson->folder_id);
            if ($folder) {
                $redirectCourseId = $folder->course_id;
            }
        }

        // حذف المرفقات من التخزين
        if ($lesson->attachments) {
            foreach ($lesson->attachments as $attachment) {
                if (isset($attachment['path'])) {
                    Storage::disk('public')->delete($attachment['path']);
                }
            }
        }

        $lesson->delete();

        if ($redirectCourseId) {
            return redirect()->route('courses.folders.index', $redirectCourseId)
                ->with('success', 'تم حذف الدرس بنجاح');
        }

        return redirect()->route('lessons.index')
            ->with('success', 'تم حذف الدرس بنجاح');
    }

    /**
     * تبديل حالة النشر
     */
    public function togglePublish(Lesson $lesson): RedirectResponse {
        $lesson->update([
            'is_published' => !$lesson->is_published
        ]);
        $status = $lesson->is_published ? 'تم نشر' : 'تم إلغاء نشر';
        return redirect()->back()->with('success', $status . ' الدرس بنجاح');
    }

    /**
     * حذف مرفق
     */
    public function deleteAttachment(Lesson $lesson, $attachmentIndex): RedirectResponse
    {
        $attachments = $lesson->attachments ?? [];
        
        if (isset($attachments[$attachmentIndex])) {
            // حذف الملف من التخزين
            if (isset($attachments[$attachmentIndex]['path'])) {
                Storage::disk('public')->delete($attachments[$attachmentIndex]['path']);
            }
            
            // إزالة المرفق من المصفوفة
            unset($attachments[$attachmentIndex]);
            $attachments = array_values($attachments); // إعادة ترقيم المصفوفة
            
            $lesson->update(['attachments' => $attachments]);
            
            return redirect()->back()
                ->with('success', 'تم حذف المرفق بنجاح');
        }
        
        return redirect()->back()
            ->with('error', 'المرفق غير موجود');
    }

    /**
     * عرض صفحة إدارة أسئلة الدرس
     */
    public function questions(Lesson $lesson): View {
        $lesson->load(['questions', 'course', 'schoolClass']);
        $courses = Course::all();
        $educationalStages = EducationalStage::all();
        $schoolClasses = SchoolClass::all();
        return view('lessons.questions', compact(
            'lesson',
            'courses', 
            'educationalStages',
            'schoolClasses'
        ));
    }

    /**
     * حفظ أسئلة الدرس
     */
    public function storeQuestions(Request $request, Lesson $lesson): JsonResponse
    {
        $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'exists:questions,id'
        ]);

        try {
            // مزامنة الأسئلة مع الدرس
            $lesson->questions()->sync($request->question_ids);
            
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الأسئلة بنجاح',
                'questions_count' => count($request->question_ids)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في حفظ الأسئلة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * إزالة ربط سؤال واحد من الدرس
     */
    public function detachQuestion(Request $request, Lesson $lesson, Question $question)
    {
        // تحقق أن السؤال مرتبط فعلاً
        $isAttached = $lesson->questions()->where('questions.id', $question->id)->exists();
        if (!$isAttached) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'السؤال غير مرتبط بهذا الدرس'], 404);
            }
            return back()->with('error', 'السؤال غير مرتبط بهذا الدرس');
        }

        // إزالة الربط
        $lesson->questions()->detach($question->id);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'تم إزالة ربط السؤال من الدرس']);
        }
        return back()->with('success', 'تم إزالة ربط السؤال من الدرس');
    }

    /**
     * إزالة ربط عدة أسئلة دفعة واحدة من الدرس
     */
    public function bulkDetachQuestions(Request $request, Lesson $lesson): JsonResponse
    {
        $validated = $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'integer|exists:questions,id'
        ]);

        // تأكد أن جميع المعرفات مرتبطة فعلاً بالدرس قبل الإزالة
        $attachedIds = $lesson->questions()->pluck('questions.id')->all();
        $idsToDetach = array_values(array_intersect($validated['question_ids'], $attachedIds));

        if (empty($idsToDetach)) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد أسئلة محددة مرتبطة بهذا الدرس'
            ], 422);
        }

        try {
            $lesson->questions()->detach($idsToDetach);
            return response()->json([
                'success' => true,
                'message' => 'تم حذف الربط لعدد ' . count($idsToDetach) . ' سؤال/أسئلة',
                'detached_count' => count($idsToDetach)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'تعذر تنفيذ الحذف الجماعي: ' . $e->getMessage()
            ], 500);
        }
    }
}
