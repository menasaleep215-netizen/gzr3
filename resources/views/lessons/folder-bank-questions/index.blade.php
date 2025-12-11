@extends('layouts.master')
@section('title', 'مجلد بنك الأسئلة')
@section('content')
<style>
.accordion .badge {
    font-weight: 500;
    border: 1px solid #e5e7eb;
    background-color: #fff;
    font-size: 18px;
}
</style>


<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow border-0">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #f8fafc; color: #0f172a; border-bottom: 1px solid #e5e7eb;">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-folder-tree"></i> بنوك  الأسئلة
                    </h3>
                    <a href="{{ route('folder-bank-questions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة بنك  جديد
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

                    {{-- عرض المجلدات بأسلوب الأكوردون --}}
                    <div class="mt-4">
                        @if($folders->count() > 0)
                            <div class="accordion" id="questionBankAccordion">
                                @foreach($folders as $folder)
                                    @include('folder-bank-questions.partials.folder-item', ['folder' => $folder, 'level' => 0])
                                @endforeach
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

/* أكوردون احترافي لبنوك الأسئلة */
.accordion-item {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-bottom: 14px;
    overflow: hidden;
    background: #fff;
}
.accordion-button {
    background: #fff;
    color: #0f172a;
    padding: 0.9rem 1rem;
}
.accordion-button:not(.collapsed) {
    background: #f8fafc;
    color: #0f172a;
    box-shadow: inset 0 -1px 0 rgba(0,0,0,0.06);
}
.accordion-button:focus {
    box-shadow: none;
    border-color: #e5e7eb;
}
.accordion-body {
    background: #fff;
}
.accordion .badge {
    font-weight: 500;
    border: 1px solid #e5e7eb;
    background-color: #fff;
}

.accordion-header {
    margin-bottom: 0px !important;
    background: #73a19e66;
    padding-left: 10px;
}


.accordion-item:first-of-type .accordion-button, .accordion-button {
    background: none !important;
}


.accordion-body {
    margin-top: 10px
}

.accordion-body .fw-semibold {
    font-size: 16px;
    padding: 15px;
}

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
