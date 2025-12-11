<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    /**
     * عرض قائمة المدرسين
     */
    public function index(Request $request)
    {
        $query = Teacher::with(['students']);

        // فلترة حسب التخصص
        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب الجنس
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // البحث في الاسم أو البريد الإلكتروني
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        $teachers = $query->orderBy('name')->paginate(10);
        
        // إحصائيات سريعة
        $stats = [
            'total' => Teacher::count(),
            'active' => Teacher::where('status', 'active')->count(),
            'inactive' => Teacher::where('status', 'inactive')->count(),
            'on_leave' => Teacher::where('status', 'on_leave')->count(),
        ];

        // قائمة التخصصات للفلترة
        $specializations = Teacher::distinct()->pluck('specialization');

        return view('teachers.index', compact('teachers', 'stats', 'specializations'));
    }

    /**
     * عرض نموذج إنشاء مدرس جديد
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * حفظ مدرس جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'specialization_en' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'required|in:male,female',
            'qualification' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        Teacher::create($data);

        return redirect()->route('teachers.index')
                        ->with('success', 'تم إنشاء المدرس بنجاح');
    }

    /**
     * عرض تفاصيل مدرس محدد
     */
    public function show(Teacher $teacher)
    {
        $teacher->load(['students.educationalStage', 'students.schoolClass']);
        
        // إحصائيات المدرس
        $stats = [
            'total_students' => $teacher->students()->count(),
            'active_students' => $teacher->activeStudents()->count(),
            'subjects_count' => $teacher->students()->distinct('student_teacher.subject')->count(),
        ];

        // المواد التي يدرسها
        $subjects = $teacher->students()
                           ->select('student_teacher.subject', 'student_teacher.subject_en')
                           ->distinct()
                           ->get()
                           ->pluck('pivot.subject')
                           ->unique();

        return view('teachers.show', compact('teacher', 'stats', 'subjects'));
    }

    /**
     * عرض نموذج تعديل مدرس
     */
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * تحديث بيانات مدرس
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'specialization_en' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'required|in:male,female',
            'qualification' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $teacher->update($data);

        return redirect()->route('teachers.show', $teacher)
                        ->with('success', 'تم تحديث بيانات المدرس بنجاح');
    }

    /**
     * حذف مدرس
     */
    public function destroy(Teacher $teacher)
    {
        // التحقق من وجود طلاب مرتبطين
        if ($teacher->students()->count() > 0) {
            return redirect()->back()
                           ->with('error', 'لا يمكن حذف المدرس لأنه مرتبط بطلاب');
        }

        $teacher->delete();

        return redirect()->route('teachers.index')
                        ->with('success', 'تم حذف المدرس بنجاح');
    }

    /**
     * عرض طلاب مدرس محدد
     */
    public function students(Teacher $teacher, Request $request)
    {
        $query = $teacher->students()->with(['educationalStage', 'schoolClass']);

        // فلترة حسب المادة
        if ($request->filled('subject')) {
            $query->wherePivot('subject', $request->subject);
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->wherePivot('status', $request->status);
        }

        $students = $query->paginate(10);
        
        // قائمة المواد للفلترة
        $subjects = $teacher->students()
                           ->select('student_teacher.subject')
                           ->distinct()
                           ->pluck('student_teacher.subject');

        return view('teachers.students', compact('teacher', 'students', 'subjects'));
    }

    /**
     * ربط طالب بمدرس
     */
    public function attachStudent(Request $request, Teacher $teacher)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'subject' => 'required|string|max:255',
            'subject_en' => 'nullable|string|max:255',
            'assigned_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        // التحقق من عدم وجود ربط مسبق لنفس المادة
        $exists = $teacher->students()
                         ->wherePivot('student_id', $request->student_id)
                         ->wherePivot('subject', $request->subject)
                         ->exists();

        if ($exists) {
            return redirect()->back()
                           ->with('error', 'الطالب مرتبط بالفعل بهذا المدرس في نفس المادة');
        }

        $teacher->students()->attach($request->student_id, [
            'subject' => $request->subject,
            'subject_en' => $request->subject_en,
            'assigned_date' => $request->assigned_date,
            'status' => 'active',
            'notes' => $request->notes
        ]);

        return redirect()->back()
                        ->with('success', 'تم ربط الطالب بالمدرس بنجاح');
    }

    /**
     * إلغاء ربط طالب بمدرس
     */
    public function detachStudent(Teacher $teacher, Student $student, Request $request)
    {
        $subject = $request->input('subject');
        
        if ($subject) {
            $teacher->students()
                   ->wherePivot('student_id', $student->id)
                   ->wherePivot('subject', $subject)
                   ->detach();
        } else {
            $teacher->students()->detach($student->id);
        }

        return redirect()->back()
                        ->with('success', 'تم إلغاء ربط الطالب بالمدرس بنجاح');
    }
}