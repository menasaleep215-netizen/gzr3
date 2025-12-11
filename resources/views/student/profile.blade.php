@extends('student.master')
@section('title', 'الملف الشخصي')
@section('content')

<div class="page-wrapper">
    <section class="blog-list">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-9">
                    <div class="p-4 bg-white rounded shadow-sm">
                        @php($student = auth('student')->user())

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="position-relative" style="width:120px;height:120px;">
                                <img id="avatarPreview" src="{{ $student && $student->photo ? \Illuminate\Support\Facades\Storage::url($student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg') }}" alt="صورة الطالب" class="rounded-circle border" style="width:120px;height:120px;object-fit:cover;">
                                <button type="button" id="changePhotoBtn" class="btn btn-sm btn-primary position-absolute" style="bottom:4px; right:4px; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-camera"></i>
                                </button>
                            </div>
                            <div>
                                <h3 class="mb-1">{{ $student?->name }}</h3>
                                <div class="text-muted">{{ $student?->email }}</div>
                            </div>
                        </div>

                        <hr>

                        <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- حقول رفع الصورة: ملف مخفي + ناتج القص كـ Base64 -->
                            <input type="file" id="photoInput" name="photo" accept="image/*" class="d-none">
                            <input type="hidden" id="photoCropped" name="photo_cropped">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">الاسم الكامل</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $student?->name) }}" required>
                                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">البريد الإلكتروني</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $student?->email) }}">
                                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الهاتف</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $student?->phone) }}">
                                    @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- معلومات إضافية للعرض فقط -->
                                <div class="col-12">
                                    <hr>
                                    <h5 class="mb-3">جميع بيانات الطالب</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">رقم الطالب</label>
                                            <input type="text" class="form-control" value="{{ old('student_id', $student?->student_id) }}" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">اسم المستخدم</label>
                                            <input type="text" class="form-control" value="{{ old('username', $student?->username) }}" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الاسم بالإنجليزية</label>
                                            <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $student?->name_en) }}">
                                            @error('name_en')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">تاريخ الميلاد</label>
                                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', optional($student?->birth_date)->format('Y-m-d')) }}">
                                            @error('birth_date')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">العمر</label>
                                            <input type="text" class="form-control" value="{{ $student?->age ?? '' }}" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الجنس</label>
                                            <select name="gender" class="form-select">
                                                <option value="">اختر الجنس</option>
                                                <option value="male" {{ old('gender', $student?->gender) === 'male' ? 'selected' : '' }}>ذكر</option>
                                                <option value="female" {{ old('gender', $student?->gender) === 'female' ? 'selected' : '' }}>أنثى</option>
                                            </select>
                                            @error('gender')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">العنوان</label>
                                            <input type="text" name="address" class="form-control" value="{{ old('address', $student?->address) }}">
                                            @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">اسم ولي الأمر</label>
                                            <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name', $student?->guardian_name) }}">
                                            @error('guardian_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">هاتف ولي الأمر</label>
                                            <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone', $student?->guardian_phone) }}">
                                            @error('guardian_phone')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">بريد ولي الأمر</label>
                                            <input type="email" name="guardian_email" class="form-control" value="{{ old('guardian_email', $student?->guardian_email) }}">
                                            @error('guardian_email')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">ملاحظات طبية</label>
                                            <textarea name="medical_notes" class="form-control" rows="3">{{ old('medical_notes', $student?->medical_notes) }}</textarea>
                                            @error('medical_notes')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">تاريخ التسجيل</label>
                                            <input type="date" name="enrollment_date" class="form-control" value="{{ old('enrollment_date', optional($student?->enrollment_date)->format('Y-m-d')) }}">
                                            @error('enrollment_date')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الحالة</label>
                                            <select name="status" class="form-select">
                                                <option value="">اختر الحالة</option>
                                                <option value="active" {{ old('status', $student?->status) === 'active' ? 'selected' : '' }}>نشط</option>
                                                <option value="inactive" {{ old('status', $student?->status) === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                                <option value="graduated" {{ old('status', $student?->status) === 'graduated' ? 'selected' : '' }}>متخرج</option>
                                                <option value="transferred" {{ old('status', $student?->status) === 'transferred' ? 'selected' : '' }}>منقول</option>
                                            </select>
                                            @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">رقم الهوية</label>
                                            <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $student?->national_id) }}">
                                            @error('national_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">المرحلة الدراسية</label>
                                            <select name="educational_stage_id" id="educationalStageSelect" class="form-select">
                                                <option value="">اختر المرحلة</option>
                                                @foreach(($educationalStages ?? []) as $stage)
                                                    <option value="{{ $stage->id }}" {{ (string) old('educational_stage_id', $student?->educational_stage_id) === (string) $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('educational_stage_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الصف الدراسي</label>
                                            <select name="school_class_id" id="schoolClassSelect" class="form-select">
                                                @if($student?->schoolClass)
                                                    <option value="{{ $student->schoolClass->id }}" selected>{{ $student->schoolClass->name }}</option>
                                                @else
                                                    <option value="">اختر المرحلة أولاً</option>
                                                @endif
                                            </select>
                                            @error('school_class_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">نشط؟</label>
                                            <input type="text" class="form-control" value="{{ ($student?->is_active ?? false) ? 'نعم' : 'لا' }}" disabled>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">تحديث البيانات</button>
                                <a href="{{ route('student.profile') }}" class="btn btn-light">إلغاء</a>
                            </div>
                        </form>
                        <hr class="my-4">
                        <h5 class="mb-3">اشتراكاتي في الدورات</h5>
                        @if(($subscriptions ?? collect())->count())
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th>الدورة</th>
                                            <th>الحالة</th>
                                            <th>المدة</th>
                                            <th>المتبقي</th>
                                            <th>بدء</th>
                                            <th>انتهاء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subscriptions as $s)
                                            <tr>
                                                <td>{{ $s->course?->name }}</td>
                                                <td>
                                                    @if($s->status === 'pending')
                                                        <span class="badge bg-warning text-dark">في الانتظار</span>
                                                    @elseif($s->status === 'approved')
                                                        <span class="badge bg-success">مقبول</span>
                                                    @elseif($s->status === 'paused')
                                                        <span class="badge bg-secondary">موقوف مؤقتًا</span>
                                                    @else
                                                        <span class="badge bg-danger">مرفوض</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($s->duration_days)
                                                        {{ $s->duration_days }} يوم
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>
                                                    @php($rem = $s->remaining_days)
                                                    @if(!is_null($rem))
                                                        <span class="{{ $rem > 0 ? 'text-success' : 'text-danger' }}">{{ $rem }} يوم</span>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>{{ optional($s->starts_at)->locale('ar')->translatedFormat('j F Y، g:i a') }}</td>
                                                <td>{{ optional($s->ends_at)->locale('ar')->translatedFormat('j F Y، g:i a') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted">لا توجد اشتراكات حالياً.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css">
<script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
    (function() {
        // إعدادات القص الدائري: نستخدم CropperJS ونصدر صورة مربعة ثم نطبق قناع دائري عند العرض
        const photoInput = document.getElementById('photoInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const photoCropped = document.getElementById('photoCropped');
        const changePhotoBtn = document.getElementById('changePhotoBtn');

        let cropper = null;

        function openCropper(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // إنشاء مودال بسيط للقص
                const modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'cropperModal';
                modal.innerHTML = `
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">قص الصورة</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div style="height:80vh; max-width:100%; overflow:hidden;">
                                    <img id="cropperImage" src="${e.target.result}" style="max-width:100%; height:auto; display:block;">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="button" id="confirmCropBtn" class="btn btn-primary">تأكيد القص</button>
                            </div>
                        </div>
                    </div>`;
                document.body.appendChild(modal);

                // تفعيل البوتستراب مودال
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();

                const img = modal.querySelector('#cropperImage');
                cropper = new Cropper(img, {
                    aspectRatio: 1,
                    viewMode: 2,
                    dragMode: 'move',
                    autoCropArea: 1,
                    responsive: true,
                    zoomable: true,
                    movable: true,
                    minCropBoxWidth: 384,
                    minCropBoxHeight: 384,
                    ready() {
                        const c = cropper.getContainerData();
                        const i = cropper.getImageData();
                        const ratio = Math.max(c.width / i.naturalWidth, c.height / i.naturalHeight);
                        cropper.zoomTo(ratio);
                        const size = Math.min(c.width, c.height) * 0.9;
                        cropper.setCropBoxData({
                            left: (c.width - size) / 2,
                            top: (c.height - size) / 2,
                            width: size,
                            height: size
                        });
                    }
                });

                modal.querySelector('#confirmCropBtn').addEventListener('click', function() {
                    const canvas = cropper.getCroppedCanvas({ width: 1024, height: 1024 });
                    // حفظ الناتج كـ base64
                    const dataUrl = canvas.toDataURL('image/png');
                    photoCropped.value = dataUrl;
                    avatarPreview.src = dataUrl;
                    bsModal.hide();
                    setTimeout(() => { modal.remove(); }, 300);
                });

                modal.addEventListener('hidden.bs.modal', function() {
                    if (cropper) { cropper.destroy(); cropper = null; }
                    setTimeout(() => { modal.remove(); }, 300);
                });
            };
            reader.readAsDataURL(file);
        }

        // زر الكاميرا يفتح اختيار الملف
        changePhotoBtn.addEventListener('click', function() {
            photoInput.click();
        });

        // عند اختيار ملف، افتح الكروبر
        photoInput.addEventListener('change', function() {
            const file = this.files && this.files[0];
            if (file) { openCropper(file); }
        });
    })();

    // تحميل الصفوف ديناميكيًا عند اختيار المرحلة
    (function() {
        const stageSelect = document.getElementById('educationalStageSelect');
        const classSelect = document.getElementById('schoolClassSelect');
        const classesByStageBase = "{{ route('classes.by-stage', ['stage' => '__ID__']) }}";

        function loadClasses(stageId, preselectedId) {
            if (!stageId) {
                classSelect.innerHTML = '<option value="">اختر المرحلة أولاً</option>';
                return;
            }
            classSelect.innerHTML = '<option value="">جار التحميل...</option>';
            const url = classesByStageBase.replace('__ID__', stageId);
            fetch(url, { headers: { 'Accept': 'application/json' }})
                .then(res => res.json())
                .then(data => {
                    classSelect.innerHTML = '<option value="">اختر الصف</option>';
                    (data || []).forEach(cls => {
                        const opt = document.createElement('option');
                        opt.value = cls.id;
                        opt.textContent = cls.name;
                        if (String(preselectedId) === String(cls.id)) opt.selected = true;
                        classSelect.appendChild(opt);
                    });
                })
                .catch(() => {
                    classSelect.innerHTML = '<option value="">تعذّر تحميل الصفوف</option>';
                });
        }

        // عند تغيير المرحلة
        if (stageSelect) {
            stageSelect.addEventListener('change', function() {
                loadClasses(this.value, null);
            });
            // تحميل أولي إذا كانت المرحلة محددة
            const initialStage = stageSelect.value;
            const initialClass = classSelect.value || "{{ old('school_class_id', $student?->school_class_id) }}";
            if (initialStage) {
                loadClasses(initialStage, initialClass);
            }
        }
    })();
</script>
@endpush

@endsection