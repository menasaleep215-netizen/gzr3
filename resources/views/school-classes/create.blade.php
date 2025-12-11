@extends('layouts.master')

@section('title', 'إضافة صف دراسي جديد')

@section('content')


<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                إضافة صف دراسي جديد
            </h2>
            <a href="{{ route('school-classes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                العودة للقائمة
            </a>
        </div>

            <div class="card-header d-flex align-items-center justify-content-between">
                <!-- <h5 class="mb-0">إضافة صف دراسي جديد</h5> -->
                <small class="text-muted float-end">نموذج إدخال البيانات</small>
            </div>
            <div class="card-body">
                <form action="{{ route('school-classes.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="educational_stage_id">المرحلة الدراسية</label>
                        <div class="col-sm-10">
                            <select class="form-control @error('educational_stage_id') is-invalid @enderror" 
                                    id="educational_stage_id" 
                                    name="educational_stage_id" 
                                    required>
                                <option value="">اختر المرحلة الدراسية</option>
                                @foreach($educationalStages as $stage)
                                    <option value="{{ $stage->id }}" 
                                            {{ old('educational_stage_id', request('stage_id')) == $stage->id ? 'selected' : '' }}>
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
                                   value="{{ old('name') }}" 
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
                                   value="{{ old('name_en') }}" 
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
                                   value="{{ old('order', 1) }}" 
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
                                   value="{{ old('capacity') }}" 
                                   min="1" 
                                   max="100" 
                                   placeholder="عدد الطلاب">
                            @error('capacity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">الحد الأقصى لعدد الطلاب</div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="description">الوصف</label>
                        <div class="col-sm-10">
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="وصف مختصر للصف الدراسي...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">حفظ الصف</button>
                            <a href="{{ route('school-classes.index') }}" class="btn btn-secondary ms-2">إلغاء</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        

    </div>
</div>

<script>
// تحديث الترتيب تلقائياً عند اختيار المرحلة
document.getElementById('educational_stage_id').addEventListener('change', function() {
    const stageId = this.value;
    if (stageId) {
        // يمكن إضافة AJAX call هنا لجلب آخر ترتيب للمرحلة المختارة
        // وتحديث حقل الترتيب تلقائياً
    }
});
</script>
@endsection
