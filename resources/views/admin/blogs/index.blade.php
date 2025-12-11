@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-blog me-2"></i>إدارة المدونة
                    </h4>
                    <a href="{{ route('blogs.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-1"></i>مقال جديد
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($blogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">الصورة</th>
                                        <th>العنوان</th>
                                        <th>الكاتب</th>
                                        <th>الحالة</th>
                                        <th>المشاهدات</th>
                                        <th>تاريخ النشر</th>
                                        <th width="150">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogs as $blog)
                                        <tr>
                                            <td>
                                                @if($blog->featured_image)
                                                    <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                                                         alt="{{ $blog->title }}" 
                                                         class="img-thumbnail" 
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px; border-radius: 4px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $blog->title }}</strong>
                                                    @if($blog->featured)
                                                        <span class="badge bg-warning text-dark ms-1">مميز</span>
                                                    @endif
                                                </div>
                                                @if($blog->excerpt)
                                                    <small class="text-muted">{{ Str::limit($blog->excerpt, 60) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $blog->author->name ?? 'غير محدد' }}</td>
                                            <td>
                                                @switch($blog->status)
                                                    @case('published')
                                                        <span class="badge bg-success">منشور</span>
                                                        @break
                                                    @case('draft')
                                                        <span class="badge bg-secondary">مسودة</span>
                                                        @break
                                                    @case('archived')
                                                        <span class="badge bg-dark">مؤرشف</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <i class="fas fa-eye text-muted me-1"></i>{{ number_format($blog->views_count) }}
                                            </td>
                                            <td>
                                                @if($blog->published_at)
                                                    {{ $blog->published_at->format('Y/m/d') }}
                                                @else
                                                    <span class="text-muted">غير منشور</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('blogs.show', $blog) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('blogs.edit', $blog) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('blogs.destroy', $blog) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المقال؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="حذف">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $blogs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-blog fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد مقالات حتى الآن</h5>
                            <p class="text-muted">ابدأ بإنشاء أول مقال في مدونتك</p>
                            <a href="{{ route('blogs.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>إنشاء مقال جديد
                            </a>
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
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
    }
    
    .btn-group .btn {
        border-radius: 4px !important;
        margin-left: 2px;
    }
    
    .card {
        border: none;
        border-radius: 10px;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
</style>
@endpush