@extends('layouts.master')
@section('title', $lesson->title)
@section('content')

<div class="course-player-wrapper bg-white min-vh-100 font-sans">
    <!-- Top Bar -->
    <div class="player-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top shadow-sm" style="z-index: 1000;">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('courses.lessons', $course) }}" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center border transition-hover" style="width: 40px; height: 40px;" title="العودة للدروس">
                <i class="bi bi-arrow-right text-muted"></i>
            </a>
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark">{{ $lesson->title }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item text-muted">{{ $course->name }}</li>
                        @if($lesson->folder)
                            <li class="breadcrumb-item text-muted">{{ $lesson->folder->name }}</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            @if($lesson->formatted_duration)
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                    <i class="bi bi-clock me-1"></i> {{ $lesson->formatted_duration }}
                </span>
            @endif
        </div>
    </div>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Main Content (Video + Tabs) -->
            <div class="col-lg-9 d-flex flex-column" style="min-height: calc(100vh - 75px);">
                
                <!-- Video Section -->
                <div class="video-section bg-black d-flex flex-column align-items-center justify-content-center position-relative" style="background: #000;">
                    @php
                        // Prepare videos array
                        $videos = [];
                        if ($lesson->video_urls && is_array($lesson->video_urls)) {
                            foreach($lesson->video_urls as $url) {
                                if(!empty($url)) $videos[] = trim($url);
                            }
                        }
                        // Fallback to single video_url if array is empty
                        if (empty($videos) && $lesson->video_url) {
                            $videos[] = trim($lesson->video_url);
                        }
                    @endphp

                    @if(count($videos) > 0)
                        <div class="w-100 position-relative" style="padding-top: 56.25%;"> <!-- 16:9 Aspect Ratio -->
                            @foreach($videos as $index => $videoUrl)
                                <div class="video-container position-absolute top-0 start-0 w-100 h-100 {{ $index === 0 ? '' : 'd-none' }}" id="video-{{ $index }}">
                                    @php
                                        $url = $videoUrl;
                                        $host = parse_url($url, PHP_URL_HOST) ?? '';
                                        $path = parse_url($url, PHP_URL_PATH) ?? '';
                                        $query = parse_url($url, PHP_URL_QUERY) ?? '';
                                        $embedHtml = '';

                                        // YouTube
                                        if ($host && (strpos($host, 'youtu.be') !== false || strpos($host, 'youtube.com') !== false)) {
                                            $videoId = '';
                                            if (strpos($host, 'youtu.be') !== false) {
                                                $videoId = ltrim($path, '/');
                                            } elseif (strpos($host, 'youtube.com') !== false) {
                                                parse_str($query, $q);
                                                $videoId = $q['v'] ?? '';
                                            }
                                            if ($videoId) {
                                                $src = 'https://www.youtube.com/embed/' . $videoId;
                                                $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="w-100 h-100 border-0"></iframe>';
                                            }
                                        }
                                        // Vimeo
                                        elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                            // Extract video ID from path (e.g., /123456 or /video/123456)
                                            if (preg_match('/^.*(vimeo\.com\/)((channels\/[A-z]+\/)|(groups\/[A-z]+\/videos\/))?([0-9]+)/', $url, $matches)) {
                                                $videoId = $matches[5];
                                            } else {
                                                 $segments = explode('/', trim($path, '/'));
                                                 $videoId = end($segments);
                                            }

                                            if ($videoId && preg_match('/^[0-9]+$/', $videoId)) {
                                                $src = 'https://player.vimeo.com/video/' . $videoId . '?dnt=1&title=0&byline=0&portrait=0';
                                                $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen class="w-100 h-100 border-0"></iframe>';
                                            }
                                        }
                                        // Direct Video
                                        elseif (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
                                            $embedHtml = '<video controls class="w-100 h-100" preload="metadata"><source src="' . e($url) . '">متصفحك لا يدعم الفيديو</video>';
                                        }
                                        // Iframe fallback
                                        elseif (stripos($url, '<iframe') !== false) {
                                            $embedHtml = $url;
                                        }
                                    @endphp

                                    @if($embedHtml)
                                        {!! $embedHtml !!}
                                    @else
                                        <iframe src="{{ $url }}" allowfullscreen class="w-100 h-100 border-0"></iframe>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Video Switcher (if multiple) -->
                        @if(count($videos) > 1)
                            <div class="w-100 bg-dark py-2 px-3 d-flex gap-2 overflow-auto align-items-center border-top border-secondary">
                                <span class="text-white-50 small text-nowrap"><i class="bi bi-collection-play me-1"></i> أجزاء الدرس:</span>
                                @foreach($videos as $index => $url)
                                    <button onclick="switchVideo({{ $index }})" class="btn btn-sm btn-outline-light rounded-pill px-3 video-switcher-btn {{ $index === 0 ? 'active' : '' }}" id="btn-video-{{ $index }}">
                                        <i class="bi bi-play-fill"></i> جزء {{ $index + 1 }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="text-white text-center p-5 opacity-50">
                            <i class="bi bi-play-circle display-1 mb-3"></i>
                            <p class="h5">لا يوجد فيديو لهذا الدرس</p>
                        </div>
                    @endif
                </div>

                <script>
                    function switchVideo(index) {
                        // Hide all videos
                        document.querySelectorAll('.video-container').forEach(el => el.classList.add('d-none'));
                        // Show selected video
                        const selectedVideo = document.getElementById('video-' + index);
                        if(selectedVideo) selectedVideo.classList.remove('d-none');

                        // Stop other videos (reset src to stop playing) - Optional but good for performance
                        document.querySelectorAll('.video-container iframe').forEach(iframe => {
                            if(iframe.closest('.video-container').id !== 'video-' + index) {
                                const src = iframe.src;
                                iframe.src = src; 
                            }
                        });
                        document.querySelectorAll('.video-container video').forEach(video => {
                             if(video.closest('.video-container').id !== 'video-' + index) {
                                video.pause();
                            }
                        });

                        // Update buttons
                        document.querySelectorAll('.video-switcher-btn').forEach(btn => btn.classList.remove('active', 'bg-light', 'text-dark'));
                        const selectedBtn = document.getElementById('btn-video-' + index);
                        if(selectedBtn) selectedBtn.classList.add('active', 'bg-light', 'text-dark');
                    }
                </script>

                <!-- Tabs & Content -->
                <div class="flex-grow-1 bg-light">
                    <div class="container-fluid py-4 px-4">
                        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                            <div class="card-header bg-white border-bottom px-4 pt-3 pb-0">
                                <ul class="nav nav-tabs card-header-tabs border-0 gap-4" id="lessonTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active border-0 bg-transparent py-3 fw-bold text-dark position-relative" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                                            <i class="bi bi-file-text me-2"></i>نظرة عامة
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link border-0 bg-transparent py-3 fw-bold text-muted position-relative" id="attachments-tab" data-bs-toggle="tab" data-bs-target="#attachments" type="button" role="tab">
                                            <i class="bi bi-paperclip me-2"></i>المرفقات
                                            @if($lesson->attachments && count($lesson->attachments) > 0)
                                                <span class="badge bg-secondary-subtle text-secondary ms-2 rounded-pill">{{ count($lesson->attachments) }}</span>
                                            @endif
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link border-0 bg-transparent py-3 fw-bold text-muted position-relative" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">
                                            <i class="bi bi-chat-dots me-2"></i>المناقشات
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body p-4 bg-white" style="min-height: 300px;">
                                <div class="tab-content" id="lessonTabsContent">
                                    <!-- Overview -->
                                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                                        @if($lesson->description)
                                            <div class="mb-4">
                                                <h5 class="fw-bold mb-3">وصف الدرس</h5>
                                                <p class="text-muted">{{ $lesson->description }}</p>
                                            </div>
                                        @endif
                                        
                                        <div class="lesson-content text-dark" style="line-height: 1.8;">
                                            {!! nl2br(e($lesson->content)) !!}
                                        </div>

                                        @if($lesson->zoom_url)
                                            <div class="mt-5 p-4 bg-primary-subtle rounded-3 border border-primary-subtle">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                                    <div>
                                                        <h6 class="fw-bold text-primary mb-1">محاضرة مباشرة</h6>
                                                        <p class="mb-0 text-primary-emphasis small">انضم للمحاضرة المباشرة عبر Zoom</p>
                                                    </div>
                                                    <a href="{{ $lesson->zoom_url }}" target="_blank" class="btn btn-primary px-4 fw-bold">
                                                        <i class="bi bi-camera-video me-2"></i> انضم الآن
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Attachments -->
                                    <div class="tab-pane fade" id="attachments" role="tabpanel">
                                        @if($lesson->attachments && count($lesson->attachments) > 0)
                                            <div class="row g-3">
                                                @foreach($lesson->attachments as $attachment)
                                                    @php
                                                        $path = is_array($attachment) ? ($attachment['path'] ?? ($attachment['url'] ?? null)) : (is_object($attachment) ? ($attachment->path ?? ($attachment->url ?? null)) : $attachment);
                                                        $isExternal = $path && (\Illuminate\Support\Str::startsWith($path, ['http://','https://']));
                                                        if ($path) {
                                                            if ($isExternal) { $url = $path; }
                                                            else { $url = \Illuminate\Support\Facades\Route::has('storage.show') ? route('storage.show', ['path' => $path]) : \Illuminate\Support\Facades\Storage::url($path); }
                                                        } else { $url = null; }
                                                        $name = is_array($attachment) ? ($attachment['name'] ?? basename($path ?? '')) : (is_object($attachment) ? ($attachment->name ?? basename($path ?? '')) : basename($path ?? ''));
                                                        $size = is_array($attachment) ? ($attachment['size'] ?? '') : (is_object($attachment) ? ($attachment->size ?? '') : '');
                                                    @endphp
                                                    <div class="col-md-6 col-lg-4">
                                                        <a href="{{ $url }}" target="_blank" class="card h-100 text-decoration-none border hover-shadow transition-all">
                                                            <div class="card-body d-flex align-items-center gap-3">
                                                                <div class="bg-light rounded p-3 text-primary">
                                                                    <i class="bi bi-file-earmark-text h4 m-0"></i>
                                                                </div>
                                                                <div class="overflow-hidden">
                                                                    <h6 class="fw-bold text-dark text-truncate mb-1">{{ $name }}</h6>
                                                                    @if($size) <small class="text-muted">{{ $size }}</small> @endif
                                                                </div>
                                                                <div class="ms-auto text-muted">
                                                                    <i class="bi bi-download"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-5 text-muted">
                                                <i class="bi bi-folder-x display-4 mb-3 d-block opacity-25"></i>
                                                لا توجد مرفقات لهذا الدرس
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Comments -->
                                    <div class="tab-pane fade" id="comments" role="tabpanel">
                                        @if($lesson->comments && $lesson->comments->count() > 0)
                                            <div class="d-flex flex-column gap-4">
                                                @foreach($lesson->comments as $c)
                                                    <div class="d-flex gap-3">
                                                        <div class="flex-shrink-0">
                                                            <div class="avatar bg-gradient-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px; font-weight: bold;">
                                                                {{ substr(optional($c->student)->name ?? 'S', 0, 1) }}
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="bg-light p-3 rounded-3 rounded-top-0">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <h6 class="fw-bold mb-0 text-dark">{{ optional($c->student)->name }}</h6>
                                                                    <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
                                                                </div>
                                                                <p class="mb-0 text-secondary">{{ $c->content }}</p>
                                                            </div>
                                                            
                                                            @if($c->reply_content)
                                                                <div class="d-flex gap-3 mt-3 ms-4">
                                                                    <div class="flex-shrink-0">
                                                                         <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px;">
                                                                            <i class="bi bi-person-check-fill small"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1 bg-primary-subtle p-3 rounded-3">
                                                                        <div class="d-flex align-items-center gap-2 mb-1">
                                                                            <span class="badge bg-primary">المدرس</span>
                                                                            <h6 class="fw-bold mb-0 text-primary-emphasis">{{ optional($c->replier)->name }}</h6>
                                                                        </div>
                                                                        <p class="mb-0 text-dark opacity-75">{{ $c->reply_content }}</p>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-5 text-muted">
                                                <i class="bi bi-chat-square-dots display-4 mb-3 d-block opacity-25"></i>
                                                لا توجد مناقشات حتى الآن
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Playlist -->
            <div class="col-lg-3 border-start bg-white d-none d-lg-block" style="height: calc(100vh - 75px); overflow-y: auto;">
                <div class="p-3 bg-light border-bottom sticky-top">
                    <h6 class="fw-bold mb-0 text-uppercase text-muted small ls-1">محتوى الدورة</h6>
                </div>
                <div class="list-group list-group-flush">
                    @foreach($lessons as $l)
                        <a href="{{ route('courses.lessons.preview', [$course, $l->id]) }}" class="list-group-item list-group-item-action border-0 py-3 px-3 d-flex align-items-start gap-3 {{ $l->id === $lesson->id ? 'bg-primary-subtle border-start border-4 border-primary' : '' }}">
                            <div class="mt-1">
                                @if($l->id === $lesson->id)
                                    <i class="bi bi-play-circle-fill text-primary h5 m-0"></i>
                                @else
                                    <i class="bi bi-play-circle text-muted h5 m-0 opacity-50"></i>
                                @endif
                            </div>
                            <div>
                                <h6 class="mb-1 small fw-bold {{ $l->id === $lesson->id ? 'text-primary' : 'text-dark' }}">{{ $l->title }}</h6>
                                <div class="d-flex align-items-center gap-2 text-muted small opacity-75">
                                    @if($l->formatted_duration)
                                        <span><i class="bi bi-clock me-1"></i>{{ $l->formatted_duration }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .font-sans { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    .ls-1 { letter-spacing: 1px; }
    .bg-gradient-primary { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
    .hover-shadow:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    .transition-hover { transition: all 0.2s ease; }
    .transition-hover:hover { background-color: #f8f9fa; transform: scale(1.05); }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #aaa; }

    /* Tab Styling */
    .nav-tabs .nav-link { color: #6c757d; border-bottom: 3px solid transparent; }
    .nav-tabs .nav-link:hover { color: #0d6efd; }
    .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; background: transparent; }
    
    /* Video Aspect Ratio */
    .ratio-16x9 { --bs-aspect-ratio: 56.25%; }
</style>
@endpush