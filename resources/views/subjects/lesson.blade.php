@extends('layouts.master')
@section('title', $lesson->title)
@section('content')

<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between text-white rounded-4 shadow-sm p-4 mb-5" style="background: #1e3799;">
                            <div class="d-flex align-items-center gap-2">
                        <span>{{ $lesson->title }}</span>
                    </div>
        <div class="mb-4">
            <a href="{{ route('subjects.lessons', $subject) }}" class="btn btn-light">
                <i class="bi bi-arrow-right"></i>
                العودة للدروس
            </a>
        </div>
        {{-- <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="h2 fw-bold mb-2">{{ $lesson->title }}</h1>
                <p class="mb-3">{{ $lesson->description }}</p>
                <div class="d-flex gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ $lesson->teacher->name }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ $lesson->created_at->format('Y/m/d') }}</span>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    <!-- Lesson Content -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <!-- Video Content -->
                    @if($lesson->video_url)
                        <div class="ratio ratio-16x9 mb-4">
                            <iframe src="{{ $lesson->video_url }}" allowfullscreen></iframe>
                        </div>
                    @endif

                    <!-- Text Content -->
                    <div class="lesson-content">
                        {!! $lesson->content !!}
                    </div>

                    <!-- Attachments -->
                    @if($lesson->attachments && count($lesson->attachments) > 0)
                        <div class="mt-5">
                            <h4 class="mb-4">المرفقات</h4>
                            <div class="list-group">
                                @foreach($lesson->attachments as $attachment)
                                    <a href="{{ $attachment->url }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-file-earmark me-2"></i>
                                            {{ $attachment->name }}
                                        </div>
                                        <span class="badge bg-primary rounded-pill">
                                            {{ $attachment->size }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .lesson-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }
    .lesson-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
    }
    .lesson-content h1, 
    .lesson-content h2, 
    .lesson-content h3, 
    .lesson-content h4, 
    .lesson-content h5, 
    .lesson-content h6 {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
</style>
@endpush