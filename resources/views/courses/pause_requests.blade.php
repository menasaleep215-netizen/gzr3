@extends('layouts.master')
@section('title', 'طلبات الإيقاف المؤقت')
@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-1">طلبات الإيقاف المؤقت</h1>
                <p class="text-muted mb-0">إدارة الطلبات بحسب الحالة والدورة</p>
            </div>
            <div class="text-end">
                <div class="px-4 py-3 bg-light rounded-3">
                    <div class="small text-primary fw-bold">إجمالي الطلبات</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $pauseRequests->total() }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <ul class="nav nav-pills mb-3" id="statusTabs">
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === null ? 'active' : '' }}" href="{{ route('pause-requests.index') }}">الكل</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === 'pending' ? 'active' : '' }}" href="{{ route('pause-requests.index', ['status' => 'pending'] + request()->except('page')) }}">في الانتظار</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === 'approved' ? 'active' : '' }}" href="{{ route('pause-requests.index', ['status' => 'approved'] + request()->except('page')) }}">مقبول</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === 'rejected' ? 'active' : '' }}" href="{{ route('pause-requests.index', ['status' => 'rejected'] + request()->except('page')) }}">مرفوض</a>
                </li>
            </ul>

            <form method="GET" action="{{ route('pause-requests.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="subject_id" class="form-label">الدورة</label>
                    <select name="subject_id" id="subject_id" class="form-select">
                        <option value="">جميع الدورات</option>
                        @foreach($courses as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="search" class="form-label">بحث سريع</label>
                    <input type="text" id="search" class="form-control" placeholder="ابحث باسم الطالب أو الهاتف أو الدورة">
                </div>
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pause Requests Table -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0" id="pauseRequestsTable">
                <thead class="table-light">
                    <tr>
                        <th>الطالب</th>
                        <th>الدورة</th>
                        <th>الأيام</th>
                        <th>السبب</th>
                        <th>حالة الطلب</th>
                        <th>بداية الطلب</th>
                        <th>نهاية الطلب</th>
                        <th>حالة الاشتراك</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pauseRequests as $pr)
                        <tr class="pr-row"
                            data-student="{{ $pr->subscription?->student?->name }}"
                            data-phone="{{ $pr->subscription?->student?->phone }}"
                            data-subject="{{ $pr->subscription?->course?->name }}"
                        >
                            <td>
                                <div class="fw-semibold">{{ $pr->subscription?->student?->name }}</div>
                                <div class="text-muted small">{{ $pr->subscription?->student?->phone }}</div>
                            </td>
                            <td>{{ $pr->subscription?->course?->name }}</td>
                            <td>{{ $pr->days }} يوم</td>
                            <td><span class="small text-muted">{{ $pr->reason }}</span></td>
                            <td>
                                @if($pr->status === 'pending')
                                    <span class="badge bg-warning text-dark">في الانتظار</span>
                                @elseif($pr->status === 'approved')
                                    <span class="badge bg-success">مقبول</span>
                                @else
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                            </td>
                            <td>{{ $pr->created_at?->locale('ar')->translatedFormat('j F Y، g:i a') }}</td>
                            <td>
                                @if($pr->status === 'approved' && $pr->approved_at)
                                    {{ $pr->approved_at->locale('ar')->translatedFormat('j F Y، g:i a') }}
                                @elseif($pr->status === 'rejected' && $pr->rejected_at)
                                    {{ $pr->rejected_at->locale('ar')->translatedFormat('j F Y، g:i a') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @php $subStatus = $pr->subscription?->status; @endphp
                                @switch($subStatus)
                                    @case('approved')
                                        <span class="badge bg-success">نشط</span>
                                        @break
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger">مرفوض</span>
                                        @break
                                    @case('paused')
                                        <span class="badge bg-secondary">موقوف مؤقتًا</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-dark">غير معروف</span>
                                @endswitch
                                <div class="small text-muted mt-1">
                                    @if($pr->subscription?->starts_at)
                                        يبدأ: {{ $pr->subscription->starts_at->locale('ar')->translatedFormat('j F Y') }}
                                    @endif
                                    @if($pr->subscription?->ends_at)
                                        — ينتهي: {{ $pr->subscription->ends_at->locale('ar')->translatedFormat('j F Y') }}
                                    @endif
                                </div>
                            </td>
                            <td class="text-end">
                                @if($pr->status === 'pending')
                                    <form method="POST" action="{{ route('pause-requests.approve', $pr) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">موافقة</button>
                                    </form>
                                    <form method="POST" action="{{ route('pause-requests.reject', $pr) }}" class="d-inline ms-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">رفض</button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">لا توجد طلبات مطابقة</td>
                        </tr>
                    @endforelse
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('search');
    var rows = Array.from(document.querySelectorAll('.pr-row'));
    function applySearch() {
        var q = (input && input.value ? input.value.toLowerCase() : '').trim();
        rows.forEach(function (row) {
            var student = (row.getAttribute('data-student') || '').toLowerCase();
            var phone = (row.getAttribute('data-phone') || '').toLowerCase();
            var subject = (row.getAttribute('data-subject') || '').toLowerCase();
            var matchText = !q || student.includes(q) || phone.includes(q) || subject.includes(q);
            row.style.display = matchText ? '' : 'none';
        });
    }
    if (input) input.addEventListener('input', applySearch);
});
</script>
@endsection