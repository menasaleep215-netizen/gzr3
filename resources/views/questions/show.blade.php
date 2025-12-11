@extends('layouts.master')

@section('title', 'تفاصيل السؤال')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-question-circle me-2"></i> تفاصيل السؤال</h3>
                    <div>
                        <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> رجوع
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- ملخص -->
                    <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
                        <span class="badge bg-info text-dark">الاسم: {{ $question->name }}</span>
                        <span class="badge bg-info text-dark">النوع: {{ $question->type_text ?? $question->type }}</span>
                        @if(!empty($question->difficulty_level))
                            <span class="badge bg-warning text-dark">الصعوبة: {{ $question->difficulty_text ?? $question->difficulty_level }}</span>
                        @endif
                        @if(!is_null($question->points))
                            <span class="badge bg-dark text-white">النقاط: {{ $question->points }}</span>
                        @endif
                        @if(optional($question->subject)->name)
                            <span class="badge bg-success">المادة: {{ optional($question->subject)->name }}</span>
                        @endif
                        @if(optional($question->educationalStage)->name)
                            <span class="badge bg-secondary">المرحلة: {{ optional($question->educationalStage)->name }}</span>
                        @endif
                        @if(optional($question->schoolClass)->name)
                            <span class="badge bg-secondary">الصف: {{ optional($question->schoolClass)->name }}</span>
                        @endif
                        @if(optional($question->lesson)->title)
                            <span class="badge bg-primary">الدرس: {{ optional($question->lesson)->title }}</span>
                        @endif
                        @if(optional($question->bankFolder)->name)
                            <span class="badge bg-light text-dark">المجلد: {{ optional($question->bankFolder)->name }}</span>
                        @endif
                        <span class="badge {{ $question->is_active ? 'bg-success' : 'bg-danger' }}">{{ $question->is_active ? 'نشط' : 'غير نشط' }}</span>
                    </div>

                    @if(optional($question->creator)->name)
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-user me-1"></i> المنشئ: {{ optional($question->creator)->name }} | <i class="far fa-clock ms-2 me-1"></i> أنشئ: {{ $question->created_at?->format('Y-m-d H:i') }} | آخر تعديل: {{ $question->updated_at?->format('Y-m-d H:i') }}</small>
                        </div>
                    @endif

                    <!-- نص السؤال -->
                    <div class="mb-4">
                        <h5 class="mb-2"><i class="fas fa-align-left me-1"></i> نص السؤال</h5>
                        <div class="p-3 bg-light rounded border">{!! $question->question_text !!}</div>
                    </div>

                    @if(!empty($question->question_text_en))
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-language me-1"></i> نص السؤال (English)</h5>
                            <div class="p-3 bg-light rounded border">{!! $question->question_text_en !!}</div>
                        </div>
                    @endif

                    <!-- الخيارات -->
                    @if(in_array($question->type, ['multiple_choice','true_false']) && $question->options && $question->options->count())
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-list-check me-1"></i> خيارات السؤال</h5>
                            @foreach($question->options as $option)
                                <div class="d-flex justify-content-between align-items-center p-2 border rounded mb-2">
                                    <div>
                                        <strong>{{ $option->option_text }}</strong>
                                        @if(!empty($option->option_text_en))
                                            <div class="text-muted small">{{ $option->option_text_en }}</div>
                                        @endif
                                    </div>
                                    @if($option->is_correct)
                                        <span class="badge bg-success"><i class="fas fa-check"></i> صحيح</span>
                                    @else
                                        <span class="badge bg-light text-dark"><i class="far fa-circle"></i></span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- التفسير -->
                    @if(!empty($question->explanation))
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-lightbulb me-1"></i> التفسير</h5>
                            <div class="p-3 bg-light rounded border">{{ $question->explanation }}</div>
                        </div>
                    @endif

                    @if(!empty($question->explanation_en))
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-lightbulb me-1"></i> Explanation (English)</h5>
                            <div class="p-3 bg-light rounded border">{{ $question->explanation_en }}</div>
                        </div>
                    @endif

                    <!-- صورة السؤال -->
                    @if($question->image)
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-image me-1"></i> صورة السؤال</h5>
                            <img src="{{ asset('storage/' . $question->image) }}" alt="صورة السؤال" class="img-fluid rounded border" style="max-width: 500px;">
                        </div>
                    @endif

                    <!-- توضيح الإجابة الصحيحة -->
                    @if(!empty($question->correct_answer_image))
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-check-circle me-1"></i> توضيح الإجابة الصحيحة</h5>
                            @if(\Illuminate\Support\Str::contains($question->correct_answer_image, ['<p', '<div', '<img', '<span']))
                                <div class="p-3 bg-light rounded border ck-content">
                                    {!! $question->correct_answer_image !!}
                                </div>
                            @else
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($question->correct_answer_image) }}" alt="صورة الإجابة الصحيحة" class="img-fluid rounded border" style="max-width: 500px;">
                            @endif
                        </div>
                    @endif

                    <!-- الفيديو -->
                    @php
                        $videoLink = $question->video_url;
                        $embedHtml = '';
                        if ($videoLink) {
                            $raw = trim($videoLink);
                            if (stripos($raw, '<iframe') !== false) {
                                $embedHtml = $raw;
                            } else {
                                $host = parse_url($raw, PHP_URL_HOST) ?? '';
                                $path = parse_url($raw, PHP_URL_PATH) ?? '';
                                $query = parse_url($raw, PHP_URL_QUERY) ?? '';
                                if ($host && strpos($host, 'youtu.be') !== false) {
                                    $vid = ltrim($path, '/');
                                    if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'youtube.com') !== false) {
                                    parse_str($query, $q); $vid = $q['v'] ?? ''; if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                    $segments = explode('/', trim($path, '/')); $vid = !empty($segments) ? end($segments) : ''; if ($vid && preg_match('/^[0-9]+$/', $vid)) { $src = 'https://player.vimeo.com/video/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allowfullscreen></iframe>'; }
                                } else {
                                    // Fallback for other URLs
                                    $embedHtml = '<iframe src="' . e($raw) . '" title="Video" allowfullscreen></iframe>';
                                }
                            }
                        }
                    @endphp
                    
                    @if(!empty($embedHtml))
                        <div class="mb-4">
                            <h5 class="mb-2"><i class="fas fa-play-circle me-1"></i> فيديو مرتبط</h5>
                            <div class="ratio ratio-16x9">
                                {!! $embedHtml !!}
                            </div>
                        </div>
                    @endif

                    <!-- ملاحظات الطلاب (للأستاذ) -->
                    @if(isset($question->studentNotes) && $question->studentNotes->count())
                        <div class="mb-2">
                            <h5 class="mb-2"><i class="fas fa-comments me-1"></i> ملاحظات الطلاب</h5>
                            <ul class="list-group">
                                @foreach($question->studentNotes as $note)
                                    @php($isUnread = isset($unreadNoteIds) && $unreadNoteIds->contains($note->id))
                                    <li class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong class="d-block mb-1">{{ optional($note->student)->name ?? 'طالب' }}</strong>
                                                <small class="text-muted">{{ $note->created_at->format('Y-m-d h:i a') }}</small>
                                                @if($isUnread)
                                                    <span class="badge bg-warning text-dark ms-2">غير مقروء</span>
                                                @endif
                                            </div>
                                            <a href="{{ route('question-notes.show', $note->id) }}" class="btn btn-sm btn-outline-primary">
                                                فتح المحادثة
                                            </a>
                                        </div>
                                        <div class="mt-2">{{ $note->content }}</div>
                                        @if(!empty($note->image_path))
                                            <div class="mt-2">
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($note->image_path) }}" alt="صورة الملاحظة" class="img-thumbnail" style="max-width: 180px;">
                                            </div>
                                        @endif
                                        @if(!empty($note->replies_count))
                                            <div class="mt-2"><span class="badge bg-info text-dark">ردود: {{ $note->replies_count }}</span></div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
 </div>
@endsection