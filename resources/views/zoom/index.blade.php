@extends('layouts.master')
@section('title', 'محاضرات مباشرة')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            @if($course)
                محاضرات مباشرة - {{ $course->name }}
            @else
                محاضرات مباشرة لجميع الدورات
            @endif
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('zoom-lectures.create', ['course_id' => optional($course)->id]) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> إنشاء اجتماع
            </a>
            <a href="{{ route('zoom-lectures.create', ['course_id' => optional($course)->id, 'manual_mode' => 1]) }}" class="btn btn-dark">
                <i class="bi bi-link-45deg me-1"></i> اجتماع يدوي
            </a>
        </div>
    </div>

    <div class="card" style="padding:0px">
        <div class="card-body">
            <form method="GET" action="{{ route('zoom-lectures.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="course_id" class="form-label">فلتر بالدورة</label>
                    <select name="course_id" id="course_id" class="form-select">
                        <option value="">جميع الدورات</option>
                        @isset($courses)
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="platform" class="form-label">فلتر بالمنصة</label>
                    <select name="platform" id="platform" class="form-select">
                        <option value="">جميع المنصات</option>
                        <option value="zoom" {{ request('platform') === 'zoom' ? 'selected' : '' }}>زووم</option>
                        <option value="teams" {{ request('platform') === 'teams' ? 'selected' : '' }}>تيمز</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100"> تصفية</button>
                    <a href="{{ route('zoom-lectures.index') }}" class="btn btn-secondary">الكل</a>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>الدورة</th>
                            <th>المنصة</th>
                            <th>تاريخ البداية</th>
                            <th>الرابط</th>
                            <th>المشاركون</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lectures as $lecture)
                            <tr>
                                <td>{{ $lecture->title }}</td>
                                <td>{{ optional($lecture->course)->name }}</td>
                                <td>
                                    @if($lecture->platform === 'zoom')
                                        <span class="badge bg-primary"><i class="bi bi-camera-video me-1"></i> زووم</span>
                                    @else
                                        <span class="badge bg-info text-dark"><i class="bi bi-microsoft me-1"></i> تيمز</span>
                                    @endif
                                </td>
                                <td>{{ optional($lecture->starts_at)->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($lecture->join_url)
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ $lecture->join_url }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i> فتح</a>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="navigator.clipboard.writeText('{{ $lecture->join_url }}'); this.innerHTML='\u2713 تم النسخ'; setTimeout(()=>this.innerHTML='<i class=\"bi bi-clipboard\"></i> نسخ',1500)"><i class="bi bi-clipboard"></i> نسخ</button>
                                            <a href="https://wa.me/?text={{ urlencode($lecture->title.' - '.$lecture->join_url) }}" target="_blank" class="btn btn-outline-success btn-sm"><i class="bi bi-whatsapp"></i> واتساب</a>
                                            <a href="mailto:?subject={{ rawurlencode($lecture->title) }}&body={{ rawurlencode($lecture->join_url) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-envelope"></i> بريد</a>
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($lecture->participants && $lecture->participants->count() > 0)
                                        <span class="badge bg-secondary">{{ $lecture->participants->count() }}</span>
                                    @else
                                        <span class="text-muted">للجميع</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('zoom-lectures.edit', $lecture) }}" class="btn btn-sm btn-warning">تعديل</a>
                                    <a href="{{ route('zoom-lectures.show', $lecture) }}" class="btn btn-sm btn-info">عرض</a>
                                    <form action="{{ route('zoom-lectures.destroy', $lecture) }}" method="POST" class="d-inline" onsubmit="return confirm('هل تريد حذف المحاضرة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted mb-2">لا توجد محاضرات بعد</div>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('zoom-lectures.create', ['course_id' => request('course_id')]) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i> إنشاء اجتماع
                                        </a>
                                        <a href="{{ route('zoom-lectures.create', ['course_id' => request('course_id'), 'manual_mode' => 1]) }}" class="btn btn-dark btn-sm">
                                            <i class="bi bi-link-45deg me-1"></i> اجتماع يدوي
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $lectures->withQueryString()->links() }}</div>
</div>
@endsection
