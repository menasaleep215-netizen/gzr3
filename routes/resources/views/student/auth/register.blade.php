@extends('student.master')
@section('title', 'انشاء حساب')
@section('styles')
<style>
    @media (max-width: 767px) {
        .sign-up-one__form {
            padding: 15px !important;
        }
        .form-group {
            margin-bottom: 10px !important;
        }
        .inner-title h2 {
            font-size: 1.5rem;
        }
    }
    /* تموضع زر إظهار/إخفاء كلمة المرور داخل حقل الإدخال */
    .input-box { position: relative; }
    .input-box .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        cursor: pointer;
        color: #666;
        padding: 0;
        line-height: 1;
        font-size: 1rem;
    }
    .input-box input[type="password"],
    .input-box input[type="text"] {
        padding-right: 40px; /* مساحة للأيقونة */
    }
        .toggle-password {
        float: left;
        position: relative !important;
        top: -28px !important;
        margin-left: 32px;
    }
    .toggle-password:focus { outline: none; }
.sign-up-one .container {
    max-width: 800px !important;
}
</style>
@endsection
@section('content')

<section class="sign-up-one py-5">
    <div class="container">
        <div class="sign-up-one__form shadow-sm rounded p-4">
            <div class="inner-title text-center mb-4">
                <h2 class="fw-bold">إنشاء حساب جديد</h2>
            </div>

            {{-- عرض الأخطاء --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ نربط الفورم مع راوت التسجيل الصحيح --}}
            <form id="sign-up-one_form" action="{{ route('student.register.submit') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label for="formName" class="form-label">الاسم الكامل</label>
                            <div class="input-box">
                                <input type="text" name="name" id="formName" class="form-control"
                                       placeholder="أدخل الاسم الكامل"
                                       value="{{ old('name') }}" required>
                            </div>
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formUsername" class="form-label">اسم المستخدم</label>
                            <div class="input-box">
                                <input type="text" name="username" id="formUsername" class="form-control"
                                       placeholder="أدخل اسم المستخدم"
                                       value="{{ old('username') }}" required>
                            </div>
                            @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formPhone" class="form-label">رقم الهاتف</label>
                            <div class="input-box">
                                <input type="tel" name="phone" id="formPhone" class="form-control"
                                       placeholder="أدخل رقم الجوال ( واتساب  )"
                                       value="{{ old('phone') }}">
                            </div>
                            @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formEmail" class="form-label">البريد الإلكتروني (اختياري)</label>
                            <div class="input-box">
                                <input type="email" name="email" id="formEmail" class="form-control"
                                       placeholder="أدخل البريد الإلكتروني (إن وجد)"
                                       value="{{ old('email') }}">
                            </div>
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formClass" class="form-label">الصف الدراسي</label>
                            <div class="input-box">
                                <select name="classe_id" id="formClass" class="form-select">
                                    <option value="" selected disabled>اختر الصف الدراسي</option>
                                    @foreach ($classes as $item)
                                        <option value="{{ $item->id }}" {{ old('classe_id') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('classe_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formPassword" class="form-label">كلمة المرور</label>
                            <div class="input-box">
                                <input type="password" name="password" id="formPassword" class="form-control"
                                       placeholder="أدخل كلمة المرور" required>
                                <button type="button" class="toggle-password" aria-label="إظهار/إخفاء كلمة المرور" data-target="formPassword">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="formPasswordConfirm" class="form-label">تأكيد كلمة المرور</label>
                            <div class="input-box">
                                <input type="password" name="password_confirmation" id="formPasswordConfirm" class="form-control"
                                       placeholder="أعد إدخال كلمة المرور" required>
                                <button type="button" class="toggle-password" aria-label="إظهار/إخفاء كلمة المرور" data-target="formPasswordConfirm">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <div class="form-group">
                            <button class="thm-btn btn-primary w-100 py-2" type="submit" data-loading-text="يرجى الانتظار...">
                                إنشاء حساب
                            </button>
                        </div>
                    </div>
                </div>

                <div class="create-account text-center mt-4">
                    <p>لديك حساب بالفعل؟
                        <a href="{{ route('student.login') }}" class="text-primary fw-bold">تسجيل الدخول</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = this.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if (!input) return;
            var icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
                this.setAttribute('aria-label', 'إخفاء كلمة المرور');
                this.title = 'إخفاء كلمة المرور';
            } else {
                input.type = 'password';
                if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
                this.setAttribute('aria-label', 'إظهار كلمة المرور');
                this.title = 'إظهار كلمة المرور';
            }
        });
    });
});
</script>
@endsection
