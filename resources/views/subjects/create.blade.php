@extends('layouts.master')
@section('title', 'إضافة مادة جديدة')
@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-8">
            <!-- Header Card -->
            <div class="card card-primary">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">
                        إضافة مادة جديدة
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('subjects.index') }}" class="btn btn-light btn-sm">
                            العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5>خطأ في البيانات!</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('subjects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Basic Information Section -->
                <div class="card card-outline card-primary">

                    <div class="card-body">
                        <div class="row">
                            <!-- اسم المادة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">
                                        اسم المادة 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" 
                                           placeholder="أدخل اسم المادة" required>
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
                                        <option value="مبتدئ" {{ old('level', 'مبتدئ') == 'مبتدئ' ? 'selected' : '' }}>مبتدئ</option>
                                        <option value="متوسط" {{ old('level') == 'متوسط' ? 'selected' : '' }}>متوسط</option>
                                        <option value="متقدم" {{ old('level') == 'متقدم' ? 'selected' : '' }}>متقدم</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        <div class="row">
                            <!-- ترتيب المادة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order">الترتيب</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                           id="order" name="order" value="{{ old('order', 0) }}" 
                                           min="0" placeholder="ترتيب المادة">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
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
                                    <label for="price">
                                        السعر
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', 0) }}" 
                                               min="0" max="9999.99" step="0.01" placeholder="0.00">
                               
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <!-- عدد الساعات -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="hours_count">
                                        عدد ساعات الدورة
                                    </label>
                                    <input type="number" class="form-control @error('hours_count') is-invalid @enderror" 
                                           id="hours_count" name="hours_count" value="{{ old('hours_count', 0) }}" 
                                           min="0" max="1000" placeholder="0">
                                    @error('hours_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- عدد الدروس -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="lessons_count">
                                        عدد الدروس
                                    </label>
                                    <input type="number" class="form-control @error('lessons_count') is-invalid @enderror" 
                                           id="lessons_count" name="lessons_count" value="{{ old('lessons_count', 0) }}" 
                                           min="0" max="500" placeholder="0">
                                    @error('lessons_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- عدد الطلاب -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="students_count">
                                        عدد الطلاب
                                    </label>
                                    <input type="number" class="form-control @error('students_count') is-invalid @enderror" 
                                           id="students_count" name="students_count" value="{{ old('students_count', 0) }}" 
                                           min="0" max="10000" placeholder="0">
                                    @error('students_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media Section -->
                <div class="card card-outline card-success">

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="image">صورة المادة</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">اختر صورة...</label>
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">الصيغ المدعومة: JPG, PNG, GIF - الحد الأقصى: 2MB</small>
                                    <div id="image-preview" class="mt-3" style="display: none;">
                                        <img id="preview-img" src="#" alt="معاينة الصورة" class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="video_url">رابط الفيديو التعريفي (اختياري)</label>
                                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url') }}" placeholder="https://youtu.be/xxxx أو https://example.com/video.mp4">
                                    @error('video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ادخل رابط فيديو من يوتيوب أو ملف فيديو مباشر لعرضه في تفاصيل المادة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="card card-outline card-warning">
 
                    <div class="card-body">
                        <div class="row">
                            <!-- الوصف -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description">وصف المادة</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="8" 
                                              placeholder="اكتب وصفاً شاملاً للمادة...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">اكتب وصفاً جذاباً يوضح محتوى المادة وفوائدها</small>
                                </div>
                            </div>

                            <!-- متطلبات المادة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="requirements">متطلبات المادة</label>
                                    <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                              id="requirements" name="requirements" rows="8" 
                                              placeholder="اذكر المتطلبات المسبقة للمادة...">{{ old('requirements') }}</textarea>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">حدد المهارات أو المعرفة المطلوبة قبل دراسة هذه المادة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        حفظ المادة
                    </button>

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
        // Initialize CKEditor only if available
        if (window.ClassicEditor && document.querySelector('#description')) {
            ClassicEditor
                .create(document.querySelector('#description'), { 
                    language: 'ar',
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'blockQuote', 'insertTable', 'undo', 'redo']
                })
                .catch(error => { console.error(error); });
        }

        if (window.ClassicEditor && document.querySelector('#requirements')) {
            ClassicEditor
                .create(document.querySelector('#requirements'), { 
                    language: 'ar',
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'blockQuote', 'insertTable', 'undo', 'redo']
                })
                .catch(error => { console.error(error); });
        }

        // Form validation enhancement
        $('form').on('submit', function(e) {
            let isValid = true;
            let firstError = null;

            // Check required fields
            $(this).find('input[required], select[required]').each(function() {
                if (!$(this).val().trim()) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                    if (!firstError) {
                        firstError = $(this);
                    }
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstError) {
                    $('html, body').animate({
                        scrollTop: firstError.offset().top - 100
                    }, 500);
                    firstError.focus();
                }
                
                // Show error message
                if (!$('.alert-danger').length) {
                    $('<div class="alert alert-danger alert-dismissible">' +
                      '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                      '<i class="fas fa-exclamation-triangle"></i> يرجى ملء جميع الحقول المطلوبة' +
                      '</div>').insertAfter('.card-primary');
                }
            }
        });

        // Price formatting
        $('#price').on('input', function() {
            let value = parseFloat($(this).val());
            if (value && value > 0) {
                $(this).removeClass('text-muted').addClass('text-success');
            } else {
                $(this).removeClass('text-success').addClass('text-muted');
            }
        });

        // Collapsible cards state management
        $('.card[data-card-widget="collapse"]').on('collapsed.lte.cardwidget', function() {
            localStorage.setItem('card_' + $(this).attr('id'), 'collapsed');
        });

        $('.card[data-card-widget="collapse"]').on('expanded.lte.cardwidget', function() {
            localStorage.removeItem('card_' + $(this).attr('id'));
        });

        // Image preview and custom-file label update
        $('#image').on('change', function() {
            const file = this.files && this.files[0];
            const $label = $(this).next('.custom-file-label');
            if (file) {
                if ($label.length) {
                    $label.text(file.name);
                }
                const url = URL.createObjectURL(file);
                $('#preview-img').attr('src', url);
                $('#image-preview').show();
            } else {
                if ($label.length) {
                    $label.text('اختر صورة...');
                }
                $('#preview-img').attr('src', '#');
                $('#image-preview').hide();
            }
        });
    });
</script>
@endpush
