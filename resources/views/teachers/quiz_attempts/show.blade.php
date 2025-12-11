@extends('layouts.master')

@section('title', 'نتيجة اختبار الطالب')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-line text-success me-2"></i>
            نتيجة اختبار الطالب
        </h2>
        <div>
            <a href="{{ route('teacher.quiz.attempts') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-user me-2"></i> معلومات عامة</div>
                <div class="card-body">
                    <div class="mb-2"><strong>الطالب:</strong> {{ optional($attempt->student)->name }}</div>
                    <div class="mb-2"><strong>الدورة:</strong> {{ optional(optional($attempt->lesson)->course)->name }}</div>
                    <div class="mb-2"><strong>الدرس:</strong> {{ optional($attempt->lesson)->title }}</div>
                    <div class="mb-2"><strong>التاريخ:</strong> {{ optional($attempt->attempted_at)->format('Y-m-d H:i') }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-percentage me-2"></i> النتيجة</div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="display-6">{{ (int)$attempt->score }} / {{ (int)$attempt->max_score }}</div>
                            <div class="text-muted">النتيجة</div>
                        </div>
                        <div class="col-6">
                            @php($pct = (int)($attempt->percentage ?? 0))
                            <div class="display-6">{{ $pct }}%</div>
                            <div class="text-muted">النسبة</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h5">{{ (int)$attempt->correct_answers }} / {{ (int)$attempt->total_questions }}</div>
                            <div class="text-muted">عدد الصحيحة/الإجمالي</div>
                        </div>
                        <div class="col-6">
                            <a class="btn btn-outline-secondary" target="_blank" href="{{ route('teacher.quiz.attempts.export.print', ['lesson_id' => $attempt->lesson_id, 'search' => optional($attempt->student)->name]) }}">
                                <i class="fas fa-file-pdf"></i> طباعة تقرير
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header"><i class="fas fa-list-ol me-2"></i> تفاصيل الإجابات</div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width:60%">السؤال</th>
                        <th>إجابة الطالب</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($answers as $ans)
                        <tr>
                            <td>
                                <div><strong>{{ optional($ans->question)->name ?? optional($ans->question)->question_text_en }}</strong></div>
                                <div class="text-muted">{{ optional($ans->question)->question_text ?? optional($ans->question)->question_text_en }}</div>
                            </td>
                            <td>
                                @if($ans->option)
                                    {{ $ans->option->option_text ?? $ans->option->option_text_en }}
                                @else
                                    {{ $ans->answer_text }}
                                @endif
                            </td>
                            <td>
                                @if($ans->is_correct)
                                    <span class="badge bg-success">صحيحة</span>
                                @else
                                    <span class="badge bg-danger">خاطئة</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">لا توجد تفاصيل إجابات لهذه المحاولة.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
