@extends('layouts.master')

@section('title', 'قائمة المدرسين')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
            قائمة المدرسين
        </h2>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            إضافة مدرس جديد
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                            <p class="mb-0">إجمالي المدرسين</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['active'] }}</h4>
                            <p class="mb-0">نشط</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['on_leave'] }}</h4>
                            <p class="mb-0">في إجازة</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['inactive'] }}</h4>
                            <p class="mb-0">غير نشط</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('teachers.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">البحث</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="اسم المدرس، البريد الإلكتروني، التخصص...">
                </div>
                <div class="col-md-2">
                    <label for="specialization" class="form-label">التخصص</label>
                    <select class="form-select" id="specialization" name="specialization">
                        <option value="">جميع التخصصات</option>
                        @foreach($specializations as $specialization)
                            <option value="{{ $specialization }}" 
                                    {{ request('specialization') == $specialization ? 'selected' : '' }}>
                                {{ $specialization }}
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
                        <option value="on_leave" {{ request('status') == 'on_leave' ? 'selected' : '' }}>في إجازة</option>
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
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>
                            بحث
                        </button>
                        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo me-1"></i>
                            إعادة تعيين
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="card">
        <h5 class="card-header">قائمة المدرسين</h5>
        <div class="table-responsive text-nowrap">
            @if($teachers->count() > 0)
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>المدرس</th>
                            <th>البريد الإلكتروني</th>
                            <th>التخصص</th>
                            <th>الهاتف</th>
                            <th>تاريخ التوظيف</th>
                            <th>عدد الطلاب</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach($teachers as $teacher)
                            <tr>
                                <td>
                                    <i class="bx bx-user bx-sm text-primary me-3"></i>
                                    <strong>{{ $teacher->name }}</strong>
                                    @if($teacher->name_en)
                                        <br><small class="text-muted">{{ $teacher->name_en }}</small>
                                    @endif
                                </td>
                                <td>{{ $teacher->email }}</td>
                                <td>
                                    {{ $teacher->specialization }}
                                    @if($teacher->specialization_en)
                                        <br><small class="text-muted">{{ $teacher->specialization_en }}</small>
                                    @endif
                                </td>
                                <td>{{ $teacher->phone }}</td>
                                <td>{{ $teacher->hire_date ? $teacher->hire_date->format('Y-m-d') : '-' }}</td>
                                <td>
                                    <span class="badge bg-label-info me-1">{{ $teacher->students->count() }} طالب</span>
                                </td>
                                <td>
                                    @if($teacher->status == 'active')
                                        <span class="badge bg-label-success me-1">نشط</span>
                                    @elseif($teacher->status == 'inactive')
                                        <span class="badge bg-label-danger me-1">غير نشط</span>
                                    @elseif($teacher->status == 'on_leave')
                                        <span class="badge bg-label-warning me-1">في إجازة</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="" style="width: 100px">
                                        <a class="btn-action" style="color: #233446" href="{{ route('teachers.show', $teacher->id) }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a class="btn-action" href="{{ route('teachers.edit', $teacher->id) }}">
                                            <i class="fa-regular fa-file-pen"></i>
                                        </a>
                                        <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{  $teacher->id }})">
                                            <i  class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                
                                <form id="delete-form-{{ $teacher->id }}" 
                                      action="{{ route('teachers.destroy',  $teacher->id) }}" 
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
                    <h5 class="text-muted">لا توجد مدرسين</h5>
                    <p class="text-muted">لم يتم العثور على أي مدرسين مطابقين للبحث</p>
                    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>
                        إضافة مدرس جديد
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Pagination -->
        @if($teachers->count() > 0)
            <div class="d-flex justify-content-center mt-4">
                {{ $teachers->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من رغبتك في حذف هذا المدرس؟</p>
                <p class="text-danger"><strong>تحذير:</strong> لا يمكن التراجع عن هذا الإجراء.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
</style>

<script>
function confirmDelete(teacherId) {
    const form = document.getElementById('deleteForm');
    form.action = `/teachers/${teacherId}`;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endsection
