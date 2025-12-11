@extends('layouts.master')

@section('title', 'لوحة التحكم')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">لوحة التحكم</h1>
    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary"><i class="fa-light fa-globe"></i> الموقع</a>
  </div>

  <style>
    .stat-card{border:none;border-radius:14px;padding:18px;color:#fff}
    .stat-icon{font-size:22px;opacity:.9;margin-left:8px}
    .stat-value{font-size:32px;font-weight:800;line-height:1}
    .stat-label{opacity:.9}
    .bg-q{background:#6366f1}
    .bg-l{background:#10b981}
    .bg-c{background:#f59e0b}
    .bg-s{background:#ef4444}
    .bg-z{background:#3b82f6}
    .bg-f{background:#8b5cf6}
  </style>

  <div class="row g-3">
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-q">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">الأسئلة</div>
          <i class="fa-light fa-question-circle stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['questions_total'] }}</div>
        <!-- <div class="small">النشطة: {{ $stats['questions_active'] }}</div> -->
      </div>
    </div>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-l">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">الدروس</div>
          <i class="fa-light fa-play stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['lessons_total'] }}</div>
        @if(isset($stats['lessons_published']))
          <!-- <div class="small">المنشورة: {{ $stats['lessons_published'] }}</div> -->
        @endif
      </div>
    </div>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-c">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">الدورات</div>
          <i class="fa-light fa-book-open stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['courses_total'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-s">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">الطلاب</div>
          <i class="fa-light fa-graduation-cap stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['students_total'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-z">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">الاختبارات</div>
          <i class="fa-light fa-clipboard-check stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['quizzes_total'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="stat-card bg-f">
        <div class="d-flex justify-content-between align-items-center">
          <div class="stat-label">مجلدات الأسئلة</div>
          <i class="fa-light fa-folder stat-icon"></i>
        </div>
        <div class="stat-value">{{ $stats['folders_total'] }}</div>
      </div>
    </div>
  </div>



</div>
@endsection