@extends('layouts.master')
@section('title', 'تفاصيل المحاضرة')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('zoom-lectures.index') }}">المحاضرات المباشرة</a></li>
                @if($zoomLecture->course)
                    <li class="breadcrumb-item"><a href="{{ route('zoom-lectures.index', ['course_id' => $zoomLecture->course_id]) }}">{{ $zoomLecture->course->name }}</a></li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $zoomLecture->title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        @if($zoomLecture->platform === 'zoom')
                            <span class="badge bg-primary"><i class="bi bi-camera-video me-1"></i> زووم</span>
                        @else
                            <span class="badge bg-info text-dark"><i class="bi bi-microsoft me-1"></i> تيمز</span>
                        @endif
                        <h4 class="mb-0">{{ $zoomLecture->title }}</h4>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($zoomLecture->join_url)
                            <a href="{{ $zoomLecture->join_url }}" target="_blank" class="btn btn-success">
                                <i class="bi bi-box-arrow-up-right me-1"></i> فتح الاجتماع
                            </a>
                        @endif
                        <a href="{{ route('zoom-lectures.edit', $zoomLecture) }}" class="btn btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> تعديل
                        </a>
                        <form action="{{ route('zoom-lectures.destroy', $zoomLecture) }}" method="POST" class="d-inline" onsubmit="return confirm('تأكيد حذف المحاضرة؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i> حذف
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded d-flex flex-column gap-1">
                                <div class="fw-bold"><i class="bi bi-calendar-event me-1"></i> تاريخ البداية</div>
                                <div>{{ optional($zoomLecture->starts_at)->format('Y-m-d H:i') ?: '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded d-flex flex-column gap-1">
                                <div class="fw-bold"><i class="bi bi-hourglass-split me-1"></i> المدة</div>
                                <div>{{ $zoomLecture->duration ? $zoomLecture->duration . ' دقيقة' : 'غير محددة' }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded d-flex flex-column gap-1">
                                <div class="fw-bold"><i class="bi bi-check2-circle me-1"></i> الحالة</div>
                                <div>{!! $zoomLecture->is_published ? '<span class="badge bg-success">منشورة</span>' : '<span class="badge bg-secondary">مسودة</span>' !!}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded d-flex flex-column gap-1">
                                <div class="fw-bold"><i class="bi bi-book me-1"></i> الدورة</div>
                                <div>{{ optional($zoomLecture->course)->name ?: '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-2">
                        @if($zoomLecture->platform === 'zoom')
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-fingerprint me-1"></i> معرّف الاجتماع</div>
                                        <div id="meetingIdText">{{ $zoomLecture->zoom_meeting_id ?: '—' }}</div>
                                    </div>
                                    @if($zoomLecture->zoom_meeting_id)
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-copy-target="meetingIdText"><i class="bi bi-clipboard"></i></button>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-shield-lock me-1"></i> رمز الدخول</div>
                                        <div id="meetingPassText">{{ $zoomLecture->zoom_password ?: '—' }}</div>
                                    </div>
                                    @if($zoomLecture->zoom_password)
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-copy-target="meetingPassText"><i class="bi bi-clipboard"></i></button>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-fingerprint me-1"></i> معرّف الاجتماع</div>
                                        <div id="meetingIdText">{{ $zoomLecture->teams_meeting_id ?: '—' }}</div>
                                    </div>
                                    @if($zoomLecture->teams_meeting_id)
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-copy-target="meetingIdText"><i class="bi bi-clipboard"></i></button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3 d-flex align-items-center">
                        <div class="fw-bold me-2">رابط الاجتماع</div>
                        @if($zoomLecture->join_url)
                            <a href="{{ $zoomLecture->join_url }}" target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-box-arrow-up-right me-1"></i> فتح الاجتماع
                            </a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                        @if($zoomLecture->starts_at)
                            <span class="badge bg-warning text-dark ms-2">{{ $zoomLecture->starts_at->format('Y-m-d H:i') }}</span>
                        @endif
                    </div>

                    <hr>

                    <div class="mt-4">
                        <div class="fw-bold mb-2"><i class="bi bi-text-paragraph me-1"></i> الوصف</div>
                        <div class="prose">
                            {!! $zoomLecture->description !!}
                        </div>
                    </div>

                    <hr>

                    <div class="mt-4">
                        <div class="fw-bold mb-2"><i class="bi bi-people me-1"></i> المشاركون</div>
                        @if($zoomLecture->participants->isEmpty())
                            <div class="text-muted">لا يوجد مشاركون محددون لهذه المحاضرة.</div>
                        @else
                            <div class="row g-2">
                                @foreach($zoomLecture->participants as $student)
                                    <div class="col-md-4">
                                        <span class="badge bg-secondary">{{ $student->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-copy-target]');
        if (!btn) return;
        var id = btn.getAttribute('data-copy-target');
        var el = document.getElementById(id);
        if (!el) return;
        var text = (el.textContent || '').trim();
        if (!text || text === '—') return;
        navigator.clipboard.writeText(text).then(function() {
            btn.innerHTML = '<i class="bi bi-clipboard-check"></i>';
            setTimeout(function(){ btn.innerHTML = '<i class="bi bi-clipboard"></i>'; }, 1500);
        });
    });
</script>
@endsection