@extends('student.master')
@section('title', 'المحاضرات المباشرة')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold mb-1">المحاضرات المباشرة</h2>
                    <p class="text-muted mb-0">تابع دروسك المباشرة عبر زووم ومايكروسوفت تيمز</p>
                </div>
            </div>
        </div>
    </div>

    @if($lectures->count() > 0)
        <div class="row g-4">
            @foreach($lectures as $lecture)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm lecture-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge {{ $lecture->platform === 'teams' ? 'bg-primary' : 'bg-info' }} text-white rounded-pill px-3 py-2">
                                    <i class="fas {{ $lecture->platform === 'teams' ? 'fa-users' : 'fa-video' }} me-1"></i>
                                    {{ $lecture->platform_label }}
                                </span>
                                @if($lecture->starts_at->isFuture())
                                    <span class="badge bg-warning text-dark rounded-pill">قادم</span>
                                @elseif($lecture->starts_at->addMinutes($lecture->duration ?? 60)->isPast())
                                    <span class="badge bg-secondary rounded-pill">منتهي</span>
                                @else
                                    <span class="badge bg-success rounded-pill">جاري الآن</span>
                                @endif
                            </div>

                            <h5 class="card-title fw-bold mb-2">{{ $lecture->title }}</h5>
                            <p class="text-muted small mb-3"><i class="fas fa-book-open me-1"></i> {{ $lecture->course->name }}</p>
                            
                            @if($lecture->description)
                                <p class="card-text text-muted mb-4 small line-clamp-2">{{ $lecture->description }}</p>
                            @endif

                            <div class="lecture-info mb-4">
                                <div class="d-flex align-items-center mb-2 text-muted">
                                    <i class="far fa-calendar-alt me-2 fa-fw"></i>
                                    <span>{{ $lecture->starts_at->locale('ar')->translatedFormat('l، j F Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-2 text-muted">
                                    <i class="far fa-clock me-2 fa-fw"></i>
                                    <span>{{ $lecture->starts_at->format('h:i A') }}</span>
                                </div>
                                @if($lecture->duration)
                                    <div class="d-flex align-items-center text-muted">
                                        <i class="fas fa-hourglass-half me-2 fa-fw"></i>
                                        <span>{{ $lecture->duration }} دقيقة</span>
                                    </div>
                                @endif
                            </div>

                            <div class="d-grid gap-2">
                                @if($lecture->join_url)
                                    <a href="{{ $lecture->join_url }}" target="_blank" class="btn btn-primary btn-lg {{ $lecture->starts_at->addMinutes($lecture->duration ?? 60)->isPast() ? 'disabled' : '' }}">
                                        <i class="fas fa-external-link-alt me-2"></i> انضم للمحاضرة
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary btn-lg" onclick="navigator.clipboard.writeText('{{ $lecture->join_url }}'); this.innerText='✓ تم النسخ'; setTimeout(()=>this.innerText='نسخ الرابط',1500)">نسخ الرابط</button>
                                    <div class="d-flex gap-2">
                                        <a href="https://wa.me/?text={{ urlencode($lecture->title.' - '.$lecture->join_url) }}" target="_blank" class="btn btn-outline-success"><i class="fab fa-whatsapp me-1"></i> مشاركة واتساب</a>
                                        <a href="mailto:?subject={{ rawurlencode($lecture->title) }}&body={{ rawurlencode($lecture->join_url) }}" class="btn btn-outline-dark"><i class="fas fa-envelope me-1"></i> مشاركة بريد</a>
                                    </div>
                                @else
                                    <button class="btn btn-secondary btn-lg" disabled>الرابط غير متوفر</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $lectures->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <img src="{{ asset('assets/images/no-data.svg') }}" alt="No Lectures" style="max-width: 200px; opacity: 0.7">
            </div>
            <h4 class="text-muted">لا توجد محاضرات مباشرة حالياً</h4>
            <p class="text-muted">ستظهر هنا المحاضرات المجدولة للدورات المشترك بها</p>
        </div>
    @endif
</div>

<style>
    .lecture-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 16px;
        overflow: hidden;
    }
    .lecture-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
