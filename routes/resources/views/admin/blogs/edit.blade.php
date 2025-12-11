@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>تعديل المقال: {{ $blog->title }}
                    </h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('blogs.show', $blog) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye me-1"></i>عرض
                        </a>
                        <a href="{{ route('blogs.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-right me-1"></i>العودة للقائمة
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- العمود الأيسر -->
                            <div class="col-lg-8">
                                <!-- العنوان -->
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-bold">عنوان المقال <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $blog->title) }}" 
                                           placeholder="أدخل عنوان المقال"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- المحتوى -->
                                <div class="mb-4">
                                    <label for="content" class="form-label fw-bold">محتوى المقال <span class="text-danger">*</span></label>
                                    <div id="quill-editor" style="height: 400px; direction: rtl;"></div>
                                    <textarea id="content" name="content" style="display: none;" required>{{ old('content', $blog->content) }}</textarea>
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">استخدم شريط الأدوات أعلاه لتنسيق النص</small>
                                        <small class="text-muted">
                                            <span id="word-count">0</span> كلمة | 
                                            <span id="char-count">0</span> حرف
                                        </small>
                                    </div>
                                    @error('content')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- الملخص -->
                                <div class="mb-4">
                                    <label for="excerpt" class="form-label fw-bold">ملخص المقال</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                              id="excerpt" 
                                              name="excerpt" 
                                              rows="3" 
                                              placeholder="ملخص قصير عن المقال (اختياري)">{{ old('excerpt', $blog->excerpt) }}</textarea>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">سيتم إنشاء ملخص تلقائي إذا تُرك فارغاً</div>
                                </div>
                            </div>

                            <!-- العمود الأيمن -->
                            <div class="col-lg-4">
                                <!-- الصورة المميزة الحالية -->
                                @if($blog->featured_image)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">الصورة الحالية</label>
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                                             alt="{{ $blog->title }}" 
                                             class="img-thumbnail" 
                                             style="max-height: 200px;">
                                    </div>
                                </div>
                                @endif

                                <!-- الصورة المميزة الجديدة -->
                                <div class="mb-4">
                                    <label for="featured_image" class="form-label fw-bold">
                                        {{ $blog->featured_image ? 'تغيير الصورة المميزة' : 'الصورة المميزة' }}
                                    </label>
                                    <input type="file" 
                                           class="form-control @error('featured_image') is-invalid @enderror" 
                                           id="featured_image" 
                                           name="featured_image" 
                                           accept="image/*">
                                    @error('featured_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">الحد الأقصى: 2MB، الصيغ المدعومة: JPG, PNG, GIF</div>
                                    @if($blog->featured_image)
                                        <div class="form-text text-info">اتركه فارغاً للاحتفاظ بالصورة الحالية</div>
                                    @endif
                                </div>

                                <!-- الحالة -->
                                <div class="mb-4">
                                    <label for="status" class="form-label fw-bold">حالة المقال <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>مسودة</option>
                                        <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>منشور</option>
                                        <option value="archived" {{ old('status', $blog->status) == 'archived' ? 'selected' : '' }}>مؤرشف</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- مقال مميز -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="featured" 
                                               name="featured" 
                                               value="1" 
                                               {{ old('featured', $blog->featured) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="featured">
                                            مقال مميز
                                        </label>
                                    </div>
                                    <div class="form-text">سيظهر في قسم المقالات المميزة</div>
                                </div>

                                <!-- تاريخ النشر -->
                                <div class="mb-4">
                                    <label for="published_at" class="form-label fw-bold">تاريخ النشر</label>
                                    <input type="datetime-local" 
                                           class="form-control @error('published_at') is-invalid @enderror" 
                                           id="published_at" 
                                           name="published_at" 
                                           value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('published_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">اتركه فارغاً للنشر الفوري</div>
                                </div>

                                <!-- إحصائيات المقال -->
                                <div class="mb-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">إحصائيات المقال</h6>
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <div class="fw-bold text-primary">{{ $blog->views_count }}</div>
                                                    <small class="text-muted">مشاهدة</small>
                                                </div>
                                                <div class="col-6">
                                                    <div class="fw-bold text-success">{{ $blog->created_at->diffForHumans() }}</div>
                                                    <small class="text-muted">تاريخ الإنشاء</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- قسم SEO -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-search me-2"></i>إعدادات تحسين محركات البحث (SEO)
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!-- عنوان SEO -->
                                                <div class="mb-3">
                                                    <label for="meta_title" class="form-label fw-bold">عنوان SEO</label>
                                                    <input type="text" 
                                                           class="form-control @error('meta_title') is-invalid @enderror" 
                                                           id="meta_title" 
                                                           name="meta_title" 
                                                           value="{{ old('meta_title', $blog->meta_title) }}" 
                                                           placeholder="عنوان محسن لمحركات البحث">
                                                    @error('meta_title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- وصف SEO -->
                                                <div class="mb-3">
                                                    <label for="meta_description" class="form-label fw-bold">وصف SEO</label>
                                                    <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                              id="meta_description" 
                                                              name="meta_description" 
                                                              rows="3" 
                                                              placeholder="وصف قصير للمقال لمحركات البحث">{{ old('meta_description', $blog->meta_description) }}</textarea>
                                                    @error('meta_description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- الكلمات المفتاحية -->
                                                <div class="mb-3">
                                                    <label for="keywords" class="form-label fw-bold">الكلمات المفتاحية</label>
                                                    <textarea class="form-control @error('keywords') is-invalid @enderror" 
                                                              id="keywords" 
                                                              name="keywords" 
                                                              rows="4" 
                                                              placeholder="أدخل الكلمات المفتاحية مفصولة بفواصل، مثل: تعليم، رياضيات، علوم">{{ old('keywords', $blog->keywords) }}</textarea>
                                                    @error('keywords')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">افصل الكلمات بفواصل (،) أو أسطر جديدة</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- أزرار الحفظ -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save me-1"></i>حفظ التعديلات
                                    </button>
                                    <a href="{{ route('blogs.show', $blog) }}" class="btn btn-info">
                                        <i class="fas fa-eye me-1"></i>عرض المقال
                                    </a>
                                    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>إلغاء
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        border-radius: 10px;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    
    .form-label {
        color: #495057;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .border-info {
        border-color: #17a2b8 !important;
    }
    
    .img-thumbnail {
        border-radius: 8px;
    }
    
    /* Quill.js RTL Support */
    .ql-editor {
        direction: rtl;
        text-align: right;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
        line-height: 1.6;
    }
    
    .ql-toolbar {
        border-top: 1px solid #ccc;
        border-left: 1px solid #ccc;
        border-right: 1px solid #ccc;
        border-bottom: none;
    }
    
    .ql-container {
        border-bottom: 1px solid #ccc;
        border-left: 1px solid #ccc;
        border-right: 1px solid #ccc;
        border-top: none;
    }
    
    .word-counter {
        font-size: 12px;
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script>
    // تحديث عنوان SEO تلقائياً عند تغيير العنوان الرئيسي
    document.getElementById('title').addEventListener('input', function() {
        const metaTitleField = document.getElementById('meta_title');
        if (!metaTitleField.value || metaTitleField.value === metaTitleField.getAttribute('data-original')) {
            metaTitleField.value = this.value;
        }
    });
    
    // Quill.js Editor
    document.addEventListener('DOMContentLoaded', function() {
        const metaTitleField = document.getElementById('meta_title');
        metaTitleField.setAttribute('data-original', metaTitleField.value);
        
        // Initialize Quill editor
        var quill = new Quill('#quill-editor', {
            theme: 'snow',
            placeholder: 'اكتب محتوى المقال هنا...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['blockquote', 'code-block'],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
        
        // Get elements for word count
        const wordCountElement = document.getElementById('word-count');
        const charCountElement = document.getElementById('char-count');
        const hiddenTextarea = document.getElementById('content');
        
        // Set initial content if exists
        if (hiddenTextarea.value) {
            quill.root.innerHTML = hiddenTextarea.value;
        }
        
        // Function to update word and character counts
        function updateCounts() {
            const text = quill.getText().trim();
            const html = quill.root.innerHTML;
            const words = text === '' ? 0 : text.split(/\s+/).length;
            const chars = text.length;
            
            wordCountElement.textContent = words;
            charCountElement.textContent = chars;
            
            // Update hidden textarea with HTML content
            hiddenTextarea.value = html;
            
            // Change color based on content length
            if (chars > 5000) {
                wordCountElement.style.color = '#dc3545';
                charCountElement.style.color = '#dc3545';
            } else if (chars > 3000) {
                wordCountElement.style.color = '#fd7e14';
                charCountElement.style.color = '#fd7e14';
            } else {
                wordCountElement.style.color = '#6c757d';
                charCountElement.style.color = '#6c757d';
            }
        }
        
        // Update counts on text change
        quill.on('text-change', function() {
            updateCounts();
        });
        
        // Initial count update
        updateCounts();
        
        // Update hidden textarea before form submission
        document.querySelector('form').addEventListener('submit', function() {
            hiddenTextarea.value = quill.root.innerHTML;
        });
    });
</script>
@endpush