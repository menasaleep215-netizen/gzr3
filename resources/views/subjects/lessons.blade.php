@extends('layouts.master')

@section('title', $subject->name . ' - الدروس')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 fw-bold mb-2">📚 {{ $subject->name }}</h1>
                <p class="mb-0">{{ $subject->description }}</p>
            </div>
            <div class="bg-light text-dark rounded-3 px-4 py-3 text-center">
                <div class="small">عدد الدروس</div>
                <div class="h3 fw-bold mb-0">{{ $lessons->total() }}</div>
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

    <!-- Lessons List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0">الدرس</th>
                                    <th scope="col" class="border-0">المدرس</th>
                                    <th scope="col" class="border-0">تاريخ النشر</th>
                                    <th scope="col" class="border-0"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $lesson)
                                    <tr>
                                        <td class="align-middle">
                                            @php
                                                $canAccess = ($isAuthenticated ?? false) && ($hasApprovedSubscription ?? false);
                                            @endphp
                                            <div class="fw-bold">
                                                {{ $lesson->title }}
                                                @unless($canAccess)
                                                    <span class="badge bg-secondary ms-2" title="مقفل">
                                                        <i class="bi bi-lock"></i>
                                                    </span>
                                                @endunless
                                            </div>
                                            @if($lesson->description)
                                                <div class="text-muted small">{{ Str::limit($lesson->description, 100) }}</div>
                                            @endif
                                        </td>
                                        <td class="align-middle">{{ $lesson->teacher->name }}</td>
                                        <td class="align-middle">{{ $lesson->created_at->format('Y/m/d') }}</td>
                                        <td class="align-middle text-end">
                                            @php
                                                $canAccess = ($isAuthenticated ?? false) && ($hasApprovedSubscription ?? false);
                                            @endphp
                                            @if($canAccess)
                                                <a href="{{ route('subjects.lessons.show', [$subject, $lesson]) }}" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-play-circle me-1"></i>
                                                    عرض الدرس
                                                </a>
                                            @else
                                                <button type="button" class="btn btn-sm btn-secondary" disabled title="يجب تسجيل الدخول والاشتراك للوصول إلى الدرس">
                                                    <i class="bi bi-lock me-1"></i>
                                                    مقفل
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            لا توجد دروس متاحة حالياً
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            @if($lessons->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $lessons->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection