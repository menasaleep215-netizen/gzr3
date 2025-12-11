<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\EducationalStage;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Course;
use App\Models\CourseSubscription;
use App\Notifications\AdminBroadcast;

class StudentController extends Controller
{
    /**
     * عرض قائمة الطلاب
     */
    public function index(Request $request)
    {
        $query = Student::with(['educationalStage', 'schoolClass', 'teachers']);

        // فلترة حسب المرحلة الدراسية
        if ($request->filled('educational_stage_id')) {
            $query->where('educational_stage_id', $request->educational_stage_id);
        }

        // فلترة حسب الصف
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب الجنس
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // البحث في الاسم أو رقم الطالب أو البريد الإلكتروني
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('guardian_name', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('name')->paginate(10);
        
        // إحصائيات سريعة
        $activeCount = Student::where('status', 'active')->count();
        $inactiveCount = Student::where('status', 'inactive')->count();
        $pendingCount = Student::where('status', 'pending')->count();
        
        $stats = [
            'total' => Student::count(),
            'active' => $activeCount,
            'inactive' => $inactiveCount,
            'graduated' => Student::where('status', 'graduated')->count(),
            'suspended' => Student::where('status', 'suspended')->count(),
        ];

        // قوائم للفلترة
        $stages = EducationalStage::where('is_active', true)->get();
        $classes = SchoolClass::where('is_active', true)->get();

        return view('students.index', compact('students', 'stats', 'stages', 'classes', 'activeCount', 'inactiveCount', 'pendingCount'));
    }

    /**
     * عرض نموذج إنشاء طالب جديد
     */
    public function create()
    {
        $educationalStages = EducationalStage::where('is_active', true)->get();
        $classes = SchoolClass::where('is_active', true)->get();
        
        return view('students.create', compact('educationalStages', 'classes'));
    }

    /**
     * حفظ طالب جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'username' => 'required|string|max:255|unique:students,username',
            'email' => 'nullable|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'guardian_email' => 'nullable|email',
            'guardian_relation' => 'required|string|max:100',
            'medical_notes' => 'nullable|string',
            // 'enrollment_date' => 'required|string',
            'national_id' => 'nullable|string|max:20',
            'school_class_id' => 'nullable|exists:classes,id',
            'photo' => 'nullable|string|max:255',
            'educational_stage_id' => 'nullable|exists:educational_stages,id',
            // 'class_id' => 'required|exists:classes,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $studentData = $request->all();
        // Ensure optional boolean
        $studentData['is_active'] = $request->has('is_active');

        // Assign an initial password for student auth when username is present
        if (!empty($studentData['username'])) {
            $studentData['password'] = bcrypt('123456');
        }

        $student = Student::create($studentData);

        // Also create corresponding app user account when username exists
        if (!empty($request->username)) {
            User::create([
                'name'     => $request->name,
                'username' => $request->username,
                'email'    => $request->email,
                'password' => bcrypt('123456'),
                'user_type' => 'student',
            ]);
        }
        return redirect()->route('students.index')->with('success', 'تم إنشاء الطالب بنجاح');
    }

    /**
     * عرض تفاصيل طالب محدد
     */
    public function show(Student $student)
    {
        $student->load(['educationalStage', 'schoolClass', 'teachers']);
        
        // إحصائيات الطالب
        $stats = [
            'total_teachers' => $student->teachers()->count(),
            'active_teachers' => $student->activeTeachers()->count(),
            'subjects_count' => $student->teachers()->distinct('student_teacher.subject')->count(),
        ];

        // المواد التي يدرسها
        $subjects = $student->teachers()
                           ->select('student_teacher.subject', 'student_teacher.subject_en')
                           ->distinct()
                           ->get()
                           ->pluck('pivot.subject')
                           ->unique();

        return view('students.show', compact('student', 'stats', 'subjects'));
    }

    /**
     * عرض نموذج تعديل طالب
     */
    public function edit(Student $student)
    {
        $educationalStages = EducationalStage::where('is_active', true)->get();
        $classes = SchoolClass::where('is_active', true)->get();
        
        return view('students.edit', compact('student', 'educationalStages', 'classes'));
    }

    /**
     * تحديث بيانات طالب
     */
    public function update(Request $request, Student $student)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $student->id,
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'guardian_email' => 'nullable|email',
            'guardian_relation' => 'required|string|max:100',
            'medical_notes' => 'nullable|string',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated,suspended',
            'national_id' => 'nullable|string|max:20',
            'photo' => 'nullable|string|max:255',
            'educational_stage_id' => 'required|exists:educational_stages,id',
            'class_id' => 'required|exists:classes,id',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $student->update($data);

        return redirect()->route('students.show', $student)
                        ->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }

    /**
     * حذف طالب
     */
    public function destroy(Student $student)
    {
        // إلغاء ربط الطالب بجميع المدرسين
        $student->teachers()->detach();
        
        $student->delete();

        return redirect()->route('students.index')
                        ->with('success', 'تم حذف الطالب بنجاح');
    }

    /**
     * عرض مدرسي طالب محدد
     */
    public function teachers(Student $student, Request $request)
    {
        $query = $student->teachers();

        // فلترة حسب المادة
        if ($request->filled('subject')) {
            $query->wherePivot('subject', $request->subject);
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->wherePivot('status', $request->status);
        }

        $teachers = $query->paginate(10);
        
        // قائمة المواد للفلترة
        $subjects = $student->teachers()
                           ->select('student_teacher.subject')
                           ->distinct()
                           ->pluck('student_teacher.subject');

        return view('students.teachers', compact('student', 'teachers', 'subjects'));
    }

    /**
     * ربط مدرس بطالب
     */
    public function attachTeacher(Request $request, Student $student)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required|exists:teachers,id',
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
        $exists = $student->teachers()
                         ->wherePivot('teacher_id', $request->teacher_id)
                         ->wherePivot('subject', $request->subject)
                         ->exists();

        if ($exists) {
            return redirect()->back()
                           ->with('error', 'المدرس مرتبط بالفعل بهذا الطالب في نفس المادة');
        }

        $student->teachers()->attach($request->teacher_id, [
            'subject' => $request->subject,
            'subject_en' => $request->subject_en,
            'assigned_date' => $request->assigned_date,
            'status' => 'active',
            'notes' => $request->notes
        ]);

        return redirect()->back()
                        ->with('success', 'تم ربط المدرس بالطالب بنجاح');
    }

    /**
     * إلغاء ربط مدرس بطالب
     */
    public function detachTeacher(Student $student, Teacher $teacher, Request $request)
    {
        $subject = $request->input('subject');
        
        if ($subject) {
            $student->teachers()
                   ->wherePivot('teacher_id', $teacher->id)
                   ->wherePivot('subject', $subject)
                   ->detach();
        } else {
            $student->teachers()->detach($teacher->id);
        }

        return redirect()->back()
                        ->with('success', 'تم إلغاء ربط المدرس بالطالب بنجاح');
    }

    public function toggleActive(Student $student)
    {
        $student->update(['is_active' => !$student->is_active]);
        $msg = $student->is_active ? 'تم تفعيل حساب الطالب' : 'تم إلغاء تفعيل حساب الطالب';
        return redirect()->back()->with('success', $msg);
    }

    /**
     * الحصول على الصفوف حسب المرحلة الدراسية (AJAX)
     */
    public function getClassesByStage(Request $request)
    {
        $stageId = $request->input('stage_id');
        $classes = SchoolClass::where('educational_stage_id', $stageId)
                             ->where('is_active', true)
                             ->get(['id', 'name', 'name_en']);
        
        return response()->json($classes);
    }

    /**
     * صفحة إرسال إشعارات للطلاب مع فلاتر وبحث ودورات
     */
    public function notifyForm(Request $request)
    {
        $query = Student::with(['educationalStage', 'schoolClass']);

        if ($request->filled('educational_stage_id')) {
            $query->where('educational_stage_id', $request->educational_stage_id);
        }
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        if ($request->filled('course_id')) {
            $courseId = (int) $request->course_id;
            $query->whereHas('courseSubscriptions', function($q) use ($courseId) {
                $q->where('course_id', $courseId)->where('status', 'approved');
            });
        }

        $students = $query->orderBy('name')->paginate(15)->withQueryString();

        $stages = EducationalStage::where('is_active', true)->get();
        $classes = SchoolClass::where('is_active', true)->get();
        $courses = Course::orderBy('name')->get();

        return view('students.notify', compact('students', 'stages', 'classes', 'courses'));
    }

    /**
     * إرسال الإشعارات للطلاب المحددين
     */
    public function notifySend(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:190',
            'message' => 'required|string|max:2000',
            'student_ids' => 'required|array',
            'student_ids.*' => 'integer|exists:students,id',
            'course_id' => 'nullable|integer|exists:courses,id',
        ]);

        $students = Student::whereIn('id', $validated['student_ids'])->get();
        $payload = [
            'title' => $validated['title'] ?? 'إشعار',
            'message' => $validated['message'],
        ];
        if (!empty($validated['course_id'])) {
            $payload['course_url'] = route('student.courses.index');
        }

        foreach ($students as $student) {
            try {
                $student->notify(new AdminBroadcast($payload));
            } catch (\Throwable $e) {
                // نتجاهل الأخطاء الفردية
            }
        }

        return redirect()->back()->with('success', 'تم إرسال الإشعارات بنجاح');
    }
}
