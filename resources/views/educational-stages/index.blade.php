@extends('layouts.master')

@section('title', 'المراحل الدراسية')

@section('content')


<div class="card">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-diagram-3 me-2"></i>
        المراحل الدراسية
    </h2>
    <a href="{{ route('educational-stages.create') }}" class="btn btn-new-secondary">
        <i class="bi bi-plus-lg me-1"></i>
        إضافة مرحلة جديدة
    </a>
</div> 
   <h5 class="card-header">قائمة المراحل الدراسية</h5>
    <div class="table-responsive text-nowrap">
        @if($stages->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المرحلة الدراسية</th>
                        <th>الوصف</th>
                        <th>الترتيب</th>
                        <th>عدد الصفوف</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($stages as $stage)
                        <tr>
                            <td>
                                <i class="bx bx-layer bx-sm text-primary me-3"></i>
                                <strong>{{ $stage->name }}</strong>
                                @if($stage->name_en)
                                    <br><small class="text-muted">{{ $stage->name_en }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($stage->description, 50) ?? '-' }}</td>
                            <td>{{ $stage->order }}</td>
                            <td>{{ $stage->classes_count ?? $stage->classes->count() }} صف</td>
                            <td>
                                @if($stage->is_active)
                                    <span class="badge bg-label-success">نشط</span>
                                @else
                                    <span class="badge bg-label-danger me-1">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                    <div class="" style="width: 100px">
                                        <a class="btn-action" style="color: #233446" href="{{ route('educational-stages.show', $stage) }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a class="btn-action" href="{{ route('educational-stages.edit', $stage) }}">
                                            <i class="fa-regular fa-file-pen"></i>
                                        </a>
                                        <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{ $stage->id }})">
                                            <i  class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                
                                <form id="delete-form-{{ $stage->id }}" 
                                      action="{{ route('educational-stages.destroy', $stage) }}" 
                                      method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $stages->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bx bx-layer-minus bx-lg text-muted mb-3"></i>
                <h5 class="text-muted">لا توجد مراحل دراسية</h5>
                <p class="text-muted">ابدأ بإضافة المراحل الدراسية لمدرستك</p>
                <a href="{{ route('educational-stages.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    إضافة مرحلة جديدة
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(stageId) {
    if (confirm('هل أنت متأكد من حذف هذه المرحلة الدراسية؟\nسيتم حذف جميع الصفوف المرتبطة بها أيضاً.')) {
        document.getElementById('delete-form-' + stageId).submit();
    }
}
</script>
@endpush
