@extends('layouts.master')

@section('title', 'الصفوف الدراسية')

@section('content')

 

@if($schoolClasses->count() > 0)
    <!-- إحصائيات سريعة -->
    <!-- <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-primary mb-1">{{ $schoolClasses->count() }}</h4>
                    <small class="text-muted">إجمالي الصفوف</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-success mb-1">{{ $schoolClasses->where('is_active', true)->count() }}</h4>
                    <small class="text-muted">الصفوف النشطة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-info mb-1">{{ $educationalStages->count() }}</h4>
                    <small class="text-muted">المراحل الدراسية</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-warning mb-1">{{ $schoolClasses->sum('capacity') ?: 'غير محدد' }}</h4>
                    <small class="text-muted">إجمالي السعة</small>
                </div>
            </div>
        </div>
    </div> -->
    
    <!-- جدول الصفوف -->
    <div class="card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="bi bi-door-open me-2"></i>
            الصفوف الدراسية
        </h2>
        <a href="{{ route('school-classes.create') }}" class="btn btn-new-secondary">
            <i class="bi bi-plus-lg me-1"></i>
            إضافة صف جديد
        </a>
    </div>




            <form method="GET" action="{{ route('school-classes.index') }}" class="row  filter-container">
            <div class="col-md-4">
                <!-- <label for="stage_filter" class="form-label">
                    <i class="bi bi-funnel me-1"></i>
                    فلترة حسب المرحلة
                </label> -->
                <select class="form-select" id="stage_filter" name="stage_id" style='margin-bottom: 0px;'>
                    <option value="">جميع المراحل</option>
                    @foreach($educationalStages as $stage)
                        <option value="{{ $stage->id }}" 
                                {{ request('stage_id') == $stage->id ? 'selected' : '' }}>
                            {{ $stage->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <!-- <label for="status_filter" class="form-label">
                    <i class="bi bi-toggle-on me-1"></i>
                    فلترة حسب الحالة
                </label> -->
                <select class="form-select" id="status_filter" name="status" style='margin-bottom: 0px;'>
                    <option value="">جميع الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-2 ">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="bi bi-search me-1"></i>
                    بحث
                </button>

            </div>
        </form>





        <div class="table-responsive text-nowrap">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الصف الدراسي</th>
                        <th>المرحلة</th>
                        <th>السعة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($schoolClasses as $class)
                        <tr>
                            <td>
                                <i class="bx bx-door-open bx-sm text-primary me-3"></i>
                                <strong>{{ $class->name }}</strong>
                            </td>
                            <td>{{ $class->educationalStage->name }}</td>
                            <td>
                                @if($class->capacity)
                                    <span class="badge bg-label-info me-1">{{ $class->capacity }} طالب</span>
                                @else
                                    <span class="text-muted">غير محدد</span>
                                @endif
                            </td>
                            <td>
                                @if($class->is_active)
                                    <span class="badge bg-label-primary me-1">نشط</span>
                                @else
                                    <span class="badge bg-label-secondary me-1">غير نشط</span>
                                @endif
                            </td>
                           <td>
                                <div class="" style="width: 100px">
                                        <a class="btn-action" style="color: #233446" href="{{ route('school-classes.show', $class->id) }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a class="btn-action" href="{{ route('school-classes.edit', $class->id) }}">
                                            <i class="fa-regular fa-file-pen"></i>
                                        </a>
                                        <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{  $class->id }})">
                                            <i  class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                
                                <form id="delete-form-{{ $class->id }}" 
                                      action="{{ route('school-classes.destroy',  $class->id) }}" 
                                      method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                         
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- مودالات تأكيد الحذف -->
    @foreach($schoolClasses as $class)
        <div class="modal fade" id="deleteModal{{ $class->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                            تأكيد حذف الصف
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>تحذير:</strong> هذا الإجراء لا يمكن التراجع عنه!
                        </div>
                        <p>هل أنت متأكد من رغبتك في حذف الصف <strong>"{{ $class->name }}"</strong>؟</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>
                            إلغاء
                        </button>
                        <form action="{{ route('school-classes.destroy', $class) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                حذف نهائياً
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    
@else
    <!-- حالة عدم وجود صفوف -->
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-door-open" style="font-size: 4rem; color: #dee2e6;"></i>
            <h4 class="mt-3 text-muted">لا توجد صفوف دراسية</h4>
            <p class="text-muted mb-4">ابدأ بإضافة الصفوف الدراسية لإدارة النظام التعليمي</p>
            <a href="{{ route('school-classes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                إضافة صف جديد
            </a>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
function confirmDelete(classId) {
    if (confirm('هل أنت متأكد من حذف هذا الصف الدراسي؟\nسيتم حذف جميع البيانات المرتبطة به.')) {
        document.getElementById('delete-form-' + classId).submit();
    }
}
</script>
@endpush
