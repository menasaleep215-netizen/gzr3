@extends('layouts.master')

@section('title', 'تفاصيل المرحلة الدراسية - ' . $educationalStage->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-eye me-2"></i>
        تفاصيل المرحلة الدراسية
    </h2>
    <div class="btn-group">
        <a href="{{ route('educational-stages.edit', $educationalStage) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>
            تعديل
        </a>
        <a href="{{ route('educational-stages.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            العودة للقائمة
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- معلومات المرحلة -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    معلومات المرحلة
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">اسم المرحلة</h6>
                        <p class="h5">{{ $educationalStage->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">الاسم بالإنجليزية</h6>
                        <p class="h6">{{ $educationalStage->name_en ?? 'غير محدد' }}</p>
                    </div>
                </div>
                
                @if($educationalStage->description)
                    <div class="mt-3">
                        <h6 class="text-muted">الوصف</h6>
                        <p>{{ $educationalStage->description }}</p>
                    </div>
                @endif
                
                <div class="row mt-3">
                    <div class="col-md-4">
                        <h6 class="text-muted">الترتيب</h6>
                        <span class="badge bg-secondary fs-6">{{ $educationalStage->order }}</span>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted">الحالة</h6>
                        @if($educationalStage->is_active)
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle me-1"></i>
                                نشط
                            </span>
                        @else
                            <span class="badge bg-danger fs-6">
                                <i class="bi bi-x-circle me-1"></i>
                                غير نشط
                            </span>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted">عدد الصفوف</h6>
                        <span class="badge bg-info fs-6">{{ $educationalStage->classes->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- الصفوف الدراسية -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-door-open me-2"></i>
                    الصفوف الدراسية ({{ $educationalStage->classes->count() }})
                </h5>
                <a href="{{ route('school-classes.create', ['stage_id' => $educationalStage->id]) }}" 
                   class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    إضافة صف
                </a>
            </div>
            <div class="card-body">
                @if($educationalStage->classes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>اسم الصف</th>
                                    <th>الاسم بالإنجليزية</th>
                                    <th>الترتيب</th>
                                    <th>السعة</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($educationalStage->classes->sortBy('order') as $class)
                                    <tr>
                                        <td><strong>{{ $class->name }}</strong></td>
                                        <td>{{ $class->name_en ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $class->order }}</span>
                                        </td>
                                        <td>
                                            @if($class->capacity)
                                                <span class="badge bg-info">{{ $class->capacity }}</span>
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($class->is_active)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    نشط
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    غير نشط
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('school-classes.show', $class) }}" 
                                                   class="btn btn-outline-info" title="عرض">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('school-classes.edit', $class) }}" 
                                                   class="btn btn-outline-warning" title="تعديل">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-door-open" style="font-size: 3rem; color: #dee2e6;"></i>
                        <h6 class="mt-3 text-muted">لا توجد صفوف دراسية</h6>
                        <p class="text-muted">ابدأ بإضافة الصفوف الدراسية لهذه المرحلة</p>
                        <a href="{{ route('school-classes.create', ['stage_id' => $educationalStage->id]) }}" 
                           class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i>
                            إضافة صف جديد
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- إحصائيات -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    إحصائيات
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary mb-1">{{ $educationalStage->classes->count() }}</h4>
                            <small class="text-muted">إجمالي الصفوف</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1">{{ $educationalStage->classes->where('is_active', true)->count() }}</h4>
                        <small class="text-muted">الصفوف النشطة</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-calendar me-2"></i>
                    معلومات إضافية
                </h6>
            </div>
            <div class="card-body">
                <small class="text-muted d-block mb-2">
                    <i class="bi bi-calendar-plus me-1"></i>
                    تاريخ الإنشاء: {{ $educationalStage->created_at->format('Y/m/d H:i') }}
                </small>
                <small class="text-muted d-block">
                    <i class="bi bi-calendar-check me-1"></i>
                    آخر تحديث: {{ $educationalStage->updated_at->format('Y/m/d H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
