<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSubscription;
use App\Models\Lesson;
use App\Models\SubscriptionPauseRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Notifications\SubscriptionStatusChanged;

class CourseController extends Controller
{
    /**
     * عرض دروس الدورة
     */
    public function lessons(Course $course) {
        // تحديد حالة الوصول: هل الطالب مسجل دخول؟ وهل لديه اشتراك مفعل؟
        $isAuthenticated = Auth::guard('student')->check();
        $hasApprovedSubscription = false;
        $studentSubscription = null;
        if ($isAuthenticated) {
            $hasApprovedSubscription = $course->subscriptions()
                ->where('student_id', Auth::guard('student')->id())
                ->where('status', 'approved')
                ->exists();

            // آخر اشتراك للطالب في هذه الدورة (قد يكون "approved" أو "paused")
            $studentSubscription = $course->subscriptions()
                ->where('student_id', Auth::guard('student')->id())
                ->latest()
                ->first();
        }

        $lessons = $course->publishedLessons()
            ->with('teacher')
            ->paginate(10);

        // نمرر أعلام الوصول للواجهة لعرض قفل وتعطيل الروابط عند عدم السماح
        return view('courses.lessons', [
            'course' => $course,
            'lessons' => $lessons,
            'isAuthenticated' => $isAuthenticated,
            'hasApprovedSubscription' => $hasApprovedSubscription,
            'studentSubscription' => $studentSubscription,
        ]);
    }

    /**
     * عرض تفاصيل الدرس
     */
    public function showLesson(Course $course, $lessonId) {
        // التحقق من تسجيل الدخول كطالب
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب لعرض الدروس.');
        }

        $lesson = Lesson::findOrFail($lessonId);

        // التحقق من وجود اشتراك مفعل في الدورة
        $student = Auth::guard('student')->user();
        $isSubscribed = $course->subscriptions()
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->exists();

        if (!$isSubscribed) {
            return redirect()->route('student.dashboard')
                ->with('error', 'عذراً، يجب أن تشترك في الدورة لعرض دروسها.');
        }

        $lessons = Lesson::where('course_id', $course->id)->orderBy('order')->get();
        // تمرير اشتراك الطالب لعرض الأيام المتبقية وأزرار الإيقاف/الاستئناف
        $studentSubscription = $course->subscriptions()
            ->where('student_id', $student->id)
            ->latest()
            ->first();

        return view('courses.lesson', compact('course', 'lessons', 'lesson', 'studentSubscription'));
    }

    public function previewLesson(Course $course, $lessonId) {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->load(['course', 'teacher', 'questions', 'comments.student', 'comments.replier']);
        $lessons = Lesson::where('course_id', $course->id)->orderBy('order')->get();
        $relatedLessons = Lesson::where('course_id', $course->id)
            ->where('id', '!=', $lesson->id)
            ->published()
            ->orderBy('order')
            ->limit(10)
            ->get();
        $studentSubscription = null;
        return view('courses.lesson', compact('course', 'lessons', 'lesson', 'studentSubscription', 'relatedLessons'));
    }

    /**
     * عرض قائمة الدورات
     */
    public function index(Request $request): View
    {
        $query = Course::query();

        // فلترة حسب النشاط
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // فلترة حسب المستوى
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $courses = $query->withCount('lessons')->ordered()->paginate(15);

        return view('courses.index', compact('courses'));
    }

    /**
     * عرض صفحة إنشاء دورة جديدة
     */
    public function create(): View
    {
        return view('courses.create');
    }

    /**
     * حفظ الدورة الجديدة
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
           // 'code' => 'required|string|max:50|unique:courses,code',
            'color' => 'nullable|string|max:7',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'nullable|numeric|min:0',
            'level' => 'required|in:مبتدئ,متوسط,متقدم',
            'hours_count' => 'nullable|integer|min:0',
            'lessons_count' => 'nullable|integer|min:0',
            'students_count' => 'nullable|integer|min:0',
            'credit_hours' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $ext = strtolower($image->getClientOriginalExtension());
            $name = time() . '_' . \Illuminate\Support\Str::random(12) . ($ext ? ('.' . $ext) : '');
            $targetDir = public_path('courses');
            if (!is_dir($targetDir)) { @mkdir($targetDir, 0755, true); }
            $image->move($targetDir, $name);
            $validated['image'] = 'courses/' . $name;
        }

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'تم إنشاء الدورة بنجاح.');
    }

    /**
     * عرض تفاصيل الدورة
     */
    public function show(Course $course): View
    {
        $course->loadCount(['lessons', 'subscriptions']);
        
        return view('courses.show', compact('course'));
    }

    /**
     * عرض صفحة تعديل الدورة
     */
    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * تحديث الدورة
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            //'code' => 'required|string|max:50|unique:courses,code,' . $course->id,
            'color' => 'nullable|string|max:7',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'nullable|numeric|min:0',
            'level' => 'required|in:مبتدئ,متوسط,متقدم',
            'hours_count' => 'nullable|integer|min:0',
            'lessons_count' => 'nullable|integer|min:0',
            'students_count' => 'nullable|integer|min:0',
            'credit_hours' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $ext = strtolower($image->getClientOriginalExtension());
            $name = time() . '_' . \Illuminate\Support\Str::random(12) . ($ext ? ('.' . $ext) : '');
            $targetDir = public_path('courses');
            if (!is_dir($targetDir)) { @mkdir($targetDir, 0755, true); }
            $image->move($targetDir, $name);
            $validated['image'] = 'courses/' . $name;
        }

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'تم تحديث الدورة بنجاح.');
    }

    /**
     * حذف الدورة
     */
    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'تم حذف الدورة بنجاح.');
    }

    /**
     * تبديل حالة النشاط
     */
    public function toggleStatus(Course $course): RedirectResponse
    {
        $course->update(['is_active' => !$course->is_active]);

        $status = $course->is_active ? 'نشط' : 'غير نشط';
        
        return redirect()->back()
            ->with('success', "تم تغيير حالة الدورة إلى {$status}.");
    }

    /**
     * عرض الدورات للطلاب (تصفح)
     */
    public function browse(Request $request): View
    {
        $query = Course::active()->withCount([
            'lessons',
            'subscriptions as approved_subscriptions_count' => function ($q) {
                $q->where('status', 'approved');
            }
        ]);

        // فلترة حسب المستوى
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $courses = $query->ordered()->paginate(12);

        return view('courses.browse', compact('courses'));
    }

    /**
     * طلب الاشتراك في دورة
     */
    public function subscribe(Request $request, Course $course): RedirectResponse
    {
        $student = Auth::guard('student')->user();
        
        if (!$student) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول أولاً.');
        }

        // التحقق من عدم وجود طلب اشتراك مسبق
        $existingSubscription = $course->subscriptions()
            ->where('student_id', $student->id)
            ->first();

        if ($existingSubscription) {
            $status = match($existingSubscription->status) {
                'pending' => 'معلق',
                'approved' => 'مقبول',
                'rejected' => 'مرفوض',
                'paused' => 'موقوف',
                default => 'غير معروف'
            };
            
            return redirect()->back()
                ->with('error', "لديك طلب اشتراك {$status} في هذه الدورة بالفعل.");
        }

        $validated = $request->validate([
            'message' => 'nullable|string|max:500'
        ]);

        $course->subscriptions()->create([
            'student_id' => $student->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending'
        ]);

        return redirect()->back()
            ->with('success', 'تم إرسال طلب الاشتراك بنجاح. سيتم مراجعته من قبل المدرس.');
    }

    /**
     * عرض طلبات الاشتراكات للمدرس
     */
    public function subscriptions(Request $request): View
    {
        $courses = Course::ordered()->get();

        $query = CourseSubscription::with(['course', 'student'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('subject_id')) {
            $query->where('course_id', $request->input('subject_id'));
        }

        $subscriptions = $query->paginate(20)->withQueryString();

        // طلبات إيقاف مؤقت قيد المراجعة
        $pauseRequests = SubscriptionPauseRequest::with(['subscription.course', 'subscription.student'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('courses.subscriptions', compact('subscriptions', 'courses', 'pauseRequests'));
    }

    /**
     * صفحة عرض طلبات الإيقاف المؤقت مع فلاتر
     */
    public function pauseRequests(Request $request): View
    {
        $courses = Course::ordered()->get();

        $query = SubscriptionPauseRequest::with(['subscription.course', 'subscription.student'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('subscription', function($q) use ($request) {
                $q->where('course_id', $request->input('subject_id'));
            });
        }

        $pauseRequests = $query->paginate(20)->withQueryString();

        return view('courses.pause_requests', compact('pauseRequests', 'courses'));
    }

    /**
     * الموافقة على طلب اشتراك
     */
    public function approveSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // تأكيد أن قيمة المدة رقمية (int) لتجنب خطأ Carbon عند إضافة الأيام
        $durationDays = isset($validated['duration_days'])
            ? (int) $validated['duration_days']
            : 30; // افتراضي 30 يوم
        $startsAt = now();
        $endsAt = now()->copy()->addDays($durationDays);

        $subscription->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'teacher_notes' => $validated['teacher_notes'] ?? null,
            'duration_days' => $durationDays,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'paused_at' => null,
        ]);

        // إرسال إشعار للطالب بقبول الاشتراك
        try {
            $student = $subscription->student;
            $course = $subscription->course;
            if ($student && $course) {
                $student->notify(new SubscriptionStatusChanged('approved', [
                    'subject_id' => $course->id,
                    'subject_name' => $course->name,
                    'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
                    'course_url' => route('course.details', ['id' => $course->id]),
                ]));
            }
        } catch (\Throwable $e) {
            // نتجاهل أي أخطاء في الإشعار حتى لا تعطل العملية الأساسية
        }

        return redirect()->back()
            ->with('success', 'تم الموافقة على طلب الاشتراك.');
    }

    /**
     * رفض طلب اشتراك
     */
    public function rejectSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $subscription->update([
            'status' => 'rejected',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'teacher_notes' => $validated['teacher_notes'] ?? null,
        ]);

        // إرسال إشعار للطالب برفض الاشتراك
        try {
            $student = $subscription->student;
            $course = $subscription->course;
            if ($student && $course) {
                $student->notify(new SubscriptionStatusChanged('rejected', [
                    'subject_id' => $course->id,
                    'subject_name' => $course->name,
                    'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
                ]));
            }
        } catch (\Throwable $e) {
            // نتجاهل أي أخطاء في الإشعار حتى لا تعطل العملية الأساسية
        }

        return redirect()->back()
            ->with('success', 'تم رفض طلب الاشتراك.');
    }

    /**
     * إيقاف اشتراك مقبول
     */
    public function pauseSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $subscription->update([
            'status' => 'paused',
            'paused_at' => now(),
            'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
        ]);

        // إرسال إشعار للطالب بإيقاف الاشتراك
        try {
            $student = $subscription->student;
            $course = $subscription->course;
            if ($student && $course) {
                $student->notify(new SubscriptionStatusChanged('paused', [
                    'subject_id' => $course->id,
                    'subject_name' => $course->name,
                    'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
                    'course_url' => route('course.details', ['id' => $course->id]),
                ]));
            }
        } catch (\Throwable $e) {
            // نتجاهل أي أخطاء في الإشعار حتى لا تعطل العملية الأساسية
        }

        return redirect()->back()
            ->with('success', 'تم إيقاف الاشتراك.');
    }

    /**
     * استئناف اشتراك موقوف
     */
    public function resumeSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // عند الاستئناف، نضيف مدة الإيقاف إلى تاريخ الانتهاء
        if ($subscription->paused_at && $subscription->ends_at) {
            $pauseSeconds = now()->diffInSeconds($subscription->paused_at);
            $subscription->ends_at = $subscription->ends_at->copy()->addSeconds($pauseSeconds);
        }

        $subscription->update([
            'status' => 'approved',
            'paused_at' => null,
            'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
        ]);

        // إرسال إشعار للطالب باستئناف الاشتراك
        try {
            $student = $subscription->student;
            $course = $subscription->course;
            if ($student && $course) {
                $student->notify(new SubscriptionStatusChanged('resumed', [
                    'subject_id' => $course->id,
                    'subject_name' => $course->name,
                    'teacher_notes' => $validated['teacher_notes'] ?? $subscription->teacher_notes,
                    'course_url' => route('course.details', ['id' => $course->id]),
                ]));
            }
        } catch (\Throwable $e) {
            // نتجاهل أي أخطاء في الإشعار حتى لا تعطل العملية الأساسية
        }

        return redirect()->back()
            ->with('success', 'تم استئناف الاشتراك.');
    }

    /**
     * (طالب) إيقاف اشتراكه مباشرة دون الرجوع للمدرس
     */
    public function studentPauseSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        // تحقق من تسجيل الدخول كطالب وملكية الاشتراك
        if (!Auth::guard('student')->check() || $subscription->student_id !== Auth::guard('student')->id()) {
            return redirect()->back()->with('error', 'صلاحية غير كافية لإدارة هذا الاشتراك.');
        }

        if ($subscription->status !== 'approved') {
            return redirect()->back()->with('error', 'يمكن إيقاف الاشتراك فقط إذا كان مفعلًا.');
        }

        // تحقق من حد الإيقافات (5 مرات كحد أقصى)
        $count = (int) ($subscription->pause_count ?? 0);
        if ($count >= 5) {
            return redirect()->back()->with('error', 'لقد استنفدت الحد الأقصى من مرات الإيقاف (5).');
        }

        $subscription->update([
            'status' => 'paused',
            'paused_at' => now(),
        ]);
        // زيادة عدّاد الإيقافات
        $subscription->increment('pause_count');

        return redirect()->back()->with('success', 'تم إيقاف اشتراكك مؤقتًا.');
    }

    /**
     * (طالب) استئناف اشتراكه بعد الإيقاف المؤقت
     */
    public function studentResumeSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        // تحقق من تسجيل الدخول كطالب وملكية الاشتراك
        if (!Auth::guard('student')->check() || $subscription->student_id !== Auth::guard('student')->id()) {
            return redirect()->back()->with('error', 'صلاحية غير كافية لإدارة هذا الاشتراك.');
        }

        if ($subscription->status !== 'paused') {
            return redirect()->back()->with('error', 'لا يمكن استئناف اشتراك غير موقوف مؤقتًا.');
        }

        // عند الاستئناف، أضف مدة الإيقاف إلى تاريخ الانتهاء
        if ($subscription->paused_at && $subscription->ends_at) {
            $pauseSeconds = now()->diffInSeconds($subscription->paused_at);
            $subscription->ends_at = $subscription->ends_at->copy()->addSeconds($pauseSeconds);
        }

        $subscription->update([
            'status' => 'approved',
            'paused_at' => null,
        ]);

        return redirect()->back()->with('success', 'تم استئناف اشتراكك بنجاح.');
    }

    /**
     * حذف اشتراك
     */
    public function deleteSubscription(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $subscription->delete();

        return redirect()->back()
            ->with('success', 'تم حذف الاشتراك بنجاح.');
    }

    /**
     * الموافقة على طلب إيقاف مؤقت
     */
    public function approvePauseRequest(Request $request, SubscriptionPauseRequest $pauseRequest): RedirectResponse
    {
        $subscription = $pauseRequest->subscription;
        if (!$subscription || !$subscription->isApproved()) {
            return redirect()->back()->with('error', 'لا يمكن إيقاف اشتراك غير مقبول.');
        }

        // حدّث حالة الطلب ثم نفّذ الإيقاف
        $pauseRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        $subscription->update([
            'status' => 'paused',
            'paused_at' => now(),
        ]);

        // إرسال إشعار للطالب بإيقاف الاشتراك نتيجة الموافقة على الطلب
        try {
            $student = $subscription->student;
            $course = $subscription->course;
            if ($student && $course) {
                $student->notify(new SubscriptionStatusChanged('paused', [
                    'subject_id' => $course->id,
                    'subject_name' => $course->name,
                    'teacher_notes' => $pauseRequest->teacher_notes ?? null,
                    'course_url' => route('course.details', ['id' => $course->id]),
                ]));
            }
        } catch (\Throwable $e) {
            // نتجاهل أي أخطاء في الإشعار حتى لا تعطل العملية الأساسية
        }

        return redirect()->back()->with('success', 'تمت الموافقة على طلب الإيقاف المؤقت وإيقاف الاشتراك.');
    }

    /**
     * رفض طلب إيقاف مؤقت
     */
    public function rejectPauseRequest(Request $request, SubscriptionPauseRequest $pauseRequest): RedirectResponse
    {
        $pauseRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'تم رفض طلب الإيقاف المؤقت.');
    }
}

