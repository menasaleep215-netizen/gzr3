@extends('layouts.master')

@section('title', 'إدارة الطلاب')

@section('content')
<div class="container-fluid">
    <!-- Header -->


    <!-- Statistics Cards -->
    {{-- <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">إجمالي الطلاب</h5>
                            <h3 class="mb-0">{{ $students->total() }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">الطلاب النشطون</h5>
                            <h3 class="mb-0">{{ $activeCount }}</h3>
                        </div>
                        <i class="fas fa-user-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">في الانتظار</h5>
                            <h3 class="mb-0">{{ $pendingCount }}</h3>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">غير نشطين</h5>
                            <h3 class="mb-0">{{ $inactiveCount }}</h3>
                        </div>
                        <i class="fas fa-user-times fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Filters and Search -->
    {{-- <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('students.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">البحث</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="البحث بالاسم أو البريد الإلكتروني...">
                    </div>
                    <div class="col-md-2">
                        <label for="stage" class="form-label">المرحلة الدراسية</label>
                        <select class="form-select" id="stage" name="stage">
                            <option value="">جميع المراحل</option>
                            @foreach($stages as $stage)
                                <option value="{{ $stage->id }}" {{ request('stage') == $stage->id ? 'selected' : '' }}>
                                    {{ $stage->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="class" class="form-label">الصف</label>
                        <select class="form-select" id="class" name="class">
                            <option value="">جميع الصفوف</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">الحالة</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">جميع الحالات</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>في الانتظار</option>
                            <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>متخرج</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="gender" class="form-label">الجنس</label>
                        <select class="form-select" id="gender" name="gender">
                            <option value="">الكل</option>
                            <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}

    <!-- Students Table -->
    <div class="card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user-graduate text-primary me-2"></i>
            إدارة الطلاب
        </h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            إضافة طالب جديد
        </a>
    </div>
        <div class="table-responsive text-nowrap">
            @if($students->count() > 0)
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>البريد الإلكتروني</th>
                            <th>المرحلة والصف</th>
                            <th>الجنس</th>
                            <th>الحالة</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach($students as $student)
                            <tr>
                                <td><strong>{{ $student->name }}</strong></td>
                                <td>{{ $student->email }}</td>
                                <td>
                                    @if($student->educationalStage)
                                        <span class="badge bg-label-info me-1">{{ $student->educationalStage->name }}</span>
                                    @endif
                                    @if($student->schoolClass)
                                        <span class="badge bg-label-secondary">{{ $student->schoolClass->name }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->gender == 'male')
                                        <span class="badge bg-label-primary me-1">ذكر</span>
                                    @else
                                        <span class="badge bg-label-pink me-1">أنثى</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->status == 'active')
                                        <span class="badge bg-label-success me-1">نشط</span>
                                    @elseif($student->status == 'inactive')
                                        <span class="badge bg-label-danger me-1">غير نشط</span>
                                    @elseif($student->status == 'pending')
                                        <span class="badge bg-label-warning me-1">في الانتظار</span>
                                    @elseif($student->status == 'graduated')
                                        <span class="badge bg-label-info me-1">متخرج</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $student->created_at?->format('Y-m-d') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <a class="btn-action" title="عرض " aria-label="عرض الطالب" style="color: #233446" href="{{ route('students.show', $student->id) }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a class="btn-action" title="تعديل " aria-label="تعديل الطالب" href="{{ route('students.edit', $student->id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('students.toggle-active', $student) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-action" title="{{ $student->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}" aria-label="{{ $student->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                                <i class="fas {{ $student->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>
                                        <a class="btn-action" title="حذف " aria-label="حذف الطالب" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{  $student->id }})">
                                            <i  class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                
                                <form id="delete-form-{{ $student->id }}" 
                                      action="{{ route('students.destroy',  $student->id) }}" 
                                      method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-user-x bx-lg text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد طلاب</h5>
                    <p class="text-muted">لم يتم العثور على أي طلاب مطابقين للبحث.</p>
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>
                        إضافة أول طالب
                    </a>
                </div>
            @endif
        </div>
        
        @if($students->count() > 0)
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">
                        عرض {{ $students->firstItem() }} إلى {{ $students->lastItem() }} 
                        من أصل {{ $students->total() }} طالب
                    </small>
                </div>
                <div>
                    {{ $students->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد حذف الطالب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من رغبتك في حذف الطالب <strong id="studentName"></strong>؟</p>
                <p class="text-danger"><strong>تحذير:</strong> سيتم حذف جميع البيانات المرتبطة بهذا الطالب ولا يمكن التراجع عن هذا الإجراء.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف الطالب</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(studentId, studentName) {
    document.getElementById('studentName').textContent = studentName;
    document.getElementById('deleteForm').action = `/students/${studentId}`;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Dynamic class loading based on stage (guard if filters are hidden)
document.addEventListener('DOMContentLoaded', function() {
    const stageSelect = document.getElementById('stage');
    const classSelect = document.getElementById('class');
    if (!stageSelect || !classSelect) return;

    stageSelect.addEventListener('change', function() {
        const stageId = this.value;

        // Clear current options
        classSelect.innerHTML = '<option value="">جميع الصفوف</option>';

        if (stageId) {
            fetch(`/api/stages/${stageId}/classes`)
                .then(response => response.json())
                .then(classes => {
                    classes.forEach(cls => {
                        const option = document.createElement('option');
                        option.value = cls.id;
                        option.textContent = cls.name;
                        if (cls.id == '{{ request("class") }}') {
                            option.selected = true;
                        }
                        classSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading classes:', error));
        }
    });
});
</script>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
    font-weight: bold;
}

.bg-pink {
    background-color: #e91e63 !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.btn-group .btn {
    border-radius: 0.25rem;
    margin-left: 2px;
}
</style>
@endsection
