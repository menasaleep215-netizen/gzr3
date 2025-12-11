@extends('layouts.master')
@section('title', 'تعديل الصف - ' . $schoolClass->name)
@section('content')


<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-pencil me-2"></i>
        تعديل الصف الدراسي
    </h2>
    <a href="{{ route('school-classes.show', $schoolClass) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        إلغاء
    </a>
</div>
            <div class="card-body">
                <form action="{{ route('school-classes.update', $schoolClass) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="educational_stage_id">المرحلة الدراسية</label>
                        <div class="col-sm-10">
                            <select class="form-control @error('educational_stage_id') is-invalid @enderror" 
                                    id="educational_stage_id" 
                                    name="educational_stage_id" 
                                    required>
                                <option value="">اختر المرحلة الدراسية</option>
                                @foreach($stages as $stage)
                                    <option value="{{ $stage->id }}" 
                                            {{ old('educational_stage_id', $schoolClass->educational_stage_id) == $stage->id ? 'selected' : '' }}>
                                        {{ $stage->name }}
                                        @if($stage->name_en)
                                            ({{ $stage->name_en }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('educational_stage_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="name">اسم الصف</label>
                        <div class="col-sm-10">
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $schoolClass->name) }}" 
                                   placeholder="مثال: الصف الأول الابتدائي"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="name_en">الاسم بالإنجليزية</label>
                        <div class="col-sm-10">
                            <input type="text" 
                                   class="form-control @error('name_en') is-invalid @enderror" 
                                   id="name_en" 
                                   name="name_en" 
                                   value="{{ old('name_en', $schoolClass->name_en) }}" 
                                   placeholder="Example: First Grade">
                            @error('name_en')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="order">الترتيب</label>
                        <div class="col-sm-10">
                            <input type="number" 
                                   class="form-control @error('order') is-invalid @enderror" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', $schoolClass->order) }}" 
                                   min="1" 
                                   max="100" 
                                   placeholder="1"
                                   required>
                            @error('order')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">يحدد ترتيب ظهور الصف في القوائم</div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="capacity">سعة الصف</label>
                        <div class="col-sm-10">
                            <input type="number" 
                                   class="form-control @error('capacity') is-invalid @enderror" 
                                   id="capacity" 
                                   name="capacity" 
                                   value="{{ old('capacity', $schoolClass->capacity) }}" 
                                   min="1" 
                                   max="1000" 
                                   placeholder="30">
                            @error('capacity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">العدد الأقصى للطلاب في الصف</div>
                        </div>
                    </div>
                    
                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary me-2">حفظ التعديلات</button>
                            <a href="{{ route('school-classes.index') }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    معلومات الصف الحالية
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted d-block">المرحلة الحالية:</small>
                        <strong>{{ $schoolClass->educationalStage->name }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">الاسم الكامل:</small>
                        <strong>{{ $schoolClass->fullName }}</strong>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <small class="text-muted d-block">تاريخ الإنشاء:</small>
                        <strong>{{ $schoolClass->created_at->format('Y/m/d H:i') }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">آخر تحديث:</small>
                        <strong>{{ $schoolClass->updated_at->format('Y/m/d H:i') }}</strong>
                    </div>
                </div>
            </div>
        </div>
        
    
    </div>
</div>

<!-- مودال تأكيد الحذف -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                    تأكيد حذف الصف
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>تحذير:</strong> هذا الإجراء لا يمكن التراجع عنه!
                </div>
                <p>هل أنت متأكد من رغبتك في حذف الصف <strong>"{{ $schoolClass->name }}"</strong>؟</p>
                <p class="text-muted">سيتم حذف جميع البيانات المرتبطة بهذا الصف.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>
                    إلغاء
                </button>
                <form action="{{ route('school-classes.destroy', $schoolClass) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>
                        حذف نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
