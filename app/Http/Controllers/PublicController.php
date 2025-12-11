<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
Use App\Models\Course;
Use App\Models\Lesson;
use Illuminate\Support\Facades\Storage;
use App\Models\Blog;

class PublicController extends Controller {

    public function index() {
        $courses = Course::withCount('lessons')->take(3)->get();
        $latestBlogs = Blog::published()
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        return view('student.welcome', compact('courses', 'latestBlogs'));
    }

    public function course() {
        $courses = Course::withCount([
                'lessons',
                'subscriptions as approved_subscriptions_count' => function ($q) {
                    $q->where('status', 'approved');
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();
        return view('student.course', compact('courses'));
    }
    
    public function course_details($id) {
        $course = Course::withCount('lessons')->find($id);
        if (!$course) {
            abort(403);
        }

        // عرض منهج الدورة فقط
        $lessons = Lesson::where('course_id', $course->id)
            ->orderBy('order')
            ->get();

        // جلب المجلدات الجذرية مع الأطفال والدروس لكل مستوى (حتى 3 مستويات)
        $folders = \App\Models\Folder::where('course_id', $course->id)
            ->whereNull('parent_id')
            ->with([
                'lessons' => function($q) { $q->orderBy('order'); },
                'children' => function($q) { $q->orderBy('order'); },
                'children.lessons' => function($q) { $q->orderBy('order'); },
                'children.children' => function($q) { $q->orderBy('order'); },
                'children.children.lessons' => function($q) { $q->orderBy('order'); },
                'children.children.children' => function($q) { $q->orderBy('order'); },
                'children.children.children.lessons' => function($q) { $q->orderBy('order'); },
            ])
            ->orderBy('order')
            ->get();

        // تحديد حالة الوصول: هل الطالب مسجل دخول؟ وهل لديه اشتراك مفعل؟
        $isAuthenticated = Auth::guard('student')->check();
        $hasApprovedSubscription = false;
        $subscriptionStatus = null;
        $studentSubscription = null;
        if ($isAuthenticated) {
            $hasApprovedSubscription = $course->subscriptions()
                ->where('student_id', Auth::guard('student')->id())
                ->where('status', 'approved')
                ->exists();

            // جلب حالة آخر طلب اشتراك للطالب في هذه الدورة (إن وجد)
            $studentSubscription = $course->subscriptions()
                ->where('student_id', Auth::guard('student')->id())
                ->latest()
                ->first();
            if ($studentSubscription) {
                $subscriptionStatus = $studentSubscription->status;
            }
        }

        return view('student.course-details', compact(
            'course',
            'lessons',
            'folders',
            'isAuthenticated',
            'hasApprovedSubscription',
            'subscriptionStatus',
            'studentSubscription'
        ));
    }

    public function lesson($id) {
            // التحقق من تسجيل الدخول كطالب
            if (!Auth::guard('student')->check()) {
                return redirect()->route('student.login')
                    ->with('error', 'يجب تسجيل الدخول كطالب لعرض الدروس.');
            }

            $lesson = Lesson::with(['course', 'quiz.questions', 'comments.student'])->findOrFail($id);
            $course = $lesson->course;
            if (!$course && $lesson->folder) {
                $course = $lesson->folder->course;
            }
            if (!$course) {
                return redirect()->route('student.dashboard')
                    ->with('error', 'عذراً، هذا الدرس غير مرتبط بأي دورة حالياً.');
            }

            // جلب آخر اشتراك للطالب في هذه الدورة (قد يكون "approved" أو "paused" أو غيره)
            $student = Auth::guard('student')->user();
            $subscription = $course->subscriptions()
                ->where('student_id', $student->id)
                ->latest('id')
                ->first();

            // علم يحدد إمكانية مشاهدة محتوى الدرس فعليًا
            $canViewLesson = $subscription && $subscription->status === 'approved';

        // زيادة عدّاد المشاهدات
        $lesson->increment('views_count');

        $lessons = Lesson::where('course_id', $course->id)->orderBy('order')->get();

        $folders = \App\Models\Folder::where('course_id', $course->id)
            ->whereNull('parent_id')
            ->with([
                'lessons' => function($q) { $q->orderBy('order'); },
                'children' => function($q) { $q->orderBy('order'); },
                'children.lessons' => function($q) { $q->orderBy('order'); },
                'children.children' => function($q) { $q->orderBy('order'); },
                'children.children.lessons' => function($q) { $q->orderBy('order'); },
            ])
            ->orderBy('order')
            ->get();

            // حساب عدد الإعجابات
            $likesCount = $lesson->likes()->count();

            // هل الطالب معجب بهذا الدرس؟
            $hasLiked = $lesson->likes()->where('student_id', $student->id)->exists();

            return view('student.lesson', compact('course', 'lessons', 'lesson', 'likesCount', 'hasLiked', 'subscription', 'canViewLesson', 'folders'));
        }

    public function about() {
        return view('student.about');
    }

    /**
     * صفحات السياسات العامة
     */
    public function privacy() {
        return view('student.policy.privacy');
    }

    public function terms() {
        return view('student.policy.terms');
    }

    public function refund() {
        return view('student.policy.refund');
    }

    /**
     * عرض قائمة عامة للمقالات المنشورة
     */
    public function blogIndex() {
        $blogs = Blog::published()
            ->orderBy('published_at', 'desc')
            ->paginate(9);
        return view('student.blog.index', compact('blogs'));
    }

    /**
     * عرض تفصيلي عام لمقالة منشورة
     */
    public function blogShow(Blog $blog) {
        if ($blog->status !== 'published') {
            abort(404);
        }
        $blog->load('author');
        $blog->incrementViews();
        return view('student.blog.show', compact('blog'));
    }

    /**
     * صفحة مرفقات الدرس للطالب مع منع التنزيل المباشر
     */
    public function lessonAttachments($id) {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب لعرض المرفقات.');
        }

        $lesson = Lesson::with('course')->findOrFail($id);
        $course = $lesson->course;
        if (!$course && $lesson->folder) {
            $course = $lesson->folder->course;
        }
        if (!$course) {
            return redirect()->route('student.dashboard')
                ->with('error', 'عذراً، هذا الدرس غير مرتبط بأي دورة حالياً.');
        }
        // التحقق من وجود اشتراك مفعل في الدورة
        $student = Auth::guard('student')->user();
        $isSubscribed = $course->subscriptions()
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->exists();

        if (!$isSubscribed) {
            return redirect()->route('student.dashboard')
                ->with('error', 'عذراً، يجب أن تشترك في الدورة لعرض مرفقات الدروس.');
        }

        $attachments = $lesson->attachments ?? [];

        return view('student.lesson_attachments', compact('course', 'lesson', 'attachments'));
    }

    /**
     * عرض مرفق بشكل Inline عبر تدفق المحتوى ومنع التنزيل
     */
    public function viewAttachment($lessonId, $index) {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب لعرض المرفقات.');
        }

        $lesson = Lesson::with('course')->findOrFail($lessonId);
        $course = $lesson->course;
        if (!$course && $lesson->folder) {
            $course = $lesson->folder->course;
        }
        if (!$course) {
            abort(404, 'هذا الدرس غير مرتبط بأي دورة.');
        }
        
        // التحقق من الاشتراك
        $student = Auth::guard('student')->user();
        $isSubscribed = $course->subscriptions()
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->exists();

        if (!$isSubscribed) {
            abort(403, 'غير مصرح بعرض هذا المرفق');
        }

        $attachments = $lesson->attachments ?? [];
        $index = (int)$index;
        if ($index < 0 || $index >= count($attachments)) {
            abort(404);
        }

        $attachment = $attachments[$index];
        $path = $attachment['path'] ?? null;
        $mime = $attachment['type'] ?? 'application/octet-stream';
        $name = $attachment['name'] ?? 'attachment';

        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        
        // تحسين تحديد نوع MIME بناءً على الامتداد
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'flac' => 'audio/flac',
            'txt' => 'text/plain',
            'html' => 'text/html',
            'css' => 'text/css',
            'js' => 'text/javascript',
            'json' => 'application/json',
            'xml' => 'text/xml'
        ];
        
        $detectedMime = $mimeTypes[$extension] ?? $mime;

        // رابط البث المباشر للملف داخل العارض
        $streamUrl = route('lesson.attachments.stream', ['lessonId' => $lessonId, 'index' => $index]);

        // إنشاء HTML مخصص لكل نوع ملف باستخدام البث بدل data URI
        $html = $this->generateSecureViewer($extension, $streamUrl, $detectedMime, $name);
        
        return response($html, 200, [
            'Content-Type' => 'text/html; charset=utf-8',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Content-Security-Policy' => "default-src 'self'; connect-src 'self' blob: data:; worker-src 'self' blob:; img-src 'self' data: blob:; media-src 'self' data: blob:; object-src 'self' data: blob:; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; frame-src 'self' blob: data:; child-src 'self' blob: data:; frame-ancestors 'self'; font-src 'self' data:",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Download-Options' => 'noopen',
            'X-Permitted-Cross-Domain-Policies' => 'none',
            'Referrer-Policy' => 'no-referrer'
        ]);
    }

    private function generateSecureViewer($extension, $streamUrl, $mimeType, $fileName)
    {
        $dataUri = $streamUrl;
        
        $html = '<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عارض الملفات الآمن</title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f5f5;
            overflow: auto;
            position: relative;
        }
        .viewer-container {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #000;
        }
        .content { 
            max-width: 100%; 
            width: 100%;
            border: none;
            pointer-events: none;
            z-index: 1;
            position: relative;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 1000;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="viewer-container">
        ';

        // إنشاء المحتوى حسب نوع الملف
        switch ($extension) {
            case 'pdf':
                $html .= '<object data="' . $dataUri . '#toolbar=0&navpanes=0" type="' . $mimeType . '" style="width:100%;height:100vh;">
                            <embed src="' . $dataUri . '#toolbar=0&navpanes=0" type="' . $mimeType . '" style="width:100%;height:100vh;border:none;background:#111;" />
                          </object>';
                break;
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'webp':
                $html .= '<img src="' . $dataUri . '" style="max-width:100%;max-height:100vh;object-fit:contain;" alt="' . htmlspecialchars($fileName) . '" />';
                break;
            case 'mp4':
            case 'webm':
            case 'ogg':
                $html .= '<div style="width:100%;max-height:100vh;display:flex;align-items:center;justify-content:center;">
                    <video controls playsinline style="width:100%;max-height:100vh;" controlsList="nodownload" oncontextmenu="return false;">
                        <source src="' . $dataUri . '" type="' . $mimeType . '">
                        متصفحك لا يدعم عرض الفيديو
                    </video>
                </div>';
                break;
            case 'mp3':
            case 'wav':
            case 'flac':
                $html .= '<div style="width:100%;height:100vh;display:flex;align-items:center;justify-content:center;">
                    <audio controls style="width:80%;max-width:700px;" controlsList="nodownload" oncontextmenu="return false;">
                        <source src="' . $dataUri . '" type="' . $mimeType . '">
                        متصفحك لا يدعم تشغيل الصوت
                    </audio>
                </div>';
                break;
            case 'txt':
            case 'html':
            case 'css':
            case 'js':
            case 'json':
            case 'xml':
                $html .= '<iframe src="' . $dataUri . '" style="width:100%;height:100vh;border:none;background:#111;"></iframe>';
                break;
            default:
                $html .= '<div style="text-align:center;padding:50px;position:relative;z-index:1;background:#f8f9fa;border-radius:10px;margin:20px;">
                    <h2 style="color:#dc3545;margin-bottom:20px;">⚠️ نوع الملف غير مدعوم للعرض</h2>
                    <div style="background:white;padding:20px;border-radius:5px;box-shadow:0 2px 4px rgba(0,0,0,0.1);">
                        <p style="margin:10px 0;"><strong>اسم الملف:</strong> ' . htmlspecialchars($fileName) . '</p>
                        <p style="margin:10px 0;"><strong>نوع الملف:</strong> ' . htmlspecialchars($extension) . '</p>
                        <p style="margin:10px 0;"><strong>نوع MIME:</strong> ' . htmlspecialchars($mimeType) . '</p>
                    </div>
                </div>';
        }

        $html .= '
        <div class="overlay"></div>
    </div>
    
    <script>
        // منع بعض التفاعلات الأساسية
        document.addEventListener("contextmenu", e => e.preventDefault());
        document.addEventListener("selectstart", e => e.preventDefault());
        document.addEventListener("dragstart", e => e.preventDefault());
        // يمكن إضافة المزيد من القيود إذا لزم الأمر
    </script>
</body>
</html>';

        return $html;
    }
    
    /**
     * بث الملف مباشرة داخل العارض مع Content-Disposition inline
     */
    public function streamAttachment($lessonId, $index)
    {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                ->with('error', 'يجب تسجيل الدخول كطالب لعرض المرفقات.');
        }

        $lesson = Lesson::with('course')->findOrFail($lessonId);
        $course = $lesson->course ?: ($lesson->folder ? $lesson->folder->course : null);
        if (!$course) {
            abort(404);
        }

        $student = Auth::guard('student')->user();
        $isSubscribed = $course->subscriptions()
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->exists();

        if (!$isSubscribed) {
            abort(403);
        }

        $attachments = $lesson->attachments ?? [];
        $index = (int) $index;
        if ($index < 0 || $index >= count($attachments)) {
            abort(404);
        }

        $attachment = $attachments[$index];
        $path = $attachment['path'] ?? null;
        $mime = $attachment['type'] ?? 'application/octet-stream';
        $name = $attachment['name'] ?? 'attachment';
        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp',
            'mp4' => 'video/mp4', 'webm' => 'video/webm', 'ogg' => 'video/ogg',
            'mp3' => 'audio/mpeg', 'wav' => 'audio/wav', 'flac' => 'audio/flac',
            'txt' => 'text/plain', 'html' => 'text/html', 'css' => 'text/css', 'js' => 'text/javascript', 'json' => 'application/json', 'xml' => 'text/xml',
        ];
        $detectedMime = $mimeTypes[$extension] ?? $mime;

        $absolutePath = Storage::disk('public')->path($path);
        $ua = request()->header('User-Agent', '');
        $isMobile = preg_match('/Mobile|Android|iPhone|iPad|iPod|IEMobile|Opera Mini/i', $ua);

        $headers = [
            'Content-Type' => $detectedMime,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'Accept-Ranges' => 'none',
            'Referrer-Policy' => 'no-referrer',
        ];

        // على الموبايل نمنع تحديد اسم الملف لتقليل تحفيز التحميل في بعض المتصفحات
        if (!$isMobile) {
            $headers['Content-Disposition'] = 'inline; filename="' . $name . '"';
        }

        return response()->file($absolutePath, $headers);
    }
    
}
