<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\EducationalStage;
use App\Models\CourseSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * صفحة عرض وتحرير الملف الشخصي للطالب
     */
    public function edit()
    {
        $educationalStages = EducationalStage::active()->ordered()->get();
        $student = Auth::guard('student')->user();
        $subscriptions = $student
            ? CourseSubscription::with('course')
                ->where('student_id', $student->id)
                ->latest()
                ->get()
            : collect();

        return view('student.profile', compact('educationalStages', 'subscriptions'));
    }

    /**
     * تحديث بيانات الطالب المسجّل (الاسم، البريد، الهاتف، العنوان، المرحلة/الصف، والصورة)
     */
    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:students,email,' . $student->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female'],
            'address' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'guardian_email' => ['nullable', 'email'],
            'medical_notes' => ['nullable', 'string'],
            'enrollment_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:active,inactive,graduated,transferred'],
            'national_id' => ['nullable', 'string', 'max:20'],
            'educational_stage_id' => ['nullable', 'exists:educational_stages,id'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'photo_cropped' => ['nullable', 'string'],
        ], [
            'name.required' => 'الاسم مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
            'email.unique' => 'هذا البريد مسجل مسبقًا',
            'photo.image' => 'يجب أن تكون الصورة بصيغة صحيحة',
            'photo.max' => 'أقصى حجم للصورة 2 ميجابايت',
        ]);

        // معالجة الصورة: المقصوصة عبر Base64 أو الملف
        if ($request->filled('photo_cropped')) {
            $dataUrl = $request->input('photo_cropped');
            if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $type)) {
                $data = substr($dataUrl, strpos($dataUrl, ',') + 1);
                $data = base64_decode($data);
                $extension = strtolower($type[1]) === 'jpeg' ? 'jpg' : strtolower($type[1]);
                if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    return back()->withErrors(['photo' => 'صيغة الصورة غير مدعومة'])->withInput();
                }
                $filename = 'student_photos/' . $student->id . '_' . time() . '.' . $extension;
                Storage::disk('public')->put($filename, $data);
                $validated['photo'] = $filename;
            } else {
                return back()->withErrors(['photo' => 'صيغة الصورة غير صحيحة'])->withInput();
            }
        } elseif ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('student_photos', 'public');
            $validated['photo'] = $path;
        }

        $student->update($validated);

        return redirect()->route('student.profile')->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
}