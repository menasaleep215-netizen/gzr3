<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CourseSubscription;
use App\Models\SubscriptionPauseRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionPauseRequestController extends Controller
{
    /**
     * إرسال طلب إيقاف مؤقت لاشتراك الطالب
     */
    public function store(Request $request, CourseSubscription $subscription): RedirectResponse
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب.');
        }

        // تحقق من ملكية الاشتراك وأنه مقبول
        if ($subscription->student_id !== $student->id) {
            return redirect()->back()->with('error', 'هذا الاشتراك لا يخصك.');
        }
        if (!$subscription->isApproved()) {
            return redirect()->back()->with('error', 'يمكن تقديم طلب إيقاف مؤقت فقط للاشتراكات المقبولة.');
        }

        $validated = $request->validate([
            'days' => ['required', 'integer', 'min:1', 'max:60'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        // منع إرسال طلب جديد إذا كان هناك طلب معلق
        $hasPending = SubscriptionPauseRequest::where('course_subscription_id', $subscription->id)
            ->where('status', 'pending')
            ->exists();
        if ($hasPending) {
            return redirect()->back()->with('error', 'لديك طلب إيقاف مؤقت قيد المراجعة لهذا الاشتراك.');
        }

        SubscriptionPauseRequest::create([
            'course_subscription_id' => $subscription->id,
            'days' => (int) $validated['days'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'تم إرسال طلب الإيقاف المؤقت، سيتم مراجعته من الإدارة.');
    }
}