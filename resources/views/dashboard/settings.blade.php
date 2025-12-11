@extends('layouts.master')
@section('title','إعدادات الاختبارات')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title"><i class="fas fa-cog me-2"></i> إعدادات الاختبارات</h3>
          @if(session('success'))
          <span class="badge bg-success">{{ session('success') }}</span>
          @endif
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('dashboard.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">عدد الأسئلة لكل بنك</label>
                <input type="number" min="1" max="50" name="quiz_bank_count" class="form-control" value="{{ old('quiz_bank_count', $quiz_bank_count) }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">وقت الاختبار (بالدقائق)</label>
                <input type="number" min="1" max="180" name="quiz_duration_minutes" class="form-control" value="{{ old('quiz_duration_minutes', $quiz_duration_minutes) }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">عدد مرات الاختبار للطالب</label>
                <input type="number" min="1" max="10" name="quiz_max_attempts" class="form-control" value="{{ old('quiz_max_attempts', $quiz_max_attempts) }}">
              </div>
            </div>
            <div class="row g-3 mt-2">
              <div class="col-md-6">
                <label class="form-label">سياسة تسليم الواجب (درس)</label>
                <select name="lesson_quiz_submit_policy" class="form-select">
                  <option value="any" {{ old('lesson_quiz_submit_policy', $lesson_quiz_submit_policy) === 'any' ? 'selected' : '' }}>يمكن التسليم في أي وقت</option>
                  <option value="all" {{ old('lesson_quiz_submit_policy', $lesson_quiz_submit_policy) === 'all' ? 'selected' : '' }}>لا يمكن التسليم إلا بعد حل جميع الأسئلة</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">سياسة تسليم اختبار الفصل</label>
                <select name="folder_quiz_submit_policy" class="form-select">
                  <option value="any" {{ old('folder_quiz_submit_policy', $folder_quiz_submit_policy) === 'any' ? 'selected' : '' }}>يمكن التسليم في أي وقت</option>
                  <option value="all" {{ old('folder_quiz_submit_policy', $folder_quiz_submit_policy) === 'all' ? 'selected' : '' }}>لا يمكن التسليم إلا بعد حل جميع الأسئلة</option>
                </select>
              </div>
            </div>
            <hr class="my-4">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">صورة الكتاب (الشعار في واجهة الطالب)</label>
                <input type="file" name="site_book_image" class="form-control" accept="image/*">
              </div>
              <div class="col-md-6">
                @php
                  $imgPath = $site_book_image ?? '';
                  $imgUrl = null;
                  if ($imgPath) {
                    if (preg_match('/^https?:\/\//', $imgPath)) {
                      $imgUrl = $imgPath;
                    } elseif (file_exists(public_path('storage/' . $imgPath))) {
                      $imgUrl = asset('storage/' . $imgPath);
                    } elseif (file_exists(public_path($imgPath))) {
                      $imgUrl = asset($imgPath);
                    }
                  }
                @endphp
                @if($imgUrl)
                  <div class="text-center">
                    <img src="{{ $imgUrl }}" alt="شعار الكتاب" class="img-fluid rounded" style="max-height: 120px; object-fit: contain;">
                  </div>
                @endif
              </div>
            </div>
            <div class="mt-3">
              <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> حفظ</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
