@extends('student.master')
@section('title', 'اختباراتي')
@section('content')
<section class="team-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">واجباتي</h2>
                    <p class="section-title__text">محاولات الاختبارات الخاصة بك</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar -->
            <!-- <div class="col-lg-3">
                <div class="c sidebar__category">
                    <div class="sidebar__title-box d-flex align-items-center">
 
                        <h3 class="sidebar__title mb-0">الـــدروس</h3>
                    </div>
                    <ul class="sidebar__category-list list-unstyled mt-3">
                    </ul>
                </div>
            </div> -->

            <!-- Main Content -->
            <div class="col-lg-">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-clipboard-list me-2"></i> نتائج الاختبارات</h4>
                        <span class="badge bg-primary">{{ $attempts->total() }} محاولة</span>
                    </div>
                    <div class="card-body">
                        @if($attempts->isEmpty())
                            <div class="alert alert-info">لا توجد محاولات اختبارات محفوظة بعد.</div>
                        @else
                            <div class="row row-cols-1 row-cols-md-2 g-3">
                                @foreach($attempts as $attempt)
                                    @php
                                        $pct = (int) ($attempt->percentage ?? 0);
                                        $progressClass = $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <div class="col">
                                        <div class="card sidebar__single sidebar__category h-100 shadow-sm">
                                            <div class=" d-flex justify-content-between align-items-center">
                                                <div class="fw-bold sidebar__title"><i class="fas fa-book-open me-2"></i> {{ optional($attempt->lesson)->title ?? 'درس' }}</div>
                                                <span class="badge {{ $progressClass }}">{{ $pct }}%</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-2">
                                                    <span class="text-muted">النتيجة:</span>
                                                    <span class="fw-semibold">{{ (int) $attempt->score }} / {{ (int) $attempt->max_score }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="text-muted">صحيحة / الإجمالي:</span>
                                                    <span class="fw-semibold">{{ (int) $attempt->correct_answers }} / {{ (int) $attempt->total_questions }}</span>
                                                </div>
                                                <div class="progress mb-3" style="height: 8px;">
                                                    <div class="progress-bar {{ $progressClass }}" role="progressbar" style="width: {{ $pct }}%;" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <small class="text-muted"><i class="far fa-clock me-1"></i> {{ optional($attempt->attempted_at)->format('Y-m-d H:i') }}</small>
                                            </div>
                                            <div class="card-footer d-flex justify-content-end gap-2">
                                                <a class="btn btn-sm thm-btn " style="gap: 0px;" href="{{ route('student.quiz.show', optional($attempt->lesson)->id) }}"><i class="fas fa-file-alt me-1"></i> الدخول للاختبار </a>
                                                <a class="btn btn-sm thm-btn" style="background:blue; gap: 0px;" href="{{ route('lesson', optional($attempt->lesson)->id) }}"><i class="fas fa-eye me-1"></i> عرض الدرس </a>
                                                <form method="POST" action="{{ route('student.quizzes.delete', $attempt->id) }}" onsubmit="return confirm('تأكيد حذف هذه المحاولة؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> حذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-3">
                                {{ $attempts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
