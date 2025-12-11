<?php

namespace App\Http\Controllers;

use App\Models\QuestionBankFolder;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class QuestionFoldersController extends Controller
{
    /**
     * عرض صفحة المجلدات منفصلة
     */
    public function index(Request $request): View
    {
        $query = QuestionBankFolder::with(['children' => function($q) {
            $q->orderBy('order');
        }])->withCount(['children', 'questions']);

        // البحث
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // تمت إزالة فلترة المادة (subject_id)

        // فلترة حسب المستوى
        if ($request->filled('parent_id')) {
            if ($request->parent_id === 'root') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        } else {
            $query->whereNull('parent_id');
        }

        $folders = $query->orderBy('order')->get();
        $parentFolders = QuestionBankFolder::whereNull('parent_id')->orderBy('name')->get();

        // دعم عرض صفحة داخل صفحة: عند اختيار مجلد، نعرض أسئلته يمين الصفحة
        $selectedFolder = null;
        $questions = null;
        if ($request->filled('selected_folder_id')) {
            $selectedFolder = QuestionBankFolder::find($request->get('selected_folder_id'));
            if ($selectedFolder) {
                $questions = Question::where('folder_id', $selectedFolder->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(15);
            }
        }

        return view('folder-bank-questions.index', compact('folders', 'parentFolders', 'selectedFolder', 'questions'));
    }

    /**
     * عرض نموذج إنشاء مجلد جديد
     */
    public function create(Request $request): View
    {
        // السماح بتمرير parent_id مسبقًا من رابط "إضافة مجلد فرعي"
        $preselectedParentId = $request->get('parent_id');

        // جلب جميع المجلدات بترتيب هرمي (depth ثم order) لعرضها في القائمة المنسدلة
        $allFolders = QuestionBankFolder::orderBy('depth')->orderBy('order')->get();

        return view('folder-bank-questions.create', [
            'allFolders' => $allFolders,
            'preselectedParentId' => $preselectedParentId,
        ]);
    }

    /**
     * عرض مجلد معين مع محتوياته
     */
    public function show(QuestionBankFolder $folder): View
    {
        // تحميل المجلد مع مجلداته الفرعية
        $folder->load(['children' => function($q) {
            $q->orderBy('order')->withCount(['children', 'questions']);
        }]);

        // جلب أسئلة هذا المجلد مع ترقيم الصفحات
        $questions = Question::where('folder_id', $folder->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('folder-bank-questions.show', compact('folder', 'questions'));
    }

    /**
     * تخزين مجلد جديد (يدعم إنشاء مجلد فرعي غير محدود العمق)
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:question_bank_folders,id',
            'order' => 'nullable|integer|min:0',
        ]);

        // حساب العمق بناءً على المجلد الأب (غير محدود نظريًا)
        $depth = 0;
        if (!empty($validated['parent_id'])) {
            $parent = QuestionBankFolder::find($validated['parent_id']);
            $depth = (($parent?->depth) ?? 0) + 1;
        }

        // تحديد ترتيب المجلد داخل الأب (في نهاية القائمة)
        $orderWithinParent = QuestionBankFolder::where('parent_id', $validated['parent_id'] ?? null)->count() + 1;

        $folder = QuestionBankFolder::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'order' => $validated['order'] ?? $orderWithinParent,
            'depth' => $depth,
        ]);

        // إعادة التوجيه: إذا كان هناك أب، نعود لصفحة عرض الأب مع رسالة نجاح
        if (!empty($validated['parent_id'])) {
            return redirect()
                ->route('folder-bank-questions.show', ['folder' => $validated['parent_id']])
                ->with('success', 'تم إنشاء المجلد الفرعي بنجاح');
        }

        return redirect()
            ->route('folder-bank-questions.index')
            ->with('success', 'تم إنشاء المجلد بنجاح');
    }

    

    /**
     * عرض نموذج تعديل المجلد
     */
    public function edit(QuestionBankFolder $folder): View
    {
        // السماح باختيار أي مجلد أب من جميع المستويات (باستثناء المجلد نفسه)
        $allFolders = QuestionBankFolder::where('id', '!=', $folder->id)
                                        ->orderBy('depth')
                                        ->orderBy('order')
                                        ->get();
        
        return view('folder-bank-questions.edit', [
            'folder' => $folder,
            'allFolders' => $allFolders,
        ]);
    }

    /**
     * تحديث مجلد
     */
    public function update(Request $request, QuestionBankFolder $folder): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:question_bank_folders,id',
            'order' => 'nullable|integer|min:0',
        ]);

        // التحقق من عدم جعل المجلد ابن لنفسه
        if ($request->parent_id == $folder->id) {
            return redirect()->back()
                            ->with('error', 'لا يمكن جعل المجلد ابناً لنفسه');
        }

        $folder->update([
            'name' => $request->name,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'order' => $request->has('order') ? (int) $request->order : $folder->order,
        ]);

        // إعادة التوجيه: إن وُجد أب، ارجع لصفحة عرض الأب؛ وإلا ارجع للفهرس
        if (!empty($request->parent_id)) {
            return redirect()->route('folder-bank-questions.show', ['folder' => $request->parent_id])
                             ->with('success', 'تم تحديث المجلد بنجاح');
        }

        return redirect()->route('folder-bank-questions.index')
                         ->with('success', 'تم تحديث المجلد بنجاح');
    }

    /**
     * حذف مجلد
     */
    public function destroy(QuestionBankFolder $folder): RedirectResponse
    {
        try {
            $folderName = $folder->name;
            
            // التحقق من وجود مجلدات فرعية
            $childrenCount = $folder->children()->count();
            
            // التحقق من وجود أسئلة مرتبطة
            $questionsCount = $folder->questions()->count();
            
            if ($childrenCount > 0) {
                return redirect()->route('folder-bank-questions.index')
                    ->with('error', "لا يمكن حذف المجلد '{$folderName}' لأنه يحتوي على {$childrenCount} مجلد فرعي. يجب حذف المجلدات الفرعية أولاً.");
            }
            
            if ($questionsCount > 0) {
                return redirect()->route('folder-bank-questions.index')
                    ->with('error', "لا يمكن حذف المجلد '{$folderName}' لأنه يحتوي على {$questionsCount} سؤال. يجب نقل الأسئلة أو حذفها أولاً.");
            }
            
            // حذف المجلد إذا كان فارغاً
            $folder->delete();
            
            return redirect()->route('folder-bank-questions.index')
                ->with('success', "تم حذف المجلد '{$folderName}' بنجاح");
                
        } catch (\Exception $e) {
            return redirect()->route('folder-bank-questions.index')
                ->with('error', 'حدث خطأ أثناء حذف المجلد. يرجى المحاولة مرة أخرى.');
        }
    }
}