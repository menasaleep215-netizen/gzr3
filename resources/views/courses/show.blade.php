@extends('layouts.master')

@section('title', 'تفاصيل الدورة - ' . $course->name)

@section('content')
<div class="container-fluid">
    <!-- Hero Header -->
    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h4 fw-bold mb-1">{{ $course->name }}</h1>
                @if($course->name_en)
                    <div class="small opacity-75">{{ $course->name_en }}</div>
                @endif
            </div>
            <div class="text-end">
                <span class="badge bg-{{ $course->level_color }} me-2">المستوى: {{ $course->level ?? 'غير محدد' }}</span>
                <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-warning' }}">{{ $course->is_active ? 'نشطة' : 'موقوفة' }}</span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تفاصيل الدورة</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">العودة للقائمة</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">تعديل</a>
                        <a href="{{ route('courses.folders.index', $course) }}" class="btn btn-outline-primary btn-sm">إدارة الفصول</a>
                        <a href="{{ route('lessons.index', ['course_id' => $course->id]) }}" class="btn btn-outline-secondary btn-sm">عرض الدروس</a>
                        <a href="{{ route('zoom-lectures.index', ['course_id' => $course->id]) }}" class="btn btn-outline-info btn-sm">المحاضرات المباشرة</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="border rounded p-2 text-center">
                                <img src="{{ $course->image_url }}" alt="صورة الدورة" class="img-fluid rounded" style="max-height: 220px; width: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-2">
                                @if($course->code)
                                    <span class="badge bg-secondary me-2">كود الدورة: {{ $course->code }}</span>
                                @endif
                                @if($course->color)
                                    <span class="badge bg-secondary">اللون: {{ $course->color }}</span>
                                @endif
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">السعر</div>
                                        <div class="fw-bold">{{ $course->formatted_price }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">عدد الساعات</div>
                                        <div class="fw-bold">{{ $course->formatted_hours }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">عدد الدروس</div>
                                        <div class="fw-bold">{{ $course->lessons_count }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">عدد الاشتراكات</div>
                                        <div class="fw-bold">{{ $course->subscriptions_count }}</div>
                                    </div>
                                </div>
                                @if($course->students_count)
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">عدد الطلاب</div>
                                        <div class="fw-bold">{{ $course->students_count }}</div>
                                    </div>
                                </div>
                                @endif
                                @if($course->credit_hours)
                                <div class="col-md-4">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted mb-1">الساعات المعتمدة</div>
                                        <div class="fw-bold">{{ $course->credit_hours }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($course->video_url)
                        <div class="mt-4">
                            <h5 class="mb-2">الفيديو التعريفي</h5>
                            @php
                                $url = $course->video_url;
                                $host = parse_url($url, PHP_URL_HOST) ?? '';
                                $path = parse_url($url, PHP_URL_PATH) ?? '';
                                $query = parse_url($url, PHP_URL_QUERY) ?? '';
                                $embedHtml = '';

                                if (strpos($host, 'youtu.be') !== false) {
                                    $videoId = ltrim($path, '/');
                                    if ($videoId) {
                                        $src = 'https://www.youtube.com/embed/' . $videoId;
                                        $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>';
                                    }
                                } elseif (strpos($host, 'youtube.com') !== false) {
                                    parse_str($query, $q);
                                    $videoId = $q['v'] ?? '';
                                    if ($videoId) {
                                        $src = 'https://www.youtube.com/embed/' . $videoId;
                                        $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>';
                                    }
                                } elseif (strpos($host, 'vimeo.com') !== false) {
                                    $segments = explode('/', trim($path, '/'));
                                    $videoId = end($segments);
                                    if ($videoId) {
                                        $src = 'https://player.vimeo.com/video/' . $videoId;
                                        $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>';
                                    }
                                } elseif (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
                                    $embedHtml = '<video controls class="w-100 rounded" preload="metadata"><source src="' . e($url) . '">متصفحك لا يدعم تشغيل الفيديو</video>';
                                }
                            @endphp

                            @if($embedHtml)
                                <div class="ratio ratio-16x9">{!! $embedHtml !!}</div>
                                <div class="mt-2">
                                    <a href="{{ $course->video_url }}" target="_blank" class="btn btn-sm btn-outline-secondary">فتح في علامة تبويب</a>
                                </div>
                            @else
                                <div class="alert alert-info">لا يمكن تضمين الرابط تلقائياً. <a href="{{ $course->video_url }}" target="_blank">اضغط هنا لفتحه</a></div>
                            @endif
                        </div>
                    @endif

                    @if($course->description)
                        <div class="mt-4">
                            <h5 class="mb-2">الوصف</h5>
                            <div class="border rounded p-3" style="white-space: pre-line;">
                                {{ html_entity_decode(strip_tags($course->description), ENT_QUOTES, 'UTF-8') }}
                            </div>
                        </div>
                    @endif

                    @if($course->requirements)
                        <div class="mt-4">
                            <h5 class="mb-2">المتطلبات</h5>
                            <div class="border rounded p-3" style="white-space: pre-line;">
                                {{ html_entity_decode(strip_tags($course->requirements), ENT_QUOTES, 'UTF-8') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection