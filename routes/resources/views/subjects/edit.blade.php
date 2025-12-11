@extends('layouts.master')
@section('title', 'تعديل المادة')
@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-8">
            <!-- Header Card -->
            <div class="card card-primary">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">تعديل المادة</h3>
                    <div class="card-tools">
                        <a href="{{ route('subjects.index') }}" class="btn btn-light btn-sm">
                            العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <h5>خطأ في البيانات!</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('subjects.update', $subject->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Basic Information Section -->
                <div class="card card-outline card-primary">
                    <div class="card-body">
                        <div class="row">
                            <!-- اسم المادة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">اسم المادة <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $subject->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- مستوى المادة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="level">مستوى المادة</label>
                                    <select class="form-control @error('level') is-invalid @enderror" id="level" name="level">
                                        @foreach (['مبتدئ', 'متوسط', 'متقدم'] as $level)
                                            <option value="{{ $level }}" {{ old('level', $subject->level) == $level ? 'selected' : '' }}>
                                                {{ $level }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- ترتيب -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order">الترتيب</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                           id="order" name="order" value="{{ old('order', $subject->order) }}" min="0">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Details Section -->
                <div class="card card-outline card-info">
                    <div class="card-body">
                        <div class="row">
                            <!-- السعر -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="price">السعر</label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $subject->price) }}" 
                                           step="0.01" min="0">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الساعات -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="hours_count">عدد الساعات</label>
                                    <input type="number" class="form-control @error('hours_count') is-invalid @enderror" 
                                           id="hours_count" name="hours_count" 
                                           value="{{ old('hours_count', $subject->hours_count) }}">
                                    @error('hours_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الدروس -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="lessons_count">عدد الدروس</label>
                                    <input type="number" class="form-control @error('lessons_count') is-invalid @enderror" 
                                           id="lessons_count" name="lessons_count" 
                                           value="{{ old('lessons_count', $subject->lessons_count) }}">
                                    @error('lessons_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الطلاب -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="students_count">عدد الطلاب</label>
                                    <input type="number" class="form-control @error('students_count') is-invalid @enderror" 
                                           id="students_count" name="students_count" 
                                           value="{{ old('students_count', $subject->students_count) }}">
                                    @error('students_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image Section -->
                <div class="card card-outline card-success">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="image">صورة المادة الحالية</label>
                            <div class="mb-3">
                                @if ($subject->image)
                                    <img src="{{ asset('storage/' . $subject->image) }}" 
                                         class="img-fluid rounded shadow-sm" 
                                         style="max-height: 200px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/default-subject.jpg') }}" 
                                         class="img-fluid rounded shadow-sm" 
                                         style="max-height: 200px; object-fit: cover;">
                                @endif
                            </div>

                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <label class="custom-file-label" for="image">تغيير الصورة...</label>
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div id="image-preview" class="mt-3" style="display: none;">
                                <img id="preview-img" src="#" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Video -->
                <div class="card card-outline card-secondary">
                    <div class="card-body">
                        <label for="video_url">رابط الفيديو التعريفي</label>
                        <input type="url" class="form-control @error('video_url') is-invalid @enderror"
                               id="video_url" name="video_url" 
                               value="{{ old('video_url', $subject->video_url) }}">
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="card card-outline card-warning">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="description">وصف المادة</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="8">{{ old('description', $subject->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="requirements">متطلبات المادة</label>
                                <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                          id="requirements" name="requirements" rows="8">{{ old('requirements', $subject->requirements) }}</textarea>
                                @error('requirements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">تحديث المادة</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
$(document).ready(function() {
    // تفعيل CKEditor
    ['#description', '#requirements'].forEach(selector => {
        if (document.querySelector(selector)) {
            ClassicEditor
                .create(document.querySelector(selector), { language: 'ar' })
                .catch(console.error);
        }
    });

    // معاينة الصورة الجديدة قبل الرفع
    $('#image').on('change', function() {
        const file = this.files[0];
        const label = $(this).next('.custom-file-label');
        const preview = $('#preview-img');
        if (file) {
            label.text(file.name);
            const url = URL.createObjectURL(file);
            preview.attr('src', url);
            $('#image-preview').show();
        } else {
            label.text('تغيير الصورة...');
            $('#image-preview').hide();
        }
    });
});
</script>
@endpush
