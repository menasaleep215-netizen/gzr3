@extends('layouts.master')

@section('title', 'إدارة المواد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة المواد</h3>
                    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة مادة جديدة
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- فلاتر البحث -->
                    <form method="GET" action="{{ route('subjects.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="البحث في المواد..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">جميع الحالات</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i> بحث
                                </button>
                            </div>

                        </div>
                    </form>

                    <!-- جدول المواد -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم المادة</th>
                                    <th>السيكشنات</th>
                                    <!-- <th>الاسم بالإنجليزية</th>
                                    <th>الساعات المعتمدة</th> -->
                                    <th>عدد الدروس</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjects as $subject)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>{{ $subject->name }}</span>

                                            </div>
                                        </td>
                                        <td>
                                                <a href="{{ route('courses.folders.index', $subject->id) }}" class="btn btn-sm btn-outline-primary" title="إدارة السيكشنات">
                                                    <i class="fas fa-folder-open me-1"></i> السيكشنات
                                                </a>
                                        </td>
                                        <!-- <td>{{ $subject->name_en ?? '-' }}</td>
                                        <td>{{ $subject->code }}</td>
                                        <td>{{ $subject->credit_hours }}</td> -->
                                        <td>{{ $subject->lessons_count }}</td>
                                        <td>
                                            <form action="{{ route('subjects.toggle-status', $subject) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $subject->is_active ? 'badge bg-label-success me-1' : 'badge bg-label-warning' }}">
                                                    {{ $subject->is_active ? 'نشط' : 'غير نشط' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                                <div class="" style="width: 134px">
                                                    <a class="btn-action" style="color: #233446" href="{{ route('subjects.show', $subject->id) }}">
                                                        <i class="fa-regular fa-eye"></i>
                                                    </a>
                                                    <a class="btn-action" href="{{ route('subjects.edit', $subject->id) }}">
                                                        <i class="fa-regular fa-file-pen"></i>
                                                    </a>
                                                    <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{ $subject->id }})">
                                                        <i  class="fa-regular fa-trash-can"></i>
                                                    </a>
                                                </div>
                                            
                                            <form id="delete-form-{{ $subject->id }}" 
                                                action="{{ route('subjects.destroy',  $subject->id) }}" 
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد مواد</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- الترقيم -->
                    <div class="d-flex justify-content-center">
                        {{ $subjects->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // تأكيد الحذف
    function confirmDelete(subjectId) {
        if (confirm('هل أنت متأكد من حذف هذه المادة؟')) {
            document.getElementById('delete-form-' + subjectId).submit();
        }
    }
</script>
@endpush