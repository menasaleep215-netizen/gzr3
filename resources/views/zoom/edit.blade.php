@extends('layouts.master')
@section('title', 'تعديل محاضرة زوم')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 pb-0">
                    <h4 class="fw-bold text-secondary"><i class="bi bi-pencil-square me-2"></i>تعديل محاضرة زوم</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('zoom-lectures.update', $zoomLecture->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="course_id" class="form-label fw-bold text-secondary">الدورة</label>
                            <select name="course_id" id="course_id" class="form-select" required>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ (string) old('course_id', $zoomLecture->course_id) === (string) $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold text-secondary">عنوان المحاضرة</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $zoomLecture->title) }}"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold text-secondary">وصف المحاضرة</label>
                            <textarea name="description" id="description" rows="5"
                                      class="form-control">{{ old('description', $zoomLecture->description) }}</textarea>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="starts_at" class="form-label fw-bold text-secondary">تاريخ البداية</label>
                                <input type="datetime-local" name="starts_at" id="starts_at"
                                       value="{{ old('starts_at', \Carbon\Carbon::parse($zoomLecture->starts_at)->format('Y-m-d\TH:i')) }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="duration" class="form-label fw-bold text-secondary">المدة بالدقائق</label>
                                <input type="number" name="duration" id="duration"
                                       value="{{ old('duration', $zoomLecture->duration) }}" class="form-control" min="1">
                            </div>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published"
                                   {{ old('is_published', $zoomLecture->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">نشر المحاضرة</label>
                        </div>

                        <div class="alert alert-secondary mt-3">
                            يمكن تعديل رابط الاجتماع يدوياً عند الحاجة.
                        </div>
                        <div class="row g-3">
                            @if($zoomLecture->platform === 'zoom')
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">رابط زووم</label>
                                    <input type="url" name="zoom_url" class="form-control" value="{{ old('zoom_url', $zoomLecture->zoom_url) }}" placeholder="https://zoom.us/j/...">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold text-secondary">Meeting ID</label>
                                    <input type="text" name="zoom_meeting_id" class="form-control" value="{{ old('zoom_meeting_id', $zoomLecture->zoom_meeting_id) }}" placeholder="اختياري">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold text-secondary">Password</label>
                                    <input type="text" name="zoom_password" class="form-control" value="{{ old('zoom_password', $zoomLecture->zoom_password) }}" placeholder="اختياري">
                                </div>
                            @else
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-secondary">رابط تيمز</label>
                                    <input type="url" name="teams_url" class="form-control" value="{{ old('teams_url', $zoomLecture->teams_url) }}" placeholder="https://teams.microsoft.com/l/meetup-join/...">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-secondary">Meeting ID</label>
                                    <input type="text" name="teams_meeting_id" class="form-control" value="{{ old('teams_meeting_id', $zoomLecture->teams_meeting_id) }}" placeholder="اختياري">
                                </div>
                            @endif
                        </div>

                        {{-- الأكوردين الخاص بالدورات والطلاب --}}
                        <div class="mt-5">
                            <h5 class="fw-bold text-secondary mb-3">اختر الدورة وحدد الطلاب المشاركين</h5>

                            <div class="accordion" id="coursesAccordion">
                                @if(!empty($courses) && $courses->count() > 0)
                                    @foreach($courses as $course)
                                        @php 
                                            $subs = $course->approvedSubscriptions; 
                                            $selectedIds = $zoomLecture->participants->pluck('id')->toArray();
                                        @endphp
                                        <div class="accordion-item mb-3 border-0 shadow-sm">
                                            <h2 class="accordion-header" id="heading{{ $course->id }}">
                                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapse{{ $course->id }}" aria-expanded="false"
                                                    aria-controls="collapse{{ $course->id }}">
                                                    {{ $course->name }}
                                                </button>
                                            </h2>

                                            <div id="collapse{{ $course->id }}" class="accordion-collapse collapse"
                                                aria-labelledby="heading{{ $course->id }}" data-bs-parent="#coursesAccordion">
                                                <div class="accordion-body">
                                                    @if($subs->isEmpty())
                                                        <p class="text-muted text-center mb-0">لا يوجد طلاب مشتركين في هذه الدورة.</p>
                                                    @else
                                                        <div class="row g-3">
                                                            @foreach($subs as $subscription)
                                                                @php $student = $subscription->student; @endphp
                                                                @if($student)
                                                                    <div class="col-md-4 col-lg-3 col-12">
                                                                        <label
                                                                            class="student-card d-flex align-items-center justify-content-between px-3 py-2 border rounded-3 shadow-sm w-100">
                                                                            <span class="fw-semibold text-secondary">{{ $student->name }}</span>
                                                                            <input type="checkbox"
                                                                                class="student-checkbox form-check-input"
                                                                                name="participant_ids[]" value="{{ $student->id }}"
                                                                                {{ in_array($student->id, $selectedIds) ? 'checked' : '' }}>
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted text-center">لا توجد دورات متاحة حالياً.</p>
                                @endif
                            </div>

                            <div class="text-center mt-4">
                                <p id="selectedCount" class="fw-bold text-secondary fs-5">تم تحديد 0 طالب</p>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn text-white px-5 py-2" style="background-color:#519894;">
                                <i class="bi bi-save me-2"></i>تحديث المحاضرة
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>
    /* زيادة الاستدارة (Radius) لعناصر الإدخال والأزرار */
    .form-control,
    .form-select { border-radius: 0.8rem; }
    .btn { border-radius: 0.6rem; }

    input[type="checkbox"].student-checkbox {
        appearance: auto !important;
        -webkit-appearance: auto !important;
        accent-color: #519894;
        width: 22px;
        height: 22px;
        cursor: pointer;
        margin-left: 10px;
        box-shadow: 0 0 4px rgba(81, 152, 148, 0.4);
    }

    input[type="checkbox"].student-checkbox:checked {
        box-shadow: 0 0 6px #519894;
    }

    .student-card {
        transition: 0.2s ease;
        background-color: #f9fdfc;
    }

    .student-card:hover {
        background-color: #e7f3f1;
        border-color: #519894;
    }

    .accordion-button {
        background-color: #f8f9fa;
        color: #519894;
        font-weight: 600;
    }

    .accordion-button:not(.collapsed) {
        background-color: #519894;
        color: white;
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(81, 152, 148, 0.25);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        const countDisplay = document.getElementById('selectedCount');

        function updateCount() {
            const selected = document.querySelectorAll('.student-checkbox:checked').length;
            countDisplay.textContent = `تم تحديد ${selected} ${selected === 1 ? 'طالب' : 'طلاب'}`;
        }

        // حساب أولي عند تحميل الصفحة
        updateCount();

        // تحديث عند أي تغيير
        checkboxes.forEach(cb => cb.addEventListener('change', updateCount));
    });
</script>
@endpush
