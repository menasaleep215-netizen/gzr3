@extends('student.master')

@section('title', 'نتيجة الاختبار: ' . $lesson->title)

@section('styles')
<style>
    .sidebar__single {
        margin-bottom: 25px;
        border: 1px solid #eee;
        border-radius: 8px;
        background: #fff;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    .sidebar__title-box {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .sidebar__title-icon {
        margin-left: 10px;
    }

    .sidebar__title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        margin: 0;
    }

    .score-box {
        background: #f1f9f4;
        border: 2px solid #4CAF50;
        padding: 15px;
        text-align: center;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: bold;
        color: #2e7d32;
    }

    .question-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        background-color: #fafafa;
    }

    .question-text {
        font-weight: 600;
        margin-bottom: 10px;
    }

    .option {
        padding: 8px 12px;
        border-radius: 5px;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    .option.correct {
        background-color: #d4edda;
        border: 1px solid #28a745;
    }

    .option.wrong {
        background-color: #f8d7da;
        border: 1px solid #dc3545;
    }

    .thm-btn {
        display: inline-block;
        margin: 5px;
        padding: 10px 20px;
        border-radius: 5px;
        background: #4CAF50;
        color: #fff;
        font-weight: bold;
        transition: 0.3s;
    }

    .thm-btn:hover {
        background: #43a047;
        text-decoration: none;
        color: #fff;
    }

    .thm-btn-two {
        display: inline-block;
        margin: 5px;
        padding: 10px 20px;
        border-radius: 5px;
        background: #f1f1f1;
        color: #333;
        font-weight: bold;
        transition: 0.3s;
    }

    .thm-btn-two:hover {
        background: #e0e0e0;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="sidebar">
            <div class="sidebar__single sidebar__category">
                <div class="sidebar__title-box">
                    <div class="sidebar__title-icon">
                        <img src="/assets/images/icon/sidebar-title-icon.png" alt="">
                    </div>
                    <h3 class="sidebar__title">📊 نتيجة الاختبار</h3>
                </div>

                <div class="score-box mb-3">
                    النقاط: {{ $score }} / {{ $maxScore }} | النسبة: {{ $percentage }}%
                </div>

                <ul class="list-group mb-4">
                    <li class="list-group-item d-flex justify-content-between">
                        عدد الأسئلة <span>{{ $totalQuestions }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        الإجابات الصحيحة <span>{{ $correctAnswers }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        الإجابات الخاطئة <span>{{ $totalQuestions - $correctAnswers }}</span>
                    </li>
                </ul>
            </div>
            </div>
            <!-- نتيجة الاختبار -->


            <div class="sidebar">
            </div>

            <!-- تفاصيل الأسئلة -->
            <div class="sidebar__single sidebar__category">
                <div class="sidebar__title-box">
                    <div class="sidebar__title-icon">
                        <img src="/assets/images/icon/sidebar-title-icon.png" alt="">
                    </div>
                    <h3 class="sidebar__title">📖 تفاصيل الأسئلة</h3>
                </div>

                @foreach($questions as $index => $question)
                    @php
                        $userAnswerId = $userAnswers[$question->id] ?? null;
                    @endphp
                    <div class="question-card">
                        <p class="question-text">السؤال {{ $index + 1 }}: {!! $question->question_text !!}</p>
                        <span class="badge bg-info text-dark" style="margin-bottom:5px; display:block;">الاسم: {{ $question->name }}</span>
                        <div>
                            @foreach($question->options as $option)
                                @php
                                    $optionClass = '';
                                    if($option->is_correct) $optionClass = 'correct';
                                    elseif($option->id == $userAnswerId) $optionClass = 'wrong';
                                @endphp
                                <div class="option {{ $optionClass }}">
                                    <span class="label">{{ chr(65 + $loop->index) }}.</span> {{ $option->option_text }}
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-2">
                            <strong>إجابتك:</strong> 
                            @if($userAnswerId)
                                {{ $question->options->firstWhere('id', $userAnswerId)->option_text }}
                            @else
                                لم تجب
                            @endif
                        </p>
                        <p>
                            <strong>الإجابة الصحيحة:</strong> 
                            {{ $question->options->firstWhere('is_correct', 1)->option_text }}
                        </p>

                        {{-- عرض الفيديو حسب خيار الظهور وحالة الإجابة --}}
                        @if($question->video_url)
                            @php
                                $correctOption = $question->options->firstWhere('is_correct', 1);
                                $isCorrect = $correctOption && $userAnswerId && ($userAnswerId == $correctOption->id);
                                $visibility = $question->video_visibility ?? 'always';
                                $showVideo = ($visibility === 'always') || ($visibility === 'on_correct' && $isCorrect) || ($visibility === 'on_wrong' && !$isCorrect);
                                $url = trim($question->video_url);
                                $host = parse_url($url, PHP_URL_HOST) ?? '';
                                $path = parse_url($url, PHP_URL_PATH) ?? '';
                                $query = parse_url($url, PHP_URL_QUERY) ?? '';
                                $embedHtml = '';
                                if (strpos($url, '<iframe') !== false) {
                                    if (strpos($url, 'youtube.com') !== false || strpos($url, 'vimeo.com') !== false || strpos($url, 'player.vimeo.com') !== false) {
                                        $embedHtml = $url;
                                    }
                                } elseif ($host && strpos($host, 'youtu.be') !== false) {
                                    $vid = ltrim($path, '/');
                                    if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'youtube.com') !== false) {
                                    parse_str($query, $q); $vid = $q['v'] ?? ''; if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                    $segments = explode('/', trim($path, '/')); $vid = !empty($segments) ? end($segments) : ''; if ($vid && preg_match('/^[0-9]+$/', $vid)) { $src = 'https://player.vimeo.com/video/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" allowfullscreen></iframe>'; }
                                }
                            @endphp
                            @if($showVideo && $embedHtml)
                                <div class="mt-3">
                                    <h6>🎥 فيديو توضيحي</h6>
                                    <div class="video-wrapper" style="max-width: 900px; margin: 0 auto;">
                                        <div class="ratio ratio-16x9" style="position: relative; width: 100%; height: 0; padding-bottom: 56.25%;">
                                            <iframe src="{{ (function() use ($embedHtml) { preg_match('/src\=\"([^\"]+)\"/', $embedHtml, $m); return $m[1] ?? ''; })() }}" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(!empty($question->correct_answer_image))
                            <div class="mt-3">
                                <h6><i class="fas fa-image me-1"></i> توضيح الإجابة الصحيحة</h6>
                                @if(\Illuminate\Support\Str::contains($question->correct_answer_image, ['<p', '<div', '<img', '<span']))
                                    <div class="ck-content">
                                        {!! $question->correct_answer_image !!}
                                    </div>
                                @else
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($question->correct_answer_image) }}" alt="صورة الإجابة الصحيحة" class="img-fluid rounded shadow-sm" style="max-width: 700px;">
                                @endif
                            </div>
                        @endif
                    </div>
                    <hr>
                @endforeach
            </div>

            <!-- أزرار -->
            <div class="text-center mt-4">
                <a href="{{ route('lesson', $lesson->id) }}" class="thm-btn">⬅ العودة للدرس</a>
                <a href="{{ route('student.dashboard') }}" class="thm-btn-two">🏠 الرئيسية</a>
            </div>

        </div>
    </div>
</div>
@endsection
