@extends('layouts.master')
@section('title', 'إضافة محاضرة مباشرة')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 pb-0">
                    <h4 class="fw-bold text-secondary"><i class="bi bi-camera-video me-2"></i>إضافة محاضرة مباشرة (زوم/تيمز)</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('zoom-lectures.store') }}" method="POST">
                        @csrf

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
                            <label for="title" class="form-label fw-bold text-secondary">عنوان المحاضرة</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="أدخل عنوان المحاضرة" required>
                        </div>

                        @php
                            $teamsConfigured = config('services.teams.tenant_id')
                                && config('services.teams.client_id')
                                && config('services.teams.client_secret')
                                && config('services.teams.organizer_id');
                        @endphp

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="course_id" class="form-label fw-bold text-secondary">اختر الدورة</label>
                                <select name="course_id" id="course_id" class="form-select" required>
                                    <option value="" disabled {{ empty($selectedCourse) ? 'selected' : '' }}>اختر الدورة...</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ optional($selectedCourse)->id === $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary d-block">منصة الاجتماع</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input class="btn-check" type="radio" name="platform" id="platform_zoom" value="zoom" {{ old('platform', 'zoom') === 'zoom' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-success platform-option" for="platform_zoom"><i class="bi bi-camera-video me-1"></i> زووم</label>

                                    <input class="btn-check" type="radio" name="platform" id="platform_teams" value="teams" {{ old('platform') === 'teams' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary platform-option" for="platform_teams"><i class="bi bi-microsoft me-1"></i> تيمز</label>
                                </div>
                                @if(!$teamsConfigured)
                                    <div class="form-text text-muted mt-1"><i class="bi bi-info-circle me-1"></i> تيمز غير مهيأ حالياً. يرجى ضبط مفاتيح AZURE_* و MS_TEAMS_ORGANIZER_ID في ملف .env قبل إنشاء الاجتماع عبر تيمز.</div>
                                @endif
                                <div class="mt-2">
                                    <span id="platformBadge" class="badge bg-success"><i class="bi bi-camera-video me-1"></i> المنصة المختارة: زووم</span>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-people me-2"></i> طلاب الدورة المختارة</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllCourseStudents">
                                    <label class="form-check-label" for="selectAllCourseStudents">تحديد/إلغاء الكل</label>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width:45%">الاسم</th>
                                                <th style="width:20%">المرحلة</th>
                                                <th style="width:20%">الصف</th>
                                                <th style="width:15%">تحديد</th>
                                            </tr>
                                        </thead>
                                        <tbody id="courseStudentsBody">
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">اختر دورة من القائمة لعرض الطلاب</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold text-secondary">وصف المحاضرة</label>
                            <textarea name="description" id="description" rows="5" class="form-control" placeholder="أدخل وصف المحاضرة..."></textarea>
                        </div>

                        <div class="form-check mt-2 mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="manual_mode" name="manual_mode" {{ request('manual_mode') ? 'checked' : '' }}>
                            <label class="form-check-label" for="manual_mode">إنشاء الاجتماع يدوياً (أدخل الرابط بنفسك)</label>
                        </div>

                        <div class="alert alert-info" id="autoInfo">
                            سيتم إنشاء رابط الاجتماع تلقائيًا حسب المنصة المختارة (زووم أو تيمز) بعد حفظ النموذج.
                        </div>
                        <div class="alert alert-secondary d-none" id="manualInfo">
                            عند التحديد كإنشاء يدوي، لن يتم الاتصال بـ API وسيتم استخدام الرابط الذي تُدخِله.
                        </div>

                        <div id="manualFields" class="d-none">
                            <div id="zoomFields" class="d-none">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary">رابط زووم</label>
                                        <input type="url" name="zoom_url" class="form-control" placeholder="https://zoom.us/j/...">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold text-secondary">Meeting ID</label>
                                        <input type="text" name="zoom_meeting_id" class="form-control" placeholder="اختياري">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold text-secondary">Password</label>
                                        <input type="text" name="zoom_password" class="form-control" placeholder="اختياري">
                                    </div>
                                </div>
                            </div>
                            <div id="teamsFields" class="d-none mt-3">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold text-secondary">رابط تيمز</label>
                                        <input type="url" name="teams_url" class="form-control" placeholder="https://teams.microsoft.com/l/meetup-join/...">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-secondary">Meeting ID</label>
                                        <input type="text" name="teams_meeting_id" class="form-control" placeholder="اختياري">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="starts_at" class="form-label fw-bold text-secondary">تاريخ البداية</label>
                                <input type="datetime-local" name="starts_at" id="starts_at" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="duration" class="form-label fw-bold text-secondary">المدة بالدقائق (اختياري)</label>
                                <input type="number" name="duration" id="duration" class="form-control" min="1" placeholder="مثال: 60">
                            </div>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published" checked>
                            <label class="form-check-label" for="is_published">نشر المحاضرة بعد الإنشاء</label>
                        </div>

                        {{-- الأكوردين الخاص بالدورات والطلاب --}}
                        <div class="mt-5">
                            <h5 class="fw-bold text-secondary mb-3">اختر الدورة وحدد الطلاب المشاركين</h5>

                            <div class="accordion" id="coursesAccordion">
                                @if(!empty($courses) && $courses->count() > 0)
                                    @foreach($courses as $course)
                                        @php $subs = $course->approvedSubscriptions; @endphp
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
                                                                            <input type="checkbox" class="student-checkbox form-check-input"
                                                                                name="participant_ids[]" value="{{ $student->id }}">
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
                                    <p class="text-muted text-center">لا توجد دورات متاحة حاليًا.</p>
                                @endif
                            </div>

                            <div class="text-center mt-4">
                                <p id="selectedCount" class="fw-bold text-secondary fs-5">تم تحديد 0 طالب</p>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn text-white px-5 py-2" style="background-color:#519894;">
                                <i class="bi bi-save me-2"></i>حفظ المحاضرة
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
    /* جعل عناصر المنصة والبادج دائرية */
    .platform-option {
        border-radius: 999px;
        padding: 0.45rem 1rem;
    }
    #platformBadge { border-radius: 999px; }
    
    /* زيادة الاستدارة لعناصر الإدخال والأزرار */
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

    /* تلوين أزرار اختيار المنصة عند التحديد */
    .btn-check:checked + .btn.btn-outline-success,
    .btn-check:active + .btn.btn-outline-success {
        color: #fff;
        background-color: #198754;
        border-color: #198754;
    }
    .btn-check:checked + .btn.btn-outline-primary,
    .btn-check:active + .btn.btn-outline-primary {
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    /* بديل لضمان التلوين حتى لو لم تتفاعل أنماط btn-check */
    .btn.btn-outline-success.is-selected {
        color: #fff;
        background-color: #198754;
        border-color: #198754;
    }
    .btn.btn-outline-primary.is-selected {
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        const countDisplay = document.getElementById('selectedCount');
        const platformZoom = document.getElementById('platform_zoom');
        const platformTeams = document.getElementById('platform_teams');
        const platformBadge = document.getElementById('platformBadge');
        const zoomLabel = document.querySelector('label[for="platform_zoom"]');
        const teamsLabel = document.querySelector('label[for="platform_teams"]');
        const manualMode = document.getElementById('manual_mode');
        const manualFields = document.getElementById('manualFields');
        const zoomFields = document.getElementById('zoomFields');
        const teamsFields = document.getElementById('teamsFields');
        const autoInfo = document.getElementById('autoInfo');
        const manualInfo = document.getElementById('manualInfo');
        const courseSelect = document.getElementById('course_id');
        const courseStudentsBody = document.getElementById('courseStudentsBody');
        const selectAllCourseStudents = document.getElementById('selectAllCourseStudents');

        function updateCount() {
            const selected = document.querySelectorAll('.student-checkbox:checked').length;
            countDisplay.textContent = `تم تحديد ${selected} ${selected === 1 ? 'طالب' : 'طلاب'}`;
        }

        function updatePlatformBadge() {
            if (!platformBadge) return;
            if (platformZoom && platformZoom.checked) {
                platformBadge.className = 'badge bg-success';
                platformBadge.innerHTML = '<i class="bi bi-camera-video me-1"></i> المنصة المختارة: زووم';
            } else if (platformTeams && platformTeams.checked) {
                platformBadge.className = 'badge bg-primary';
                platformBadge.innerHTML = '<i class="bi bi-microsoft me-1"></i> المنصة المختارة: تيمز';
            }
        }

        function updatePlatformButtons() {
            if (zoomLabel) {
                if (platformZoom && platformZoom.checked) {
                    zoomLabel.classList.add('is-selected');
                } else {
                    zoomLabel.classList.remove('is-selected');
                }
            }
            if (teamsLabel) {
                if (platformTeams && platformTeams.checked) {
                    teamsLabel.classList.add('is-selected');
                } else {
                    teamsLabel.classList.remove('is-selected');
                }
            }
        }

        function updateManualVisibility() {
            const manual = manualMode && manualMode.checked;
            if (manual) {
                manualFields.classList.remove('d-none');
                manualInfo.classList.remove('d-none');
                autoInfo.classList.add('d-none');
            } else {
                manualFields.classList.add('d-none');
                manualInfo.classList.add('d-none');
                autoInfo.classList.remove('d-none');
            }
            // platform specific fields
            const isZoom = platformZoom && platformZoom.checked;
            const isTeams = platformTeams && platformTeams.checked;
            zoomFields.classList.toggle('d-none', !(manual && isZoom));
            teamsFields.classList.toggle('d-none', !(manual && isTeams));
        }

        @php
            $studentsByCourse = $courses->mapWithKeys(function($c){
                return [$c->id => $c->approvedSubscriptions->map(function($s){
                    $st = optional($s->student);
                    return [
                        'id' => $st->id,
                        'name' => $st->name,
                        'stage' => optional($st->educationalStage)->name,
                        'class' => optional($st->schoolClass)->name,
                    ];
                })->filter(function($st){ return !empty($st['id']); })->values()];
            })->toArray();
        @endphp
        const studentsByCourse = @json($studentsByCourse);

        function renderCourseStudents() {
            const cid = courseSelect ? courseSelect.value : null;
            const list = cid && studentsByCourse[cid] ? studentsByCourse[cid] : [];
            let html = '';
            if (!cid) {
                html = '<tr><td colspan="4" class="text-center text-muted py-4">اختر دورة من القائمة لعرض الطلاب</td></tr>';
            } else if (list.length === 0) {
                html = '<tr><td colspan="4" class="text-center text-muted py-4">لا يوجد طلاب مشتركين في هذه الدورة.</td></tr>';
            } else {
                html = list.map(st => `
                    <tr>
                        <td>${st.name ?? ''}</td>
                        <td>${st.stage ?? ''}</td>
                        <td>${st.class ?? ''}</td>
                        <td>
                            <input type="checkbox" class="student-checkbox form-check-input" name="participant_ids[]" value="${st.id}">
                        </td>
                    </tr>
                `).join('');
            }
            courseStudentsBody.innerHTML = html;
            updateCount();
        }

        function toggleSelectAllCourseStudents(checked) {
            courseStudentsBody.querySelectorAll('input.student-checkbox').forEach(cb => {
                cb.checked = checked;
            });
            updateCount();
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateCount);
        });

        if (platformZoom) {
            platformZoom.addEventListener('change', () => { updatePlatformBadge(); updatePlatformButtons(); updateManualVisibility(); });
        }
        if (platformTeams) {
            platformTeams.addEventListener('change', () => { updatePlatformBadge(); updatePlatformButtons(); updateManualVisibility(); });
        }
        if (manualMode) {
            manualMode.addEventListener('change', updateManualVisibility);
        }
        if (courseSelect) {
            courseSelect.addEventListener('change', () => { renderCourseStudents(); });
        }
        if (selectAllCourseStudents) {
            selectAllCourseStudents.addEventListener('change', (e) => { toggleSelectAllCourseStudents(e.target.checked); });
        }

        // تحديث أولي
        updateCount();
        updatePlatformBadge();
        updatePlatformButtons();
        updateManualVisibility();
        renderCourseStudents();
    });
</script>
@endpush
