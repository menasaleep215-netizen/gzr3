@extends('layouts.master')
@section('title', 'تعديل الدورة - ' . $course->name)
@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-10">
            <!-- Header Card -->

            <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">
                       تعديل الدورة
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">
                            العودة للقائمة
                        </a>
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

                <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                @csrf
               @method('PUT')
                
                <!-- Basic Information Section -->
                <div class="card card-outline card-primary">

                    <div class="card-body">
                        
                        <div class="row">
                            <!-- اسم الدورة -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">
                                        اسم الدورة 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $course->name) }}" 
                                           placeholder="أدخل اسم الدورة" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <!-- مستوى الدورة -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="level">مستوى الدورة</label>
                                    <select class="form-control @error('level') is-invalid @enderror" id="level" name="level">
                                        <option value="مبتدئ" {{ old('level', $course->level) == 'مبتدئ' ? 'selected' : '' }}>مبتدئ</option>
                                        <option value="متوسط" {{ old('level', $course->level) == 'متوسط' ? 'selected' : '' }}>متوسط</option>
                                        <option value="متقدم" {{ old('level', $course->level) == 'متقدم' ? 'selected' : '' }}>متقدم</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <!-- ترتيب الدورة -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="order">الترتيب</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                           id="order" name="order" value="{{ old('order', $course->order) }}" 
                                           min="0" placeholder="ترتيب الدورة">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="price">
                                        السعر
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', $course->price) }}" 
                                               min="0" max="9999.99" step="0.01" placeholder="0.00">
                               
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <!-- عدد الساعات -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hours_count">
                                        عدد ساعات الدورة
                                    </label>
                                    <input type="number" class="form-control @error('hours_count') is-invalid @enderror" 
                                           id="hours_count" name="hours_count" value="{{ old('hours_count', $course->hours_count) }}" 
                                           min="0" max="1000" placeholder="0">
                                    @error('hours_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- عدد الدروس -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="lessons_count">
                                        عدد الدروس
                                    </label>
                                    <input type="number" class="form-control @error('lessons_count') is-invalid @enderror" 
                                           id="lessons_count" name="lessons_count" value="{{ old('lessons_count', $course->lessons_count) }}" 
                                           min="0" max="500" placeholder="0">
                                    @error('lessons_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- عدد الطلاب -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="students_count">
                                        عدد الطلاب
                                    </label>
                                    <input type="number" class="form-control @error('students_count') is-invalid @enderror" 
                                           id="students_count" name="students_count" value="{{ old('students_count', $course->students_count) }}" 
                                           min="0" max="10000" placeholder="0">
                                    @error('students_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <br><br>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="d-block">صورة الدورة</label>

                                    <div id="image-upload-widget" class="border border-primary rounded bg-light p-4 text-center position-relative">
                                        <input type="file" class="d-none @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                                        @php
                                            $imagePath = $course->image;
                                            $imageUrl = null;
                                            if ($imagePath) {
                                                if (preg_match('/^https?:\/\//', $imagePath)) {
                                                    $imageUrl = $imagePath;
                                                } elseif (file_exists(public_path('storage/' . $imagePath))) {
                                                    $imageUrl = asset('storage/' . $imagePath);
                                                } elseif (file_exists(public_path($imagePath))) {
                                                    $imageUrl = asset($imagePath);
                                                }
                                            }
                                        @endphp
                                        <div id="image-dropzone" class="py-3" style="display: {{ $imageUrl ? 'none' : 'block' }};">
                                             <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                             <p class="mb-2">اسحب وأسقط الصورة هنا أو</p>
                                             <button type="button" class="btn btn-primary btn-sm" id="choose-image-btn">اختيار صورة</button>
                                             <div class="mt-2 text-muted small">الصيغ المدعومة: JPG, PNG, GIF — الحد الأقصى: 2MB</div>
                                         </div>
                                        <div id="image-preview" class="mt-3" style="display: {{ $imageUrl ? 'block' : 'none' }};">
                                            <img id="preview-img" src="{{ $imageUrl ?? '#' }}" alt="معاينة الصورة" class="img-fluid rounded" style="max-height: 220px; width: 100%; object-fit: cover;" onerror="this.onerror=null;document.getElementById('image-preview').style.display='none';document.getElementById('image-dropzone').style.display='block';">
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <span id="preview-meta" class="text-muted small">{{ $imageUrl ? ('الصورة الحالية: ' . basename($imagePath)) : '' }}</span>
                                                <button type="button" class="btn btn-outline-danger btn-sm" id="remove-image-btn">إزالة الصورة</button>
                                            </div>
                                        </div>
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <br><br>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="video_url">رابط الفيديو التعريفي (اختياري)</label>
                                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url', $course->video_url) }}" placeholder="https://youtu.be/xxxx أو https://example.com/video.mp4">
                                    @error('video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ادخل رابط فيديو من يوتيوب أو ملف فيديو مباشر لعرضه في تفاصيل الدورة</small>
                                </div>
                            </div>

                            <!-- الوصف -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">وصف الدورة</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="8" 
                                              placeholder="اكتب وصفاً شاملاً للمادة...">{{ old('description', $course->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">اكتب وصفاً جذاباً يوضح محتوى الدورة وفوائدها</small>
                                </div>
                            </div>

                            <!-- متطلبات الدورة -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="requirements">متطلبات الدورة</label>
                                    <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                              id="requirements" name="requirements" rows="8" 
                                              placeholder="اذكر المتطلبات المسبقة للمادة...">{{ old('requirements', $course->requirements) }}</textarea>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">حدد المهارات أو المعرفة المطلوبة قبل دراسة هذه الدورة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        تحديث الدورة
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

        // Image upload widget: choose, drag-drop, preview, remove
        function updatePreview(file) {
            const url = URL.createObjectURL(file);
            $('#preview-img').attr('src', url);
            $('#preview-meta').text(`${file.name} — ${(file.size/1024).toFixed(1)}KB`);
            $('#image-preview').show();
            $('#image-dropzone').hide();
        }

        $('#choose-image-btn').on('click', function() {
            $('#image').trigger('click');
        });

        $('#image').on('change', function() {
            const file = this.files && this.files[0];
            if (file && file.type.startsWith('image/')) {
                updatePreview(file);
            } else {
                $('#preview-img').attr('src', '#');
                $('#preview-meta').text('');
                $('#image-preview').hide();
                $('#image-dropzone').show();
            }
        });

        $('#remove-image-btn').on('click', function() {
            const input = document.getElementById('image');
            input.value = '';
            $('#preview-img').attr('src', '#');
            $('#preview-meta').text('');
            $('#image-preview').hide();
            $('#image-dropzone').show();
        });

        $('#image-dropzone').on('dragover', function(e) {
            e.preventDefault(); e.stopPropagation();
            $(this).addClass('border border-2 border-primary');
        });
        $('#image-dropzone').on('dragleave dragend', function(e) {
            e.preventDefault(); e.stopPropagation();
            $(this).removeClass('border-2');
        });
        $('#image-upload-widget').on('drop', function(e) {
            e.preventDefault(); e.stopPropagation();
            const dt = e.originalEvent.dataTransfer;
            if (dt && dt.files && dt.files[0]) {
                const file = dt.files[0];
                if (file.type.startsWith('image/')) {
                    const input = document.getElementById('image');
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    input.files = dataTransfer.files;
                    updatePreview(file);
                }
            }
        });
    });
</script>
@endpush
