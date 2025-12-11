@extends('layouts.master')
@section('title', 'إدارة طلبات الاشتراك')
@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-1">إدارة طلبات الاشتراك</h1>
                <p class="text-muted mb-0">راجع واعتمد الطلبات بسهولة مع فلاتر سريعة</p>
            </div>
            <div class="text-end">
                <div class="px-4 py-3 bg-light rounded-3">
                    <div class="small text-primary fw-bold">إجمالي الطلبات</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $subscriptions->total() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Pause Requests -->
    @if(($pauseRequests ?? collect())->count())
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">طلبات إيقاف مؤقت قيد المراجعة</h2>
                <span class="badge bg-secondary">{{ $pauseRequests->total() }} طلب</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الدورة</th>
                            <th>الأيام المطلوبة</th>
                            <th>السبب</th>
                            <th>تاريخ الطلب</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pauseRequests as $pr)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $pr->subscription?->student?->name }}</div>
                                    <div class="text-muted small">{{ $pr->subscription?->student?->phone }}</div>
                                </td>
                                <td>{{ $pr->subscription?->course?->name }}</td>
                                <td>{{ $pr->days }} يوم</td>
                                <td><span class="small text-muted">{{ $pr->reason }}</span></td>
                                <td>{{ $pr->created_at?->locale('ar')->translatedFormat('j F Y، g:i a') }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('pause-requests.approve', $pr) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">الموافقة</button>
                                    </form>
                                    <form method="POST" action="{{ route('pause-requests.reject', $pr) }}" class="d-inline ms-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">رفض</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($pauseRequests->hasPages())
                <div class="card-footer bg-white">
                    {{ $pauseRequests->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <!-- Quick Status Tabs -->
            <ul class="nav nav-pills mb-3" id="statusTabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#" data-status="">الكل</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-status="pending">في الانتظار</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-status="approved">مقبول</a>
                </li>
                <li class="nav-item"> 
                    <a class="nav-link" href="#" data-status="rejected">مرفوض</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-status="paused">موقوف مؤقتًا</a>
                </li>
            </ul>

            <!-- Advanced Filters -->
            <form method="GET" action="{{ route('courses.subscriptions') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="subject_id" class="form-label">الدورة</label>
                    <select name="subject_id" id="subject_id" class="form-select">
                        <option value="">جميع المواد</option>
                        @foreach($courses as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">الحالة</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">جميع الحالات</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>في الانتظار</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>مقبول</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>مرفوض</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="subscriptionSearch" class="form-label">بحث سريع</label>
                    <input type="text" id="subscriptionSearch" class="form-control" placeholder="ابحث باسم الطالب أو الهاتف أو الدورة">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Subscriptions Table -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0" id="subscriptionsTable">
                <thead class="table-light sticky-top">
                    <tr>
                        <th role="button" class="sortable" data-key="student">الطالب</th>
                        <th role="button" class="sortable" data-key="subject">الدورة</th>
                        <th role="button" class="sortable" data-key="status">الحالة</th>
                        <th>المدة / المتبقي</th>
                        {{-- <th>تفاصيل</th> --}}
                        <th role="button" class="sortable" data-key="created">التواريخ</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($subscriptions as $subscription)
                    <tr class="subscription-row"
                        data-student="{{ $subscription->student->name }}"
                        data-phone="{{ $subscription->student->phone }}"
                        data-subject="{{ $subscription->course->name }}"
                        data-status="{{ $subscription->status }}"
                        data-created="{{ $subscription->created_at->timestamp }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $subscription->student && $subscription->student->photo ? Storage::url($subscription->student->photo) : asset('assets/images/blog/blog-list-client-img.jpg') }}" alt="صورة الطالب" class="rounded-circle border" style="width:36px;height:36px;object-fit:cover;">
                                <div>
                                    <div class="fw-semibold">{{ $subscription->student->name }}</div>
                                    <div class="text-muted small">{{ $subscription->student->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold d-flex align-items-center flex-wrap gap-2">
                                <span>{{ $subscription->course->name }}</span>

                            </div>
                        </td>
                        <td>
                            @if($subscription->status === 'pending')
                                <span class="badge bg-warning text-dark"> في الانتظار</span>
                            @elseif($subscription->status === 'approved')
                                <span class="badge bg-success"> مقبول</span>
                            @elseif($subscription->status === 'paused')
                                <span class="badge bg-secondary"> موقوف مؤقتًا</span>
                            @else
                                <span class="badge bg-danger"> مرفوض</span>
                            @endif
                        </td>

                        <td>
                            @if($subscription->duration_days)
                                <div class="small">مدة: {{ $subscription->duration_days }} يوم</div>
                                @php($remaining = $subscription->remaining_days)
                                @if(!is_null($remaining))
                                    <div class="small {{ $remaining > 0 ? 'text-success' : 'text-danger' }}">متبقي: {{ $remaining }} يوم</div>
                                @endif
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" onclick="openDatesModal(
                                '{{ $subscription->created_at->locale('ar')->translatedFormat('j F Y، g:i a') }}',
                                '{{ $subscription->approved_at ? $subscription->approved_at->locale('ar')->translatedFormat('j F Y، g:i a') : '' }}',
                                '{{ $subscription->starts_at ? $subscription->starts_at->locale('ar')->translatedFormat('j F Y، g:i a') : '' }}',
                                '{{ $subscription->ends_at ? $subscription->ends_at->locale('ar')->translatedFormat('j F Y، g:i a') : '' }}'
                            )">
                                <i class="fas fa-calendar-alt"></i> عرض التواريخ
                            </button>
                        </td>
                        <td class="text-end">
                            @if($subscription->isPending())
                                <button class="btn btn-success btn-sm" onclick="openApproveModal({{ $subscription->id }})">قبول</button>
                                <button class="btn btn-danger btn-sm" onclick="openRejectModal({{ $subscription->id }})">رفض</button>
                                <button class="btn btn-outline-danger btn-sm" onclick="openDeleteModal({{ $subscription->id }})">حذف</button>
                            @elseif($subscription->isApproved())
                                <button class="btn btn-outline-secondary btn-sm" onclick="openPauseModal({{ $subscription->id }})" data-pause-id="{{ $subscription->id }}">إيقاف مؤقت</button>
                                <button class="btn btn-outline-danger btn-sm" onclick="openDeleteModal({{ $subscription->id }})">حذف</button>
                            @elseif($subscription->isPaused())
                                <button class="btn btn-primary btn-sm" onclick="openResumeModal({{ $subscription->id }})">تشغيل الاشتراك</button>
                                <button class="btn btn-outline-danger btn-sm" onclick="openDeleteModal({{ $subscription->id }})">حذف</button>
                            @else
                                <button class="btn btn-outline-danger btn-sm" onclick="openDeleteModal({{ $subscription->id }})">حذف</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">لا توجد طلبات اشتراك</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($subscriptions->hasPages())
            <div class="card-footer bg-white">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="approveForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">قبول طلب الاشتراك</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">هل أنت متأكد من قبول هذا الطلب؟</p>
                <div class="mb-3">
                    <label class="form-label">مدة الاشتراك (بالأيام)</label>
                    <input type="number" name="duration_days" class="form-control" value="30" min="1" max="365" />
                </div>
                <div class="mb-3">
                    <label class="form-label">ملاحظات (اختياري)</label>
                    <textarea name="teacher_notes" class="form-control" rows="3" placeholder="إن أردت، أضف ملاحظة للطالب"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-success">قبول</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="rejectForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">رفض طلب الاشتراك</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">يرجى توضيح سبب الرفض:</p>
                <div class="mb-3">
                    <textarea name="teacher_notes" class="form-control" rows="3" required placeholder="اكتب سبب الرفض ليطلع عليه الطالب"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger">رفض</button>
            </div>
        </form>
    </div>
</div>

<!-- Pause Modal -->
<div class="modal fade" id="pauseModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="pauseForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">إيقاف الاشتراك مؤقتًا</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">سيتم منع الطالب من الوصول للدروس أثناء الإيقاف. هل أنت متأكد؟</p>
                <div class="mb-3">
                    <label class="form-label">سبب الإيقاف (اختياري)</label>
                    <textarea name="teacher_notes" class="form-control" rows="3" placeholder="إن أردت، أضف سبب الإيقاف"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-outline-secondary">إيقاف مؤقت</button>
            </div>
        </form>
    </div>
</div>

<!-- Resume Modal -->
<div class="modal fade" id="resumeModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="resumeForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">تشغيل الاشتراك</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">سيتم إعادة تمكين الوصول للدروس. هل أنت متأكد؟</p>
                <div class="mb-3">
                    <label class="form-label">ملاحظات (اختياري)</label>
                    <textarea name="teacher_notes" class="form-control" rows="3" placeholder="يمكنك إضافة ملاحظة للطالب"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">تشغيل</button>
            </div>
        </form>
    </div>
</div>

<!-- Dates Modal -->
<div class="modal fade" id="datesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تواريخ الاشتراك</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group list-group-flush" id="datesList">
                    <!-- Dates will be injected here -->
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">حذف الاشتراك</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">هل أنت متأكد من حذف هذا الاشتراك؟ هذا الإجراء لا يمكن التراجع عنه.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger">حذف</button>
            </div>
        </form>
    </div>
</div>

<script>
function openApproveModal(id) {
    document.getElementById('approveForm').action = `/subscriptions/${id}/approve`;
    var modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}
function openRejectModal(id) {
    document.getElementById('rejectForm').action = `/subscriptions/${id}/reject`;
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
function openPauseModal(id) {
    try {
        console.log('openPauseModal', id);
        var form = document.getElementById('pauseForm');
        if (!form) { alert('تعذر العثور على نموذج الإيقاف'); return; }
        form.action = `/subscriptions/${id}/pause`;
        var modalEl = document.getElementById('pauseModal');
        if (!modalEl) { alert('تعذر العثور على نافذة الإيقاف'); return; }
        if (window.bootstrap && bootstrap.Modal) {
            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else {
            //Fallback بسيط في حال عدم تحميل سكربت Bootstrap
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            modalEl.removeAttribute('aria-hidden');
        }
    } catch (e) {
        console.error(e);
        alert('حدث خطأ عند فتح نافذة الإيقاف');
    }
}

function openResumeModal(id) {
    try {
        var form = document.getElementById('resumeForm');
        if (!form) { alert('تعذر العثور على نموذج التشغيل'); return; }
        form.action = `/subscriptions/${id}/resume`;
        var modalEl = document.getElementById('resumeModal');
        if (!modalEl) { alert('تعذر العثور على نافذة التشغيل'); return; }
        if (window.bootstrap && bootstrap.Modal) {
            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else {
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            modalEl.removeAttribute('aria-hidden');
        }
    } catch (e) {
        console.error(e);
        alert('حدث خطأ عند فتح نافذة التشغيل');
    }
}

function openDatesModal(created, approved, start, end) {
    var list = document.getElementById('datesList');
    if (!list) return;
    list.innerHTML = '';
    
    var items = [
        { label: 'تاريخ الطلب', value: created },
        { label: 'تاريخ الرد', value: approved },
        { label: 'تاريخ البدء', value: start },
        { label: 'تاريخ الانتهاء', value: end }
    ];

    items.forEach(function(item) {
        if (item.value) {
            var li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center';
            li.innerHTML = '<span class="fw-bold">' + item.label + ':</span> <span dir="ltr">' + item.value + '</span>';
            list.appendChild(li);
        }
    });
    
    var modalEl = document.getElementById('datesModal');
    if (window.bootstrap && bootstrap.Modal) {
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    } else {
        modalEl.classList.add('show');
        modalEl.style.display = 'block';
    }
}

function openDeleteModal(id) {
    try {
        var form = document.getElementById('deleteForm');
        if (!form) { alert('تعذر العثور على نموذج الحذف'); return; }
        form.action = `/subscriptions/${id}`;
        var modalEl = document.getElementById('deleteModal');
        if (!modalEl) { alert('تعذر العثور على نافذة الحذف'); return; }
        if (window.bootstrap && bootstrap.Modal) {
            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else {
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            modalEl.removeAttribute('aria-hidden');
        }
    } catch (e) {
        console.error(e);
        alert('حدث خطأ عند فتح نافذة الحذف');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('subscriptionSearch');
    var rows = Array.from(document.querySelectorAll('.subscription-row'));
    var tabs = document.querySelectorAll('#statusTabs .nav-link');
    var activeStatus = '';

    function applyFilters() {
        var q = (input && input.value ? input.value.toLowerCase() : '').trim();
        rows.forEach(function (row) {
            var student = (row.getAttribute('data-student') || '').toLowerCase();
            var phone = (row.getAttribute('data-phone') || '').toLowerCase();
            var subject = (row.getAttribute('data-subject') || '').toLowerCase();
            var status = row.getAttribute('data-status') || '';
            var matchText = !q || student.includes(q) || phone.includes(q) || subject.includes(q);
            var matchStatus = !activeStatus || status === activeStatus;
            row.style.display = (matchText && matchStatus) ? '' : 'none';
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            tabs.forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');
            activeStatus = this.getAttribute('data-status') || '';
            applyFilters();
        });
    });

    if (input) {
        input.addEventListener('input', applyFilters);
    }

    var headers = document.querySelectorAll('#subscriptionsTable thead th.sortable');
    var tbody = document.querySelector('#subscriptionsTable tbody');
    var sortState = {};

    function sortBy(key) {
        var order = sortState[key] === 'asc' ? 'desc' : 'asc';
        sortState[key] = order;
        var sorted = rows.slice().sort(function (a, b) {
            var av, bv;
            if (key === 'created') {
                av = parseInt(a.getAttribute('data-created') || '0', 10);
                bv = parseInt(b.getAttribute('data-created') || '0', 10);
            } else {
                av = (a.getAttribute('data-' + key) || '').toLowerCase();
                bv = (b.getAttribute('data-' + key) || '').toLowerCase();
            }
            if (av < bv) return order === 'asc' ? -1 : 1;
            if (av > bv) return order === 'asc' ? 1 : -1;
            return 0;
        });
        sorted.forEach(function (row) { tbody.appendChild(row); });
    }

    headers.forEach(function (th) {
        th.addEventListener('click', function () {
            var key = th.getAttribute('data-key');
            sortBy(key);
        });
    });
});
</script>
@endsection
