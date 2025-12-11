@extends('student.master')
@section('title', 'الاختبارات')
@section('content')
<section class="team-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">الاختبارات</h2>
                    <p class="section-title__text">الاختبارات المتاحة ضمن دوراتك</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-file-alt me-2"></i> قائمة الاختبارات</h4>
                        <span class="badge bg-primary">{{ $lessons->total() }} اختبار</span>
                    </div>
                    <div class="card-body">
                        @if($lessons->isEmpty())
                            <div class="alert alert-info">لا توجد اختبارات متاحة حالياً.</div>
                        @else
                            <div class="row row-cols-1 row-cols-md-2 g-3">
                                @foreach($lessons as $lesson)
                                    @php
                                        $statusCompleted = in_array($lesson->id, $answeredLessonIds);
                                        $statusClass = $statusCompleted ? 'bg-success' : 'bg-warning';
                                        $statusText = $statusCompleted ? 'مكتمل جزئياً/كلياً' : 'قيد الانتظار';
                                        $qCount = (int)($questionCounts[$lesson->id] ?? 0);
                                    @endphp
                                    <div class="col">
                                        <div class="card sidebar__single sidebar__category h-100 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="fw-bold sidebar__title"><i class="fas fa-book-open me-2"></i> {{ $lesson->title }}</div>
                                                <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-2">
                                                    <span class="text-muted">المادة:</span>
                                                    <span class="fw-semibold">{{ optional($lesson->course)->name }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="text-muted">عدد الأسئلة:</span>
                                                    <span class="fw-semibold">{{ $qCount }}</span>
                                                </div>
                                            </div>
                                            <div class="card-footer d-flex justify-content-end gap-2">
                                                <a class="btn btn-sm thm-btn" style="gap:0px;" href="{{ route('student.quiz.show', $lesson->id) }}"><i class="fas fa-play me-1"></i> بدء الاختبار</a>
                                                <a class="btn btn-sm thm-btn" style="background:blue; gap:0px;" href="{{ route('lesson', $lesson->id) }}"><i class="fas fa-eye me-1"></i> عرض الدرس</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                {{ $lessons->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
