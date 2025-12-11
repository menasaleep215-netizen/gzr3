@extends('layouts.master')

@section('title', 'اختبارات الطلاب')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-clipboard-list text-primary me-2"></i>
            اختبارات الطلاب
        </h2>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-filter me-2"></i> فلاتر</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('teacher.quiz.attempts') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">الدورة</label>
                        <select name="course_id" class="form-select">
                            <option value="">الكل</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الدرس</label>
                        <select name="lesson_id" class="form-select">
                            <option value="">الكل</option>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" {{ request('lesson_id') == $lesson->id ? 'selected' : '' }}>{{ $lesson->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">بحث باسم الطالب</label>
                        <input type="text" name="search" class="form-control" placeholder="مثال: أحمد" value="{{ request('search') }}" />
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                        <a href="{{ route('teacher.quiz.attempts') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i> محاولات الاختبار</h5>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('zoom-lectures.create', ['course_id' => request('course_id')]) }}">
                    <i class="fas fa-video"></i> إنشاء اجتماع
                </a>
                <a class="btn btn-sm btn-outline-dark" href="{{ route('zoom-lectures.create', ['course_id' => request('course_id'), 'manual_mode' => 1]) }}">
                    <i class="fas fa-link"></i> اجتماع يدوي
                </a>
                <span class="badge bg-primary">{{ $attempts->total() }} محاولة</span>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('teacher.quiz.attempts.export.csv', request()->query()) }}">
                    <i class="fas fa-file-csv"></i> CSV
                </a>
                <a class="btn btn-sm btn-outline-secondary" target="_blank" href="{{ route('teacher.quiz.attempts.export.print', request()->query()) }}">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الدورة</th>
                        <th>الدرس</th>
                        <th>النتيجة</th>
                        <th>نسبة النجاح</th>
                        <th>التاريخ</th>
                        <th class="text-end">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        <tr>
                            <td>{{ optional($attempt->student)->name }}</td>
                            <td>{{ data_get($attempt, 'lesson.course.name') ?? data_get($attempt, 'lesson.course.name_en') }}</td>
                            <td>{{ optional($attempt->lesson)->title }}</td>
                            <td>{{ (int) $attempt->score }} / {{ (int) $attempt->max_score }}</td>
                            <td>
                                @php($pct = (int)($attempt->percentage ?? 0))
                                <span class="badge {{ $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger') }}">{{ $pct }}%</span>
                            </td>
                            <td>
                                @php($dt = $attempt->attempted_at)
                                {{ $dt ? $dt->format('Y-m-d h:i') : '' }}
                                {{ $dt ? ($dt->format('A') === 'AM' ? 'ص' : 'م') : '' }}
                            </td>
                            <td class="text-end">
                                <!-- @if($attempt->lesson)
                                    <a href="{{ route('lessons.show', $attempt->lesson->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> عرض الدرس
                                    </a>
                                    <a href="{{ route('lessons.quiz.preview', $attempt->lesson->id) }}" class="btn btn-sm btn-outline-dark">
                                        <i class="fas fa-spell-check"></i> معاينة الاختبار
                                    </a>
                                @endif -->
                                <a href="{{ route('teacher.quiz.attempts.show', $attempt->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-chart-line"></i> عرض النتيجة
                                </a>
                                @php($courseId = data_get($attempt, 'lesson.course.id'))
                                <a href="{{ route('zoom-lectures.create', ['course_id' => $courseId]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-video"></i> إنشاء اجتماع
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">لا توجد محاولات حتى الآن.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $attempts->links() }}
        </div>
    </div>
</div>
@endsection
