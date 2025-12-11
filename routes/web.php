<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EducationalStageController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\QuestionBankFolderController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ZoomLectureController;
use App\Http\Controllers\LessonInteractionController;
use App\Http\Controllers\QuestionNoteReplyController;
use App\Http\Controllers\QuestionNoteController;
use App\Http\Controllers\StorageController;
// https://ar.shein.com/ark/3715?goods_id=57770392&test=5051&url_from=adhub234846196&scene=1&pf=google&ad_type=DPA&language=ar&siteuid=ar&version_bid=101535226,101507551,100710741,101545096&version_eid=100596396&landing_page_id=3715&ad_test_id=41040&requestId=olw-516p1kb87m9i&cid=22432599100&gad_source=2&skucode=I840daneayoi&onelink=0/google_feed_ar&network=s&gad_campaignid=22432599100&gclid=CjwKCAjwlaTGBhANEiwAoRgXBcj-RyzNRBIAVkF0q90l2FZWns5mNNuNgO9oFAi6kgwRXBKKjwfZwxoCezgQAvD_BwE&adid=745230844263&geoid=9196227&setid=176499627814&kwd=pla-2437752535850&currency=SAR&lang=ar

    
Route::get('/', [PublicController::class, 'index']);
Route::get('/storage/{path}', [StorageController::class, 'show'])->where('path', '.*')->name('storage.show');
Route::get('/course', [PublicController::class, 'course'])->name('course.index');
Route::get('/course-details/{id}', [PublicController::class, 'course_details'])->name('course.details');
Route::get('/about', [PublicController::class, 'about']);
// Static policy pages
Route::get('/privacy-policy', [PublicController::class, 'privacy'])->name('policy.privacy');
Route::get('/terms-and-conditions', [PublicController::class, 'terms'])->name('policy.terms');
Route::get('/refund-policy', [PublicController::class, 'refund'])->name('policy.refund');

// مسارات المدونة storage.shoالعامة (عرض عام بدون تسجيل)
Route::get('/blog', [PublicController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{blog}', [PublicController::class, 'blogShow'])->name('blog.show');


// لوحة التحكم للمدرس فقط
// محمية بوسيط المصادقة ووسيط المدرس لضمان أن المدرسين فقط يصلون إليها
// يُقدَّم المحتوى عبر DashboardController

// Route لاختبار المحرر
Route::get('/test-editor', function () {
    return view('test-editor');
})->name('test-editor');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes للمراحل الدراسية
Route::resource('educational-stages', EducationalStageController::class);

// Routes للصفوف الدراسية
Route::resource('school-classes', SchoolClassController::class);

// Routes للمواد الدراسية
Route::resource('subjects', SubjectController::class);

// Routes إضافية للمواد الدراسية
Route::patch('/subjects/{subject}/toggle-status', [SubjectController::class, 'toggleStatus'])->name('subjects.toggle-status');
Route::get('/subjects/{subject}/lessons', [SubjectController::class, 'lessons'])->name('subjects.lessons');
Route::get('/subjects/{subject}/lessons/{lessonId}', [SubjectController::class, 'showLesson'])->name('subjects.lessons.show');
Route::get('/subjects-browse', [SubjectController::class, 'browse'])->name('subjects.browse');
Route::post('/subjects/{subject}/subscribe', [SubjectController::class, 'subscribe'])->name('subjects.subscribe');

// Route للحصول على الصفوف حسب المرحلة (AJAX)
Route::get('/api/classes-by-stage/{stage?}', [SchoolClassController::class, 'getByStage'])
    ->name('classes.by-stage');

// Routes للمدرسين (محمية بـ middleware المدرس)
Route::middleware(['teacher'])->group(function () {
    Route::resource('teachers', TeacherController::class);
    // Routes إضافية للمدرسين
    Route::get('/teachers/{teacher}/students', [TeacherController::class, 'students'])
        ->name('teachers.students');
    Route::post('/teachers/{teacher}/attach-student', [TeacherController::class, 'attachStudent'])
        ->name('teachers.attach-student');
    Route::delete('/teachers/{teacher}/detach-student/{student}', [TeacherController::class, 'detachStudent'])
        ->name('teachers.detach-student');

    // لوحة اختبارات الطلاب (خاصة بالمدرس)
    Route::get('/student-quiz-attempts', [\App\Http\Controllers\QuizController::class, 'teacherAttempts'])
        ->name('teacher.quiz.attempts');

    // صفحة إرسال إشعارات للطلاب
    Route::get('/students/notify', [\App\Http\Controllers\StudentController::class, 'notifyForm'])
        ->name('students.notify.form');
    Route::post('/students/notify', [\App\Http\Controllers\StudentController::class, 'notifySend'])
        ->name('students.notify.send');
});

// Routes للطلاب (محمية بـ middleware الطالب)
//Route::middleware(['student'])->group(function () {
    Route::resource('students', StudentController::class);
    
    // Routes إضافية للطلاب
    Route::patch('/students/{student}/toggle-active', [StudentController::class, 'toggleActive'])
        ->name('students.toggle-active');
    Route::get('/students/{student}/teachers', [StudentController::class, 'teachers'])
        ->name('students.teachers');
    Route::post('/students/{student}/attach-teacher', [StudentController::class, 'attachTeacher'])
        ->name('students.attach-teacher');
    Route::delete('/students/{student}/detach-teacher/{teacher}', [StudentController::class, 'detachTeacher'])
        ->name('students.detach-teacher');
//});

// Route للحصول على الصفوف حسب المرحلة للطلاب (AJAX)
Route::get('/api/students/classes-by-stage', [StudentController::class, 'getClassesByStage'])
    ->name('students.classes-by-stage');






// Routes للطلاب لعرض الدروس والدورات (يتطلب تسجيل دخول الطالب)
Route::middleware(['auth:student'])->group(function () {
    Route::get('/student/lessons', [LessonController::class, 'studentIndex'])->name('student.lessons.index');
    Route::get('/student/lessons/{lesson}', [LessonController::class, 'studentShow'])->name('student.lessons.show');
    Route::get('/student/courses', [CourseController::class, 'studentIndex'])->name('student.courses.index');
});





// Routes لإدارة الدورات والمجلدات (محمية بوسيط المدرس)
Route::middleware(['teacher'])->group(function () {
    // إدارة الدورات
    Route::resource('courses', CourseController::class);
    // إجراءات إضافية للدورات
    Route::patch('/courses/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggle-status');

    // إدارة المجلدات المتداخلة ضمن الدورة
    Route::prefix('courses/{course}/folders')->group(function () {
        Route::get('/create', [FolderController::class, 'create'])->name('courses.folders.create');
        Route::get('/', [FolderController::class, 'index'])->name('courses.folders.index');
        Route::get('/{folder}/edit', [FolderController::class, 'edit'])->name('courses.folders.edit');
        // صفحة إدارة أسئلة المجلد (مشابهة لأسئلة الدرس)
        Route::get('/{folder}/questions', [FolderController::class, 'questions'])->name('courses.folders.questions');
        Route::post('/', [FolderController::class, 'store'])->name('courses.folders.store');
        Route::patch('/{folder}', [FolderController::class, 'update'])->name('courses.folders.update');
        Route::delete('/{folder}', [FolderController::class, 'destroy'])->name('courses.folders.destroy');
        // حفظ أسئلة للمجلد عبر اختيار بنك الأسئلة وربطها بالدروس المختارة داخل المجلد
        Route::post('/{folder}/questions', [FolderController::class, 'storeQuestions'])->name('courses.folders.questions.store');
        // إزالة ربط عدة أسئلة دفعة واحدة من المجلد (يجب أن تأتي قبل مسار {question})
        Route::delete('/{folder}/questions/bulk-detach', [FolderController::class, 'bulkDetachQuestions'])->name('courses.folders.questions.bulk-detach');
        // إزالة ربط سؤال من المجلد (تقييد الوسيط ليكون رقمياً لتفادي التعارض)
        Route::delete('/{folder}/questions/{question}', [FolderController::class, 'detachQuestion'])
            ->whereNumber('question')
            ->name('courses.folders.questions.detach');
        // إضافة: حذف أسئلة هذا الفصل (جميع أسئلة دروس المجلد)
        Route::delete('/{folder}/questions', [FolderController::class, 'deleteQuestions'])->name('courses.folders.delete-questions');
        // API لإرجاع قائمة المجلدات للدورة المحددة
        Route::get('/api/list', [FolderController::class, 'apiList'])->name('courses.folders.api.list');
    });
});

// API عام: جلب جميع مجلدات النظام مع المادة المرتبطة
Route::get('/folders/api/all', [FolderController::class, 'apiAll'])->name('folders.api.all');

// Routes للدروس (محمية بـ middleware المدرس)
Route::middleware(['teacher'])->group(function () {

    // Routes إضافية للدروس
    Route::resource('lessons', LessonController::class);
    Route::get('/lessons/{lesson}/quiz/preview', [\App\Http\Controllers\QuizController::class, 'preview'])->name('lessons.quiz.preview');
    Route::patch('/lessons/{lesson}/toggle-publish', [LessonController::class, 'togglePublish'])->name('lessons.toggle-publish');
    Route::delete('/lessons/{lesson}/attachments/{attachment}', [LessonController::class, 'deleteAttachment'])->name('lessons.delete-attachment');
    // Routes لإدارة أسئلة الدروس
    Route::get('/lessons/{lesson}/questions', [LessonController::class, 'questions'])->name('lessons.questions');
    Route::post('/lessons/{lesson}/questions', [LessonController::class, 'storeQuestions'])->name('lessons.questions.store');
    Route::delete('/lessons/{lesson}/questions/{question}', [LessonController::class, 'detachQuestion'])
        ->whereNumber('question')
        ->name('lessons.questions.detach');
    Route::delete('/lessons/{lesson}/questions', [LessonController::class, 'bulkDetachQuestions'])->name('lessons.questions.bulk-detach');
    // ردود المعلمين على تعليقات الدرس
    Route::post('/lessons/{lesson}/comments/{comment}/reply', [LessonInteractionController::class, 'replyComment'])->name('lessons.comments.reply');
    Route::resource('zoom-lectures', ZoomLectureController::class);

    // Student quiz attempts dashboard (teacher)
    Route::get('/student-quiz-attempts', [\App\Http\Controllers\QuizController::class, 'teacherAttempts'])
        ->name('teacher.quiz.attempts');
    Route::get('/student-quiz-attempts/export/csv', [\App\Http\Controllers\QuizController::class, 'exportCsv'])
        ->name('teacher.quiz.attempts.export.csv');
    Route::get('/student-quiz-attempts/print', [\App\Http\Controllers\QuizController::class, 'exportPrint'])
        ->name('teacher.quiz.attempts.export.print');
    Route::get('/student-quiz-attempts/{attempt}', [\App\Http\Controllers\QuizController::class, 'showAttempt'])
        ->name('teacher.quiz.attempts.show');
});







// Route للحصول على الصفوف حسب المرحلة للدروس (AJAX)
Route::get('/api/lessons/classes-by-stage', [LessonController::class, 'getClassesByStage'])
    ->name('lessons.classes-by-stage');
    

// Routes لبنك الأسئلة والأسئلة (محمية بـ middleware المدرس)
Route::middleware(['teacher'])->group(function () {
    // إدارة الأسئلة
    Route::resource('questions', QuestionController::class);

    // Routes إضافية لبنك الأسئلة
    Route::patch('/questions/{question}/toggle-status', [QuestionController::class, 'toggleStatus'])
        ->name('questions.toggle-status');
    
});

// Route للحصول على الصفوف حسب المرحلة للأسئلة (AJAX)
Route::get('/api/classes-by-stage', [SchoolClassController::class, 'getByStage'])
    ->name('api.classes-by-stage');
Route::get('/get-classes-by-stage/{stage}', [SchoolClassController::class, 'getByStage'])
    ->name('get-classes-by-stage');

// Route للحصول على الأسئلة المفلترة (للاستخدام في إنشاء الدروس)
Route::get('/api/questions/filter', [\App\Http\Controllers\Api\QuestionApiController::class, 'filter'])
    ->name('api.questions.filter');
Route::get('/api/questions/{id}', [\App\Http\Controllers\Api\QuestionApiController::class, 'show'])
    ->name('api.questions.show');

// API لشجرة مجلدات بنك الأسئلة عبر الويب
Route::get('/api/question-bank/folders', [QuestionBankFolderController::class, 'apiTree'])
    ->name('api.question-bank.folders');

// إدارة مجلدات بنك الأسئلة
Route::prefix('question-bank-folders')->group(function () {
    Route::get('/', [QuestionBankFolderController::class, 'index'])->name('question-bank-folders.index');
    Route::post('/', [QuestionBankFolderController::class, 'store'])->name('question-bank-folders.store');
    Route::get('/{folder}', [QuestionBankFolderController::class, 'show'])->name('question-bank-folders.show');
});

// صفحة المجلدات المنفصلة
Route::resource('folder-bank-questions', \App\Http\Controllers\QuestionFoldersController::class)
    ->parameters(['folder-bank-questions' => 'folder'])
    ->names([
        'index' => 'folder-bank-questions.index',
        'show' => 'folder-bank-questions.show',
        'create' => 'folder-bank-questions.create',
        'store' => 'folder-bank-questions.store',
        'edit' => 'folder-bank-questions.edit',
        'update' => 'folder-bank-questions.update',
        'destroy' => 'folder-bank-questions.destroy'
    ]);

// Routes للدورات والاشتراكات
Route::middleware(['auth'])->group(function () {
    // عرض الدورات للطلاب
    Route::get('courses-browse', [CourseController::class, 'browse'])
        ->name('courses.browse');
    

    
    // إدارة طلبات الاشتراك للمدرس
        Route::get('/subscriptions', [CourseController::class, 'subscriptions'])->name('courses.subscriptions');
        Route::get('/subjects/subscriptions', [SubjectController::class, 'subscriptions'])->name('subjects.subscriptions');

    // الموافقة على طلب اشتراك
    Route::patch('/subscriptions/{subscription}/approve', [CourseController::class, 'approveSubscription'])->name('subscriptions.approve');
    // رفض طلب اشتراك
    Route::patch('/subscriptions/{subscription}/reject', [CourseController::class, 'rejectSubscription'])->name('subscriptions.reject');
    // إيقاف اشتراك مقبول
    Route::patch('/subscriptions/{subscription}/pause', [CourseController::class, 'pauseSubscription'])->name('subscriptions.pause');
    // استئناف اشتراك موقوف
    Route::patch('/subscriptions/{subscription}/resume', [CourseController::class, 'resumeSubscription'])->name('subscriptions.resume');
    // حذف اشتراك
    Route::delete('/subscriptions/{subscription}', [CourseController::class, 'deleteSubscription'])->name('subscriptions.delete');

    // الموافقة/الرفض على طلبات الإيقاف المؤقت من الطلاب
    Route::patch('/pause-requests/{pauseRequest}/approve', [CourseController::class, 'approvePauseRequest'])->name('pause-requests.approve');
    Route::patch('/pause-requests/{pauseRequest}/reject', [CourseController::class, 'rejectPauseRequest'])->name('pause-requests.reject');
    // صفحة عرض طلبات الإيقاف المؤقت
    Route::get('/pause-requests', [CourseController::class, 'pauseRequests'])->name('pause-requests.index');
    
    // إدارة اشتراكات المواد
    Route::patch('/subject-subscriptions/{subscription}/approve', [SubjectController::class, 'approveSubscription'])->name('subject-subscriptions.approve');
    Route::patch('/subject-subscriptions/{subscription}/reject', [SubjectController::class, 'rejectSubscription'])->name('subject-subscriptions.reject');
    Route::patch('/subject-subscriptions/{subscription}/pause', [SubjectController::class, 'pauseSubscription'])->name('subject-subscriptions.pause');
    Route::patch('/subject-subscriptions/{subscription}/resume', [SubjectController::class, 'resumeSubscription'])->name('subject-subscriptions.resume');
    // عرض دروس الدورة
    Route::get('/courses/{course}/lessons', [CourseController::class, 'lessons'])->name('courses.lessons');
    // عرض تفاصيل الدرس
    Route::get('/courses/{course}/lessons/{lesson}', [CourseController::class, 'showLesson'])->name('courses.lessons.show');
});

// مسار رفع الصور للمحرر
Route::post('/upload-image', [ImageUploadController::class, 'upload'])
    ->middleware('auth')
    ->name('upload.image');

// مسارات المدونة
Route::middleware(['auth'])->group(function () {
    Route::resource('blogs', \App\Http\Controllers\BlogController::class);
});

// Routes لمحادثة ملاحظات الأسئلة (متاحة للمعلم والطالب)
Route::get('/question-notes', [QuestionNoteController::class, 'index'])->name('question-notes.index');
Route::get('/question-notes/{note}', [QuestionNoteReplyController::class, 'show'])->name('question-notes.show');
Route::post('/question-notes/{note}/reply', [QuestionNoteReplyController::class, 'store'])->name('question-notes.reply');

// Include authentication routes
require __DIR__.'/auth.php';
require __DIR__.'/student.php';
use App\Http\Controllers\DashboardController;
// لوحة التحكم: متاحة للمدرس فقط
Route::middleware(['web', 'auth', 'teacher'])->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/settings', [\App\Http\Controllers\SettingsController::class, 'edit'])->name('dashboard.settings.edit');
    Route::post('/dashboard/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('dashboard.settings.update');
});
    Route::get('/courses/{course}/lessons/{lesson}/preview', [CourseController::class, 'previewLesson'])->name('courses.lessons.preview');
