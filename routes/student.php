<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Student\AuthStudentController;
use App\Http\Controllers\Student\LoginLogController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\ProfileController;
// مرفقات الدرس
use App\Http\Controllers\QuizController;

    Route::get('lesson/{id}', [PublicController::class, 'lesson'])->middleware('auth.student')->name('lesson');
    // صفحة مرفقات الدرس للطالب
    Route::get('lesson/{id}/attachments', [PublicController::class, 'lessonAttachments'])->middleware('auth.student')->name('lesson.attachments');
    // عرض مرفق داخل عارض HTML
    Route::get('lesson/{lessonId}/attachments/{index}', [PublicController::class, 'viewAttachment'])->middleware('auth.student')->name('lesson.attachments.view');
    // بث المرفق مباشرة داخل عناصر الوسائط
    Route::get('lesson/{lessonId}/attachments/{index}/stream', [PublicController::class, 'streamAttachment'])->middleware('auth.student')->name('lesson.attachments.stream');




Route::prefix('student')->name('student.')->middleware(['auth.student'])->group(function () {
    // عرض الاختبار
    Route::get('/lessons/{lesson}/quiz', [QuizController::class, 'show'])->name('quiz.show');
    // تسليم الاختبار
    Route::post('/lessons/{lesson}/quiz/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    // قائمة اختبارات الطالب
    Route::get('quizzes', [App\Http\Controllers\QuizController::class, 'listAttempts'])->name('quizzes.index');
    Route::delete('quizzes/{attemptId}', [App\Http\Controllers\QuizController::class, 'deleteAttempt'])->name('quizzes.delete');
    Route::get('quizzes/available', [App\Http\Controllers\QuizController::class, 'available'])->name('quizzes.available');
    // اختبار المجلد: يعيد توجيهًا لأول درس داخل المجلد لديه اختبار/أسئلة
    Route::get('folder/{folder}/quiz', [App\Http\Controllers\QuizController::class, 'folderQuiz'])->name('folder.quiz');
    // المجلد العام للملاحظات العامة (ضعه قبل الراوت الريسورس لتجنّب التقاطه كـ ID)
    Route::get('question-folders/public', [App\Http\Controllers\QuestionFolderController::class, 'publicIndex'])
        ->name('question-folders.public');
    // مجلدات الاسئله للطالب
    Route::resource('question-folders', App\Http\Controllers\QuestionFolderController::class);
    // صفحة تفاصيل السؤال للطالب
    Route::get('questions/{question}', [App\Http\Controllers\QuestionFolderController::class, 'showQuestion'])->name('questions.show');
    // حفظ ملاحظة الطالب على السؤال
    Route::post('questions/{question}/notes', [App\Http\Controllers\QuestionFolderController::class, 'storeNote'])->name('questions.notes.store');
    // ربط سؤال بمجلد عبر AJAX
    Route::post('question-folders/link', [App\Http\Controllers\QuestionFolderController::class, 'linkQuestion'])->name('question-folders.link')->middleware('auth:student');
    // إزالة سؤال من المجلد
    Route::delete('question-folders/{folder}/questions/{question}', [App\Http\Controllers\QuestionFolderController::class, 'removeQuestion'])->name('question-folders.remove-question');

    // شات المجلد
    Route::get('folder/{id}/chat-messages', [App\Http\Controllers\ChatController::class, 'getFolderMessages'])
        ->middleware('auth:student')
        ->name('folder.chat.messages');
    Route::post('folder/{id}/chat', [App\Http\Controllers\ChatController::class, 'sendFolderMessage'])
        ->middleware('auth:student')
        ->name('folder.chat.send');
    // الواجب
    Route::get('lesson/{lessonId}/quiz', [App\Http\Controllers\QuizController::class, 'showByLesson'])->name('lesson.quiz');
    Route::post('quiz/{id}/submit', [App\Http\Controllers\QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('quiz/{id}', [App\Http\Controllers\QuizController::class, 'show'])->name('quiz.show');

    // تفاعلات الدرس: إعجاب وتعليق
    Route::post('lessons/{lesson}/like', [App\Http\Controllers\LessonInteractionController::class, 'toggleLike'])
        ->name('lessons.like');
    Route::post('lessons/{lesson}/comments', [App\Http\Controllers\LessonInteractionController::class, 'storeComment'])
        ->name('lessons.comments.store');



    // المحاضرات المباشرة (Zoom/Teams)
    Route::get('zoom-lectures', [App\Http\Controllers\ZoomLectureController::class, 'studentIndex'])->name('zoom-lectures.index');

});


Route::prefix('student')->name('student.')->group(function () {
    Route::get('login', [AuthStudentController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthStudentController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthStudentController::class, 'logout'])->name('logout');

    Route::get('register', [AuthStudentController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthStudentController::class, 'register'])->name('register.submit');

    Route::middleware('auth:student')->group(function () {
        Route::get('login-log', [LoginLogController::class, 'index'])->name('login.log');
    });

    Route::middleware('auth:student')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // صفحة الشات المنفصلة
        Route::get('chat', [App\Http\Controllers\ChatController::class, 'chatPage'])->name('chat');
        Route::get('chat/general/messages', [App\Http\Controllers\ChatController::class, 'getGeneralMessages'])->name('chat.general.messages');
        Route::post('chat/general/send', [App\Http\Controllers\ChatController::class, 'sendGeneralMessage'])->name('chat.general.send');
        
        // صفحة شات الدرس المنفصلة
        Route::get('lesson/{id}/chat', [App\Http\Controllers\ChatController::class, 'lessonChatPage'])->name('lesson.chat');
        Route::get('lesson/{id}/chat/messages', [App\Http\Controllers\ChatController::class, 'getLessonMessages'])->name('lesson.chat.messages');
        Route::post('lesson/{id}/chat/send', [App\Http\Controllers\ChatController::class, 'sendLessonMessage'])->name('lesson.chat.send');
        
        // صفحة إشعارات الطالب عبر Controller
        Route::get('notifications', [\App\Http\Controllers\Student\NotificationController::class, 'index'])
            ->name('notifications');
        // تعليم كل الإشعارات كمقروءة
        Route::post('notifications/read-all', [\App\Http\Controllers\Student\NotificationController::class, 'markAllRead'])
            ->name('notifications.read_all');
    // طلب الاشتراك في دورة
    Route::post('/courses/{course}/subscribe', [CourseController::class, 'subscribe'])->name('courses.subscribe');

    // إرسال طلب إيقاف مؤقت للاشتراك
    Route::post('subscriptions/{subscription}/pause-request', [\App\Http\Controllers\Student\SubscriptionPauseRequestController::class, 'store'])
        ->name('subscriptions.pause_request');

    // إيقاف/استئناف الاشتراك مباشرة من الطالب
    Route::patch('subscriptions/{subscription}/pause', [\App\Http\Controllers\CourseController::class, 'studentPauseSubscription'])
        ->middleware('auth:student')
        ->name('subscriptions.pause');
    Route::patch('subscriptions/{subscription}/resume', [\App\Http\Controllers\CourseController::class, 'studentResumeSubscription'])
        ->middleware('auth:student')
        ->name('subscriptions.resume');

// صفحة الملف الشخصي
Route::get('profile', [ProfileController::class, 'edit'])->name('profile');

// تحديث الملف الشخصي للطالب المسجّل
Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

// مسارات مجلد الأسئلة



});
});

//01080680032
