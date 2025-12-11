@extends('layouts.master')

@section('content')
<style>
    :root {
        --primary: #4e73df;
        --primary-dark: #3a56c4;
        --secondary: #6f42c1;
        --success: #1cc88a;
        --light: #f8f9fc;
        --dark: #5a5c69;
        --border: #e3e6f0;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border-bottom: none;
        padding: 1.5rem;
    }

    .form-section {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--primary);
        box-shadow: 0 0.15rem 0.5rem rgba(0, 0, 0, 0.05);
    }

    .section-title {
        color: var(--primary);
        font-weight: 700;
        margin-bottom: 1.2rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px dashed var(--border);
    }

    .form-label {
        font-weight: 600;
        color: #4a4a4a;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 6px;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border);
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }

    .btn-primary {
        background: linear-gradient(to right, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(to right, var(--primary-dark) 0%, var(--secondary) 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-secondary {
        background-color: #858796;
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-secondary:hover {
        background-color: #717384;
        transform: translateY(-2px);
    }

    .input-icon {
        position: relative;
    }

    .input-icon .form-control, .input-icon .form-select {
        padding-left: 2.5rem;
    }

    .input-icon i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #b7b9cc;
        z-index: 3;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">
                            <i class="fas fa-user-edit me-2"></i>
                            تعديل بيانات الطالب
                        </h2>
                        <a href="{{ route('students.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-right me-1"></i>
                            العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- المعلومات الشخصية -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="fas fa-user me-2"></i>
                                المعلومات الشخصية
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label required-field">الاسم</label>
                                    <div class="input-icon">
                                        <i class="fas fa-signature"></i>
                                        <input type="text" id="name" name="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', $student->name) }}" required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <div class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" id="email" name="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               value="{{ old('email', $student->email) }}">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <div class="input-icon">
                                        <i class="fas fa-phone"></i>
                                        <input type="text" id="phone" name="phone" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               value="{{ old('phone', $student->phone) }}">
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="birth_date" class="form-label">تاريخ الميلاد</label>
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                        <input type="date" id="birth_date" name="birth_date" 
                                               class="form-control @error('birth_date') is-invalid @enderror" 
                                               value="{{ old('birth_date', $student->birth_date) }}">
                                    </div>
                                    @error('birth_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="gender" class="form-label required-field">الجنس</label>
                                    <div class="input-icon">
                                        <i class="fas fa-venus-mars"></i>
                                        <select id="gender" name="gender" 
                                                class="form-select @error('gender') is-invalid @enderror" required>
                                            <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>ذكر</option>
                                            <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>أنثى</option>
                                        </select>
                                    </div>
                                    @error('gender')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="address" class="form-label">العنوان</label>
                                    <div class="input-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <textarea id="address" name="address" 
                                                  class="form-control @error('address') is-invalid @enderror" 
                                                  rows="2">{{ old('address', $student->address) }}</textarea>
                                    </div>
                                    @error('address')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- المعلومات الأكاديمية -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="fas fa-graduation-cap me-2"></i>
                                المعلومات الأكاديمية
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="school_class_id" class="form-label">الصف الدراسي</label>
                                    <div class="input-icon">
                                        <i class="fas fa-chalkboard"></i>
                                        <select id="school_class_id" name="school_class_id" 
                                                class="form-select @error('school_class_id') is-invalid @enderror">
                                            <option value="">اختر الصف</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}" 
                                                        {{ old('school_class_id', $student->school_class_id) == $class->id ? 'selected' : '' }}>
                                                    {{ $class->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('school_class_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- معلومات ولي الأمر -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="fas fa-users me-2"></i>
                                معلومات ولي الأمر
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="guardian_name" class="form-label">اسم ولي الأمر</label>
                                    <div class="input-icon">
                                        <i class="fas fa-user-tie"></i>
                                        <input type="text" id="guardian_name" name="guardian_name" 
                                               class="form-control @error('guardian_name') is-invalid @enderror" 
                                               value="{{ old('guardian_name', $student->guardian_name) }}">
                                    </div>
                                    @error('guardian_name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="guardian_phone" class="form-label">هاتف ولي الأمر</label>
                                    <div class="input-icon">
                                        <i class="fas fa-phone"></i>
                                        <input type="text" id="guardian_phone" name="guardian_phone" 
                                               class="form-control @error('guardian_phone') is-invalid @enderror" 
                                               value="{{ old('guardian_phone', $student->guardian_phone) }}">
                                    </div>
                                    @error('guardian_phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="d-flex gap-2 justify-content-end pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                حفظ التعديلات
                            </button>
                            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
