@extends('layouts.master')

@section('title', 'تصفح المواد')

@section('content')
<div class="container py-5">

    <!-- Header -->
    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 fw-bold mb-2">📚 تصفح المواد الدراسية</h1>
                <p class="mb-0">اختر المواد التي ترغب بالاشتراك فيها</p>
            </div>
            <div class="bg-light text-dark rounded-3 px-4 py-3 text-center">
                <div class="small">إجمالي المواد المتاحة</div>
                <div class="h3 fw-bold mb-0">{{ $subjects->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ❌ {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Subjects Grid -->
    <div class="row g-4">
        @forelse($subjects as $subject)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <!-- Subject Image -->
                    @if($subject->image)
                        <img src="{{ $subject->image_url }}" class="card-img-top" alt="{{ $subject->name }}" style="height: 200px; object-fit: cover;">
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <!-- Card Header -->
                        <div class="d-flex justify-content-between mb-3">
                            @php
                                $subscription = $subject->subscriptions()
                                    ->where('student_id', Auth::id())
                                    ->first();
                            @endphp
                            <div>
                                <h5 class="card-title fw-bold">{{ $subject->name }}</h5>
                                @if($subject->name_en)
                                    <p class="text-muted small mb-1">{{ $subject->name_en }}</p>
                                @endif
                                <div class="d-flex gap-2 mb-2">
                                    @if($subject->code)
                                        <span class="badge bg-secondary">{{ $subject->code }}</span>
                                    @endif
                                    @if($subject->level)
                                        <span class="badge bg-{{ $subject->level_color }}">{{ $subject->level }}</span>
                                    @endif
                                </div>
                            </div>
                            @if($subject->icon)
                                <div class="fs-2 text-primary">{!! $subject->icon !!}</div>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <span class="h5 fw-bold text-success">{{ $subject->formatted_price }}</span>
                        </div>

                        <!-- Description -->
                        @if($subject->description)
                            <p class="text-muted small mb-3">{{ Str::limit($subject->description, 100) }}</p>
                        @endif

                        <!-- Stats -->
                        <div class="row text-center mb-3">
                            <div class="col">
                                <div class="fw-bold text-primary">{{ $subject->lessons_count }}</div>
                                <div class="small text-muted">درس</div>
                            </div>
                            <div class="col">
                                <div class="fw-bold text-info">{{ $subject->formatted_hours }}</div>
                                <div class="small text-muted">مدة الدورة</div>
                            </div>
                            <div class="col">
                                <div class="fw-bold text-success">{{ $subject->approved_subscriptions_count }}</div>
                                <div class="small text-muted">طالب مشترك</div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-auto">
                            @php $subscriptionStatus = $userSubscriptions[$subject->id] ?? null; @endphp

                            @if($subscriptionStatus === 'approved')
                                <a href="{{ route('subjects.lessons', $subject) }}" class="btn btn-success w-100">
                                    📚 متابعة المادة
                                </a>
                            @elseif($subscriptionStatus === 'paused')
                                <div class="alert alert-secondary text-center py-2 mb-0"> الاشتراك موقوف مؤقتًا</div>
                            @elseif($subscriptionStatus === 'pending')
                                <div class="alert alert-warning text-center py-2 mb-0"> في انتظار الموافقة</div>
                            @elseif($subscriptionStatus === 'rejected')
                                <div class="mb-2 alert alert-danger text-center py-2"> مرفوض</div>
                                <button class="btn btn-primary w-100"
                                        onclick="openSubscriptionModal({{ $subject->id }}, '{{ $subject->name }}')">
                                     إعادة التقديم
                                </button>
                            @else
                                <button class="btn btn-primary w-100"
                                        onclick="openSubscriptionModal({{ $subject->id }}, '{{ $subject->name }}')">
                                     طلب الاشتراك
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="fs-1 text-muted mb-3">📭</div>
                <h5 class="fw-bold">لا توجد مواد متاحة</h5>
                <p class="text-muted">لم يتم العثور على أي مواد دراسية حالياً.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Subscription Modal -->
<div class="modal fade" id="subscriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow">
            <form id="subscriptionForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">📩 طلب الاشتراك</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-3 small text-muted">
                        أنت على وشك تقديم طلب اشتراك في مادة 
                        <span id="subjectName" class="fw-bold text-primary"></span>
                    </p>
                    <div class="mb-3">
                        <label for="message" class="form-label">رسالة للمدرس (اختياري)</label>
                        <textarea id="message" name="message" rows="3" class="form-control"
                                  placeholder="اكتب رسالة للمدرس..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إرسال الطلب</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openSubscriptionModal(subjectId, subjectName) {
    document.getElementById('subjectName').textContent = subjectName;
    document.getElementById('subscriptionForm').action = `/student/subjects/${subjectId}/subscribe`;
    new bootstrap.Modal(document.getElementById('subscriptionModal')).show();
}
</script>
@endsection
