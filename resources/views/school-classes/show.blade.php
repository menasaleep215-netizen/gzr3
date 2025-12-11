@extends('layouts.master')

@section('title', 'تفاصيل الصف - ' . $schoolClass->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-eye me-2"></i>
        تفاصيل الصف الدراسي
    </h2>
    <div class="btn-group">
        <a href="{{ route('school-classes.edit', $schoolClass) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>
            تعديل
        </a>
        <a href="{{ route('school-classes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            العودة للقائمة
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- معلومات الصف -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    معلومات الصف
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">اسم الصف</h6>
                        <p class="h5">{{ $schoolClass->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">الاسم بالإنجليزية</h6>
                        <p class="h6">{{ $schoolClass->name_en ?? 'غير محدد' }}</p>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">المرحلة الدراسية</h6>
                        <a href="{{ route('educational-stages.show', $schoolClass->educationalStage) }}" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-diagram-3 me-1"></i>
                            {{ $schoolClass->educationalStage->name }}
                        </a>
                    </div>
                </div>
                
                @if($schoolClass->description)
                    <div class="mt-3">
                        <h6 class="text-muted">الوصف</h6>
                        <p>{{ $schoolClass->description }}</p>
                    </div>
                @endif
                
                <div class="row mt-3">
                    <div class="col-md-3">
                        <h6 class="text-muted">الترتيب</h6>
                        <span class="badge bg-secondary fs-6">{{ $schoolClass->order }}</span>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">السعة</h6>
                        @if($schoolClass->capacity)
                            <span class="badge bg-info fs-6">
                                <i class="bi bi-people me-1"></i>
                                {{ $schoolClass->capacity }} طالب
                            </span>
                        @else
                            <span class="text-muted">غير محدد</span>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">الحالة</h6>
                        @if($schoolClass->is_active)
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
                    <div class="col-md-3">
                        <h6 class="text-muted">الاسم الكامل</h6>
                        <small class="text-muted">{{ $schoolClass->fullName }}</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- الطلاب (قسم مستقبلي) -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people me-2"></i>
                    الطلاب المسجلين
                </h5>
                <button class="btn btn-sm btn-primary" disabled>
                    <i class="bi bi-plus-lg me-1"></i>
                    إضافة طالب
                </button>
            </div>
            <div class="card-body">
                <div class="text-center py-4">
                    <i class="bi bi-people" style="font-size: 3rem; color: #dee2e6;"></i>
                    <h6 class="mt-3 text-muted">قريباً - إدارة الطلاب</h6>
                    <p class="text-muted">سيتم إضافة نظام إدارة الطلاب في التحديثات القادمة</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- إحصائيات -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    إحصائيات الصف
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary mb-1">0</h4>
                            <small class="text-muted">الطلاب المسجلين</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1">{{ $schoolClass->capacity ?? 'غير محدد' }}</h4>
                        <small class="text-muted">السعة القصوى</small>
                    </div>
                </div>
                
                @if($schoolClass->capacity)
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">نسبة الإشغال</small>
                            <small class="text-muted">0%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- معلومات المرحلة -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-diagram-3 me-2"></i>
                    معلومات المرحلة
                </h6>
            </div>
            <div class="card-body">
                <h6 class="mb-2">{{ $schoolClass->educationalStage->name }}</h6>
                @if($schoolClass->educationalStage->description)
                    <p class="text-muted small mb-3">{{ $schoolClass->educationalStage->description }}</p>
                @endif
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">إجمالي الصفوف:</small>
                    <span class="badge bg-secondary">{{ $schoolClass->educationalStage->classes->count() }}</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">الصفوف النشطة:</small>
                    <span class="badge bg-success">{{ $schoolClass->educationalStage->classes->where('is_active', true)->count() }}</span>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('educational-stages.show', $schoolClass->educationalStage) }}" 
                       class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-eye me-1"></i>
                        عرض تفاصيل المرحلة
                    </a>
                </div>
            </div>
        </div>
        
        <!-- الصفوف الأخرى في نفس المرحلة -->
        @if($schoolClass->educationalStage->classes->where('id', '!=', $schoolClass->id)->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-door-open me-2"></i>
                        صفوف أخرى في نفس المرحلة
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($schoolClass->educationalStage->classes->where('id', '!=', $schoolClass->id)->sortBy('order') as $otherClass)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <a href="{{ route('school-classes.show', $otherClass) }}" 
                                   class="text-decoration-none">
                                    {{ $otherClass->name }}
                                </a>
                                @if(!$otherClass->is_active)
                                    <span class="badge bg-secondary ms-1">غير نشط</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $otherClass->order }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- معلومات إضافية -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-calendar me-2"></i>
                    معلومات إضافية
                </h6>
            </div>
            <div class="card-body">
                <small class="text-muted d-block mb-2">
                    <i class="bi bi-calendar-plus me-1"></i>
                    تاريخ الإنشاء: {{ $schoolClass->created_at->format('Y/m/d H:i') }}
                </small>
                <small class="text-muted d-block">
                    <i class="bi bi-calendar-check me-1"></i>
                    آخر تحديث: {{ $schoolClass->updated_at->format('Y/m/d H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
