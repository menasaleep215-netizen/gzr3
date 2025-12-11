@extends('student.master')
@section('title', 'مجلدات الأسئلة')
@section('content')
<section class="team-page">
    <div class="container">
        <div class="row ">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">مجلدات الأسئلة</h2>
                    <p class="section-title__text">يمكنك إنشاء وإدارة مجلدات الأسئلة الخاصة بك</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 ">
                <!-- مجلد افتراضي: الملاحظات العامة -->
                <div class="card mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">الملاحظات العامة</h5>
                            <small class="text-muted">عرض الملاحظات والردود العامة من جميع الطلاب</small>
                        </div>
                        <a href="{{ route('student.question-folders.public') }}" class="btn btn-outline-primary">
                            فتح المجلد
                        </a>
                    </div>
                </div>
                <!-- نموذج إنشاء مجلد جديد -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>إنشاء مجلد جديد</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('student.question-folders.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">اسم المجلد</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="form-group mt-3">
                                <label for="course_id">الدورة</label>
                                <select name="course_id" id="course_id" class="form-select" required>
                                    <option value="">اختر الدورة</option>
                                    @foreach(($courses ?? collect()) as $course)
                                        <option value="{{ $course->id }}">{{ $course->name ?? $course->name_en }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1">سيكون اسم المجلد: اسمك + اسم الدورة</small>
                            </div>
                            <button type="submit" class="thm-btn mt-3">إنشاء المجلد</button>
                        </form>
                    </div>
                </div>

                <!-- قائمة المجلدات -->
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">المجلدات الحالية</h4>
                            <!-- فلتر بالدورات لتسهيل البحث -->
                            <form action="{{ route('student.question-folders.index') }}" method="GET" class="d-flex align-items-center gap-2">
                                <label for="filter_course_id" class="mb-0 me-2">فلتر بالدورة:</label>
                                <select name="course_id" id="filter_course_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">الكل</option>
                                    @foreach(($courses ?? collect()) as $course)
                                        <option value="{{ $course->id }}" {{ (string)($selectedCourseId ?? '') === (string)$course->id ? 'selected' : '' }}>
                                            {{ $course->name ?? $course->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($folders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>اسم المجلد</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($folders as $index => $folder)
                                            <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a href="{{ route('student.question-folders.show', $folder->id) }}" class="text-decoration-none fw-bold">
                                                    {{ $folder->name }}
                                                </a>
                                                <br>
                                                <small class="text-muted d-block">{{ $folder->items->count() }} سؤال</small>
                                                @if($folder->course)
                                                    <small class="badge bg-light text-dark">الدورة: {{ $folder->course->name }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $folder->id }}">
                                                        تعديل
                                                    </button>
                                                    <form action="{{ route('student.question-folders.destroy', $folder->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المجلد؟')">حذف</button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal تعديل المجلد -->
                                            <div class="modal fade" id="editModal{{ $folder->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $folder->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel{{ $folder->id }}">تعديل المجلد</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('student.question-folders.update', $folder->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="form-group">
                                                                    <label for="edit_name{{ $folder->id }}">اسم المجلد</label>
                                                                    <input type="text" name="name" id="edit_name{{ $folder->id }}" class="form-control" value="{{ $folder->name }}" required>
                                                                </div>
                                                                @if($folder->course)
                                                                    <div class="mt-2">
                                                                        <small class="text-muted">الدورة: {{ $folder->course->name }}</small>
                                                                    </div>
                                                                @endif
                                                                <button type="submit" class="thm-btn mt-3">حفظ التغييرات</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                لا توجد مجلدات حالياً. قم بإنشاء مجلد جديد.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- إصلاح تداخل طبقة overlay مع مودال التعديل -->
<style>
  /* أثناء فتح المودال، عطّل أي طبقات قد تحجب التفاعل */
  .modal-open .search-popup,
  .modal-open .mobile-nav__wrapper {
    pointer-events: none !important;
  }
  /* وأخْفِها إن وُجدت لضمان عدم تغطية المودال */
  .modal-open .search-popup {
    display: none !important;
  }
  .modal-open .mobile-nav__wrapper {
    visibility: hidden !important;
  }
</style>

<script>
  (function () {
    document.addEventListener('DOMContentLoaded', function () {
      // عند فتح أي مودال، أغلِق البحث والقائمة الجوال إن كانت مفعّلة
      var modals = document.querySelectorAll('.modal');
      modals.forEach(function (modal) {
        modal.addEventListener('show.bs.modal', function () {
          document.body.classList.remove('search-active');
          document.body.classList.remove('locked');
          var mobileWrapper = document.querySelector('.mobile-nav__wrapper');
          if (mobileWrapper) mobileWrapper.classList.remove('expanded');
        });
      });
    });
  })();
</script>
@endsection