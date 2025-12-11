@extends('student.master')
@section('title', 'تسجيل الدخول')
@section('styles')
<style>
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
</style>
@endsection
@section('content')



    <div class="page-wrapper">
  

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->




        <!--Start Login One-->
        <section class="login-one">
            <div class="container">
                <div class="login-one__form">
                    <div class="inner-title text-center">
                        <h2>تسجيل الدخول</h2>
                    </div>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    <form id="login-one__form" name="Login-one_form" action="{{ route('student.login.submit') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="text" name="username" id="formUsername" placeholder="اسم المستخدم..." required="" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="password" name="password" id="formPassword"  placeholder="كلمة المرور..." required="" value="">
                                        <button type="button" class="toggle-password" aria-label="إظهار/إخفاء كلمة المرور" data-target="formPassword">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>


                            <div class="col-xl-12">
                                <div class="form-group">
                                    <button class="thm-btn" type="submit" data-loading-text="يرجى الانتظار...">تسجيل الدخول</button>
                                </div>
                            </div>
                            <div class="remember-forget">
                                <div class="checked-box1">
                                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label for="saveinfo">
                                        <span></span>
                                        تذكرني
                                    </label>
                                </div>
                                <div class="forget">
                                    <a href="#">نسيت كلمة المرور؟</a>
                                </div>
                            </div>
                            <div class="create-account text-center">
                                <p>لم تسجل بعد؟ <a href="{{ route('student.register') }}">إنشاء حساب جديد</a></p>
                            </div>
                            <div class="create-account text-center">
                                <p>  <a href="{{ route('login') }}"> تسجيل الدخول كمدرس </a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <!--End Login One-->

   


    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="index.html" aria-label="logo image"><img src="assets/images/resources/logo-4.png" width="105"
                        alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:needhelp@packageName__.com">needhelp@fistudy.com</a>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <a href="tel:666-888-0000">666 888 0000</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-facebook-square"></a>
                    <a href="#" class="fab fa-pinterest-p"></a>
                    <a href="#" class="fab fa-instagram"></a>
                </div><!-- /.mobile-nav__social -->
            </div><!-- /.mobile-nav__top -->



        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->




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