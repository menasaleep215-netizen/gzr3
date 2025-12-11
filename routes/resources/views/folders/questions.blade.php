@extends('layouts.master')
@section('title', 'إدارة أسئلة المجلد: ' . $folder->name)
@section('content')
@php use Illuminate\Support\Str; @endphp
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-circle-question me-2"></i> إدارة أسئلة المجلد</h3>
                    <div>
                        <span class="badge bg-secondary">المجلد: {{ $folder->name }}</span>
                        @if($course) <span class="badge" style="background-color: {{ $course->color ?? '#007bff' }}; color: #fff">{{ $course->name }}</span> @endif
                    </div>
                </div>
                <div class="card-body">
                    <style>
                        .row-selected { background-color: #dcfce7 !important; }
                        .row-selected td { background-color: #dcfce7 !important; }
                        .row-selected .question-content { background-color: #eefcf3 !important; }
                        .row-selected { box-shadow: inset 3px 0 0 0 #22c55e; }

                        .form-check-input:checked {
                            background-color: #22c55e !important;
                            border-color: #22c55e !important;
                            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='white' d='M13.485 1.929a1 1 0 0 1 1.415 1.414L7.121 11.85a1 1 0 0 1-1.414 0L1.1 7.244A1 1 0 1 1 2.514 5.83l3.293 3.293 7.678-7.679z'/%3E%3C/svg%3E") !important;
                            background-size: 66% 66% !important;
                            background-position: center center !important;
                            background-repeat: no-repeat !important;
                        }
                        .form-check-input:focus { box-shadow: 0 0 0 .2rem rgba(34,197,94,.25) !important; }
                        #questions-table td { vertical-align: middle; }
                    </style>

                    <div class="row g-4">
                        <div class="col-12">
                            <h5 class="mb-3">بحث وإضافة أسئلة من بنك الأسئلة</h5>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">مجلد بنك الأسئلة</label>
                                    <select id="filter-bank-folder" class="form-select">
                                        <option value="">اختر مجلد البنك</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">المجلد الفرعي</label>
                                    <select id="filter-subfolder" class="form-select" disabled>
                                        <option value="">اختر المجلد الفرعي</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-full" id="questions-table">
                                    <thead>
                                        <tr>
                                            <th>اختيار</th>
                                            <th>السؤال</th>
                                            <th>النوع</th>
                                            <th>الصعوبة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td colspan="4" class="text-muted">اختر مجلد البنك والمجلد الفرعي ثم اضغط بحث.</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                                <div class="btn-group btn-group-sm" role="group" aria-label="تحديد جماعي">
                                    <button id="btn-select-all" class="btn btn-outline-secondary"><i class="fas fa-check-double me-1"></i>تحديد الكل</button>
                                    <button id="btn-deselect-all" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>إلغاء الكل</button>
                                </div>
                                <div class="input-group input-group-sm" style="max-width: 240px;">
                                    <span class="input-group-text">عدد عشوائي</span>
                                    <input id="random-count" type="number" class="form-control" min="1" placeholder="عدد">
                                    <button id="btn-random-select" class="btn btn-outline-secondary"><i class="fas fa-shuffle me-1"></i>اختيار</button>
                                </div>
                                <div class="ms-auto d-flex align-items-center gap-2">
                                    <button id="btn-search" class="btn btn-sm btn-secondary"><i class="fas fa-search me-1"></i>بحث</button>
                                    <button id="btn-save" class="btn btn-sm btn-primary"><i class="fas fa-save me-1"></i>حفظ الربط</button>
                                </div>
                            </div>
                            <div id="save-status" class="mt-2"></div>
                        </div>

                        <div class="col-12">
                            <h5 class="mb-3">الأسئلة المرتبطة حالياً بالمجلد</h5>
                            @if($folder->questions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered align-middle table-full" id="attached-folder-questions-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>نص السؤال</th>
                                                <th>النوع</th>
                                                <th>إزالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($folder->questions as $q)
                                                <tr>
                                                    <td>{{ $q->id }}</td>
                                                    <td>
                                                        <div class="question-content border rounded p-2" style="max-height:160px; overflow:auto; background:#fafafa">
                                                            {!! $q->question_text !!}
                                                        </div>
                                                    </td>
                                                    <td>{{ $q->getTypeTextAttribute() }}</td>
                                                    <td>
                                                        <form action="{{ route('courses.folders.questions.detach', [$course->id, $folder->id, $q->id]) }}" method="POST" onsubmit="return confirm('تأكيد إزالة هذا السؤال من المجلد؟');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">لا توجد أسئلة مرتبطة بالمجلد بعد. قم بالبحث وتحديد الأسئلة ثم اضغط حفظ.</div>
                            @endif
                            <div class="mt-3">
                                <a href="{{ route('courses.folders.index', $course->id) }}" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left me-1"></i>العودة للمجلدات</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    var selected = new Set();
    var currentItems = [];
    var folderTree = [];
    // لم نعد نحتاج اختيار الدروس؛ الربط مباشرة بالمجلد

    function renderRows(items) {
        var tbody = $('#questions-table tbody');
        tbody.empty();
        currentItems = Array.isArray(items) ? items : [];
        if (!items || items.length === 0) {
            tbody.append('<tr><td colspan="4" class="text-muted">لا توجد نتائج مطابقة.</td></tr>');
            return;
        }
        items.forEach(function(item) {
            var checked = selected.has(item.id) ? 'checked' : '';
            var rowClass = selected.has(item.id) ? 'row-selected' : '';
            var row = `
                <tr class="${rowClass}">
                    <td><input type="checkbox" class="q-select" data-id="${item.id}" ${checked}></td>
                    <td>${item.question_text || ''}</td>
                    <td>${item.type || '-'}</td>
                    <td>${item.difficulty || '-'}</td>
                </tr>`;
            tbody.append(row);
        });
    }

    function populateBankFolders(tree) {
        var $parent = $('#filter-bank-folder');
        $parent.empty().append('<option value="">اختر مجلد البنك</option>');
        (tree || []).forEach(function(node){
            $parent.append(`<option value="${node.id}">${node.name}</option>`);
        });
        $('#filter-subfolder').prop('disabled', true).empty().append('<option value="">اختر المجلد الفرعي</option>');
    }

    function populateSubfolders(parentId) {
        var parent = (folderTree || []).find(function(n){ return String(n.id) === String(parentId); });
        var $child = $('#filter-subfolder');
        $child.empty();
        if (parent && parent.children && parent.children.length) {
            $child.prop('disabled', false).append('<option value="">اختر المجلد الفرعي</option>');
            parent.children.forEach(function(c){
                $child.append(`<option value="${c.id}">${c.name}</option>`);
            });
        } else {
            $child.prop('disabled', true).append('<option value="">لا توجد مجلدات فرعية</option>');
        }
    }

    function loadBankFolders() {
        $.getJSON('{{ route('api.question-bank.folders') }}')
            .done(function(tree){
                folderTree = Array.isArray(tree) ? tree : [];
                if (folderTree.length === 0) {
                    $('#filter-bank-folder').empty().append('<option value="">لا توجد مجلدات</option>');
                    $('#filter-subfolder').prop('disabled', true).empty().append('<option value="">اختر المجلد الفرعي</option>');
                    return;
                }
                populateBankFolders(folderTree);
            })
            .fail(function(xhr){
                console.error('Failed to load folder tree', xhr);
                var msg = 'تعذر تحميل المجلدات';
                if (xhr && xhr.status) { msg += ' (' + xhr.status + ')'; }
                $('#filter-bank-folder').empty().append('<option value="">' + msg + '</option>');
                $('#filter-subfolder').prop('disabled', true).empty().append('<option value="">اختر المجلد الفرعي</option>');
            });
    }

    function fetchQuestions() {
        var routeUrl = '{{ route('api.questions.filter') }}';
        var limit = 50;
        var parentId = $('#filter-bank-folder').val();
        var subId = $('#filter-subfolder').val();
        var $tbody = $('#questions-table tbody');

        if (!parentId && !subId) {
            $tbody.html('<tr><td colspan="4" class="text-warning">يرجى اختيار مجلد البنك أو المجلد الفرعي أولاً.</td></tr>');
            return;
        }

        $tbody.html('<tr><td colspan="4">جاري التحميل...</td></tr>');

        function fetchByFolder(id) { return $.getJSON(routeUrl, { limit: limit, folder_id: id }); }

        var requests = [];
        if (parentId) requests.push(fetchByFolder(parentId));
        if (subId && subId !== parentId) requests.push(fetchByFolder(subId));

        $.when.apply($, requests)
            .done(function() {
                var datasets;
                if (requests.length === 1) { datasets = [arguments[0]]; }
                else { datasets = Array.prototype.slice.call(arguments).map(function(a){ return a[0]; }); }
                var map = new Map();
                (datasets || []).forEach(function(arr){ (arr || []).forEach(function(item){ map.set(item.id, item); }); });
                var merged = Array.from(map.values());
                renderRows(merged);
            })
            .fail(function(){ $tbody.html('<tr><td colspan="4" class="text-danger">تعذر تحميل الأسئلة.</td></tr>'); });
    }

    $('#btn-search').on('click', fetchQuestions);
    $('#filter-bank-folder').on('change', function(){ populateSubfolders($(this).val()); });
    $('#filter-subfolder').on('change', function(){ fetchQuestions(); });

    $(document).on('change', '.q-select', function() {
        var id = parseInt($(this).data('id'));
        if ($(this).is(':checked')) { selected.add(id); $(this).closest('tr').addClass('row-selected'); }
        else { selected.delete(id); $(this).closest('tr').removeClass('row-selected'); }
    });

    $('#btn-select-all').on('click', function() {
        selected = new Set((currentItems || []).map(function(it){ return it.id; }));
        $('#questions-table .q-select').prop('checked', true);
        $('#questions-table tbody tr').addClass('row-selected');
    });
    $('#btn-deselect-all').on('click', function() {
        selected.clear();
        $('#questions-table .q-select').prop('checked', false);
        $('#questions-table tbody tr').removeClass('row-selected');
    });
    $('#btn-random-select').on('click', function() {
        var count = parseInt($('#random-count').val(), 10);
        var items = currentItems || [];
        if (!items.length) { $('#save-status').removeClass().addClass('text-warning').text('لا توجد نتائج للاختيار منها'); return; }
        if (isNaN(count) || count < 1) { $('#save-status').removeClass().addClass('text-warning').text('يرجى إدخال عدد صحيح أكبر من 0'); return; }
        if (count > items.length) { count = items.length; }
        selected.clear();
        $('#questions-table .q-select').prop('checked', false);
        $('#questions-table tbody tr').removeClass('row-selected');
        var ids = items.map(function(it){ return it.id; });
        ids.sort(function(){ return Math.random() - 0.5; });
        var picked = ids.slice(0, count);
        picked.forEach(function(id){
            selected.add(id);
            $('#questions-table .q-select[data-id="' + id + '"]').prop('checked', true).closest('tr').addClass('row-selected');
        });
    });

    // حفظ الربط للمجلد مباشرة
    $('#btn-save').on('click', function() {
        var ids = Array.from(selected);
        $('#btn-save').prop('disabled', true);
        $('#save-status').removeClass().addClass('text-muted').text('جاري الحفظ...');
        $.ajax({
            url: '{{ route('courses.folders.questions.store', [$course->id, $folder->id]) }}',
            method: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), question_ids: ids },
        }).done(function(resp) {
            $('#save-status').removeClass().addClass('text-success').text(resp.message || 'تم حفظ الأسئلة بنجاح');
            // تحديث قسم الأسئلة المرتبطة بالمجلد بعد الحفظ (اختياري: إعادة تحميل الصفحة)
            // location.reload();
        }).fail(function(xhr) {
            var msg = 'حدث خطأ أثناء الحفظ';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            $('#save-status').removeClass().addClass('text-danger').text(msg);
        }).always(function() {
            $('#btn-save').prop('disabled', false);
        });
    });

    loadBankFolders();
});
</script>
@endpush