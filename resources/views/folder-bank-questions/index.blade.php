@extends('layouts.master')
@section('title', 'مجلد بنك الأسئلة')
@section('content')
<style>
/* تحسين مظهر بطاقات المجلدات */
.folder-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
}
.folder-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    border-color: #d1d5db;
}
.folder-icon {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
}
.folder-meta {
    font-size: 13px;
    color: #6b7280;
}
.folder-badge {
    font-weight: 500;
    border: 1px solid #e5e7eb;
    background-color: #fff;
}
</style>


<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow border-0">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #f8fafc; color: #0f172a; border-bottom: 1px solid #e5e7eb;">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-folder-tree"></i> مجلد بنك الأسئلة
                    </h3>
                    <a href="{{ route('folder-bank-questions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة مجلد جديد
                    </a>
                </div>

                <div class="card-body bg-light">
                    {{-- رسائل النجاح والأخطاء --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    {{-- شريط البحث --}}
                    <!-- <div class="search-form shadow-sm">
                        <form method="GET" action="{{ route('folder-bank-questions.index') }}">
                            <div class="row align-items-end">
                                <div class="col-md-6 mb-3">
                                    <label for="search">البحث</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                           value="{{ request('search') }}" placeholder="ابحث في أسماء المجلدات...">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="parent_id">المستوى</label>
                                    <select class="form-control" id="parent_id" name="parent_id">
                                        <option value="">المجلدات الرئيسية</option>
                                        <option value="root" {{ request('parent_id') === 'root' ? 'selected' : '' }}>
                                            المجلدات الرئيسية فقط
                                        </option>
                                        @foreach($parentFolders as $parent)
                                            <option value="{{ $parent->id }}" {{ request('parent_id') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3 text-right">
                                    <button type="submit" class="btn btn-secondary w-100">بحث</button>
                                </div>
                            </div>
                        </form>
                    </div> -->

                    {{-- عرض المجلدات في جدول --}}
                    <div class="mt-4">
                        @if($folders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 28%;">الاسم</th>
                                            <!-- <th style="width: 12%;">عدد  البنوك</th>
                                            <th style="width: 12%;">عدد الأسئلة</th> -->
                                            <th style="width: 16%;">إجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($folders as $folder)
                                            @php
                                                $childrenCount = $folder->children_count ?? $folder->children->count();
                                                $questionsCount = $folder->questions_count ?? $folder->questions()->count();
                                            @endphp
                                            <tr>
                                                <td>
                                                    <a href="{{ route('folder-bank-questions.show', $folder) }}" >
                                                       <strong>{{ $folder->name }}</strong>
                                                    </a>
                                                    
                                                </td>
                                                <!-- <td>
                                                    <span class="badge badge-info">{{ $childrenCount }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-secondary">{{ $questionsCount }}</span>
                                                </td> -->
                                                <td>

                                                    <a href="{{ route('folder-bank-questions.edit', $folder) }}" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-edit"></i> تعديل
                                                    </a>
                                                    <a href="{{ route('questions.create', ['folder_id' => $folder->id, 'from_folder' => 1]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-plus"></i> إضافة سؤال
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteFolder({{ $folder->id }}, '{{ addslashes($folder->name) }}')">
                                                        <i class="fas fa-trash"></i> حذف
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">لا توجد مجلدات حتى الآن</h5>
                                <p class="text-muted">ابدأ بإنشاء مجلد جديد لتنظيم أسئلتك</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>

/* شريط البحث احترافي */
.search-form {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px;
}

/* بطاقات المجلدات */
.folder-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
}
.folder-card .fw-semibold { font-size: 16px; }
.folder-card .folder-icon { color: #6b7280; }
.folder-card .stretched-link { position: static; }

</style>
@endpush


@push('scripts')
<script>
function deleteFolder(id, name) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: `سيتم حذف المجلد "${name}" نهائيًا (إذا كان فارغًا)`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#519894',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري الحذف...',
                text: 'يرجى الانتظار',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => Swal.showLoading()
            });

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/folder-bank-questions/' + id;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            form.appendChild(csrf);
            form.appendChild(method);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

$(document).ready(function() {
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => $('.search-form form').submit(), 600);
    });
    $('#parent_id').on('change', function() {
        $('.search-form form').submit();
    });
});
</script>
@endpush
