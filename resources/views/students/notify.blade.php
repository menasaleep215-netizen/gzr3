@extends('layouts.master')
@section('title', 'إرسال إشعارات للطلاب')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-bell me-2"></i> إرسال إشعار للطلاب</h5>
            <span class="text-muted">اختر الطلاب عبر الفلاتر ثم حدّد من القائمة أدناه</span>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('students.notify.form') }}" class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">بحث</label>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="الاسم، البريد، رقم الطالب">
                </div>
                <div class="col-md-3">
                    <label class="form-label">المرحلة الدراسية</label>
                    <select class="form-select" name="educational_stage_id">
                        <option value="">جميع المراحل</option>
                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" {{ request('educational_stage_id') == $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الصف</label>
                    <select class="form-select" name="class_id">
                        <option value="">جميع الصفوف</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الدورة</label>
                    <select class="form-select" name="course_id">
                        <option value="">كل الدورات</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success"><i class="bi bi-filter me-1"></i> تصفية</button>
                    <a href="{{ route('students.notify.form') }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> إعادة تعيين</a>
                </div>
            </form>

            <form method="POST" action="{{ route('students.notify.send') }}" id="notifyForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">عنوان الإشعار (اختياري)</label>
                        <input type="text" name="title" class="form-control" placeholder="مثال: تنبيه بموعد محاضرة" value="{{ old('title') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ربط بدورة (اختياري)</label>
                        <select class="form-select" name="course_id">
                            <option value="">بدون</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', request('course_id')) == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">نص الإشعار</label>
                        <div id="notifyEditor" class="form-control" style="min-height: 160px;"></div>
                        <input type="hidden" name="message" id="notifyMessage">
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">الطلاب</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">تحديد/إلغاء الكل</label>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:5%"></th>
                                        <th style="width:25%">الاسم</th>
                                        <th style="width:20%">الإيميل</th>
                                        <th style="width:20%">المرحلة</th>
                                        <th style="width:20%">الصف</th>
                                    </tr>
                                </thead>
                                <tbody id="studentsBody">
                                    @forelse($students as $student)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input student-checkbox" name="student_ids[]" value="{{ $student->id }}">
                                            </td>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->email }}</td>
                                            <td>{{ optional($student->educationalStage)->name }}</td>
                                            <td>{{ optional($student->schoolClass)->name }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">لا يوجد طلاب حسب الفلاتر الحالية</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <div>المختار: <span id="selectedCount">0</span> طالب</div>
                        <div>{{ $students->links() }}</div>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i> إرسال الإشعار</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    var quill;
    if (window.Quill) {
        quill = new Quill('#notifyEditor', { theme: 'snow' });
        var initial = {!! json_encode(old('message')) !!};
        if (initial) { quill.root.innerHTML = initial; }
        var form = document.getElementById('notifyForm');
        if (form) {
            form.addEventListener('submit', function(){
                var html = quill.root.innerHTML.trim();
                document.getElementById('notifyMessage').value = html;
            });
        }
    }
    const selectAll = document.getElementById('selectAll');
    const body = document.getElementById('studentsBody');
    const selectedCount = document.getElementById('selectedCount');

    function updateCount(){
        selectedCount.textContent = body.querySelectorAll('.student-checkbox:checked').length;
    }
    if(selectAll){
        selectAll.addEventListener('change', function(e){
            body.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = e.target.checked);
            updateCount();
        });
    }
    body.addEventListener('change', function(e){
        if(e.target && e.target.classList.contains('student-checkbox')) updateCount();
    });
    updateCount();
});
</script>
@endpush
