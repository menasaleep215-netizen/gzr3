<?php

namespace App\Http\Controllers;

use App\Models\EducationalStage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationalStageController extends Controller
{
    /**
     * عرض قائمة المراحل الدراسية
     */
    public function index(): View
    {
        $stages = EducationalStage::with('classes')
            ->ordered()
            ->paginate(10);

        return view('educational-stages.index', compact('stages'));
    }

    /**
     * عرض نموذج إنشاء مرحلة دراسية جديدة
     */
    public function create(): View
    {
        return view('educational-stages.create');
    }

    /**
     * حفظ مرحلة دراسية جديدة
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        EducationalStage::create($validated);

        return redirect()->route('educational-stages.index')
            ->with('success', 'تم إنشاء المرحلة الدراسية بنجاح');
    }

    /**
     * عرض تفاصيل مرحلة دراسية
     */
    public function show(EducationalStage $educationalStage): View
    {
        $educationalStage->load('classes');
        return view('educational-stages.show', compact('educationalStage'));
    }

    /**
     * عرض نموذج تعديل مرحلة دراسية
     */
    public function edit(EducationalStage $educationalStage): View
    {
        return view('educational-stages.edit', compact('educationalStage'));
    }

    /**
     * تحديث مرحلة دراسية
     */
    public function update(Request $request, EducationalStage $educationalStage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $educationalStage->update($validated);

        return redirect()->route('educational-stages.index')
            ->with('success', 'تم تحديث المرحلة الدراسية بنجاح');
    }

    /**
     * حذف مرحلة دراسية
     */
    public function destroy(EducationalStage $educationalStage): RedirectResponse
    {
        try {
            $educationalStage->delete();
            return redirect()->route('educational-stages.index')
                ->with('success', 'تم حذف المرحلة الدراسية بنجاح');
        } catch (\Exception $e) {
            return redirect()->route('educational-stages.index')
                ->with('error', 'لا يمكن حذف المرحلة الدراسية لوجود صفوف مرتبطة بها');
        }
    }
}