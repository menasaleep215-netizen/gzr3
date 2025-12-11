@extends('layouts.master')

@section('title', 'تفاصيل الطالب - ' . $student->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user-graduate text-primary me-2"></i>
            تفاصيل الطالب: {{ $student->name }}
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>
                تعديل
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Information -->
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
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">رقم الطالب:</td>
                                    <td><span class="badge bg-primary fs-6">{{ $student->student_id }}</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">الاسم (عربي):</td>
                                    <td>{{ $student->name }}</td>
                                </tr>
                                @if($student->name_en)
                                <tr>
                                    <td class="fw-bold text-muted">الاسم (إنجليزي):</td>
                                    <td>{{ $student->name_en }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="fw-bold text-muted">البريد الإلكتروني:</td>
                                    <td>
                                        @if($student->email)
                                            <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">رقم الهاتف:</td>
                                    <td>
                                        @if($student->phone)
                                            <a href="tel:{{ $student->phone }}">{{ $student->phone }}</a>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">تاريخ الميلاد:</td>
                                    <td>
                                        @if($student->birth_date)
                                            {{ $student->birth_date->format('Y-m-d') }}
                                            <small class="text-muted">({{ $student->age }} سنة)</small>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">الجنس:</td>
                                    <td>
                                        @if($student->gender == 'male')
                                            <span class="badge bg-primary">ذكر</span>
                                        @elseif($student->gender == 'female')
                                            <span class="badge bg-pink">أنثى</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">رقم الهوية:</td>
                                    <td>{{ $student->national_id ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">الحالة:</td>
                                    <td>
                                        @if($student->status == 'active')
                                            <span class="badge bg-success">نشط</span>
                                        @elseif($student->status == 'inactive')
                                            <span class="badge bg-danger">غير نشط</span>
                                        @elseif($student->status == 'pending')
                                            <span class="badge bg-warning">في الانتظار</span>
                                        @elseif($student->status == 'graduated')
                                            <span class="badge bg-info">متخرج</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">مفعل:</td>
                                    <td>
                                        @if($student->is_active)
                                            <span class="badge bg-success">نعم</span>
                                        @else
                                            <span class="badge bg-danger">لا</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        @if($student->address)
                        <div class="col-12">
                            <hr>
                            <p class="mb-0">
                                <strong class="text-muted">العنوان:</strong><br>
                                {{ $student->address }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        المعلومات الأكاديمية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">المرحلة الدراسية:</td>
                                    <td><span class="badge bg-info fs-6">{{ $student->educationalStage->name }}</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">الصف:</td>
                                    <td><span class="badge bg-secondary fs-6">{{ $student->schoolClass->name }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">تاريخ التسجيل:</td>
                                    <td>{{ $student->enrollment_date?->format('Y-m-d') ?? 'غير محدد' }}</td>
                                </tr>
                                {{-- <tr>
                                    <td class="fw-bold text-muted">عدد المدرسين:</td>
                                    <td><span class="badge bg-primary">{{ $student->teachers->count() }}</span></td>
                                </tr> --}}
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guardian Information -->
            @if($student->guardian_name || $student->guardian_phone || $student->guardian_email)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        معلومات ولي الأمر
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">الاسم:</td>
                                    <td>{{ $student->guardian_name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">صلة القرابة:</td>
                                    <td>{{ $student->guardian_relation ?? 'غير محدد' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">رقم الهاتف:</td>
                                    <td>
                                        @if($student->guardian_phone)
                                            <a href="tel:{{ $student->guardian_phone }}">{{ $student->guardian_phone }}</a>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">البريد الإلكتروني:</td>
                                    <td>
                                        @if($student->guardian_email)
                                            <a href="mailto:{{ $student->guardian_email }}">{{ $student->guardian_email }}</a>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Medical Notes -->
            @if($student->medical_notes)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-notes-medical me-2"></i>
                        ملاحظات طبية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ $student->medical_notes }}
                    </div>
                </div>
            </div>
            @endif

            {{-- <!-- Teachers List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        المدرسون ({{ $student->teachers->count() }})
                    </h5>
                    @if($student->teachers->count() > 5)
                        <a href="{{ route('students.teachers', $student) }}" class="btn btn-sm btn-outline-primary">
                            عرض الكل
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if($student->teachers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>المدرس</th>
                                        <th>المادة</th>
                                        <th>تاريخ البداية</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($student->teachers->take(5) as $teacher)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        {{ substr($teacher->name, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <strong>{{ $teacher->name }}</strong>
                                                        <br><small class="text-muted">{{ $teacher->specialization }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $teacher->pivot->subject ?? 'غير محدد' }}</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $teacher->pivot->assigned_date?->format('Y-m-d') ?? 'غير محدد' }}</small>
                                            </td>
                                            <td>
                                                @if($teacher->pivot->status == 'active')
                                                    <span class="badge bg-success">نشط</span>
                                                @elseif($teacher->pivot->status == 'inactive')
                                                    <span class="badge bg-danger">غير نشط</span>
                                                @elseif($teacher->pivot->status == 'completed')
                                                    <span class="badge bg-info">مكتمل</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('teachers.show', $teacher) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="عرض المدرس">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">لا يوجد مدرسون مرتبطون</h6>
                            <p class="text-muted">لم يتم ربط هذا الطالب بأي مدرس بعد.</p>
                        </div>
                    @endif
                </div>
            </div> --}}
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Stats -->
            {{-- <div class="card mb-4">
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
                                <h4 class="text-primary mb-0">{{ $student->teachers->count() }}</h4>
                                <small class="text-muted">إجمالي المدرسين</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success mb-0">{{ $student->teachers->where('pivot.status', 'active')->count() }}</h4>
                            <small class="text-muted">المدرسين النشطين</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <h5 class="text-info mb-0">{{ $student->teachers->pluck('pivot.subject')->filter()->unique()->count() }}</h5>
                            <small class="text-muted">عدد المواد</small>
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- Subjects -->
            @if($student->teachers->pluck('pivot.subject')->filter()->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>
                        المواد الدراسية
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($student->teachers->pluck('pivot.subject')->filter()->unique() as $subject)
                            <span class="badge bg-primary">{{ $subject }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        إجراءات سريعة
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>
                            تعديل البيانات
                        </a>
                        @if($student->email)
                        <a href="mailto:{{ $student->email }}" class="btn btn-info">
                            <i class="fas fa-envelope me-2"></i>
                            إرسال بريد إلكتروني
                        </a>
                        @endif
                        @if($student->phone)
                        <a href="tel:{{ $student->phone }}" class="btn btn-success">
                            <i class="fas fa-phone me-2"></i>
                            اتصال
                        </a>
                        @endif
                        @if($student->guardian_phone)
                        <a href="tel:{{ $student->guardian_phone }}" class="btn btn-outline-success">
                            <i class="fas fa-phone me-2"></i>
                            اتصال بولي الأمر
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات النظام
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong>تاريخ الإنشاء:</strong><br>
                            <small class="text-muted">{{ $student->created_at->format('Y-m-d H:i') }}</small>
                        </li>
                        <li class="mb-0">
                            <strong>آخر تحديث:</strong><br>
                            <small class="text-muted">{{ $student->updated_at->format('Y-m-d H:i') }}</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
    font-weight: bold;
}

.bg-pink {
    background-color: #e91e63 !important;
}

.table td {
    padding: 0.5rem;
    vertical-align: middle;
}

.table-borderless td {
    border: none;
}
</style>
@endsection
