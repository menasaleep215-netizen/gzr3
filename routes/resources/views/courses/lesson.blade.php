@extends('layouts.master')
@section('title', $lesson->title)
@section('content')

<div class="lesson-preview-page py-5" style="background-color: #f9fafb;">
    <div class="container">
        <!-- Header Section -->
        <div class="lesson-header mb-4 p-4 rounded-4 text-white shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);">
            <div class="position-relative z-1">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2 opacity-75">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span>{{ $course->name }}</span>
                            @if($lesson->folder)
                                <i class="bi bi-chevron-left small"></i>
                                <span>{{ $lesson->folder->name }}</span>
                            @endif
                        </div>
                        <h1 class="h2 fw-bold mb-2">{{ $lesson->title }}</h1>
                        <div class="d-flex flex-wrap align-items-center gap-3 text-white-50 text-sm">
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ optional($lesson->teacher)->name }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-calendar3"></i>
                                <span>{{ $lesson->created_at?->format('Y/m/d') }}</span>
                            </div>
                            @if($lesson->formatted_duration)
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $lesson->formatted_duration }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('courses.lessons', $course) }}" class="btn btn-light btn-sm fw-bold text-teal">
                            <i class="bi bi-arrow-right"></i> العودة للدروس
                        </a>
                    </div>
                </div>
            </div>
            <!-- Decorative Circle -->
            <div class="position-absolute top-0 end-0 translate-middle p-5 rounded-circle opacity-10" style="background: white; width: 300px; height: 300px; filter: blur(50px);"></div>
        </div>

        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-body p-0">
                        <!-- Video Player -->
                        @if($lesson->video_url)
                            <div class="ratio ratio-16x9 bg-dark">
                                @php
                                    $url = trim($lesson->video_url);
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
                                            $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>';
                                        }
                                    }
                                    // Vimeo
                                    elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                        $segments = explode('/', trim($path, '/'));
                                        $videoId = end($segments);
                                        if ($videoId && preg_match('/^[0-9]+$/', $videoId)) {
                                            $src = 'https://player.vimeo.com/video/' . $videoId . '?dnt=1&title=0&byline=0&portrait=0';
                                            $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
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
                                    <iframe src="{{ $lesson->video_url }}" allowfullscreen></iframe>
                                @endif
                            </div>
                        @endif

                        <!-- Lesson Content -->
                        <div class="p-4 p-md-5">
                            @if($lesson->description)
                                <div class="alert alert-light border-start border-4 border-teal mb-4" role="alert">
                                    <h5 class="alert-heading fw-bold h6 mb-2"><i class="bi bi-info-circle me-2"></i>وصف الدرس</h5>
                                    <p class="mb-0 text-muted">{{ $lesson->description }}</p>
                                </div>
                            @endif

                            <div class="lesson-body text-dark" style="line-height: 1.8; font-size: 1.05rem;">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>

                            @if($lesson->zoom_url)
                                <div class="mt-4">
                                    <a href="{{ $lesson->zoom_url }}" target="_blank" class="btn btn-teal w-100 py-3 rounded-3 fw-bold">
                                        <i class="bi bi-camera-video me-2"></i> الانضمام للمحاضرة المباشرة (Zoom)
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Attachments -->
                @if($lesson->attachments && count($lesson->attachments) > 0)
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0"><i class="bi bi-paperclip me-2 text-teal"></i>مرفقات الدرس</h5>
                        </div>
                        <div class="card-body p-4">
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
                                    <div class="col-md-6">
                                        <a href="{{ $url }}" target="_blank" class="d-flex align-items-center p-3 rounded-3 border text-decoration-none bg-light-hover transition-all">
                                            <div class="flex-shrink-0 bg-white p-2 rounded shadow-sm text-teal">
                                                <i class="bi bi-file-earmark-text h4 m-0"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3 overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate">{{ $name }}</div>
                                                @if($size) <div class="small text-muted">{{ $size }}</div> @endif
                                            </div>
                                            <div class="flex-shrink-0 ms-2 text-muted">
                                                <i class="bi bi-download"></i>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Comments/Notes -->
                @if($lesson->comments && $lesson->comments->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0"><i class="bi bi-chat-dots me-2 text-teal"></i>الملاحظات والنقاشات</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex flex-column gap-3">
                                @foreach($lesson->comments as $c)
                                    <div class="d-flex gap-3 p-3 rounded-3 bg-light">
                                        <div class="flex-shrink-0">
                                            <div class="avatar bg-teal text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                {{ substr(optional($c->student)->name ?? 'S', 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h6 class="fw-bold mb-0">{{ optional($c->student)->name }}</h6>
                                                <span class="text-muted small">{{ $c->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="mb-2 text-dark">{{ $c->content }}</p>
                                            @if($c->reply_content)
                                                <div class="mt-2 p-3 rounded-3 bg-white border border-start-4 border-teal">
                                                    <div class="d-flex align-items-center gap-2 mb-1 text-teal fw-bold small">
                                                        <i class="bi bi-reply-fill"></i> رد المدرس {{ optional($c->replier)->name }}
                                                    </div>
                                                    <p class="mb-0 text-muted small">{{ $c->reply_content }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Lesson Info Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">معلومات الدرس</h5>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-light">
                                <span class="text-muted"><i class="bi bi-speedometer2 me-2"></i>المستوى</span>
                                <span class="badge bg-teal-subtle text-teal rounded-pill px-3">{{ $lesson->difficulty_label ?? 'متوسط' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-light">
                                <span class="text-muted"><i class="bi bi-mortarboard me-2"></i>المرحلة</span>
                                <span class="fw-medium">{{ optional($lesson->educationalStage)->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-light">
                                <span class="text-muted"><i class="bi bi-collection me-2"></i>الصف</span>
                                <span class="fw-medium">{{ optional($lesson->schoolClass)->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2">
                                <span class="text-muted"><i class="bi bi-folder me-2"></i>المجلد</span>
                                <span class="fw-medium">{{ optional($lesson->folder)->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Lessons List -->
                @if(isset($lessons) && $lessons->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0">محتوى الدورة</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                                @foreach($lessons as $l)
                                    <a href="{{ route('courses.lessons.preview', [$course, $l->id]) }}" class="list-group-item list-group-item-action border-0 py-3 px-4 d-flex align-items-center gap-3 {{ $l->id === $lesson->id ? 'bg-teal-subtle text-teal fw-bold border-start border-4 border-teal' : '' }}">
                                        <div class="flex-shrink-0">
                                            @if($l->id === $lesson->id)
                                                <i class="bi bi-play-circle-fill h5 m-0"></i>
                                            @else
                                                <i class="bi bi-play-circle h5 m-0 text-muted"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 text-truncate">
                                            {{ $l->title }}
                                        </div>
                                        @if($l->formatted_duration)
                                            <span class="small text-muted">{{ $l->formatted_duration }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .text-teal { color: #0f766e !important; }
    .bg-teal { background-color: #0f766e !important; }
    .bg-teal-subtle { background-color: #f0fdfa !important; }
    .btn-teal { background-color: #0f766e; color: white; border: none; }
    .btn-teal:hover { background-color: #115e59; color: white; }
    .bg-light-hover:hover { background-color: #f8f9fa; }
    .transition-all { transition: all 0.2s ease; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #aaa; }
</style>
@endpush