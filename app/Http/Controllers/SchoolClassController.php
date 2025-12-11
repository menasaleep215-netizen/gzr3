<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\EducationalStage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    /**
     * عرض قائمة الصفوف الدراسية
     */
    public function index(Request $request): View
    {
        $query = SchoolClass::with('educationalStage');

        // فلترة حسب المرحلة الدراسية
        if ($request->filled('stage_id')) {
            $query->where('educational_stage_id', $request->stage_id);
        }

        $schoolClasses = $query->ordered()->paginate(15);
        $educationalStages = EducationalStage::active()->ordered()->get();

        return view('school-classes.index', compact('schoolClasses', 'educationalStages'));
    }

    /**
     * عرض نموذج إنشاء صف دراسي جديد
     */
    public function create(): View
    {
        $educationalStages = EducationalStage::active()->ordered()->get();
        return view('school-classes.create', compact('educationalStages'));
    }

    /**
     * حفظ صف دراسي جديد
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'educational_stage_id' => 'required|exists:educational_stages,id',
            'order' => 'required|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        SchoolClass::create($validated);

        return redirect()->route('school-classes.index')
            ->with('success', 'تم إنشاء الصف الدراسي بنجاح');
    }

    /**
     * عرض تفاصيل صف دراسي
     */
    public function show(SchoolClass $schoolClass): View
    {
        $schoolClass->load('educationalStage');
        return view('school-classes.show', compact('schoolClass'));
    }

    /**
     * عرض نموذج تعديل صف دراسي
     */
    public function edit(SchoolClass $schoolClass): View
    {
        $stages = EducationalStage::active()->ordered()->get();
        return view('school-classes.edit', compact('schoolClass', 'stages'));
    }

    /**
     * تحديث صف دراسي
     */
    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'educational_stage_id' => 'required|exists:educational_stages,id',
            'order' => 'required|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $schoolClass->update($validated);

        return redirect()->route('school-classes.index')
            ->with('success', 'تم تحديث الصف الدراسي بنجاح');
    }

    /**
     * حذف صف دراسي
     */
    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        try {
            $schoolClass->delete();
            return redirect()->route('school-classes.index')
                ->with('success', 'تم حذف الصف الدراسي بنجاح');
        } catch (\Exception $e) {
            return redirect()->route('school-classes.index')
                ->with('error', 'لا يمكن حذف الصف الدراسي');
        }
    }

    /**
     * الحصول على الصفوف حسب المرحلة (AJAX)
     */
    public function getByStage(Request $request, $stage = null)
    {
        $stageId = $stage ?? $request->get('stage_id');
        $classes = SchoolClass::where('educational_stage_id', $stageId)
            ->active()
            ->ordered()
            ->get(['id', 'name']);

        return response()->json($classes);
    }
}