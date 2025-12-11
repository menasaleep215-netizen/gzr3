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
        
        .required-field::after {
            content: " *";
            color: #e74a3b;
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
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--border);
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
            z-index: 2;
        }
        
        .step.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 8px;
            white-space: nowrap;
            font-size: 0.85rem;
            color: var(--dark);
        }
        
        .step-container {
            position: relative;
            text-align: center;
            flex: 1;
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
        
        @media (max-width: 768px) {
            .step-label {
                font-size: 0.75rem;
            }
            
            .card-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">
                                <i class="fas fa-user-graduate me-2"></i>
                                إضافة طالب جديد
                            </h2>
                            <a href="{{ route('students.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-right me-1"></i>
                                العودة للقائمة
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">


                        

                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step-container">
                                <div class="step active">1</div>
                                <div class="step-label">المعلومات الشخصية</div>
                            </div>
                            <div class="step-container">
                                <div class="step">2</div>
                                <div class="step-label">المعلومات الأكاديمية</div>
                            </div>
                            <div class="step-container">
                                <div class="step">3</div>
                                <div class="step-label">معلومات ولي الأمر</div>
                            </div>
                        </div>

                        <form action="{{ route('students.store') }}" method="POST">
                            @csrf
                            
                            <!-- Personal Information -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="fas fa-user me-2"></i>
                                    المعلومات الشخصية
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label required-field">الاسم </label>
                                        <div class="input-icon">
                                            <i class="fas fa-signature"></i>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name') }}" required>
                                        </div>
                                        @error('name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="national_id" class="form-label">رقم الهوية الوطنية</label>
                                        <div class="input-icon">
                                            <i class="fas fa-id-card"></i>
                                            <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                                                   id="national_id" name="national_id" value="{{ old('national_id') }}">
                                        </div>
                                        @error('national_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">البريد الإلكتروني</label>
                                        <div class="input-icon">
                                            <i class="fas fa-envelope"></i>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email') }}">
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">رقم الهاتف</label>
                                        <div class="input-icon">
                                            <i class="fas fa-phone"></i>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                   id="phone" name="phone" value="{{ old('phone') }}">
                                        </div>
                                        @error('phone')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="birth_date" class="form-label">تاريخ الميلاد</label>
                                        <div class="input-icon">
                                            <i class="fas fa-calendar-alt"></i>
                                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                                   id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                                        </div>
                                        @error('birth_date')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label required-field">الجنس</label>
                                        <div class="input-icon">
                                            <i class="fas fa-venus-mars"></i>
                                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                                <option value="">اختر الجنس</option>
                                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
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
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      id="address" name="address" rows="2">{{ old('address') }}</textarea>
                                        </div>
                                        @error('address')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Information -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="fas fa-graduation-cap me-2"></i>
                                    المعلومات الأكاديمية
                                </h5>
                                
                                <div class="row">
                                    
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="school_class_id" class="form-label">الصف</label>
                                        <div class="input-icon">
                                            <i class="fas fa-chalkboard"></i>
                                            <select class="form-select @error('school_class_id') is-invalid @enderror" 
                                                    id="school_class_id" name="school_class_id">
                                                <option value="">اختر الصف</option>
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->id }}" 
                                                            data-stage="{{ $class->educational_stage_id }}"
                                                            {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('class_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Guardian Information -->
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
                                            <input type="text" class="form-control @error('guardian_name') is-invalid @enderror" 
                                                   id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}">
                                        </div>
                                        @error('guardian_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_phone" class="form-label">هاتف ولي الأمر</label>
                                        <div class="input-icon">
                                            <i class="fas fa-phone"></i>
                                            <input type="text" class="form-control @error('guardian_phone') is-invalid @enderror" 
                                                   id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}">
                                        </div>
                                        @error('guardian_phone')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_email" class="form-label">بريد ولي الأمر الإلكتروني</label>
                                        <div class="input-icon">
                                            <i class="fas fa-envelope"></i>
                                            <input type="email" class="form-control @error('guardian_email') is-invalid @enderror" 
                                                   id="guardian_email" name="guardian_email" value="{{ old('guardian_email') }}">
                                        </div>
                                        @error('guardian_email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_relation" class="form-label">صلة القرابة</label>
                                        <div class="input-icon">
                                            <i class="fas fa-heart"></i>
                                            <input type="text" class="form-control @error('guardian_relation') is-invalid @enderror" 
                                                   id="guardian_relation" name="guardian_relation" value="{{ old('guardian_relation') }}" 
                                                   placeholder="مثال: الأب، الأم، الجد...">
                                        </div>
                                        @error('guardian_relation')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-flex gap-2 justify-content-end pt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>
                                    حفظ الطالب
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // تمت إزالة الربط الديناميكي بالمرحلة الدراسية بناءً على طلبك

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        let valid = true;
        
        // Check required fields
        document.querySelectorAll('[required]').forEach(field => {
            if (!field.value.trim()) {
                valid = false;
                field.classList.add('is-invalid');
                
                // Add error message if not exists
                if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback d-block';
                    errorDiv.textContent = 'هذا الحقل مطلوب';
                    field.parentNode.parentNode.appendChild(errorDiv);
                }
            }
        });
        
        if (!valid) {
            e.preventDefault();
            // Scroll to first invalid field
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Show error message at top of form
            const errorAlert = document.createElement('div');
            errorAlert.className = 'alert alert-danger alert-dismissible fade show';
            errorAlert.innerHTML = `
                <strong>يرجى تصحيح الأخطاء التالية:</strong> بعض الحقول الإلزامية غير مملوءة.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.card-body').prepend(errorAlert);
        }
    });
    </script>
@endsection