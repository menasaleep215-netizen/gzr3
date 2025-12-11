@extends('layouts.master')
@section('title', 'إدارة أسئلة الاختبار: ' . $folder->name)
@section('content')
@php use Illuminate\Support\Str; @endphp
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-circle-question me-2"></i> إدارة أسئلة الاختبار</h3>
                    <div>
                        <span class="badge bg-secondary">المجلد: {{ $folder->name }}</span>
                        @if($course) <span class="badge" style="background-color: {{ $course->color ?? '#007bff' }}; color: #fff">{{ $course->name }}</span> @endif
                        <a href="{{ route('courses.folders.index', $course->id) }}" class="btn btn-sm  border"> رجـــوع</a>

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
                                <div class="col-12">
                                    <label class="form-label">مجلد بنك الأسئلة</label>
                                    <div class="d-flex align-items-center flex-wrap bg-light border rounded p-2" style="gap:8px;">
                                        <select id="filter-folder" class="form-select" style="min-width:220px;">
                                            <option value="" disabled>اختر مجلدًا...</option>
                                        </select>
                                        <select id="selection-mode" class="form-select form-select-sm" style="width:160px;">
                                            <option value="manual">يدوي</option>
                                            <option value="random" selected>عشوائي</option>
                                        </select>
                                        <input id="filter-count" type="number" min="1" class="form-control form-control-sm" placeholder="عدد الأسئلة" style="max-width:160px;">
                                        <button id="btn-save-inline" type="button" class="btn btn-sm btn-primary">اضافة</button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-full" id="questions-table">
                                    <thead>
                                        <tr>
                                            <th>اختيار</th>
                                            <th>السؤال</th>
                                            <!-- <th>النوع</th>
                                            <th>الصعوبة</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td colspan="2" class="text-muted">  .</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-2">
                                <span id="bank-count" class="badge bg-primary">عدد أسئلة البنك: 0</span>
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
                                                <th>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="attached-select-toggle">
                                    </div>
                                                </th>
                                                <th>نص السؤال</th>
                                                <th>
                                                                                            <button id="btn-attached-delete" class="" style="font-size: 23px;color: red;">
                                            <i class="fas fa-trash-alt me-1"></i>  
                                        </button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($folder->questions as $q)
                                                <tr>
                                                    <td style="width:56px"><input type="checkbox" class="form-check-input attached-select" data-id="{{ $q->id }}"></td>
                                                    <td>
                                                        <div class="question-content border rounded p-2" style="max-height:160px; overflow:auto; background:#fafafa">
                                                        {{ $q->question_name }}
                                                        {!! $q->question_text !!}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('courses.folders.questions.detach', [$course->id, $folder->id, $q->id]) }}" method="POST" onsubmit="return confirm('تأكيد إزالة ربط السؤال من المجلد؟');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" style="font-size: 23px;color: red;">
                                                                <i class="fas fa-trash-alt me-1"></i>
                                                            </button>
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
    var attachedSelected = new Set();

    function renderRows(items) {
        var tbody = $('#questions-table tbody');
        tbody.empty();
        currentItems = Array.isArray(items) ? items : [];
        if (!items || items.length === 0) {
            tbody.append('<tr><td colspan="2" class="text-muted">لا توجد نتائج مطابقة.</td></tr>');
            return;
        }
        items.forEach(function(item) {
            var checked = selected.has(item.id) ? 'checked' : '';
            var rowClass = selected.has(item.id) ? 'row-selected' : '';
            var row = `
                <tr class="${rowClass}">
                    <td>
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <input type="checkbox" class="q-select" data-id="${item.id}" ${checked}>
                        </div>
                    </td>
                    <td>${item.question_text || ''}</td>

                </tr>`;
            tbody.append(row);
        });
        $('#bank-count').text('عدد أسئلة البنك: ' + (items.length || 0));
    }

    function flattenFolders(nodes, depth = 0, result = []) {
        (nodes || []).forEach(function(node) {
            result.push({ id: node.id, name: node.name, depth: depth });
            if (node.children && node.children.length > 0) {
                flattenFolders(node.children, depth + 1, result);
            }
        });
        return result;
    }

    function loadBankFolders() {
        $.getJSON('{{ route('api.question-bank.folders') }}')
            .done(function(tree){
                var $select = $('#filter-folder');
                $select.empty();
                var flatList = flattenFolders(tree);
                if (flatList.length === 0) {
                    $select.append('<option value="" disabled>لا توجد مجلدات</option>');
                    return;
                }
                flatList.forEach(function(folder) {
                    var indent = '&nbsp;&nbsp;&nbsp;'.repeat(folder.depth);
                    var symbol = folder.depth > 0 ? '└─ ' : '';
                    $select.append(`<option value="${folder.id}">${indent}${symbol}${folder.name}</option>`);
                });
            })
            .fail(function(xhr){
                console.error('Failed to load folder tree', xhr);
                $('#filter-folder').empty().append('<option value="">تعذر تحميل المجلدات</option>');
            });
    }

    function fetchQuestions() {
        var routeUrl = '{{ route('api.questions.filter') }}';
        var limit = parseInt($('#filter-count').val(), 10);
        if (isNaN(limit) || limit < 1) { limit = 50; }
        var folderId = $('#filter-folder').val();
        var mode = ($('#selection-mode').val() || 'manual');
        var $tbody = $('#questions-table tbody');
        if (!folderId) {
            $tbody.html('<tr><td colspan="2" class="text-warning">يرجى اختيار مجلد.</td></tr>');
            return;
        }
        $tbody.html('<tr><td colspan="2">جاري التحميل...</td></tr>');
        $.getJSON(routeUrl, { limit: limit, folder_id: folderId })
            .done(function(data) {
                if (mode === 'random') { data = (data || []).sort(function(){ return Math.random() - 0.5; }); }
                renderRows(data);
                if (mode === 'random') {
                    selected = new Set((data || []).map(function(it){ return it.id; }));
                    $('#questions-table .q-select').prop('checked', true);
                    $('#questions-table tbody tr').addClass('row-selected');
                }
            })
            .fail(function(){ $tbody.html('<tr><td colspan="2" class="text-danger">تعذر تحميل الأسئلة.</td></tr>'); });
    }

    $('#btn-search').on('click', fetchQuestions);
    $('#filter-folder').on('change', function(){ fetchQuestions(); });
    $('#selection-mode').on('change', function(){
        var mode = ($(this).val() || 'manual');
        if (mode === 'random') {
            if ((currentItems || []).length > 0) {
                selected = new Set((currentItems || []).map(function(it){ return it.id; }));
                $('#questions-table .q-select').prop('checked', true);
                $('#questions-table tbody tr').addClass('row-selected');
            } else {
                fetchQuestions();
            }
        } else {
            selected.clear();
            $('#questions-table .q-select').prop('checked', false);
            $('#questions-table tbody tr').removeClass('row-selected');
        }
    });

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
            $('#questions-table .q-select[data-id="' + id + '"]').prop('checked', true);
            $('#questions-table .q-select[data-id="' + id + '"]').closest('tr').addClass('row-selected');
        });
    });

    function saveSelection() {
        var mode = ($('#selection-mode').val() || 'manual');
        var ids = (mode === 'random')
            ? (currentItems || []).map(function(it){ return it.id; })
            : Array.from(selected);
        var $btns = $('#btn-save, #btn-save-inline');
        $btns.prop('disabled', true);
        $('#save-status').removeClass().addClass('text-muted').text('جاري الحفظ...');
        $.ajax({
            url: '{{ route('courses.folders.questions.store', [$course->id, $folder->id]) }}',
            method: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), question_ids: ids },
        }).done(function(resp) {
            $('#save-status').removeClass().addClass('text-success').text(resp.message || 'تم حفظ الأسئلة بنجاح');
            setTimeout(function(){ location.reload(); }, 800);
        }).fail(function(xhr) {
            var msg = 'حدث خطأ أثناء الحفظ';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            $('#save-status').removeClass().addClass('text-danger').text(msg);
        }).always(function() {
            $btns.prop('disabled', false);
        });
    }
    $('#btn-save').on('click', saveSelection);
    $('#btn-save-inline').on('click', saveSelection);

    function syncAttachedToggle() {
        var total = $('#attached-folder-questions-table .attached-select').length;
        var checked = $('#attached-folder-questions-table .attached-select:checked').length;
        $('#attached-select-toggle').prop('checked', total > 0 && checked === total);
    }

    $(document).on('change', '.attached-select', function(){
        var id = parseInt($(this).data('id'));
        if ($(this).is(':checked')) { attachedSelected.add(id); $(this).closest('tr').addClass('row-selected'); }
        else { attachedSelected.delete(id); $(this).closest('tr').removeClass('row-selected'); }
        syncAttachedToggle();
    });

    $('#attached-select-toggle').on('change', function(){
        if ($(this).is(':checked')) {
            attachedSelected = new Set($('#attached-folder-questions-table .attached-select').map(function(){ return parseInt($(this).data('id')); }).get());
            $('#attached-folder-questions-table .attached-select').prop('checked', true);
            $('#attached-folder-questions-table tbody tr').addClass('row-selected');
        } else {
            attachedSelected.clear();
            $('#attached-folder-questions-table .attached-select').prop('checked', false);
            $('#attached-folder-questions-table tbody tr').removeClass('row-selected');
        }
    });

    $('#btn-attached-delete').on('click', function(){
        var ids = Array.from(attachedSelected);
        if (!ids.length) { $('#detach-status').removeClass().addClass('text-warning').text('لم يتم اختيار أي أسئلة'); return; }
        if (!confirm('هل تريد حذف ربط جميع الأسئلة المحددة؟')) return;
        $('#btn-attached-delete').prop('disabled', true);
        $('#detach-status').removeClass().addClass('text-muted').text('جاري الحذف...');
        $.ajax({
            url: '{{ route('courses.folders.questions.bulk-detach', [$course->id, $folder->id]) }}',
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE',
                question_ids: ids
            }
        }).done(function(resp){
            $('#detach-status').removeClass().addClass('text-success').text(resp.message || 'تم الحذف بنجاح');
            setTimeout(function(){ location.reload(); }, 800);
        }).fail(function(xhr){
            var msg = 'فشل الحذف';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            $('#detach-status').removeClass().addClass('text-danger').text(msg);
        }).always(function(){
            $('#btn-attached-delete').prop('disabled', false);
        });
    });

    syncAttachedToggle();
    loadBankFolders();
});
</script>
@endpush
