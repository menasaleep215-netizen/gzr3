@extends('student.master')
@section('title', $lesson->title)
@section('content')

<div class="page-wrapper">

    <section class="blog-list" style="padding: 40px 0;">
        <div class="container">
                <style>
                     .lesson-breadcrumb{background:#f8fafc;border:1px solid #e9ecef;border-radius:12px;padding:12px 16px;margin-bottom:16px;box-shadow:0 4px 12px rgba(0,0,0,.04)}
                 .lesson-breadcrumb__list{display:flex;align-items:center;gap:10px;list-style:none;margin:0;padding:0}
                 .lesson-breadcrumb__item{display:inline-flex;align-items:center;color:#6c757d;font-weight:500}
                 .lesson-breadcrumb__item a{color:#0d6efd;text-decoration:none}
                 .lesson-breadcrumb__item a:hover{text-decoration:underline}
                 .lesson-breadcrumb__separator{color:#adb5bd;pointer-events:none}
                 .lesson-breadcrumb__item--current{color:#212529;font-weight:600}
                .lesson-breadcrumb__icon{margin-left:6px;color:#adb5bd}
.list-group-item  strong {
    font-size: 13px;
    font-weight: 600;
}
 .subscription-info{gap:12px}
 @media (max-width: 576px){
   .subscription-status-badge,.remaining-pauses-badge{display:none!important}
   .remaining-days-badge{background:#0d6efd!important;color:#fff!important;border-radius:999px!important;padding:8px 12px!important;font-weight:700!important;font-size:1rem!important}
   .mobile-actions{width:100%;display:flex;gap:8px}
   .mobile-actions .btn{flex:1;border-radius:999px;padding:10px 14px;font-weight:700}
 }
                </style>
             <!-- <nav class="lesson-breadcrumb" aria-label="breadcrumb" dir="rtl">
                 <ol class="lesson-breadcrumb__list">
                     <li class="lesson-breadcrumb__item">
                         <i class="fas fa-home lesson-breadcrumb__icon"></i>
                         <a href="{{ route('student.dashboard') }}">الرئيسية</a>
                     </li>
                     <li class="lesson-breadcrumb__separator"><i class="fas fa-angle-left"></i></li>
                     <li class="lesson-breadcrumb__item">
                         <i class="fas fa-book-open lesson-breadcrumb__icon"></i>
                         @if(Route::has('courses.show') && isset($course) && isset($course->id))
                             <a href="{{ route('courses.show', $course->id) }}">{{ $course->name }}</a>
                         @else
                             <span>{{ $course->name ?? 'الدورة' }}</span>
                         @endif
                     </li>
                     <li class="lesson-breadcrumb__separator"><i class="fas fa-angle-left"></i></li>
                     <li class="lesson-breadcrumb__item">
                         <i class="fas fa-folder lesson-breadcrumb__icon"></i>
                         <span>{{ optional($lesson->folder)->name ?? 'الباب' }}</span>
                     </li>
                     <li class="lesson-breadcrumb__separator"><i class="fas fa-angle-left"></i></li>
                     <li class="lesson-breadcrumb__item lesson-breadcrumb__item--current">
                         <i class="fas fa-play-circle lesson-breadcrumb__icon"></i>
                         <span>{{ $lesson->title }}</span>
                     </li>
                 </ol>
             </nav> -->
             @auth('student')
             @isset($subscription)
            <div class="mb-3" dir="rtl">
                <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3 subscription-info">
                        <span class="badge bg-success subscription-status-badge" style="font-size: .95rem;">
                            حالة الاشتراك: {{ $subscription->isApproved() ? 'مفعّل' : ($subscription->isPaused() ? 'موقوف مؤقتًا' : $subscription->status) }}
                        </span>
                        @if(!is_null($subscription->remaining_days))
                            <span class="badge bg-primary remaining-days-badge" style="font-size: .95rem;">
                                الأيام المتبقية: {{ $subscription->remaining_days }} يومًا
                            </span>
                        @endif
                        <span class="badge bg-info text-dark remaining-pauses-badge" style="font-size: .95rem;" title="الإيقافات المتاحة من أصل 5">
                            الإيقافات المتبقية: {{ $subscription->remaining_pauses }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mobile-actions">
                        @if($subscription->isApproved())
                            <form method="POST" action="{{ route('student.subscriptions.pause', $subscription) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning" {{ $subscription->remaining_pauses <= 0 ? 'disabled' : '' }} title="{{ $subscription->remaining_pauses <= 0 ? 'لقد استنفدت حد الإيقاف (5 مرات)' : '' }}">
                                    إيقاف مؤقت للاشتراك
                                </button>
                            </form>
                        @elseif($subscription->isPaused())
                            <form method="POST" action="{{ route('student.subscriptions.resume', $subscription) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success">
                                    استئناف الاشتراك
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
             @endisset
             @endauth
            <div class="row flex-row-reverse">
               <!-- العمود الرئيسي -->
               <div class="col-xl-8 col-lg-7">
                    <div class="">
                        <!-- Blog List Single Start -->
                        <div class="blog-list__single">

                            @auth('student')
                            @if(isset($subscription) && !$subscription->isApproved())
                                <div class="alert alert-warning" role="alert" dir="rtl">
                                    @if($subscription->isPaused())
                                        اشتراكك في هذه الدورة موقوف مؤقتًا. اضغط على زر "استئناف الاشتراك" بالأعلى للمتابعة.
                                    @else
                                        عذراً، يجب أن تشترك في الدورة لعرض محتواها.
                                    @endif
                                </div>
                            @elseif(!isset($subscription))
                                <div class="alert alert-warning" role="alert" dir="rtl">
                                    عذراً، يجب أن تشترك في الدورة لعرض محتواها.
                                </div>
                            @endif
                            @endauth

                            <!-- صورة الفيديو أو الصورة الثابتة -->
                            <div class="blog-list__img-box">
                                @if(isset($canViewLesson) && !$canViewLesson)
                                    <div class="p-4 text-center" dir="rtl">
                                        <i class="bi bi-lock" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">المحتوى مقفول. يلزم اشتراك فعّال لعرض الفيديو.</p>
                                    </div>
                                @else
                                    @php
                                        $videoUrls = $lesson->video_urls ?? [];
                                        if (empty($videoUrls) && !empty($lesson->video_url)) {
                                            $videoUrls = [$lesson->video_url];
                                        }
                                        if (empty($videoUrls) && !empty($lesson->content)) {
                                            $html = $lesson->content;
                                            if (preg_match('/<iframe[^>]+src="([^"]+)"/i', $html, $m)) {
                                                $videoUrls = [$m[0]];
                                            } else {
                                                $text = strip_tags($html);
                                                if (preg_match('/https?:\/\/(?:www\.)?(?:youtu\.be|youtube\.com|vimeo\.com|player\.vimeo\.com)\/[\w\-\?\=&%\/]+/i', $text, $m2)) {
                                                    $videoUrls = [$m2[0]];
                                                }
                                            }
                                        }
                                    @endphp

                                    @if(!empty($videoUrls))
                                        <!-- @if(config('app.debug'))
                                            <div class="alert alert-info" dir="rtl">
                                                <strong>روابط الفيديو المستخرجة:</strong>
                                                <div>{{ json_encode($videoUrls) }}</div>
                                            </div>
                                        @endif -->
                                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/video.js@7.21.3/dist/video-js.min.css">
                                        <script src="https://cdn.jsdelivr.net/npm/video.js@7.21.3/dist/video.min.js"></script>
                                        <script src="https://cdn.jsdelivr.net/npm/videojs-youtube@2.6.0/dist/Youtube.min.js"></script>
                                        <script src="https://cdn.jsdelivr.net/npm/videojs-vimeo@2.1.0/dist/videojs-vimeo.min.js"></script>
                                        <div class="video-carousel-container">
                                            @foreach($videoUrls as $index => $url)
                                                <div class="video-slide" id="video-slide-{{ $index }}" style="{{ $index === 0 ? '' : 'display: none;' }}">
                                                    <div class="blog-list__video">
                                                        <style>
                                                            .blog-list__img-box{padding:0 !important;margin:0 !important;border:none !important}
                                                            .video-carousel-container{width:100%;padding:0 !important;margin:0 !important}
                                                            .video-slide{padding:0 !important;margin:0 !important}
                                                            .blog-list__video{padding:0 !important;margin:0 !important}
                                                            .blog-list__video .video-wrapper{position:relative;width:100%;aspect-ratio:16/9;background:transparent;border-radius:0;overflow:hidden}
                                                            .blog-list__video .video-wrapper iframe,.blog-list__video .video-wrapper video{position:absolute;top:0;left:0;width:100%;height:100%;display:block;border:0}
                                                            .blog-list__video .video-wrapper .plyr,.blog-list__video .video-wrapper .plyr__video-embed{position:absolute;top:0;left:0;width:100%;height:100%}
                                                            .blog-list__video .video-wrapper .plyr__video-embed iframe{position:absolute;top:0;left:0;width:100%;height:100%;border:0}
                                                        </style>
                                                        @php
                                                            $videoContent = $url;
                                                            $videoId = '';
                                                            $vimeoId = '';

                                                            // Check if it's already an iframe
                                                            if (strpos($videoContent, '<iframe') !== false) {
                                                                preg_match('/src="([^"]*)"/', $videoContent, $matches);
                                                                if (isset($matches[1])) {
                                                                    $src = $matches[1];
                                                                    if (strpos($src, 'youtube.com/embed/') !== false) {
                                                                        $videoId = explode('youtube.com/embed/', $src)[1];
                                                                        $videoId = explode('?', $videoId)[0];
                                                                    } elseif (strpos($src, 'player.vimeo.com/video/') !== false) {
                                                                        $vimeoId = explode('player.vimeo.com/video/', $src)[1];
                                                                        $vimeoId = explode('?', $vimeoId)[0];
                                                                        $vimeoId = preg_replace('/[^0-9]/', '', $vimeoId);
                                                                    }
                                                                }
                                                            } else {
                                                                if (strpos($videoContent, 'youtube.com/watch?v=') !== false) {
                                                                    $videoId = explode('v=', $videoContent)[1];
                                                                    $videoId = explode('&', $videoId)[0];
                                                                } elseif (strpos($videoContent, 'youtu.be/') !== false) {
                                                                    $videoId = explode('youtu.be/', $videoContent)[1];
                                                                    $videoId = explode('?', $videoId)[0];
                                                                } elseif (strpos($videoContent, 'vimeo.com') !== false || strpos($videoContent, 'player.vimeo.com') !== false) {
                                                                    if (preg_match('/vimeo\.com\/(?:.*\/)?([0-9]+)/', $videoContent, $m)) {
                                                                        $vimeoId = $m[1];
                                                                    } elseif (preg_match('/player\.vimeo\.com\/video\/([0-9]+)/', $videoContent, $m)) {
                                                                        $vimeoId = $m[1];
                                                                    }
                                                                }
                                                            }
                                                        @endphp

                                                        @if($videoId)
                                                            <div class="video-wrapper">
                                                                <video id="vjs-youtube-{{ $index }}" class="video-js vjs-default-skin" controls preload="auto" data-setup='{"techOrder":["youtube"],"sources":[{"type":"video/youtube","src":"https://www.youtube.com/watch?v={{ $videoId }}"}]}'></video>
                                                            </div>
                                                        @elseif($vimeoId)
                                                            <div class="video-wrapper">
                                                                <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?dnt=1&title=0&byline=0&portrait=0" allow="autoplay; fullscreen; picture-in-picture; clipboard-write" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin" class="w-100 h-100 border-0"></iframe>
                                                            </div>
                                                        @else
                                                            @if(strpos($url, '<iframe') !== false)
                                                                <div class="video-wrapper">
                                                                    {!! $url !!}
                                                                </div>
                                                            @else
                                                                <div class="video-wrapper">
                                                                    <video id="vjs-file-{{ $index }}" class="video-js vjs-default-skin" controls preload="auto" style="object-fit: cover;">
                                                                        <source src="{{ $url }}">
                                                                    </video>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach

                                            @if(count($videoUrls) > 1)
                                                <div class="d-flex justify-content-between align-items-center mt-3 mb-4 p-2 bg-light rounded">
                                                    <button type="button" class="btn btn-outline-primary nav-video-btn" data-dir="prev" disabled>
                                                        <i class="fas fa-chevron-right"></i> السابق
                                                    </button>
                                                    <span class="fw-bold text-secondary">
                                                        فيديو <span id="current-video-num">1</span> من {{ count($videoUrls) }}
                                                    </span>
                                                    <button type="button" class="btn btn-outline-primary nav-video-btn" data-dir="next">
                                                        التالي <i class="fas fa-chevron-left"></i>
                                                    </button>
                                                </div>

                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        let currentIndex = 0;
                                                        const totalVideos = {{ count($videoUrls) }};
                                                        const slides = document.querySelectorAll('.video-slide');
                                                        const prevBtn = document.querySelector('.nav-video-btn[data-dir="prev"]');
                                                        const nextBtn = document.querySelector('.nav-video-btn[data-dir="next"]');
                                                        const numDisplay = document.getElementById('current-video-num');

                                                        function stopVideo(slide) {
                                                            const vjsEl = slide.querySelector('.video-js');
                                                            if (vjsEl && window.videojs) {
                                                                try { window.videojs(vjsEl).pause(); } catch(e) {}
                                                            }
                                                            const video = slide.querySelector('video');
                                                            if (video) { try { video.pause(); } catch(e) {} }
                                                            const iframe = slide.querySelector('iframe');
                                                            if (iframe) {
                                                                const src = iframe.src;
                                                                iframe.src = src;
                                                            }
                                                        }

                                                        function updateDisplay() {
                                                            slides.forEach((slide, index) => {
                                                                if (index === currentIndex) {
                                                                    slide.style.display = 'block';
                                                                } else {
                                                                    if (slide.style.display !== 'none') {
                                                                        stopVideo(slide);
                                                                    }
                                                                    slide.style.display = 'none';
                                                                }
                                                            });

                                                            if(numDisplay) numDisplay.textContent = currentIndex + 1;
                                                            if(prevBtn) prevBtn.disabled = currentIndex === 0;
                                                            if(nextBtn) nextBtn.disabled = currentIndex === totalVideos - 1;
                                                        }

                                                        if(prevBtn) {
                                                            prevBtn.addEventListener('click', () => {
                                                                if (currentIndex > 0) {
                                                                    currentIndex--;
                                                                    updateDisplay();
                                                                }
                                                            });
                                                        }

                                                        if(nextBtn) {
                                                            nextBtn.addEventListener('click', () => {
                                                                if (currentIndex < totalVideos - 1) {
                                                                    currentIndex++;
                                                                    updateDisplay();
                                                                }
                                                            });
                                                        }
                                                    });
                                                </script>
                                            @endif
                                        </div>
                                        <style>
                                            .blog-list__video .video-wrapper .video-js{position:absolute;top:0;left:0;width:100%;height:100%}
                                        </style>
                                        
                                    @else
                                        <div class="blog-list__img">
                                            <img src="assets/images/blog/blog-list-1-1.jpg" alt="">
                                        </div>
                                    @endif
                                @endif

                                <!-- <div class="blog-list__date">
                                    <p><span class="icon-calendar"></span>{{ $lesson->created_at->locale('ar')->translatedFormat('d F، Y') }}</p>
                                </div> -->
                            </div>

                            <!-- محتوى الدرس -->
                            <div class="blog-list__content">
                                <div class="blog-list__client-and-meta">
                                    <div class="blog-list__client-box">
                                        <div class="blog-list__client-img">
                                            <img src="assets/images/blog/blog-list-client-img.jpg" alt="">
                                        </div>
                                    </div>

                                    <ul class="blog-list__client-meta list-unstyled">
                                        <li>
                                            <div class="icon"><span class="icon-tags"></span></div>
                                            <p>{{ $course->name }}</p>
                                        </li>
                                        <li>
                                            <div class="icon"><span class="icon-clock"></span></div>
                                            <p>{{ $lesson->duration ?? 'غير محدد' }} دقيقة</p>
                                        </li>
                                        <li>
                                            <div class="icon"><span class="icon-eye"></span></div>
                                            <p>{{ $lesson->views_count ?? 0 }} مشاهدة</p>
                                        </li>
                                        <li>
                                            <div class="icon"><span class="icon-like"></span></div>
                                            <p><i class="fas fa-heart text-danger"></i> <span id="likesCountMeta">{{ $likesCount ?? 0 }}</span></p>
                                        </li>
                                        <li>
                                            <div class="icon"><span class="icon-quiz"></span></div>
                                            <p>
                                                @if($lesson->quiz)
                                                    ({{ $lesson->quiz->questions->count() }} سؤال)
                                                @else
                                                    (لا يوجد اختبار)
                                                @endif
                                            </p>
                                        </li>
                                        <li>
                                            @auth('student')
<button type="button" id="likeBtn" class="thm-btn" {{ (!empty($hasLiked) && $hasLiked) ? 'disabled' : '' }} title="أعجبني">
                                                    <i class="fas fa-heart"></i>
                                                </button>
                                            @else
                                                <a class="thm-btn" href="{{ route('student.login') }}">سجل الدخول للإعجاب</a>
                                            @endauth
                                        </li>
                                    </ul>
                                </div>

                                <h3 class="blog-list__title-1">{{ $lesson->title }}</h3>


                        <div class="sidebar__single sidebar__category mt-4">
                            <div class="sidebar__title-box">
                                <div class="sidebar__title-icon">
                                    <img src="assets/images/icon/sidebar-title-icon.png" alt="">
                                </div>
                                <h3 class="sidebar__title">روابط الدرس</h3>
                            </div>
                            <div class="text-center mt-3">
                                <div class="d-grid gap-2">
                                    @php
                                        $hasHomework = false;
                                        try {
                                            $hasHomework = $lesson->lessonQuestions()->exists() || $lesson->questions()->exists();
                                        } catch (\Throwable $e) {
                                            $hasHomework = false;
                                        }
                                    @endphp
                                    @if($hasHomework)
                                    <a href="{{ route('student.lesson.quiz', $lesson->id) }}" class="thm-btn">
                                        <i class="fas fa-clipboard-list mr-2"></i>بدء الواجب
                                    </a>

                                    @endif
                                    <a href="{{ route('lesson.attachments', ['id' => $lesson->id]) }}" class="thm-btn" style="background: #6c757d; border-color: #6c757d;">
                                        <i class="fas fa-paperclip mr-2"></i>المرفقات
                                    </a>
                                    <!-- <a href="{{ route('student.chat') }}" class="thm-btn" style="background: #28a745; border-color: #28a745;">
                                        <i class="fas fa-comments mr-2"></i>الشات العام
                                    </a> -->
                                    <a href="{{ route('student.lesson.chat', $lesson->id) }}" class="thm-btn" style="background: #007bff; border-color: #007bff;">
                                        <i class="fas fa-comment-dots mr-2"></i>شات الدرس
                                    </a>
                                </div>
                            </div>
                        </div>


                                <p class="blog-list__text">
                                    {!! $lesson->description !!} <br>
                                    {!! $lesson->content !!} <br>
                                </p>



                                <!-- التعليقات -->
                                <div class="mt-4">
                                    <h4>التعليقات</h4>
                                    @auth('student')
                                        <form method="POST" action="{{ route('student.lessons.comments.store', $lesson) }}" class="mb-3">
                                            @csrf
                                            <textarea name="content" class="form-control send_comment" rows="3" placeholder="اكتب تعليقك هنا" required></textarea>
                                            <button type="submit" class="thm-btn mt-2">إرسال التعليق</button>
                                        </form>
                                    @else
                                        <p>يرجى <a href="{{ route('student.login') }}">تسجيل الدخول</a> لإضافة تعليق.</p>
                                    @endauth

                                    <div class="list-group">
                                        @forelse($lesson->comments as $comment)
                                            <div class="list-group-item d-flex align-items-start gap-2">
                                                <img src="{{ $comment->student && $comment->student->photo ? Storage::url($comment->student->photo) : asset('assets/images/blog/blog-list-client-img.jpg') }}" alt="صورة الطالب" class="rounded-circle" width="40" height="40">
                                                <div>
                                                    <strong>{{ $comment->student->name ?? 'طالب' }}</strong>
                                                    <span class="text-muted">— {{ $comment->created_at->locale('ar')->diffForHumans() }}</span>
                                                    <p class="mb-0">{{ $comment->content }}</p>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-muted">لا توجد تعليقات بعد.</p>
                                        @endforelse
                                    </div>
                                </div>

                                @auth('student')
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            const likeBtn = document.getElementById('likeBtn');
                                            const likesMeta = document.getElementById('likesCountMeta');
                                            if (!likeBtn) return;
                                            likeBtn.addEventListener('click', async function () {
                                                if (likeBtn.disabled) return;
                                                likeBtn.disabled = true;
                                                try {
                                                    const res = await fetch("{{ route('student.lessons.like', $lesson) }}", {
                                                        method: 'POST',
                                                        headers: {
                                                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                                            'Accept': 'application/json'
                                                        }
                                                    });
                                                    if (res.status === 401) {
                                                        window.location.href = "{{ route('student.login') }}";
                                                        return;
                                                    }
                                                    const data = await res.json();
                                                    if (data && typeof data.likesCount !== 'undefined') {
                                                        if (likesMeta) likesMeta.textContent = data.likesCount;
                                                    }
                                                } catch (e) {
                                                    likeBtn.disabled = false;
                                                }
                                            });
                                        });
                                    </script>
                                @endauth

                            </div> <!-- /.blog-list__content -->

                        </div> <!-- /.blog-list__single -->
                        <!-- Blog List Single End -->
                    </div> <!-- /.blog-list__left -->
                </div> <!-- /.col-xl-8 col-lg-7 -->

@auth('student')
<script>
// شات الدرس
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    
    if (!chatMessages || !chatForm || !messageInput) return;
    
    // تحميل الرسائل
    function loadMessages() {
        fetch(`/student/lesson/{{ $lesson->id }}/chat-messages`)
            .then(response => response.json())
            .then(data => {
                chatMessages.innerHTML = '';
                data.messages.forEach(message => {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'chat-message mb-2';
                    messageDiv.innerHTML = `
                        <div class="d-flex align-items-start gap-2">
                            <img src="${message.student_photo || '/assets/images/blog/blog-list-client-img.jpg'}" alt="صورة الطالب" class="rounded-circle" width="30" height="30">
                            <div>
                                <strong class="text-primary">${message.student_name}</strong>
                                <span class="text-muted small">— ${message.time_ago}</span>
                                <p class="mb-0 small">${message.content}</p>
                            </div>
                        </div>
                    `;
                    chatMessages.appendChild(messageDiv);
                });
                chatMessages.scrollTop = chatMessages.scrollHeight;
            })
            .catch(error => console.error('Error loading messages:', error));
    }
    
    // إرسال رسالة
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (!message) return;
        
        fetch(`/student/lesson/{{ $lesson->id }}/chat`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                loadMessages();
            }
        })
        .catch(error => console.error('Error sending message:', error));
    });
    
    // تحميل الرسائل عند بداية الصفحة
    loadMessages();
    
    // تحديث الرسائل كل 5 ثوان
    setInterval(loadMessages, 5000);
});
</script>
@endauth

                <!-- العمود الجانبي -->
                <div class="col-xl-4 col-lg-5">
                    <div class="sidebar lesson-sidebar sticky-top">

                        <div class="sidebar__single sidebar__category">
                            <div class="sidebar__title-box">
                                <div class="sidebar__title-icon">
                                    <img src="assets/images/icon/sidebar-title-icon.png" alt="">
                                </div>
                                <h3 class="sidebar__title" style="text-align:">الفصول والدروس</h3>
                            </div>
                            <style>
                                .lesson-sidebar{z-index:2;position:sticky;top:90px}
                                .lesson-sidebar .sidebar__title-box{display:flex;align-items:center;;margin-bottom:10px}
                                .lesson-sidebar .search-box{display:flex;gap:8px;margin-bottom:10px}
                                .lesson-sidebar .search-box input{border:1px solid #e9ecef;border-radius:10px;padding:8px 12px}
                                .lesson-sidebar .accordion-item{border:1px solid #e9ecef;border-radius:12px;margin-bottom:8px;overflow:hidden}
                                .lesson-sidebar .accordion-button{background:#f1fff5;color:#0b3a20;font-weight:600;padding:.75rem 1rem}
                                .lesson-sidebar .accordion-button:not(.collapsed){color:#14532d;background:#d9fbe7;box-shadow:none}
                                .lesson-sidebar .accordion-button::after{display:none}
                                .lesson-sidebar .accordion-body{background:#fff;padding:.5rem .75rem}
                                .lesson-sidebar .list-group{max-height:calc(100vh - 260px);overflow:auto}
                                .lesson-sidebar .list-group-item{border:1px solid #e9ecef;display:flex;justify-content:space-between;align-items:center;transition:background-color .2s ease}
                                .lesson-sidebar .list-group-item:hover{background:#f0f6ff}
                                .lesson-sidebar .list-group-item.active{background:#16a34a;border-color:#16a34a;color:#fff}
                                .lesson-sidebar .meta{display:inline-flex;align-items:center;gap:10px;color:#14532d;font-size:.85rem}
                                .lesson-sidebar .list-group::-webkit-scrollbar{width:8px}
                                .lesson-sidebar .list-group::-webkit-scrollbar-thumb{background:#cfe2ff;border-radius:10px}
                                html[data-theme='dark'] .lesson-sidebar .accordion-item{border-color:#334155}
                                html[data-theme='dark'] .lesson-sidebar .accordion-button{background:#0b3a20;color:#e5e7eb}
                                html[data-theme='dark'] .lesson-sidebar .accordion-button:not(.collapsed){background:#0f4d3a;color:#e5e7eb}
                                html[data-theme='dark'] .lesson-sidebar .accordion-body{background:#111827}
                                html[data-theme='dark'] .lesson-sidebar .list-group-item{background:#111827;border-color:#334155;color:#e5e7eb}
                                html[data-theme='dark'] .lesson-sidebar .list-group-item:hover{background:#0f5132}
                                html[data-theme='dark'] .lesson-sidebar .list-group::-webkit-scrollbar-thumb{background:#334155}
                                html[data-theme='dark'] .lesson-sidebar .list-group-item.active{background:#15803d;border-color:#15803d;color:#fff}
                            .lesson-sidebar .list-group-item.active {
    background: #639693;
    border-color: #639693;
    color: #fff;
}
.blog-list__client-meta li p {    font-style: normal}
iframe {width: 100%;}
.send_comment  {border-radius: 14px;padding: 10px; margin-top: 10px;}
.lesson-sidebar .list-group-item.active i {
    color: #fff
}

.lesson-sidebar .list-group-item.active span {
    color: #fff
}
.lesson-sidebar .list-group-item {
    margin-bottom: 10px;
    border-radius: 10px;
}
                                                        </style>
                                                        <style>
                                                            .video-js,.blog-list__video,.blog-list__video .video-wrapper{border-radius:0 !important}
                                                        </style>
                            <div class="search-box">
                                <input type="text" id="lessonSearch" class="form-control" placeholder="ابحث عن درس أو فصل">
                            </div>
                            @php($unfoldered = isset($lessons) ? $lessons->where('folder_id', null) : collect())
                            @if(isset($folders) && $folders->count())
                                <div class="accordion accordion-flush" id="lessonAccordion">
                                    @foreach($folders as $f)
                                        @php($isOpen = ($f->lessons && $f->lessons->contains('id', $lesson->id)) || ($f->children && $f->children->contains(function($c) use ($lesson){ return ($c->lessons && $c->lessons->contains('id', $lesson->id)) || ($c->children && $c->children->contains(function($cc) use ($lesson){ return ($cc->lessons && $cc->lessons->contains('id', $lesson->id)); })); })))
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading-{{ $f->id }}">
                                                <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }} d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $f->id }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="collapse-{{ $f->id }}">
                                                    <span>{{ $f->name }}</span>
                                                    
                                                    <span class="meta">
                                                        <span class="badge bg-light text-dark">{{ $f->lessons?->count() ?? 0 }} درس</span>
                                                        @if($f->children && $f->children->count())
                                                            <span class="badge bg-light text-dark"><i class="fas fa-folder"></i> {{ $f->children->count() }}</span>
                                                        @endif
                                                    </span>
                                                </button>
                                            </h2>
                                            <div id="collapse-{{ $f->id }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}" aria-labelledby="heading-{{ $f->id }}" data-bs-parent="#lessonAccordion">
                                                <div class="accordion-body p-2">
                                                    @if($f->lessons && $f->lessons->count())
                                                        <ul class="list-group mb-2">
                                                            @foreach($f->lessons as $l)
                                                                @php($attachmentsCount = is_array($l->attachments ?? null) ? count($l->attachments) : (is_countable($l->attachments ?? []) ? count($l->attachments ?? []) : 0))
                                                                @php($quizCount = ($l->quiz && $l->quiz->questions) ? $l->quiz->questions->count() : (method_exists($l, 'quiz') && $l->quiz()->exists() ? optional($l->quiz)->questions->count() : 0))
                                                                <li class="list-group-item {{ $l->id == $lesson->id ? 'active' : '' }}">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <a class="text-decoration-none {{ $l->id == $lesson->id ? 'text-white' : '' }}" href="{{ route('lesson', $l->id) }}"><strong>{{ $l->title }}</strong></a>
                                                                        <!-- @if($l->folder_id)
                                                                            <a class="btn btn-sm btn-outline-warning" href="{{ route('student.folder.quiz', $l->folder_id) }}?mode=banks"><i class="fas fa-clipboard-check me-1"></i> اختبار الفصل</a>
                                                                        @endif -->
                                                                    </div>
                                                                    <span class="meta">
                                                                        @if($l->formatted_duration)
                                                                            <span><i class="fas fa-clock"></i> {{ $l->formatted_duration }}</span>
                                                                        @elseif($l->duration)
                                                                            <span><i class="fas fa-clock"></i> {{ $l->duration }} دقيقة</span>
                                                                        @endif
                                                                    </span>
                                                                </li>
                                                            @endforeach
                                                            <li class="list-group-item" style="background: #639693;">
                                                                <a style="color:#fff" href="{{ route('student.folder.quiz', $f->id) }}?mode=banks"><i class="fas fa-clipboard-check me-1"></i> اختبار الفصل</a>
                                                            </li>
                                                        </ul>
                                                    @endif
                                                    @if($f->children && $f->children->count())
                                                        <div class="accordion accordion-flush" id="subAccordion-{{ $f->id }}">
                                                            @foreach($f->children as $c)
                                                                @php($childOpen = ($c->lessons && $c->lessons->contains('id', $lesson->id)) || ($c->children && $c->children->contains(function($cc) use ($lesson){ return ($cc->lessons && $cc->lessons->contains('id', $lesson->id)); })))
                                                                <div class="accordion-item">
                                                                    <h2 class="accordion-header" id="subHeading-{{ $c->id }}">
                                                                        <button class="accordion-button {{ $childOpen ? '' : 'collapsed' }} d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#subCollapse-{{ $c->id }}" aria-expanded="{{ $childOpen ? 'true' : 'false' }}" aria-controls="subCollapse-{{ $c->id }}">
                                                                            <span>{{ $c->name }}</span>
                                                                            <a class="btn btn-sm btn-outline-warning" href="{{ route('student.folder.quiz', $c->id) }}?mode=banks"><i class="fas fa-clipboard-check me-1"></i> اختبار الفصل</a>
                                                                            <span class="meta">
                                                                                <span class="badge bg-light text-dark">{{ $c->lessons?->count() ?? 0 }} درس</span>
                                                                                @if($c->children && $c->children->count())
                                                                                    <span class="badge bg-light text-dark"><i class="fas fa-folder"></i> {{ $c->children->count() }}</span>
                                                                                @endif
                                                                            </span>
                                                                        </button>
                                                                    </h2>
                                                                    <div id="subCollapse-{{ $c->id }}" class="accordion-collapse collapse {{ $childOpen ? 'show' : '' }}" aria-labelledby="subHeading-{{ $c->id }}" data-bs-parent="#subAccordion-{{ $f->id }}">
                                                                        <div class="accordion-body p-2">
                                                                            @if($c->lessons && $c->lessons->count())
                                                                                <ul class="list-group mb-2">
                                                                                    @foreach($c->lessons as $l2)
                                                                                        @php($attachmentsCount2 = is_array($l2->attachments ?? null) ? count($l2->attachments) : (is_countable($l2->attachments ?? []) ? count($l2->attachments ?? []) : 0))
                                                                                        @php($quizCount2 = ($l2->quiz && $l2->quiz->questions) ? $l2->quiz->questions->count() : (method_exists($l2, 'quiz') && $l2->quiz()->exists() ? optional($l2->quiz)->questions->count() : 0))
                                                                                        <li class="list-group-item {{ $l2->id == $lesson->id ? 'active' : '' }}">
                                                                                            <div class="d-flex justify-content-between align-items-center">
                                                                                                <a class="text-decoration-none {{ $l2->id == $lesson->id ? 'text-white' : '' }}" href="{{ route('lesson', $l2->id) }}">{{ $l2->title }}</a>
                                                                                                @if($l2->folder_id)
                                                                                                    <a class="btn btn-sm btn-outline-warning" href="{{ route('student.folder.quiz', $l2->folder_id) }}?mode=banks"><i class="fas fa-clipboard-check me-1"></i> اختبار الفصل</a>
                                                                                                @endif
                                                                                            </div>
                                                                                            <span class="meta">
                                                                                                <span><i class="fas fa-video"></i></span>
                                                                                                @if($quizCount2 > 0)
                                                                                                    <span><i class="fas fa-circle-question"></i> {{ $quizCount2 }}</span>
                                                                                                @endif
                                                                                                @if($attachmentsCount2 > 0)
                                                                                                    <span><i class="fas fa-paperclip"></i> {{ $attachmentsCount2 }}</span>
                                                                                                @endif
                                                                                                @if($l2->formatted_duration)
                                                                                                    <span><i class="fas fa-clock"></i> {{ $l2->formatted_duration }}</span>
                                                                                                @elseif($l2->duration)
                                                                                                    <span><i class="fas fa-clock"></i> {{ $l2->duration }} دقيقة</span>
                                                                                                @endif
                                                                                            </span>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @endif
                                                                            @if($c->children && $c->children->count())
                                                                                <div class="accordion accordion-flush" id="subSubAccordion-{{ $c->id }}">
                                                                                    @foreach($c->children as $c2)
                                                                                        @php($subChildOpen = ($c2->lessons && $c2->lessons->contains('id', $lesson->id)))
                                                                                        <div class="accordion-item">
                                                                                            <h2 class="accordion-header" id="subSubHeading-{{ $c2->id }}">
                                                                                                <button class="accordion-button {{ $subChildOpen ? '' : 'collapsed' }} d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#subSubCollapse-{{ $c2->id }}" aria-expanded="{{ $subChildOpen ? 'true' : 'false' }}" aria-controls="subSubCollapse-{{ $c2->id }}">
                                                                                                    <span>{{ $c2->name }}</span>
                                                                                                    <a class="btn btn-sm btn btn-primary" style="border-radius: 40px" href="{{ route('student.folder.quiz', $c2->id) }}?mode=banks"><i class="fas fa-clipboard-check me-1"></i> اختبار الفصل</a>
                                                                                                    <span class="meta">
                                                                                                        <span class="badge bg-light text-dark">{{ $c2->lessons?->count() ?? 0 }} درس</span>
                                                                                                    </span>
                                                                                                </button>
                                                                                            </h2>
                                                                                            <div id="subSubCollapse-{{ $c2->id }}" class="accordion-collapse collapse {{ $subChildOpen ? 'show' : '' }}" aria-labelledby="subSubHeading-{{ $c2->id }}" data-bs-parent="#subSubAccordion-{{ $c->id }}">
                                                                                                <div class="accordion-body p-2">
                                                                                                    @if($c2->lessons && $c2->lessons->count())
                                                                                                        <ul class="list-group mb-2">
                                                                                                            @foreach($c2->lessons as $l3)
                                                                                                                @php($attachmentsCount3 = is_array($l3->attachments ?? null) ? count($l3->attachments) : (is_countable($l3->attachments ?? []) ? count($l3->attachments ?? []) : 0))
                                                                                                                @php($quizCount3 = ($l3->quiz && $l3->quiz->questions) ? $l3->quiz->questions->count() : (method_exists($l3, 'quiz') && $l3->quiz()->exists() ? optional($l3->quiz)->questions->count() : 0))
                                                                                                                <li class="list-group-item {{ $l3->id == $lesson->id ? 'active' : '' }}">
                                                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                                                        <a class="text-decoration-none {{ $l3->id == $lesson->id ? 'text-white' : '' }}" href="{{ route('lesson', $l3->id) }}">{{ $l3->title }}</a>

                                                                                                                    </div>
                                                                                                                    <span class="meta">
                                                                                                                        <span><i class="fas fa-video"></i></span>
                                                                                                                        @if($quizCount3 > 0)
                                                                                                                            <span><i class="fas fa-circle-question"></i> {{ $quizCount3 }}</span>
                                                                                                                        @endif
                                                                                                                        @if($attachmentsCount3 > 0)
                                                                                                                            <span><i class="fas fa-paperclip"></i> {{ $attachmentsCount3 }}</span>
                                                                                                                        @endif
                                                                                                                        @if($l3->formatted_duration)
                                                                                                                            <span><i class="fas fa-clock"></i> {{ $l3->formatted_duration }}</span>
                                                                                                                        @elseif($l3->duration)
                                                                                                                            <span><i class="fas fa-clock"></i> {{ $l3->duration }} دقيقة</span>
                                                                                                                        @endif
                                                                                                                    </span>
                                                                                                                </li>
                                                                                                            @endforeach
                                                                                                        </ul>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if($unfoldered && $unfoldered->count())
                                <div class="accordion accordion-flush mt-3" id="unfolderedAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-unfoldered">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-unfoldered" aria-expanded="false" aria-controls="collapse-unfoldered">
                                                دروس بدون مجلد
                                            </button>
                                        </h2>
                                        <div id="collapse-unfoldered" class="accordion-collapse collapse" aria-labelledby="heading-unfoldered" data-bs-parent="#unfolderedAccordion">
                                            <div class="accordion-body p-2">
                                                <ul class="list-group">
                                                    @foreach($unfoldered as $ul)
                                                        @php($attachmentsCountU = is_array($ul->attachments ?? null) ? count($ul->attachments) : (is_countable($ul->attachments ?? []) ? count($ul->attachments ?? []) : 0))
                                                        @php($quizCountU = ($ul->quiz && $ul->quiz->questions) ? $ul->quiz->questions->count() : (method_exists($ul, 'quiz') && $ul->quiz()->exists() ? optional($ul->quiz)->questions->count() : 0))
                                                        <li class="list-group-item {{ $ul->id == $lesson->id ? 'active' : '' }}">
                                                            <a class="text-decoration-none {{ $ul->id == $lesson->id ? 'text-white' : '' }}" href="{{ route('lesson', $ul->id) }}">{{ $ul->title }}</a>
                                                            <span class="meta">
                                                                <span><i class="fas fa-video"></i></span>
                                                                @if($quizCountU > 0)
                                                                    <span><i class="fas fa-circle-question"></i> {{ $quizCountU }}</span>
                                                                @endif
                                                                @if($attachmentsCountU > 0)
                                                                    <span><i class="fas fa-paperclip"></i> {{ $attachmentsCountU }}</span>
                                                                @endif
                                                                @if($ul->formatted_duration)
                                                                    <span><i class="fas fa-clock"></i> {{ $ul->formatted_duration }}</span>
                                                                @elseif($ul->duration)
                                                                    <span><i class="fas fa-clock"></i> {{ $ul->duration }} دقيقة</span>
                                                                @endif
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <script>
                                var lessonSearch = document.getElementById('lessonSearch');
                                if(lessonSearch){
                                    lessonSearch.addEventListener('input', function(){
                                        var q = this.value.toLowerCase();
                                        var items = document.querySelectorAll('.lesson-sidebar .list-group-item');
                                        items.forEach(function(li){
                                            var a = li.querySelector('a');
                                            var t = a ? a.textContent.toLowerCase() : '';
                                            li.style.display = q && t.indexOf(q) === -1 ? 'none' : '';
                                        });
                                    });
                                }
                            </script>
                        </div>

               



                    </div> <!-- /.sidebar -->
                </div> <!-- /.col-xl-4 col-lg-5 -->

            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </section>

</div> <!-- /.page-wrapper -->

@endsection
