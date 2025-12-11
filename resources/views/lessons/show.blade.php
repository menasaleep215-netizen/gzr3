@extends('layouts.master')

@section('title', 'تفاصيل الدرس')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- هيدر احترافي للدرس -->
            <section class="lesson-hero" style="--accent: {{ $lesson->course->color ?? '#2563eb' }};">
                <div class="hero-inner">
                    <div class="hero-main">
                        <h1 class="lesson-title">
                            {{ $lesson->title }}
                            @if($lesson->course)
                                <span class="subject-chip" style="background-color: {{ $lesson->course->color ?? '#2563eb' }}">
                                    {{ $lesson->course->name }}
                                </span>
                            @endif
                        </h1>
                        <div class="hero-meta">
                            @if($lesson->educationalStage)
                                <span class="meta-chip"><i class="fas fa-graduation-cap"></i> {{ $lesson->educationalStage->name }}</span>
                            @endif
                            @if($lesson->schoolClass)
                                <span class="meta-chip"><i class="fas fa-users"></i> {{ $lesson->schoolClass->name }}</span>
                            @endif
                            @if($lesson->teacher)
                                <span class="meta-chip"><i class="fas fa-chalkboard-teacher"></i> {{ $lesson->teacher->name }}</span>
                            @endif
                            <span class="meta-chip {{ $lesson->is_published ? 'meta-chip-success' : 'meta-chip-warn' }}">
                                <i class="fas {{ $lesson->is_published ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                {{ $lesson->is_published ? 'منشور' : 'مسودة' }}
                            </span>
                            <span class="meta-chip {{ $lesson->is_free ? 'meta-chip-info' : 'meta-chip-dark' }}">
                                <i class="fas {{ $lesson->is_free ? 'fa-gift' : 'fa-dollar-sign' }}"></i>
                                {{ $lesson->is_free ? 'مجاني' : 'مدفوع' }}
                            </span>
                        </div>
                    </div>
                    <div class="hero-actions">
                        <a href="{{ route('lessons.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> العودة</a>
                        <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-ghost"><i class="fas fa-edit"></i> تعديل</a>
                        <form action="{{ route('lessons.toggle-publish', $lesson) }}" method="POST" class="d-inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-accent">
                                <i class="fas {{ $lesson->is_published ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                {{ $lesson->is_published ? 'إلغاء النشر' : 'نشر الآن' }}
                            </button>
                        </form>
                        <form action="{{ route('lessons.destroy', $lesson) }}" method="POST" class="d-inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
                        </form>
                    </div>
                </div>
            </section>
            <!-- أنماط أساسية داخلية لضمان ظهور التصميم فورًا -->
            <style>
            .lesson-hero{background:linear-gradient(180deg,rgba(var(--accent-r,37),var(--accent-g,99),var(--accent-b,235),.08) 0%,rgba(0,0,0,0) 100%),#fff;border:1px solid #e5e7eb;border-radius:16px;padding:22px 24px;margin-bottom:16px}
            .hero-inner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap}
            .lesson-title{font-size:1.5rem;font-weight:800;margin:0 0 8px;color:#0f172a}
            .subject-chip{color:#fff;margin-right:10px;padding:6px 12px;border-radius:999px;font-size:.85rem}
            .hero-meta{display:flex;flex-wrap:wrap;gap:8px}
            .meta-chip{background:#f3f4f6;border:1px solid #e5e7eb;border-radius:999px;padding:6px 10px;color:#374151;font-size:.85rem}
            .meta-chip-success{background:#ecfdf5;color:#065f46;border-color:#a7f3d0}
            .meta-chip-warn{background:#fff7ed;color:#9a3412;border-color:#fed7aa}
            .meta-chip-info{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
            .meta-chip-dark{background:#f3f4f6;color:#374151;border-color:#d1d5db}
            .hero-actions{display:flex;align-items:center;gap:10px}
            .btn-ghost{border:1px solid #e5e7eb;color:#374151;background:#fff}
            .btn-accent{background:var(--accent);color:#fff;border-color:var(--accent)}
            [style*="--accent: #2563eb"]{--accent-r:37;--accent-g:99;--accent-b:235}
            .section-title{font-weight:800;color:#0f172a}
            .section-title i{color:var(--accent);margin-left:6px}
            .question-card{border:none;box-shadow:0 4px 14px rgba(0,0,0,.06)}
            .list-group-item{border:1px solid #e9ecef}
            .list-group-item:hover{background:#f8fafc}
            </style>

    
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            @php
                $hasVideo = !empty($lesson->video_url);
                $hasContent = !empty($lesson->content);
                $hasQuestions = $lesson->questions && $lesson->questions->count() > 0;
                $hasAttachments = $lesson->attachments && count($lesson->attachments) > 0;
                $defaultTab = $hasVideo ? 'video' : ($hasContent ? 'content' : ($hasQuestions ? 'questions' : 'attachments'));
                $orderedQuestions = $hasQuestions ? $lesson->questions->sortBy(function($q){ return $q->pivot->order ?? 0; }) : collect();
            @endphp
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title section-title"><i class="fas fa-layer-group"></i> تفاصيل الدرس</h3>
                    @if($hasQuestions)
                    <a href="{{ route('lessons.questions', $lesson) }}" class="btn btn-primary btn-sm"><i class="fas fa-list"></i> إدارة الأسئلة</a>
                    @endif
                </div>
                <div class="card-body">
                    @php
                        $videoUrls = $lesson->video_urls ?? [];
                        if (empty($videoUrls) && !empty($lesson->video_url)) {
                            $videoUrls = [$lesson->video_url];
                        }
                    @endphp

                    @if(!empty($videoUrls))
                        <div class="row">
                            @foreach($videoUrls as $index => $url)
                                <div class="col-md-{{ count($videoUrls) > 1 ? '6' : '12' }} mb-4">
                                    @php
                                        $embedHtml = '';
                                        $raw = trim($url);
                                        if (stripos($raw, '<iframe') !== false) {
                                            $embedHtml = $raw;
                                        } else {
                                            $host = parse_url($raw, PHP_URL_HOST) ?? '';
                                            $path = parse_url($raw, PHP_URL_PATH) ?? '';
                                            $query = parse_url($raw, PHP_URL_QUERY) ?? '';
                                            if ($host && strpos($host, 'youtu.be') !== false) {
                                                $vid = ltrim($path, '/');
                                                if ($vid) {
                                                    $src = 'https://www.youtube.com/embed/' . $vid;
                                                    $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>';
                                                }
                                            } elseif ($host && strpos($host, 'youtube.com') !== false) {
                                                parse_str($query, $q);
                                                $vid = $q['v'] ?? '';
                                                if ($vid) {
                                                    $src = 'https://www.youtube.com/embed/' . $vid;
                                                    $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>';
                                                }
                                            } elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                                $segments = explode('/', trim($path, '/'));
                                                $vid = '';
                                                if (!empty($segments)) { $vid = end($segments); }
                                                if ($vid && preg_match('/^[0-9]+$/', $vid)) {
                                                    $src = 'https://player.vimeo.com/video/' . $vid . '?dnt=1&title=0&byline=0&portrait=0';
                                                    $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allow="autoplay; fullscreen; picture-in-picture; clipboard-write" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>';
                                                }
                                            } elseif (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $raw)) {
                                                $embedHtml = '<video controls preload="metadata"><source src="' . e($raw) . '">متصفحك لا يدعم تشغيل الفيديو</video>';
                                            }
                                        }
                                    @endphp

                                    @if($embedHtml)
                                        <style>.lesson-video-box iframe,.lesson-video-box video{width:100%;height:100%;border:0}</style>
                                        <div class="card shadow-sm h-100">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 text-muted"><i class="fas fa-video me-2"></i> فيديو {{ $index + 1 }}</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="ratio ratio-16x9 lesson-video-box">
                                                    {!! $embedHtml !!}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card shadow-sm h-100">
                                            <div class="card-body d-flex align-items-center justify-content-center">
                                                <a href="{{ $url }}" target="_blank" class="btn btn-outline-primary">
                                                    <i class="fas fa-external-link-alt me-2"></i> مشاهدة الفيديو {{ $index + 1 }}
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($hasContent)
                        <h5 class="section-title"><i class="fas fa-align-left"></i> المحتوى</h5>
                        <div class="lesson-content mb-3">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    @endif

                    @if($hasQuestions)
                        <h5 class="section-title"><i class="fas fa-question-circle"></i> الأسئلة</h5>
                        <div class="table-responsive mb-3">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="width:60px">#</th>
                                        <th>نص السؤال</th>
                                        <th style="width:100px">النقاط</th>
                                        <th style="width:100px">الحالة</th>
                                        <th style="width:140px">النوع</th>
                                        <th style="width:140px">الصعوبة</th>
                                        <th style="width:80px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderedQuestions as $index => $question)
                                        @php
                                            $type = $question->type ?? $question->question_type ?? null;
                                            $difficulty = $question->difficulty_level ?? null;
                                            $orderNumber = $question->pivot->order ?? ($index + 1);
                                            $points = $question->pivot->points ?? ($question->marks ?? 1);
                                            $isRequired = optional($question->pivot)->is_required;
                                            $text = $question->question_text ?? $question->title ?? 'سؤال';
                                        @endphp
                                        <tr>
                                            <td><span class="badge badge-primary badge-pill">#{{ $orderNumber }}</span></td>
                                            <td>{{ Str::limit($text, 140) }}</td>
                                            <td><span class="badge badge-info badge-pill">{{ $points }}</span></td>
                                            <td>
                                                @if($isRequired)
                                                    <span class="badge badge-danger badge-pill">إلزامي</span>
                                                @else
                                                    <span class="badge badge-secondary badge-pill">اختياري</span>
                                                @endif
                                            </td>
                                            <td>{{ $type ?: '-' }}</td>
                                            <td>{{ $difficulty ?: '-' }}</td>
                                            <td>
                                                <a href="{{ route('questions.show', $question) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> فتح
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if($hasAttachments)
                        <h5 class="section-title"><i class="fas fa-paperclip"></i> المرفقات</h5>
                        <div class="list-group">
                            @foreach($lesson->attachments as $index => $attachment)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-file"></i>
                                        {{ is_string($attachment) ? basename($attachment) : (is_array($attachment) && isset($attachment['name']) ? $attachment['name'] : 'ملف مرفق') }}
                                    </div>
                                    <div>
                                        @php
                                            $path = is_string($attachment) ? $attachment : ($attachment['path'] ?? ($attachment['url'] ?? null));
                                        @endphp
                                        @if($path)
                                            <a href="{{ Str::startsWith($path, ['http://','https://']) ? $path : asset('storage/' . $path) }}" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i> تحميل
                                            </a>
                                        @else
                                            <span class="btn btn-sm btn-secondary" title="مسار المرفق غير متوفر" disabled>غير متوفر</span>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeAttachment({{ $lesson->id }}, {{ $index }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- تم دمج محتوى الدرس في بطاقة التبويبات أعلاه -->
        
        <!-- الفيديو والمرفقات -->
        <div class="col-md-{{ $lesson->content ? '4' : '12' }}">

            
            <!-- تم دمج قسم المرفقات في بطاقة التبويبات أعلاه -->

    
            <!-- تم دمج قسم الأسئلة في بطاقة التبويبات أعلاه -->
                </div>
            </div>
        </div>
    
    <!-- دروس أخرى من نفس المادة -->
    @if($relatedLessons && $relatedLessons->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">دروس أخرى من نفس المادة</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($relatedLessons as $relatedLesson)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $relatedLesson->title }}</h5>
                                            @if($relatedLesson->description)
                                                <p class="card-text">{{ Str::limit($relatedLesson->description, 100) }}</p>
                                            @endif
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock"></i> {{ $relatedLesson->formatted_duration ?? 'غير محدد' }}
                                                </small>
                                                <a href="{{ route('lessons.show', $relatedLesson) }}" class="btn btn-sm btn-primary">
                                                    عرض
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.lesson-content {
    line-height: 1.8;
    font-size: 16px;
}

.info-box {
    margin-bottom: 15px;
}

.small-box {
    border-radius: 10px;
    margin-bottom: 10px;
}

.embed-responsive {
    margin-bottom: 15px;
}

/* هيدر حديث لصفحة الدرس */
.lesson-header-card .card-header {
    background: #f8fafc;
    color: #111827;
    border-radius: 10px 10px 0 0;
    border-bottom: 1px solid #e5e7eb;
    padding: 16px 20px;
}
.lesson-header-card .card-title { color: #111827; }
.lesson-header-card .card-tools .btn { color: #374151; border-color: #d1d5db; }
.lesson-header-card .card-tools .btn:hover { background: #f3f4f6; }
.subject-chip {
    color: #fff;
    margin-right: 8px;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 0.85rem;
}

/* بطاقات معلومات صغيرة كشرائح */
.info-box {
    border-radius: 12px;
    border: 1px solid #e9ecef;
    box-shadow: 0 4px 12px rgba(0,0,0,.04);
    background: #fff;
}

/* تحسين قائمة المرفقات */
.list-group-item {
    border: 1px solid #e9ecef;
}
.list-group-item:hover {
    background: #f8fafc;
}

/* عنوان القسم */
.section-title {
    font-weight: 700;
    color: #0f172a;
}
.section-title i { color: #2563eb; margin-left: 6px; }

/* تعديلات إضافية للبطاقات لتصبح أخف */
.question-card {
    border: none;
    box-shadow: 0 4px 14px rgba(0,0,0,.06);
}

/* تحسين واجهة قسم أسئلة الدرس */
.question-card {
    border: 1px solid #e9ecef;
    transition: transform .2s ease, box-shadow .2s ease;
}
.question-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0,0,0,.08);
}
.question-order-badge {
    font-weight: 600;
}
.question-meta .badge {
    margin-left: 6px;
}
.question-text {
    font-size: 15px;
    line-height: 1.7;
    color: #333;
    min-height: 48px;
}
.card-footer .btn {
    padding: 4px 10px;
}
.badge-pill {
    border-radius: 10rem;
}

@media (max-width: 576px) {
    .question-text {
        font-size: 14px;
    }
}
</style>
@endpush

@push('scripts')
<script>
    // حذف مرفق (باستخدام نموذج تقليدي ليتوافق مع إعادة التوجيه من الخادم)
    function removeAttachment(lessonId, attachmentIndex) {
        if (confirm('هل أنت متأكد من حذف هذا المرفق؟')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/lessons/${lessonId}/attachments/${attachmentIndex}`;

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            form.appendChild(tokenInput);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endpush

@push('styles')
<style>
/* هيدر احترافي */
.lesson-hero {
    background: linear-gradient(180deg, rgba( var(--accent-r, 37), var(--accent-g, 99), var(--accent-b, 235), .08 ) 0%, rgba(0,0,0,0) 100%), #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 22px 24px;
    margin-bottom: 16px;
}
.lesson-hero .hero-inner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; }
.lesson-title { font-size: 1.5rem; font-weight: 800; margin: 0 0 8px; color: #0f172a; }
.subject-chip { color: #fff; margin-right: 10px; padding: 6px 12px; border-radius: 999px; font-size: .85rem; }
.hero-meta { display: flex; flex-wrap: wrap; gap: 8px; }
.meta-chip { background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 999px; padding: 6px 10px; color: #374151; font-size: .85rem; }
.meta-chip-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
.meta-chip-warn { background: #fff7ed; color: #9a3412; border-color: #fed7aa; }
.meta-chip-info { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.meta-chip-dark { background: #f3f4f6; color: #374151; border-color: #d1d5db; }
.hero-actions { display: flex; align-items: center; gap: 10px; }
.btn-ghost { border: 1px solid #e5e7eb; color: #374151; background: #fff; }
.btn-accent { background: var(--accent); color: #fff; border-color: var(--accent); }

/* استخراج قيم RGB من اللون لطبقة التدرج (fallback ثابت) */
[style*="--accent: #2563eb"] { --accent-r: 37; --accent-g: 99; --accent-b: 235; }

/* تحسين القسم العام */
.card { border-radius: 12px; }
.card-body { padding: 18px; }

/* ضبط أزرار داخل الهيدر */
.lesson-hero .btn { padding: 6px 12px; border-radius: 10px; }
.lesson-hero .btn:hover { box-shadow: 0 6px 16px rgba(0,0,0,.08); }

/* تحسين بطاقات الأسئلة (موجود مسبقًا) */
.question-card { border: none; box-shadow: 0 4px 14px rgba(0,0,0,.06); }
.section-title { font-weight: 800; color: #0f172a; }
.section-title i { color: var(--accent); margin-left: 6px; }

@media (max-width: 576px) { .hero-inner { flex-direction: column; align-items: flex-start; gap: 12px; } }
</style>
@endpush
