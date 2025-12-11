@extends('layouts.master')

@section('title', 'إضافة مرحلة دراسية جديدة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">

</div>

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card">
                <h2 class="mb-0">
        <i class="bi bi-plus-lg me-2"></i>
        إضافة مرحلة دراسية جديدة
    </h2>
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    بيانات المرحلة الدراسية
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('educational-stages.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-type me-1"></i>
                                اسم المرحلة <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="مثال: المرحلة الابتدائية" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="name_en" class="form-label">
                                <i class="bi bi-translate me-1"></i>
                                الاسم بالإنجليزية
                            </label>
                            <input type="text" class="form-control @error('name_en') is-invalid @enderror" 
                                   id="name_en" name="name_en" value="{{ old('name_en') }}" 
                                   placeholder="Primary School">
                            @error('name_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="bi bi-card-text me-1"></i>
                            الوصف
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="وصف مختصر عن المرحلة الدراسية">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">
                                <i class="bi bi-sort-numeric-up me-1"></i>
                                ترتيب المرحلة <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                   id="order" name="order" value="{{ old('order', 1) }}" 
                                   min="0" required>
                            <div class="form-text">يحدد ترتيب ظهور المرحلة في القوائم</div>
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-toggle-on me-1"></i>
                                الحالة
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="true"
                                       id="is_active" name="is_active" 
                                       
                                <label class="form-check-label" for="is_active">
                                    المرحلة نشطة
                                </label>
                            </div>
                            <div class="form-text">المراحل غير النشطة لن تظهر في القوائم</div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('educational-stages.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-1"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            حفظ المرحلة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
