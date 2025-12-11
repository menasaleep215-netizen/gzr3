@extends('layouts.master')

@section('title', 'تفاصيل المدرس - ' . $teacher->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user text-primary me-2"></i>
            تفاصيل المدرس
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>
                تعديل
            </a>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Teacher Information -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        المعلومات الشخصية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الاسم (عربي):</label>
                                <p class="mb-0">{{ $teacher->name }}</p>
                            </div>
                        </div>
                        @if($teacher->name_en)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الاسم (إنجليزي):</label>
                                <p class="mb-0">{{ $teacher->name_en }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">البريد الإلكتروني:</label>
                                <p class="mb-0">
                                    <a href="mailto:{{ $teacher->email }}">{{ $teacher->email }}</a>
                                </p>
                            </div>
                        </div>
                        @if($teacher->phone)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">رقم الهاتف:</label>
                                <p class="mb-0">
                                    <a href="tel:{{ $teacher->phone }}">{{ $teacher->phone }}</a>
                                </p>
                            </div>
                        </div>
                        @endif
                        @if($teacher->birth_date)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ الميلاد:</label>
                                <p class="mb-0">{{ $teacher->birth_date->format('Y-m-d') }} ({{ $teacher->age }} سنة)</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الجنس:</label>
                                <p class="mb-0">{{ $teacher->gender_label }}</p>
                            </div>
                        </div>
                        @if($teacher->address)
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">العنوان:</label>
                                <p class="mb-0">{{ $teacher->address }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-briefcase me-2"></i>
                        المعلومات المهنية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">التخصص (عربي):</label>
                                <p class="mb-0">{{ $teacher->specialization }}</p>
                            </div>
                        </div>
                        @if($teacher->specialization_en)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">التخصص (إنجليزي):</label>
                                <p class="mb-0">{{ $teacher->specialization_en }}</p>
                            </div>
                        </div>
                        @endif
                        @if($teacher->qualification)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">المؤهل العلمي:</label>
                                <p class="mb-0">{{ $teacher->qualification }}</p>
                            </div>
                        </div>
                        @endif
                        @if($teacher->experience_years)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">سنوات الخبرة:</label>
                                <p class="mb-0">{{ $teacher->experience_years }} سنة</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ التوظيف:</label>
                                <p class="mb-0">{{ $teacher->hire_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                        @if($teacher->salary)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الراتب:</label>
                                <p class="mb-0">{{ number_format($teacher->salary, 2) }} ريال</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الحالة:</label>
                                <p class="mb-0">
                                    @if($teacher->status == 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @elseif($teacher->status == 'inactive')
                                        <span class="badge bg-danger">غير نشط</span>
                                    @elseif($teacher->status == 'on_leave')
                                        <span class="badge bg-warning">في إجازة</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">مفعل:</label>
                                <p class="mb-0">
                                    @if($teacher->is_active)
                                        <span class="badge bg-success">نعم</span>
                                    @else
                                        <span class="badge bg-danger">لا</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        @if($teacher->bio)
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">نبذة تعريفية:</label>
                                <p class="mb-0">{{ $teacher->bio }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Students List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        الطلاب المرتبطين ({{ $teacher->students->count() }})
                    </h5>
                    <a href="{{ route('teachers.students', $teacher) }}" class="btn btn-sm btn-primary">
                        عرض جميع الطلاب
                    </a>
                </div>
                <div class="card-body">
                    @if($teacher->students->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>اسم الطالب</th>
                                        <th>المرحلة</th>
                                        <th>الصف</th>
                                        <th>المادة</th>
                                        <th>تاريخ الربط</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($teacher->students->take(5) as $student)
                                        <tr>
                                            <td>
                                                <a href="{{ route('students.show', $student) }}">
                                                    {{ $student->name }}
                                                </a>
                                            </td>
                                            <td>{{ $student->educationalStage->name }}</td>
                                            <td>{{ $student->schoolClass->name }}</td>
                                            <td>{{ $student->pivot->subject }}</td>
                                            <td>{{ $student->pivot->assigned_date ? \Carbon\Carbon::parse($student->pivot->assigned_date)->format('Y-m-d') : '-' }}</td>
                                            <td>
                                                @if($student->pivot->status == 'active')
                                                    <span class="badge bg-success">نشط</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $student->pivot->status }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($teacher->students->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('teachers.students', $teacher) }}" class="btn btn-outline-primary">
                                    عرض جميع الطلاب ({{ $teacher->students->count() }})
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">لا يوجد طلاب مرتبطين بهذا المدرس</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics and Quick Info -->
        <div class="col-lg-4">
            <!-- Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        إحصائيات سريعة
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $stats['total_students'] }}</h4>
                                <small class="text-muted">إجمالي الطلاب</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success mb-1">{{ $stats['active_students'] }}</h4>
                            <small class="text-muted">طلاب نشطين</small>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h4 class="text-info mb-1">{{ $stats['subjects_count'] }}</h4>
                        <small class="text-muted">عدد المواد</small>
                    </div>
                </div>
            </div>

            <!-- Subjects -->
            @if($subjects->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>
                        المواد التي يدرسها
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($subjects as $subject)
                        <span class="badge bg-primary me-1 mb-1">{{ $subject }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        إجراءات سريعة
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            تعديل البيانات
                        </a>
                        <a href="{{ route('teachers.students', $teacher) }}" class="btn btn-info">
                            <i class="fas fa-users me-1"></i>
                            إدارة الطلاب
                        </a>
                        @if($teacher->email)
                        <a href="mailto:{{ $teacher->email }}" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-1"></i>
                            إرسال بريد إلكتروني
                        </a>
                        @endif
                        @if($teacher->phone)
                        <a href="tel:{{ $teacher->phone }}" class="btn btn-outline-success">
                            <i class="fas fa-phone me-1"></i>
                            اتصال
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
