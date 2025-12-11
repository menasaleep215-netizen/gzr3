<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectSubscription;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    /**
     * عرض دروس المادة
     */
    public function lessons(Subject $subject) {
        // تحديد حالة الوصول: هل الطالب مسجل دخول؟ وهل لديه اشتراك مفعل؟
        $isAuthenticated = Auth::guard('student')->check();
        $hasApprovedSubscription = false;
        if ($isAuthenticated) {
            $hasApprovedSubscription = $subject->subscriptions()
                ->where('student_id', Auth::guard('student')->id())
                ->where('status', 'approved')
                ->exists();
        }

        $lessons = $subject->publishedLessons()
            ->with('teacher')
            ->paginate(10);

        // نمرر أعلام الوصول للواجهة لعرض قفل وتعطيل الروابط عند عدم السماح
        return view('subjects.lessons', [
            'subject' => $subject,
            'lessons' => $lessons,
            'isAuthenticated' => $isAuthenticated,
            'hasApprovedSubscription' => $hasApprovedSubscription,
        ]);
    }

    /**
     * عرض تفاصيل الدرس
     */
    public function showLesson(Subject $subject, $lessonId) {
        // التحقق من تسجيل الدخول كطالب
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب لعرض الدروس.');
        }

        $lesson = Lesson::findOrFail($lessonId);
        // التحقق من أن الدرس ينتمي للمادة
        if ($lesson->subject_id !== $subject->id) {
            abort(404);
        }

        // التحقق من وجود اشتراك مفعل للطالب
        $subscription = $subject->subscriptions()
            ->where('student_id', Auth::guard('student')->id())
            ->where('status', 'approved')
            ->first();

        if (!$subscription) {
            return redirect()->route('subjects.browse')
                ->with('error', 'عذراً، يجب أن يكون لديك اشتراك مفعل في المادة لعرض دروسها.');
        }

        return view('subjects.lesson', compact('subject', 'lesson'));
    }

    /**
     * عرض قائمة المواد
     */
    public function index(Request $request): View
    {
        $query = Subject::query();

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $subjects = $query->withCount('lessons')
                         ->ordered()
                         ->paginate(15);

        return view('subjects.index', compact('subjects'));
    }

    /**
     * عرض نموذج إنشاء مادة جديدة
     */
    public function create(): View
    {
        return view('subjects.create');
    }

    /**
     * حفظ مادة جديدة
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'nullable|numeric|min:0',
            'level' => 'nullable|in:مبتدئ,متوسط,متقدم',
            'hours_count' => 'nullable|integer|min:0',
            'lessons_count' => 'nullable|integer|min:0',
            'students_count' => 'nullable|integer|min:0',
            // نجعل الترتيب اختياريًا لتجنب فشل الحفظ عند عدم وجود الحقل في النموذج
            'order' => 'nullable|integer|min:0',
            'video_url' => 'nullable|url',
        ]);

        $validated['level'] = $validated['level'] ?? 'مبتدئ';
        $validated['hours_count'] = $validated['hours_count'] ?? 0;
        $validated['lessons_count'] = $validated['lessons_count'] ?? 0;
        $validated['students_count'] = $validated['students_count'] ?? 0;
        $validated['price'] = $validated['price'] ?? 0;
        // تعيين قيمة افتراضية لحقل الترتيب عند عدم إرساله من النموذج
        $validated['order'] = $validated['order'] ?? 0;

        // معالجة رفع الصورة
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('subjects', $imageName, 'public');
            $validated['image'] = $imagePath;
        } else {
            unset($validated['image']);
        }

        // توليد كود فريد للمادة لتفادي خطأ غياب الحقل في قاعدة البيانات
        $validated['code'] = strtoupper(Str::random(8));

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'تم إنشاء المادة بنجاح');
    }

    /**
     * عرض تفاصيل مادة
     */
    public function show(Subject $subject): View
    {
        $subject->load(['lessons' => function($query) {
            $query->published()->ordered();
        }]);
        
        return view('subjects.show', compact('subject'));
    }

    /**
     * عرض نموذج تعديل مادة
     */
    public function edit(Subject $subject): View
    {
        return view('subjects.edit', compact('subject'));
    }

    /**
     * تحديث مادة
     */
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|max:10|unique:subjects,code,' . $subject->id,
            'color' => 'nullable|string|size:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon' => 'nullable|string|max:50',
            'credit_hours' => 'required|integer|min:1|max:10',
            'order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'video_url' => 'nullable|url'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['color'] = $validated['color'] ?? '#007bff';

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'تم تحديث المادة بنجاح');
    }

    /**
     * حذف مادة
     */
    public function destroy(Subject $subject): RedirectResponse
    {
        // التحقق من وجود دروس مرتبطة
        if ($subject->lessons()->count() > 0) {
            return redirect()->route('subjects.index')
                ->with('error', 'لا يمكن حذف المادة لوجود دروس مرتبطة بها');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'تم حذف المادة بنجاح');
    }

    /**
     * تبديل حالة النشاط
     */
    public function toggleStatus(Subject $subject): RedirectResponse
    {
        $subject->update([
            'is_active' => !$subject->is_active
        ]);

        $status = $subject->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', $status . ' المادة بنجاح');
    }

    /**
     * عرض المواد المتاحة للاشتراك للطلاب
     */
    public function browse()  {
        $subjects = Subject::active()
                          ->withCount(['lessons', 'approvedSubscriptions'])
                          ->ordered()
                          ->get();
        $userSubscriptions = [];
        if (Auth::guard('student')->check()) {
            $userSubscriptions = SubjectSubscription::where('student_id', Auth::guard('student')->id())
                                                  ->pluck('status', 'subject_id')
                                                  ->toArray();
        }
        return view('subjects.browse', compact('subjects', 'userSubscriptions'));
    }

    /**
     * طلب الاشتراك في مادة
     */
    public function subscribe(Request $request, Subject $subject): RedirectResponse
    {
        $request->validate([
            'message' => 'nullable|string|max:500'
        ]);

        // التحقق من عدم وجود اشتراك سابق
        $existingSubscription = SubjectSubscription::where('student_id', Auth::guard('student')->id())
                                                  ->where('subject_id', $subject->id)
                                                  ->first();

        if ($existingSubscription) {
            return redirect()->back()
                ->with('error', 'لديك طلب اشتراك سابق في هذه المادة');
        }

        $subscription = SubjectSubscription::create([
            'student_id' => Auth::guard('student')->id(),
            'subject_id' => $subject->id,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        // إشعار الطالب باستلام طلب الاشتراك
        $student = Auth::guard('student')->user();
        if ($student) {
            $student->notify(new \App\Notifications\SubscriptionStatusChanged('pending', [
                'subject_id' => $subject->id,
                'subject_name' => $subject->name,
                'message' => 'تم استلام طلب الاشتراك وسيتم مراجعته',
                'course_url' => route('subjects.lessons', ['subject' => $subject->id]),
            ]));
        }

        return redirect()->back()
            ->with('success', 'تم إرسال طلب الاشتراك بنجاح، سيتم مراجعته من قبل المدرس');
    }

    /**
     * عرض طلبات الاشتراك للمدرس
     */
    public function subscriptions(Request $request): View
    {
        $query = SubjectSubscription::with(['student', 'subject'])
                                   ->latest();

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب المادة
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $subscriptions = $query->paginate(15);
        $subjects = Subject::active()->ordered()->get();

        return view('subjects.subscriptions', compact('subscriptions', 'subjects'));
    }

    /**
     * الموافقة على طلب اشتراك
     */
    public function approveSubscription(Request $request, SubjectSubscription $subscription): RedirectResponse
    {
        $request->validate([
            'teacher_notes' => 'nullable|string|max:500'
        ]);

        // لا تسمح بقبول اشتراك ليس في حالة الانتظار
        if ($subscription->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'لا يمكن قبول إلا الطلبات المعلّقة.');
        }

        $subscription->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'teacher_notes' => $request->teacher_notes
        ]);

        // إرسال إشعار للطالب بقبول الطلب
        if ($subscription->student) {
            $subscription->student->notify(new \App\Notifications\SubscriptionStatusChanged('approved', [
                'subject_id' => $subscription->subject_id,
                'subject_name' => optional($subscription->subject)->name,
                'teacher_notes' => $subscription->teacher_notes,
                'message' => 'تم قبول اشتراكك في المادة',
                'course_url' => route('subjects.lessons', ['subject' => $subscription->subject_id]),
            ]));
        }

        return redirect()->back()
            ->with('success', 'تم قبول طلب الاشتراك بنجاح');
    }

    /**
     * رفض طلب اشتراك
     */
    public function rejectSubscription(Request $request, SubjectSubscription $subscription): RedirectResponse
    {
        $request->validate([
            'teacher_notes' => 'required|string|max:500'
        ]);

        $subscription->update([
            'status' => 'rejected',
            'teacher_notes' => $request->teacher_notes
        ]);

        // إرسال إشعار للطالب برفض الطلب
        if ($subscription->student) {
            $subscription->student->notify(new \App\Notifications\SubscriptionStatusChanged('rejected', [
                'subject_id' => $subscription->subject_id,
                'subject_name' => optional($subscription->subject)->name,
                'teacher_notes' => $subscription->teacher_notes,
                'message' => 'تم رفض طلب الاشتراك في المادة',
                'course_url' => route('subjects.lessons', ['subject' => $subscription->subject_id]),
            ]));
        }

        return redirect()->back()
            ->with('success', 'تم رفض طلب الاشتراك');
    }

    /**
     * إيقاف اشتراك مقبول مؤقتًا
     */
    public function pauseSubscription(Request $request, SubjectSubscription $subscription): RedirectResponse
    {
        $request->validate([
            'teacher_notes' => 'nullable|string|max:500'
        ]);

        if ($subscription->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'لا يمكن إيقاف اشتراك غير مقبول.');
        }

        $subscription->update([
            'status' => 'paused',
            'teacher_notes' => $request->teacher_notes,
        ]);

        // إرسال إشعار للطالب بإيقاف الاشتراك مؤقتًا
        if ($subscription->student) {
            $subscription->student->notify(new \App\Notifications\SubscriptionStatusChanged('paused', [
                'subject_id' => $subscription->subject_id,
                'subject_name' => optional($subscription->subject)->name,
                'teacher_notes' => $subscription->teacher_notes,
                'message' => 'تم إيقاف اشتراكك مؤقتًا في المادة',
                'course_url' => route('subjects.lessons', ['subject' => $subscription->subject_id]),
            ]));
        }

        return redirect()->back()
            ->with('success', 'تم إيقاف الاشتراك مؤقتًا بنجاح');
    }

    /**
     * استئناف اشتراك موقوف مؤقتًا
     */
    public function resumeSubscription(Request $request, SubjectSubscription $subscription): RedirectResponse
    {
        $request->validate([
            'teacher_notes' => 'nullable|string|max:500'
        ]);

        if ($subscription->status !== 'paused') {
            return redirect()->back()
                ->with('error', 'لا يمكن تشغيل اشتراك غير موقوف مؤقتًا.');
        }

        $subscription->update([
            'status' => 'approved',
            'teacher_notes' => $request->teacher_notes,
        ]);

        // إرسال إشعار للطالب باستئناف الاشتراك
        if ($subscription->student) {
            $subscription->student->notify(new \App\Notifications\SubscriptionStatusChanged('resumed', [
                'subject_id' => $subscription->subject_id,
                'subject_name' => optional($subscription->subject)->name,
                'teacher_notes' => $subscription->teacher_notes,
                'message' => 'تم إعادة تشغيل اشتراكك في المادة',
                'course_url' => route('subjects.lessons', ['subject' => $subscription->subject_id]),
            ]));
        }

        return redirect()->back()
            ->with('success', 'تم تشغيل الاشتراك بنجاح');
    }
}
