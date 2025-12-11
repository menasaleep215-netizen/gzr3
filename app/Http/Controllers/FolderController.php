<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Validation\Rule;

class FolderController extends Controller
{
    /**
     * عرض صفحة إنشاء مجلد جديد ضمن دورة محددة
     */
    public function create(Course $course)
    {
        $parentFolders = Folder::where('course_id', $course->id)
            ->orderBy('name')
            ->get();

        return view('folders.create', compact('course', 'parentFolders'));
    }

    public function index(Course $course)
    {
        $folders = Folder::where('course_id', $course->id)
            ->whereNull('parent_id')
            ->with([
                // تحميل الأطفال بترتيبهم
                'children' => function($query) {
                    $query->orderBy('order');
                },
                // تحميل دروس المجلد مع عدّاد الأسئلة
                'lessons' => function($query) {
                    $query->withCount('questions')->with(['questions' => function($q){ $q->orderBy('id'); }])->orderBy('order');
                },
                // تحميل دروس الأطفال أيضًا مع عدّاد الأسئلة
                'children.lessons' => function($query) {
                    $query->withCount('questions')->with(['questions' => function($q){ $q->orderBy('id'); }])->orderBy('order');
                },
            ])
            ->orderBy('order')
            ->get();

        return view('folders.index', compact('course', 'folders'));
    }

    /**
     * API: Return flat list of folders for a given subject (JSON)
     */
    public function apiList(Course $course)
    {
        $folders = Folder::where('course_id', $course->id)
            ->orderBy('order')
            ->get(['id', 'name', 'depth']);

        return response()->json($folders);
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('folders', 'id')->where(function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                }),
            ],
            'order' => 'nullable|integer|min:0',
        ]);

        $parentId = $data['parent_id'] ?? null;
        $depth = 0;
        if ($parentId) {
            $parent = Folder::findOrFail($parentId);
            $depth = ($parent->depth ?? 0) + 1;
        }

        $folder = Folder::create([
            'course_id' => $course->id,
            'parent_id' => $parentId,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'order' => $data['order'] ?? 0,
            'depth' => $depth,
        ]);

        return redirect()->route('courses.folders.index', $course)->with('status', 'تم إنشاء المجلد');
    }

    public function update(Request $request, Course $course, Folder $folder)
    {
        // Ensure the folder belongs to the provided subject
        if ($folder->course_id !== $course->id) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'parent_id' => [
                'nullable',
                'integer',
                Rule::notIn([$folder->id]),
                Rule::exists('folders', 'id')->where(function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                }),
            ],
        ]);

        DB::transaction(function () use ($folder, $data) {
            $folder->name = $data['name'];
            $folder->description = $data['description'] ?? null;
            $folder->order = $data['order'] ?? 0;

            $newParentId = $data['parent_id'] ?? null;
            if ($newParentId !== $folder->parent_id) {
                $folder->parent_id = $newParentId;
                $folder->depth = $newParentId ? (Folder::find($newParentId)?->depth ?? 0) + 1 : 0;
            }
            $folder->save();
        });

        return redirect()->route('courses.folders.index', $course)->with('status', 'تم تحديث المجلد');
    }

    /**
     * عرض صفحة تعديل مجلد موجود ضمن دورة محددة
     */
    public function edit(Course $course, Folder $folder)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }

        $parentFolders = Folder::where('course_id', $course->id)
            ->orderBy('name')
            ->get();

        return view('folders.edit', compact('course', 'folder', 'parentFolders'));
    }

    public function destroy(Course $course, Folder $folder)
    {
        $folder->delete();
        return redirect()->route('courses.folders.index', $course)->with('status', 'تم حذف المجلد');
    }

    /**
     * عرض صفحة إدارة أسئلة المجلد (تحديد بنك الأسئلة ثم ربطها بدروس المجلد)
     */
    public function questions(Course $course, Folder $folder)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }

        // Ensure the pivot table exists to avoid runtime DB errors
        $this->ensureFolderQuestionsPivot();

        // تحميل الأسئلة المرتبطة بهذا المجلد مباشرةً
        $folder->load(['questions' => function($q){ $q->orderBy('id'); }]);

        return view('folders.questions', compact('course', 'folder'));
    }

    /**
     * حفظ الأسئلة المختارة وربطها بالدروس المحددة داخل هذا المجلد
     */
    public function storeQuestions(Request $request, Course $course, Folder $folder)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }

        // Ensure the pivot table exists before performing sync operations
        $this->ensureFolderQuestionsPivot();

        $validated = $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'integer|exists:questions,id',
            'replace' => 'nullable|boolean',
        ]);

        try {
            $questionIds = collect($validated['question_ids'])->filter()->unique()->values()->all();

            if (!empty($validated['replace'])) {
                // استبدال كامل: مزامنة القائمة المحددة فقط
                $syncData = [];
                foreach ($questionIds as $qid) {
                    $syncData[$qid] = ['points' => 1, 'order' => 1, 'is_required' => 0];
                }
                $folder->questions()->sync($syncData);
            } else {
                // إضافة بدون حذف الموجود
                $attachData = [];
                foreach ($questionIds as $qid) {
                    $attachData[$qid] = ['points' => 1, 'order' => 1, 'is_required' => 0];
                }
                $folder->questions()->syncWithoutDetaching($attachData);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الأسئلة وربطها بالمجلد مباشرة',
                'questions_count' => count($questionIds),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحفظ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * إزالة ربط سؤال معين من هذا المجلد
     */
    public function detachQuestion(Course $course, Folder $folder, \App\Models\Question $question)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }
        // Ensure the pivot table exists before attempting detach
        $this->ensureFolderQuestionsPivot();
        $folder->questions()->detach($question->id);
        return redirect()->route('courses.folders.questions', [$course->id, $folder->id])
            ->with('success', 'تم إزالة ربط السؤال من المجلد');
    }

    /**
     * إزالة ربط عدة أسئلة دفعة واحدة من المجلد
     */
    public function bulkDetachQuestions(Request $request, Course $course, Folder $folder)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }
        $this->ensureFolderQuestionsPivot();

        $validated = $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'integer|exists:questions,id'
        ]);

        $attachedIds = $folder->questions()->pluck('questions.id')->all();
        $idsToDetach = array_values(array_intersect($validated['question_ids'], $attachedIds));

        if (empty($idsToDetach)) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد أسئلة محددة مرتبطة بهذا المجلد'
            ], 422);
        }

        try {
            $folder->questions()->detach($idsToDetach);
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

    /**
     * حذف جميع أسئلة دروس هذا الفصل (تفريغ Pivot فقط)
     */
    public function deleteQuestions(Course $course, Folder $folder)
    {
        if ($folder->course_id !== $course->id) {
            abort(404);
        }

        DB::transaction(function () use ($folder) {
            $folder->load('lessons');
            foreach ($folder->lessons as $lesson) {
                $lesson->questions()->detach();
            }
        });

        return redirect()->route('courses.folders.index', $course)
            ->with('status', 'تم حذف أسئلة هذا الفصل بنجاح');
    }

    /**
     * API: إرجاع جميع مجلدات النظام بصيغة JSON مع معلومات المادة المرتبطة
     */
    public function apiAll(Request $request)
    {
        $folders = Folder::with('course')
            ->orderBy('course_id')
            ->orderBy('order')
            ->get();

        $data = $folders->map(function ($f) {
            return [
                'id' => $f->id,
                'name' => $f->name,
                'depth' => $f->depth,
                'course_id' => $f->course_id,
                'course_name' => $f->course?->name,
            ];
        });

        return response()->json($data);
    }

    /**
     * Ensure the folder_questions pivot table exists (MySQL connection path),
     * creating it if missing to prevent runtime failures when migrations can't run.
     */
    private function ensureFolderQuestionsPivot(): void
    {
        try {
            if (!Schema::hasTable('folder_questions')) {
                Schema::create('folder_questions', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('folder_id');
                    $table->unsignedBigInteger('question_id');
                    $table->integer('points')->nullable();
                    $table->integer('order')->default(0);
                    $table->boolean('is_required')->default(false);
                    $table->timestamps();

                    $table->unique(['folder_id', 'question_id']);
                    $table->foreign('folder_id')->references('id')->on('folders')->onDelete('cascade');
                    $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
                });
            }
        } catch (\Throwable $e) {
            // Swallow errors to avoid breaking user flow; controller methods will still run.
            // Consider logging if needed: logger()->error('EnsurePivotError: '.$e->getMessage());
        }
    }
}
