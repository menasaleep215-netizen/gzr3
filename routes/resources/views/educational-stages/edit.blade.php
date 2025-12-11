@extends('layouts.master')

@section('title', 'تعديل المرحلة الدراسية - ' . $educationalStage->name)

@section('content')


<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil me-2"></i>
                        تعديل المرحلة الدراسية
                    </h4>
                    <a href="{{ route('educational-stages.show', $educationalStage) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        إلغاء
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('educational-stages.update', $educationalStage) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- اسم المرحلة بالعربية -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-type me-1"></i>
                                اسم المرحلة <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $educationalStage->name) }}" 
                                   placeholder="مثال: المرحلة الابتدائية"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <!-- اسم المرحلة بالإنجليزية -->
                        <div class="col-md-6 mb-3">
                            <label for="name_en" class="form-label">
                                <i class="bi bi-translate me-1"></i>
                                الاسم بالإنجليزية
                            </label>
                            <input type="text" 
                                   class="form-control @error('name_en') is-invalid @enderror" 
                                   id="name_en" 
                                   name="name_en" 
                                   value="{{ old('name_en', $educationalStage->name_en) }}" 
                                   placeholder="Example: Primary School">
                            @error('name_en')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- الوصف -->
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="bi bi-card-text me-1"></i>
                            الوصف
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="وصف مختصر للمرحلة الدراسية...">{{ old('description', $educationalStage->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <!-- الترتيب -->
                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">
                                <i class="bi bi-sort-numeric-up me-1"></i>
                                الترتيب <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('order') is-invalid @enderror" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', $educationalStage->order) }}" 
                                   min="1" 
                                   max="100" 
                                   required>
                            @error('order')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                يحدد ترتيب ظهور المرحلة في القوائم
                            </div>
                        </div>
                        
                        <!-- الحالة -->
                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">
                                <i class="bi bi-toggle-on me-1"></i>
                                الحالة
                            </label>
                            <select class="form-select @error('is_active') is-invalid @enderror" 
                                    id="is_active" 
                                    name="is_active">
                                <option value="1" {{ old('is_active', $educationalStage->is_active) == 1 ? 'selected' : '' }}>
                                    <i class="bi bi-check-circle"></i> نشط
                                </option>
                                <option value="0" {{ old('is_active', $educationalStage->is_active) == 0 ? 'selected' : '' }}>
                                    <i class="bi bi-x-circle"></i> غير نشط
                                </option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- أزرار الإجراءات -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <button type="submit" class="btn btn-success me-2">
                                <i class="bi bi-check-lg me-1"></i>
                                حفظ التغييرات
                            </button>
                            <a href="{{ route('educational-stages.show', $educationalStage) }}" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-1"></i>
                                إلغاء
                            </a>
                        </div>
                        
                        <!-- زر الحذف -->
                        <button type="button" 
                                class="btn btn-outline-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <i class="bi bi-trash me-1"></i>
                            حذف المرحلة
                        </button>
                    </div>
                </form>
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
                    تأكيد حذف المرحلة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>تحذير:</strong> هذا الإجراء لا يمكن التراجع عنه!
                </div>
                <p>هل أنت متأكد من رغبتك في حذف المرحلة الدراسية <strong>"{{ $educationalStage->name }}"</strong>؟</p>
                <p class="text-muted">سيتم حذف جميع الصفوف المرتبطة بهذه المرحلة أيضاً.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>
                    إلغاء
                </button>
                <form action="{{ route('educational-stages.destroy', $educationalStage) }}" method="POST" class="d-inline">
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
