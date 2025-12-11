@extends('layouts.master')

@section('title', 'إدارة الدورات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة الدورات</h3>
                    <a href="{{ route('courses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة دورة جديدة
                    </a>
                </div>
                
                <div class="card-body sidebar__category sidebar__single"> 
                    <!-- فلاتر البحث -->
                    <form method="GET" action="{{ route('courses.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="البحث في الدورات..." 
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

                    <!-- جدول الدورات -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الدورة</th>
                                    <th>المحتوي</th>
                                    <th>  المحاضرات المباشره</th>
                                    <!-- <th>الاسم بالإنجليزية</th>
                                    <th>الساعات المعتمدة</th> -->
                                    <th>عدد الدروس</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>{{ $course->name }}</span>

                                            </div>
                                        </td>
                                        <td>
                                                <a href="{{ route('courses.folders.index', $course) }}" class="btn btn-sm btn-outline-primary" title="إدارة السيكشنات">
                                                    <i class="fas fa-folder-open me-1"></i> المحتوي
                                                </a>
                                        </td>
                                        <td>
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('zoom-lectures.index', ['course_id' => $course->id]) }}" title="عرض محاضرات زوم">
                                                        <i class="fas fa-list me-1"></i>  المحاضرات المباشره
                                                    </a>
                                        </td>
                                        {{-- <td>{{ $subject->name_en ?? '-' }}</td>
                                        <td>{{ $subject->code }}</td>
                                        <td>{{ $subject->credit_hours }}</td> --}}
                                        <td>{{ $course->lessons_count }}</td>
                                        <td>
                                            <form action="{{ route('courses.toggle-status', $course) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $course->is_active ? 'badge bg-label-success me-1' : 'badge bg-label-warning' }}">
                                                    {{ $course->is_active ? 'نشط' : 'غير نشط' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <a class="btn-action" style="color: #233446" href="{{ route('courses.show', $course->id) }}" title="عرض">
                                                        <i class="fa-regular fa-eye"></i>
                                                    </a>
                                                    <a class="btn-action" href="{{ route('courses.edit', $course->id) }}" title="تعديل">
                                                       <i class="fa-solid fa-pencil"></i>
                                                    </a>
                                                    <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete({{ $course->id }})" title="حذف">
                                                        <i  class="fa-regular fa-trash-can"></i>
                                                    </a>
                                                    {{-- تمت إزالة زر محاضرة زوم القديم المرتبط بالدروس --}}


                                                </div>
                                            
                                            <form id="delete-form-{{ $course->id }}" 
                                                action="{{ route('courses.destroy',  $course->id) }}" 
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد دورات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- الترقيم -->
                    <div class="d-flex justify-content-center">
                        {{ $courses->appends(request()->query())->links() }}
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
        if (confirm('هل أنت متأكد من حذف هذه الدورة؟')) {
            document.getElementById('delete-form-' + subjectId).submit();
        }
    }
</script>
@endpush