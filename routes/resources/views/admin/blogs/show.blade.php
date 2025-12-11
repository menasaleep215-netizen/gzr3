@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- شريط الأدوات -->
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 me-3">
                                <i class="fas fa-eye me-2 text-primary"></i>عرض المقال
                            </h5>
                            <span class="badge bg-{{ $blog->status == 'published' ? 'success' : ($blog->status == 'draft' ? 'warning' : 'secondary') }}">
                                {{ $blog->status == 'published' ? 'منشور' : ($blog->status == 'draft' ? 'مسودة' : 'مؤرشف') }}
                            </span>
                            @if($blog->featured)
                                <span class="badge bg-info ms-2">مميز</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i>تعديل
                            </a>
                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا المقال؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash me-1"></i>حذف
                                </button>
                            </form>
                            <a href="{{ route('blogs.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-right me-1"></i>العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- المحتوى الرئيسي -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <!-- العنوان -->
                            <h1 class="display-6 mb-4">{{ $blog->title }}</h1>
                            
                            <!-- معلومات المقال -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fas fa-user me-2"></i>
                                        <span>الكاتب: {{ $blog->author->name }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        <span>تاريخ النشر: {{ $blog->published_at ? $blog->published_at->format('Y-m-d H:i') : 'غير محدد' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fas fa-eye me-2"></i>
                                        <span>المشاهدات: {{ $blog->views_count }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fas fa-clock me-2"></i>
                                        <span>آخر تحديث: {{ $blog->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- الصورة المميزة -->
                            @if($blog->featured_image)
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                                     alt="{{ $blog->title }}" 
                                     class="img-fluid rounded shadow-sm"
                                     style="max-height: 400px;">
                            </div>
                            @endif

                            <!-- الملخص -->
                            @if($blog->excerpt)
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="fas fa-info-circle me-2"></i>ملخص المقال
                                </h6>
                                <p class="mb-0">{{ $blog->excerpt }}</p>
                            </div>
                            @endif

                            <!-- المحتوى -->
                            <div class="content-area">
                                <h5 class="mb-3">محتوى المقال</h5>
                                <div class="border rounded p-4 bg-light content-display">
                                    {!! $blog->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- الشريط الجانبي -->
                <div class="col-lg-4">
                    <!-- إحصائيات المقال -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>إحصائيات المقال
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="h4 text-primary mb-1">{{ $blog->views_count }}</div>
                                    <small class="text-muted">مشاهدة</small>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="h4 text-success mb-1">{{ strlen($blog->content) }}</div>
                                    <small class="text-muted">حرف</small>
                                </div>
                                <div class="col-6">
                                    <div class="h4 text-info mb-1">{{ str_word_count($blog->content) }}</div>
                                    <small class="text-muted">كلمة</small>
                                </div>
                                <div class="col-6">
                                    <div class="h4 text-warning mb-1">{{ ceil(str_word_count($blog->content) / 200) }}</div>
                                    <small class="text-muted">دقيقة قراءة</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات SEO -->
                    @if($blog->meta_title || $blog->meta_description || $blog->keywords)
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-search me-2"></i>معلومات SEO
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($blog->meta_title)
                            <div class="mb-3">
                                <strong class="text-muted">عنوان SEO:</strong>
                                <p class="mb-0">{{ $blog->meta_title }}</p>
                            </div>
                            @endif

                            @if($blog->meta_description)
                            <div class="mb-3">
                                <strong class="text-muted">وصف SEO:</strong>
                                <p class="mb-0">{{ $blog->meta_description }}</p>
                            </div>
                            @endif

                            @if($blog->keywords)
                            <div class="mb-0">
                                <strong class="text-muted">الكلمات المفتاحية:</strong>
                                <div class="mt-2">
                                    @foreach(explode(',', $blog->keywords) as $keyword)
                                        <span class="badge bg-secondary me-1 mb-1">{{ trim($keyword) }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- معلومات تقنية -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-cog me-2"></i>معلومات تقنية
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong class="text-muted">الرابط المختصر:</strong>
                                <p class="mb-0 font-monospace">{{ $blog->slug }}</p>
                            </div>
                            <div class="mb-2">
                                <strong class="text-muted">تاريخ الإنشاء:</strong>
                                <p class="mb-0">{{ $blog->created_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                            <div class="mb-2">
                                <strong class="text-muted">آخر تحديث:</strong>
                                <p class="mb-0">{{ $blog->updated_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                            <div class="mb-0">
                                <strong class="text-muted">ID المقال:</strong>
                                <p class="mb-0 font-monospace">#{{ $blog->id }}</p>
                            </div>
                        </div>
                    </div>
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
    
    .content-area {
        line-height: 1.8;
    }
    
    .content-area .border {
        min-height: 200px;
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .font-monospace {
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
        background-color: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
    }
    
    .display-6 {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .h4 {
        font-weight: 700;
    }
    
    /* Content display styles for Quill.js output */
    .content-display {
        direction: rtl;
        text-align: right;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
        line-height: 1.6;
    }
    
    .content-display h1, .content-display h2, .content-display h3,
    .content-display h4, .content-display h5, .content-display h6 {
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }
    
    .content-display p {
        margin-bottom: 1rem;
    }
    
    .content-display ul, .content-display ol {
        margin-bottom: 1rem;
        padding-right: 2rem;
    }
    
    .content-display blockquote {
        border-right: 4px solid #dee2e6;
        padding-right: 1rem;
        margin: 1rem 0;
        font-style: italic;
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 4px;
    }
    
    .content-display code {
        background-color: #f8f9fa;
        padding: 2px 4px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
    }
    
    .content-display pre {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 4px;
        overflow-x: auto;
        margin: 1rem 0;
    }
    
    .content-display img {
        max-width: 100%;
        height: auto;
        border-radius: 4px;
        margin: 0.5rem 0;
    }
    
    .content-display a {
        color: #007bff;
        text-decoration: none;
    }
    
    .content-display a:hover {
        text-decoration: underline;
    }
</style>
@endpush