@extends('student.master')
@section('title', 'الملاحظات العامة')
@section('content')
<section class="team-page">
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">الملاحظات العامة</h2>
                    <p class="section-title__text">ملاحظات عامة من جميع الطلاب</p>
                </div>
            </div>
        </div>

        @if(isset($notesByQuestion) && $notesByQuestion->count())
            @foreach($notesByQuestion as $questionId => $notes)
                @php($first = $notes->first())
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">السؤال #{{ $questionId }}</h5>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags(optional($first->question)->question_text), 120) }}</small>
                        </div>
                        @if($first && $first->question)
                            <a href="{{ route('student.questions.show', $first->question->id) }}#public-notes" class="btn btn-outline-primary btn-sm">
                                عرض السؤال
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach($notes as $note)
                                @php($avatar = $note->student && $note->student->photo ? \Illuminate\Support\Facades\Storage::url($note->student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg'))
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="{{ $avatar }}" alt="صورة الطالب" class="me-2" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                                            <div>
                                                <strong class="d-block mb-0">{{ optional($note->student)->name ?? 'طالب' }}</strong>
                                                @php($ampm = $note->created_at->format('A') === 'AM' ? 'ص' : 'م')
                                                <small class="text-muted">{{ $note->created_at->format('Y-m-d h:i') }} {{ $ampm }}</small>
                                            </div>
                                        </div>
                                        <div>{{ $note->content }}</div>
                                        @if($note->image_path)
                                            <div class="mt-2">
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($note->image_path) }}" alt="صورة الملاحظة" style="max-width: 160px; border-radius: 6px;">
                                            </div>
                                        @endif
                                        <div class="mt-2">
                                            <span class="badge bg-success">عامة</span>
                                        </div>
                                    </div>
                                    <div class="ms-3 d-flex align-items-center gap-2">
                                        <a href="{{ route('question-notes.show', $note->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-comments"></i> الردود ({{ $note->replies_count ?? $note->replies()->count() }})
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info">لا توجد ملاحظات عامة حالياً.</div>
        @endif
    </div>
</section>
@endsection