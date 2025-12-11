@extends('layouts.master')
@section('title', 'إدارة أسئلة الدرس: ' . $lesson->title)
@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-circle-question me-2"></i> إدارة أسئلة الدرس</h3>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="badge bg-secondary">الدرس: {{ $lesson->title }}</span>
                        @if($lesson->schoolClass) <span class="badge bg-info">{{ $lesson->schoolClass->name }}</span> @endif
                        @if($lesson->course) <span class="badge" style="background-color: {{ $lesson->course->color ?? '#007bff' }}; color: #fff">{{ $lesson->course->name }}</span> @endif
                        <a href="{{ route('lessons.quiz.preview', $lesson->id) }}" class="btn btn-outline-primary btn-sm">
                            معاينة الاختبار
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <style>
                        /* إبراز الصف عند التحديد (أخضر) */
                        .row-selected { background-color: #dcfce7 !important; }
                        .row-selected td { background-color: #dcfce7 !important; }
                        .row-selected .question-content { background-color: #eefcf3 !important; }
                        .row-selected { box-shadow: inset 3px 0 0 0 #22c55e; }

                        /* 1) استخدام accent-color إن كان مدعوماً */
                        #questions-table .q-select:checked,
                        #attached-questions-table .attached-select:checked {
                            accent-color: #22c55e !important;
                        }

                        /* 2) تجاوز أنماط Bootstrap custom checkbox (.form-check-input) */
                        /* نستخدم SVG صغير مضمّن (علامة بيضاء) لعرضها داخل المربع الأخضر */
                        .form-check-input:checked {
                            background-color: #22c55e !important;
                            border-color: #22c55e !important;
                            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='white' d='M13.485 1.929a1 1 0 0 1 1.415 1.414L7.121 11.85a1 1 0 0 1-1.414 0L1.1 7.244A1 1 0 1 1 2.514 5.83l3.293 3.293 7.678-7.679z'/%3E%3C/svg%3E") !important;
                            background-size: 66% 66% !important;
                            background-position: center center !important;
                            background-repeat: no-repeat !important;
                        }

                        .form-check-input:focus {
                            box-shadow: 0 0 0 .2rem rgba(34,197,94,.25) !important;
                        }

                        /* 3) للـ checkboxes العادية داخل #questions-table (الـ q-select) — نرسمها يدوياً
                           هذا مفيد لو المتصفح لا يطبق accent-color أو لو تريد مظهر ثابت */
                        #questions-table input[type="checkbox"].q-select,
                        #attached-questions-table input[type="checkbox"].attached-select.customize {
                            /* لا نغيّر إذا كان لديك بالفعل .form-check-input; هذا يستهدف العناصر البسيطة */
                        }

                        /* نطبّق استايل مخصص فقط على عناصر q-select إن لم تكن تملك class form-check-input */
                        #questions-table input[type="checkbox"].q-select:not(.form-check-input),
                        #attached-questions-table input[type="checkbox"].attached-select:not(.form-check-input) {
                            -webkit-appearance: none;
                            appearance: none;
                            width: 18px;
                            height: 18px;
                            border: 1.6px solid #adb5bd;
                            border-radius: 4px;
                            display: inline-block;
                            vertical-align: middle;
                            position: relative;
                            background-color: #fff;
                            transition: background-color .12s ease, border-color .12s ease, box-shadow .12s ease;
                        }

                        /* مربع محدد */
                        #questions-table input[type="checkbox"].q-select:not(.form-check-input):checked,
                        #attached-questions-table input[type="checkbox"].attached-select:not(.form-check-input):checked {
                            background-color: #22c55e;
                            border-color: #22c55e;
                            box-shadow: none;
                            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='white' d='M13.485 1.929a1 1 0 0 1 1.415 1.414L7.121 11.85a1 1 0 0 1-1.414 0L1.1 7.244A1 1 0 1 1 2.514 5.83l3.293 3.293 7.678-7.679z'/%3E%3C/svg%3E");
                            background-size: 66% 66%;
                            background-position: center center;
                            background-repeat: no-repeat;
                        }

                        /* تركيز عند التبويب */
                        #questions-table input[type="checkbox"].q-select:not(.form-check-input):focus,
                        #attached-questions-table input[type="checkbox"].attached-select:not(.form-check-input):focus {
                            outline: none;
                            box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
                        }

                        /* تصغير احتمالي لتوافق الارتفاع داخل الخلايا */
                        #questions-table td, #attached-questions-table td { vertical-align: middle; }
                        input[type="checkbox"]:checked {
    accent-color: #22c55e !important;
}

/* أو تخصيص أدق للجداول المعنية */
#questions-table input[type="checkbox"]:checked,
#attached-questions-table input[type="checkbox"]:checked {
    accent-color: #22c55e !important;
}
                    </style>
                    <div class="">

                                            <!-- البحث والإضافة -->
                        <div class="">
                            <h5 class="mb-3">بحث وإضافة أسئلة</h5>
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

                            <!-- شريط أدوات بنك الأسئلة (أزرار بجانب بعض بتصميم موحّد) -->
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
                    </div>
                        <!-- الأسئلة المرتبطة حالياً -->
                        <div class="">
                            <h5 class="mb-3">الأسئلة المرتبطة حالياً</h5>
                            @if($lesson->questions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered align-middle table-full" id="attached-questions-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th>اختيار</th>
                                                <th>#</th>
                                                <th>نص السؤال</th>
                                                <th>النوع</th>
                                                <th>الصعوبة</th>
                                                <th>معاينه </th>
                                                <th>حذف الربط</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lesson->questions as $q)
                                                <tr>
                                                    <td style="width:56px">
                                                        <input type="checkbox" class="form-check-input attached-select" data-id="{{ $q->id }}">
                                                    </td>
                                                    <td>{{ $q->pivot->order ?? '-' }}</td>
                                                    <td>
                                                        <div class="question-content border rounded p-2" style="max-height:160px; overflow:auto; background:#fafafa">
                                                            {!! $q->question_text !!}
                                                        </div>
                                                    </td>
                                                    <td>{{ $q->type ?? '-' }}</td>
                                                    <td>{{ $q->difficulty_level ?? '-' }}</td>
                                                    <td>
                                                        <a href="{{ route('questions.show', $q->id) }}" class="btn btn-sm btn-outline-primary" title="معاينه  السؤال">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <form method="POST" action="{{ route('lessons.questions.detach', [$lesson->id, $q->id]) }}" onsubmit="return confirm('هل تريد إزالة ربط هذا السؤال من الدرس؟');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="حذف الربط">
                                                                <i class="fas fa-unlink"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!-- شريط أدوات احترافي للحذف الجماعي أسفل الجدول -->
                                <div class="border-top bg-light rounded-1 p-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="btn-group" role="group" aria-label="تحديد جماعي">
                                        <button id="btn-attached-select-all" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-check-double me-1"></i> تحديد الكل
                                        </button>
                                        <button id="btn-attached-deselect-all" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-times me-1"></i> إلغاء الكل
                                        </button>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <button id="btn-attached-delete" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash-alt me-1"></i> حذف المحدد
                                        </button>
                                        <span id="detach-status" class="small"></span>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning"><i class="fas fa-info-circle me-1"></i> لا توجد أسئلة مرتبطة بهذا الدرس حتى الآن.</div>
                            @endif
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
    var selected = new Set(@json($lesson->questions->pluck('id')));
    var currentItems = [];
    var folderTree = [];
    var attachedSelected = new Set();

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

        function fetchByFolder(id) {
            return $.getJSON(routeUrl, { limit: limit, folder_id: id });
        }

        var requests = [];
        if (parentId) requests.push(fetchByFolder(parentId));
        if (subId && subId !== parentId) requests.push(fetchByFolder(subId));

        $.when.apply($, requests)
            .done(function() {
                var datasets;
                if (requests.length === 1) {
                    datasets = [arguments[0]];
                } else {
                    datasets = Array.prototype.slice.call(arguments).map(function(a){ return a[0]; });
                }
                var map = new Map();
                (datasets || []).forEach(function(arr){
                    (arr || []).forEach(function(item){ map.set(item.id, item); });
                });
                var merged = Array.from(map.values());
                renderRows(merged);
            })
            .fail(function(){
                $tbody.html('<tr><td colspan="4" class="text-danger">تعذر تحميل الأسئلة.</td></tr>');
            });
    }

    $('#btn-search').on('click', fetchQuestions);

    $('#filter-bank-folder').on('change', function(){
        populateSubfolders($(this).val());
    });

    $('#filter-subfolder').on('change', function(){
        fetchQuestions();
    });

    $(document).on('change', '.q-select', function() {
        var id = parseInt($(this).data('id'));
        if ($(this).is(':checked')) {
            selected.add(id);
            $(this).closest('tr').addClass('row-selected');
        } else {
            selected.delete(id);
            $(this).closest('tr').removeClass('row-selected');
        }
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
        if (!items.length) {
            $('#save-status').removeClass().addClass('text-warning').text('لا توجد نتائج للاختيار منها');
            return;
        }
        if (isNaN(count) || count < 1) {
            $('#save-status').removeClass().addClass('text-warning').text('يرجى إدخال عدد صحيح أكبر من 0');
            return;
        }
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

    $('#btn-save').on('click', function() {
        var ids = Array.from(selected);
        $('#btn-save').prop('disabled', true);
        $('#save-status').removeClass().addClass('text-muted').text('جاري الحفظ...');
        $.ajax({
            url: '{{ route('lessons.questions.store', $lesson) }}',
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
            $('#btn-save').prop('disabled', false);
        });
    });

    $(document).on('change', '.attached-select', function(){
        var id = parseInt($(this).data('id'));
        if ($(this).is(':checked')) {
            attachedSelected.add(id);
            $(this).closest('tr').addClass('row-selected');
        } else {
            attachedSelected.delete(id);
            $(this).closest('tr').removeClass('row-selected');
        }
    });

    $('#btn-attached-select-all').on('click', function(){
        attachedSelected = new Set($('#attached-questions-table .attached-select').map(function(){ return parseInt($(this).data('id')); }).get());
        $('#attached-questions-table .attached-select').prop('checked', true);
        $('#attached-questions-table tbody tr').addClass('row-selected');
    });

    $('#btn-attached-deselect-all').on('click', function(){
        attachedSelected.clear();
        $('#attached-questions-table .attached-select').prop('checked', false);
        $('#attached-questions-table tbody tr').removeClass('row-selected');
    });

    $('#btn-attached-delete').on('click', function(){
        var ids = Array.from(attachedSelected);
        if (!ids.length) {
            $('#detach-status').removeClass().addClass('text-warning').text('لم يتم اختيار أي أسئلة');
            return;
        }
        if (!confirm('هل تريد حذف ربط جميع الأسئلة المحددة؟')) return;
        $('#btn-attached-delete').prop('disabled', true);
        $('#detach-status').removeClass().addClass('text-muted').text('جاري الحذف...');
        $.ajax({
            url: '{{ route('lessons.questions.bulk-detach', $lesson) }}',
            method: 'POST', // سنرسل POST مع spoof DELETE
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

    loadBankFolders();
});
</script>
@endpush
