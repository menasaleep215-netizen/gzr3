@extends('student.master')
@section('title', 'الرئيسية')
@section('styles')
<style>
    /* Steps Register - Professional styles */
    .steps-register { padding: 64px 0; position: relative; }
    .steps-register::before { content:""; position:absolute; inset-inline-start:0; inset-block-start:0; width:100%; height:1px; background:#eef2f7; }

    .steps-register .steps-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    @media (max-width: 991.98px) { .steps-register .steps-grid { grid-template-columns: 1fr; } }

    .steps-register .step-item { display:flex; align-items:flex-start; gap:14px; padding: 18px; border:1px solid #e6e9ee; border-radius: 16px; background:#fff; transition: box-shadow .25s ease, transform .25s ease; }
    .steps-register .step-item:hover { box-shadow: 0 18px 40px rgba(17,24,39,.08); transform: translateY(-2px); }

    .steps-register .step-icon { position: relative; min-width:56px; height:56px; display:flex; align-items:center; justify-content:center; background:#f8fafc; border:1px solid #e6e9ee; border-radius:14px; color:#0ea5e9; }
    .steps-register .step-number { position:absolute; inset-block-start:-12px; inset-inline-end:-12px; background:#fff7ed; color:#f59e0b; border:1px solid #fde68a; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size: 13px; }

    .steps-register .step-content a { display:block; font-weight:700; color:#0f172a; }
    .steps-register .step-content p { margin:6px 0 0; color:#475569; }

    .steps-register .steps-aside { padding: 12px 0 0; }
    .steps-register .steps-aside .thm-btn { border-radius: 36px; padding: 12px 26px; }

    /* Subtle divider under the section title */
    .steps-register .section-title .section-title__tagline-box { margin-bottom: 6px; }

    /* Success Stories - Professional styles */
    .success-stories { padding: 64px 0; position: relative; background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); }
    .success-stories::before { content:""; position:absolute; inset-inline-start:0; inset-block-start:0; width:100%; height:1px; background:#eef2f7; }
    .success-stories .success-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    @media (max-width: 1199.98px) { .success-stories .success-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 767.98px) { .success-stories .success-grid { grid-template-columns: 1fr; } }

    .success-stories .success-card { background:#fff; border:1px solid #e6e9ee; border-radius:16px; box-shadow: 0 10px 28px rgba(15,23,42,.06); padding:20px; transition: box-shadow .25s ease, transform .25s ease; }
    .success-stories .success-card:hover { box-shadow: 0 18px 40px rgba(17,24,39,.08); transform: translateY(-2px); }

    .success-stories .success-header { display:flex; align-items:center; gap:12px; margin-bottom:8px; }
    .success-stories .success-avatar { width:44px; height:44px; border-radius:50%; background:#eef2f7; border:1px solid #e6e9ee; display:flex; align-items:center; justify-content:center; color:#0ea5e9; font-weight:700; }
    .success-stories .success-name { font-weight:700; color:#0f172a; }
    .success-stories .success-grade { font-size:0.92rem; color:#64748b; }

    .success-stories .success-improve { display:flex; align-items:center; gap:8px; color:#10b981; font-weight:700; margin:6px 0; }
    .success-stories .success-improve i { font-size:16px; }
    .success-stories .success-text { margin:0; color:#475569; line-height:1.8; }

    .success-stories .success-cta { text-align:center; margin-top:24px; }
    .success-stories .success-cta .thm-btn { border-radius:36px; padding: 12px 26px; }

    /* Homepage banner text customization */
    .banner-one__title .headline-main {
        color: #519894;
        font-weight: 800; /* Bold */
        font-size: clamp(28px, 4.6vw, 48px);
    }
    .banner-one__title .tagline-thin {
        color: #000000;
        font-weight: 300; /* Thin */
        font-size: clamp(16px, 2.4vw, 22px);
    }

    .banner-one__title .tagline-thin {
    color: #000000;
    font-weight: bold;
    font-size: clamp(16px, 2.4vw, 22px);
    font-size: 32px;
}
.banner-one__img-shape-box { top: -51px !important; }
    /* Responsive improvements for banner */
    .banner-one .row { row-gap: 24px; }
    .banner-one__right .banner-one__img img { max-width: 100%; height: auto; }
    @media (max-width: 1199.98px) {
        .banner-one__right { margin-top: 0 !important; }
        .banner-one__right .banner-one__img img { margin: 0 !important; }
    }
    @media (max-width: 991.98px) {
        .banner-one__title { text-align: center; }
        .banner-one__thm-and-other-btn-box { display: flex; flex-direction: column; align-items: center; gap: 12px; }
        .banner-one__other-btn-box span { display: inline-flex; align-items: center; gap: 6px; margin-inline-start: 0; }
    }
    @media (max-width: 575.98px) {
        .banner-one__title .headline-main { font-size: clamp(22px, 7vw, 28px); }
        .banner-one__title .tagline-thin { font-size: clamp(14px, 4vw, 18px); }
        .auth-btn { padding: 5px 10px !important; margin: 0px !important  }
        .counter-one__list li {padding: 20px !important;}
        .why-choose-one__shape-5 img, .why-choose-one__shape-4 img, .why-choose-one__shape-3 img, .scroll-to-top.show { display: none;}
    }
</style>
@endsection
@section('content')

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>



    <div class="page-wrapper">
        {{-- <header class="main-header">

            <div class="main-menu__top">
                <div class="container">
                    <div class="main-menu__top-inner">
                        <ul class="list-unstyled main-menu__contact-list">
                            <li>
                                <div class="icon">
                                    <i class="icon-email"></i>
                                </div>
                                <div class="text">
                                    <p><a href="mailto:support@example.com">support@example.com</a>
                                    </p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="icon-contact"></i>
                                </div>
                                <div class="text">
                                    <p><a href="tel:1212345678900">+12 (123) 456 78900</a></p>
                                </div>
                            </li>
                        </ul>
                        <ul class="list-unstyled main-menu__contact-list main-menu__location">
                            <li>
                                <div class="icon">
                                    <i class="icon-location"></i>
                                </div>
                                <div class="text">
                                    <p>684 West College St. Sun City, USA</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div> 

        </header> --}}

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->



        <!-- Notifications Start -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin: 20px; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15);">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin: 20px; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert" style="margin: 20px; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);">
                <i class="fas fa-info-circle me-2"></i>
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Notifications End -->

        <!-- Banner One Start -->
<section class="banner-one">
    <div class="banner-one__bg-shape-1"
        style="background-image: url(assets/images/shapes/banner-one-bg-shape-1.png);"></div>
    <div class="banner-one__icon-1 img-bounce">
        <img src="{{ asset('assets/images/icon/idea-bulb.png') }}" alt="">
    </div>
    <div class="banner-one__icon-2 float-bob-x">
        <img src="{{ asset('assets/images/icon/3d-alarm.png') }}" alt="">
    </div>
    <div class="banner-one__icon-3 float-bob-y">
        <img src="{{ asset('assets/images/icon/linke-icon.png') }}" alt="">
    </div>
    <div class="banner-one__shape-4 float-bob-x">
        <img src="{{ asset('assets/images/shapes/banner-one-shape-4.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row align-items-center">
            <!-- النص -->
            <div class="col-xl-6 col-lg-6 col-md-6 ">
                <div class="banner-one__left">
                    <div class="banner-one__title-box">
                        <div class="banner-one__title-box-shape" style="    right: 10px;">
                            <img src="{{ asset('assets/images/shapes/banner-one-title-box-shape-1.png') }}" alt="">
                        </div>
                        <h2 class="banner-one__title">
                            <span class="headline-main">جذر ثلاثة في القدرات</span><br>
                            <span class="banner-one__title-clr-1">تأسيس من الصفر إلى القمة</span>
                            <span class="tagline-thin"> طريقك للنجاح والتفوق يبدأ من هنا </span>
                        </h2>
                    </div>
                    <p class="banner-one__text">
                        تعلم الرياضيات بأسلوب مبسط وتفاعلي.  
                        مع شروحات مباشرة، أمثلة عملية، وتمارين تقوية تساعدك على إتقان المادة بثقة.
                    </p>
                    <div class="banner-one__thm-and-other-btn-box">
                        <div class="banner-one__btn-box">
                            <a href="/course" class="thm-btn">
                                <span class="icon-angles-right"></span>ابدأ التعلم الآن
                            </a>
                        </div>
                        <div class="banner-one__other-btn-box">
                            <span style="font-weight: 600;" class="">
                                <!-- <span class="icon-thumbs-up"></span> -->
                                 شرح مبسط

                            </span>
                            <span style="font-weight: 600;" class="">
                                <!-- <span class="icon-thumbs-up"></span> -->
                                خطط وأسعار مرنة
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- صورة جانبية -->
            <div class="col-xl-6 col-lg-6 col-md-6 ">
                <div class="banner-one__right">
                    <div class="banner-one__img-box">
                        <div class="banner-one__img">
                            <!-- صورة تعبيرية عن الرياضيات -->
                            <img src="{{ asset('1759565370312 copy.png') }}" alt="درس رياضيات">

                            <!-- أشكال ديكورية -->
                            <div class="banner-one__img-shape-box rotate-me">
                                <div class="banner-one__img-shape-1">
                                    <div class="banner-one__img-shape-2"></div>
                                </div>
                                <div class="banner-one__shape-1">
                                    <img src="{{ asset('assets/images/shapes/banner-one-shape-1.png') }}" alt="">
                                </div>
                                <div class="banner-one__shape-2 rotate-me">
                                    <img src="{{ asset('assets/images/shapes/banner-one-shape-2.png') }}" alt="">
                                </div>
                                <div class="banner-one__shape-3">
                                    <img src="{{ asset('assets/images/shapes/banner-one-shape-3.png') }}" alt="">
                                </div>
                            </div>

                            <!-- إنجازات الطلاب -->
                            <!-- <div class="banner-one__student-trained"> -->
                                <!-- <div class="banner-one__student-trained-shape-1 rotate-me">
                                    <img src="{{ asset('assets/images/shapes/banner-one-student-trained-shape-1.png') }}" alt="">
                                </div>
                                <ul class="list-unstyled banner-one__student-trained-list">
                                    <li>
                                        <div class="banner-one__student-trained-img">
                                            <img src="{{ asset('assets/images/resources/banner-one-student-trained-img-1-1.jpg') }}" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="banner-one__student-trained-img">
                                            <img src="{{ asset('assets/images/resources/banner-one-student-trained-img-1-2.jpg') }}" alt="">
                                        </div>
                                    </li>
                                </ul>
                                <div class="banner-one__student-trained-count-box">
                                    <div class="banner-one__student-trained-count-box-inner count-box">
                                        <p class="count-text" data-stop="1200" data-speed="3000">00</p>
                                        <span>+</span>
                                    </div>
                                    <p class="banner-one__student-trained-text">طلاب أتقنوا الرياضيات</p>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!--Banner One End -->







<!-- Category One Start -->
{{-- <section class="category-one">
    <div class="category-one__bg-shape"
        style="background-image: url(assets/images/shapes/category-one-bg-shape.png);"></div>
    <div class="category-one__shape-1">
        <img src="{{ asset('assets/images/shapes/category-one-shape-1.png') }}" alt="">
    </div>
    <div class="category-one__shape-2">
        <img src="{{ asset('assets/images/shapes/category-one-shape-2.png') }}" alt="">
    </div>
    <div class="category-one__shape-3">
        <img src="{{ asset('assets/images/shapes/category-one-shape-3.png') }}" alt="">
    </div>

    <div class="category-one__brand-box">
        <ul class="category-one__brand-list list-unstyled">
            <li>
                <div class="category-one__brand">
                    <img src="{{ asset('assets/images/brand/category-one-brand-1-1.png') }}" alt="">
                </div>
            </li>
            <li>
                <div class="category-one__brand">
                    <img src="{{ asset('assets/images/brand/category-one-brand-1-2.png') }}" alt="">
                </div>
            </li>
            <li>
                <div class="category-one__brand">
                    <img src="{{ asset('assets/images/brand/category-one-brand-1-3.png') }}" alt="">
                </div>
            </li>
            <li>
                <div class="category-one__brand">
                    <img src="{{ asset('assets/images/brand/category-one-brand-1-4.png') }}" alt="">
                </div>
            </li>
        </ul>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-7">
                <div class="category-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">المجالات</span>
                        </div>
                        <h2 class="">
                            تصفح مجالاتنا في <br>
                            <span>الرياضيات <img src="{{ asset('assets/images/shapes/section-title-shape-2.png') }}"
                                    alt=""></span>
                        </h2>
                    </div>
                    <ul class="category-one__category-list list-unstyled">
                        <li>
                            <div class="category-one__count-and-arrow">
                                <div class="category-one__count-box">
                                    <div class="category-one__count"></div>
                                    <div class="category-one__count-content">
                                        <h3><a href="course-details.html">الجبر</a></h3>
                                        <p>8 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__count-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                            <div class="category-one__hover-icon-and-arrow">
                                <div class="category-one__hover-icon-box">
                                    <div class="category-one__hover-icon">
                                        <img src="{{ asset('assets/images/icon/category-one-hover-icon-1-1.png') }}" alt="">
                                    </div>
                                    <div class="category-one__hover-content">
                                        <h3><a href="course-details.html">الجبر</a></h3>
                                        <p>8 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__hover-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="category-one__count-and-arrow">
                                <div class="category-one__count-box">
                                    <div class="category-one__count"></div>
                                    <div class="category-one__count-content">
                                        <h3><a href="course-details.html">الهندسة</a></h3>
                                        <p>12 درس</p>
                                    </div>
                                </div>
                                <div class="category-one__count-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                            <div class="category-one__hover-icon-and-arrow">
                                <div class="category-one__hover-icon-box">
                                    <div class="category-one__hover-icon">
                                        <img src="{{ asset('assets/images/icon/category-one-hover-icon-1-1.png') }}" alt="">
                                    </div>
                                    <div class="category-one__hover-content">
                                        <h3><a href="course-details.html">الهندسة</a></h3>
                                        <p>12 درس</p>
                                    </div>
                                </div>
                                <div class="category-one__hover-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="category-one__count-and-arrow">
                                <div class="category-one__count-box">
                                    <div class="category-one__count"></div>
                                    <div class="category-one__count-content">
                                        <h3><a href="course-details.html">الإحصاء</a></h3>
                                        <p>6 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__count-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                            <div class="category-one__hover-icon-and-arrow">
                                <div class="category-one__hover-icon-box">
                                    <div class="category-one__hover-icon">
                                        <img src="{{ asset('assets/images/icon/category-one-hover-icon-1-1.png') }}" alt="">
                                    </div>
                                    <div class="category-one__hover-content">
                                        <h3><a href="course-details.html">الإحصاء</a></h3>
                                        <p>6 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__hover-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="category-one__count-and-arrow">
                                <div class="category-one__count-box">
                                    <div class="category-one__count"></div>
                                    <div class="category-one__count-content">
                                        <h3><a href="course-details.html">التفاضل والتكامل</a></h3>
                                        <p>10 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__count-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                            <div class="category-one__hover-icon-and-arrow">
                                <div class="category-one__hover-icon-box">
                                    <div class="category-one__hover-icon">
                                        <img src="{{ asset('assets/images/icon/category-one-hover-icon-1-1.png') }}" alt="">
                                    </div>
                                    <div class="category-one__hover-content">
                                        <h3><a href="course-details.html">التفاضل والتكامل</a></h3>
                                        <p>10 دروس</p>
                                    </div>
                                </div>
                                <div class="category-one__hover-arrow">
                                    <a href="course-details.html"><span class="icon-arrow-up-right-2"></span></a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-6 col-lg-5 wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                <div class="category-one__right">
                    <div class="category-one__img">
                        <img src="{{ asset('assets/images/resources/category-one-img-1.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<!-- Category One End -->


<!-- About One Start -->
{{-- <section class="about-one">
    <div class="about-one__shape-1">
        <img src="{{ asset('assets/images/shapes/about-one-shape-1.png') }}" alt="">
    </div>
    <div class="about-one__shape-2">
        <img src="{{ asset('assets/images/shapes/about-one-shape-2.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                <div class="about-one__left">
                    <div class="about-one__left-shape-1 rotate-me"></div>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <br><br>
                            <div class="about-one__img-box">
                                <div class="about-one__img">
                                    <img class="girl" src="{{ asset('assets/img/girl.png') }}" alt="طالبة">
                                </div>
                            </div>
                            <div class="about-one__awards-box">
                                <div class="about-one__awards-count-box">
                                    <h3 class="odometer" data-count="200">00</h3>
                                    <span>+</span>
                                </div>
                                <p>طالب/ة استفادوا</p>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="about-one__experience-box">
                                <div class="about-one__experience-box-inner">
                                    <br><br>
                                    <div class="about-one__experience-icon">
                                        <img src="{{ asset('assets/images/icon/about-one-experience-icon.png') }}" alt="">
                                    </div>
                                    <div class="about-one__experience-count-box">
                                        <div class="about-one__experience-count">
                                            <h3 class="odometer" data-count="15">00</h3>
                                            <span>+</span>
                                            <p>سنة</p>
                                        </div>
                                        <p>من الخبرة في تدريس الرياضيات</p>
                                    </div>
                                </div>
                                <div class="about-one__experience-box-shape"></div>
                            </div>
                            <div class="about-one__img-box-2">
                                <div class="about-one__img-2">
                                    <img class="male" src="{{ asset('assets/img/Generated5_06PM.png') }}" alt="مدرس رياضيات">
                                </div>
                                <div class="about-one__img-shape-1 float-bob-y">
                                    <img src="{{ asset('assets/images/shapes/about-one-img-shape-1.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="about-one__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">عن المدرس</span>
                        </div>
                        <h3>قصتي في تدريس الرياضيات مبنية على
                            <span>الخبرة والشغف <img src="{{ asset('assets/images/shapes/section-title-shape-1.png') }}" alt=""> </span>
                        </h3>
                    </div>
                    <p class="about-one__text">
                        أنا مدرس رياضيات متخصص في تبسيط المفاهيم الرياضية وجعلها ممتعة وسهلة الفهم للطلاب من مختلف المراحل الدراسية.
                        أؤمن أن الرياضيات ليست مجرد أرقام ومعادلات، بل وسيلة لتنمية التفكير المنطقي وحل المشكلات.
                    </p>
                    <ul class="about-one__mission-and-vision list-unstyled">
                        <li>
                            <div class="about-one__icon-and-title">
                                <div class="about-one__icon">
                                    <img src="{{ asset('assets/images/icon/mission-icon.png') }}" alt="">
                                </div>
                                <h3>رسالتي:</h3>
                            </div>
                            <p class="about-one__mission-and-vision-text">
                                مساعدة الطلاب على فهم الرياضيات خطوة بخطوة، وتنمية ثقتهم بأنفسهم، وتحويل الرياضيات من مادة صعبة إلى متعة يومية.
                            </p>
                        </li>
                        <li>
                            <div class="about-one__icon-and-title">
                                <div class="about-one__icon">
                                    <img src="{{ asset('assets/images/icon/vision-icon.png') }}" alt="">
                                </div>
                                <h3>رؤيتي:</h3>
                            </div>
                            <p class="about-one__mission-and-vision-text">
                                إعداد جيل قادر على استخدام مهارات التفكير الرياضي في حياته اليومية
                                ودراساته المستقبلية، مع بناء بيئة تعليمية مشوقة ومليئة بالتجارب العملية.
                            </p>
                        </li>
                    </ul>
                    <div class="about-one__btn-and-live-class">
                        <div class="about-one__btn-box">
                            <a href="about.html" class="about-one__btn thm-btn">
                                <span class="icon-angles-right"></span>تعرف أكثر
                            </a>
                        </div>
                        <h3 class="about-one__live-class">
                            حصص مباشرة <img src="{{ asset('assets/images/shapes/live-class-shape-1.png') }}" alt="">
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<!-- About One End -->



<!-- Courses One Start -->
<section class="courses-one" >
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">دوراتنا</span>
            </div>
            <h2 class="">رحلتك في تعلم  الرياضيات</h2>
        </div>
        <div class="row">
            @foreach ($courses as $item)
            <div class="col-xl-6 col-lg-6 col-md-6 mb-4">
                <div class="courses-one__single">
                    <div class="courses-one__img-box">
                        <div class="courses-one__img">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                            @else
                                <img src="https://weblayout.mnsithub.com/html/fistudy/main-html/assets/images/resources/courses-1-1.jpg" alt="{{ $item->name }}">
                            @endif
                        </div>
                    </div>
                    <div class="courses-one__content">
                        <div class="courses-one__tag-and-meta">
                            <div class="courses-one__tag">
                                <span>{{ $item->code }}</span>
                            </div>
                            <ul class="courses-one__meta list-unstyled">
                                <!-- <li>
                                    <div class="icon"><span class="icon-book"></span></div>
                                    <p>{{ $item->lessons_count ?? 0 }} درس</p>
                                </li> -->
                                {{-- <li>
                                    <div class="icon"><span class="icon-clock"></span></div>
                                    <p>{{ $item->duration ?? 'غير محدد' }}</p>
                                </li> --}}
                            </ul>
                        </div>
                        <h3 class="courses-one__title">
                            <a href="/course-details/{{ $item->id }}">{{ $item->name }}</a>
                        </h3>
                        <div class="courses-one__ratting-and-heart-box">
                            <div class="courses-one__ratting-box">
                                <ul class="courses-one__ratting list-unstyled">
                                    <li><span class="icon-star"></span></li>
                                    <li><span class="icon-star"></span></li>
                                    <li><span class="icon-star"></span></li>
                                    <li><span style="color: #FFD700;" class="icon-star"></span></li>
                                    <li><span style="color: #FFD700;"  class="icon-star"></span></li>
                                </ul>
                                <p class="courses-one__ratting-text">{{ $item->rating ?? 0 }} تقييم</p>
                            </div>
                            <div class="courses-one__heart">
                                <a href="/course-details/{{ $item->id }}"><span class="icon-heart"></span></a>
                            </div>
                        </div>
                        <div class="courses-one__btn-and-doller-box">
                            <div class="courses-one__btn-box">
                                <a href="/course-details/{{ $item->id }}" class="courses-one__btn thm-btn">
                                    <span class="icon-angles-right"></span>سجل الآن
                                </a>
                            </div>
                            <span>{{ $item->price ?? 'مجاني' }} ر . س</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <br><br>
        <div class="courses-one__btn-box" style="display: table; margin: auto">
            <a href="/course" class="courses-one__btn thm-btn">
                <span class="icon-angles-right"></span> المذيد من الدورات
            </a>
        </div>
    </div>
</section>
<!-- Courses One End -->


<!-- Why Choose One Start -->
<section class="why-choose-one">
    <div class="why-choose-one__shape-6 float-bob-x">
        <img src="{{ asset('assets/images/shapes/why-choose-one-shape-6.png') }}" alt="">
    </div>
    <div class="why-choose-one__shape-7 float-bob-y">
        <img src="{{ asset('assets/images/shapes/why-choose-one-shape-7.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <!-- صورة -->
            <div class="col-xl-6">
                <div class="why-choose-one__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="why-choose-one__img-box">
                        {{-- <div class="why-choose-one__img">
                            <img src="{{ asset('assets/img/math-class.jpg') }}" alt="درس رياضيات">
                        </div> --}}
                        {{-- <div class="why-choose-one__img-2">
                            <img alt="طلاب رياضيات">
                        </div> --}}
                        <div class="why-choose-one__shape-1 float-bob-y">
                            <img src="{{ asset('assets/images/shapes/why-choose-one-shape-1.png') }}" alt="">
                        </div>
                        <div class="why-choose-one__shape-2 float-bob-x">
                            <img src="{{ asset('assets/images/shapes/why-choose-one-shape-2.png') }}" alt="">
                        </div>
                        <div class="why-choose-one__shape-3 float-bob-y">
                            <img src="{{ asset('assets/images/shapes/why-choose-one-shape-3.png') }}" alt="">
                        </div>
                        <div class="why-choose-one__shape-4">
                            <img src="{{ asset('assets/images/shapes/why-choose-one-shape-4.png') }}" alt="">
                        </div>
                        <div class="why-choose-one__shape-5 img-bounce">
                            <img  src="{{ asset('assets/img/92ac9f53-0a7e-4b24-82c0-78e510a4ac65.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <!-- نص -->
            <div class="col-xl-6">
                <div class="why-choose-one__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">لماذا تختارني</span>
                        </div>
                        <h2 class="">
                            لأن تعليم الرياضيات عندي سهل وممتع <span>ويترك أثراً <img
                                src="{{ asset('assets/images/shapes/section-title-shape-1.png') }}" alt=""></span>
                        </h2>
                    </div>
                    <p class="why-choose-one__text">
                        أقدّم دروس رياضيات بأسلوب مبسط، تدريجي، يعتمد على الفهم العميق لا الحفظ، 
                        مع تدريبات تطبيقية وأمثلة من الواقع تساعد الطلاب على حب المادة والتفوق فيها.
                    </p>

                    <div class="why-choose-one__points-box">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <ul class="why-choose-one__points-list list-unstyled">
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                <img src="{{ asset('assets/images/icon/why-choose-one-icon-1.png') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>شرح مبسط</h3>
                                            <p>تفكيك المسائل الصعبة إلى خطوات سهلة تجعل الطالب يفهم بسرعة.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                <img src="{{ asset('assets/images/icon/why-choose-one-icon-2.png') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>متابعة فردية</h3>
                                            <p>تقييم مستمر لمستوى الطالب وتقديم ملاحظات تساعده على التطور.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <ul class="why-choose-one__points-list list-unstyled">
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                <img src="{{ asset('assets/images/icon/why-choose-one-icon-3.png') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>دروس مباشرة و اونلاين</h3>
                                            <p>إمكانية التعلم حضورياً أو عبر الإنترنت بمرونة في المواعيد.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="why-choose-one__points-icon-inner">
                                            <div class="why-choose-one__points-icon">
                                                <img src="{{ asset('assets/images/icon/why-choose-one-icon-4.png') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="why-choose-one__points-content">
                                            <h3>نتائج مضمونة</h3>
                                            <p>تحسين درجات الطلاب وزيادة ثقتهم بأنفسهم في الرياضيات.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="why-choose-one__btn-and-client-box">
                        <div class="why-choose-one__btn-box">
                            <a href="/about" class="why-choose-one__btn thm-btn">
                                <span class="icon-angles-right"></span>اعرف المزيد
                            </a>
                        </div>
  
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose One End -->

<!-- Teacher's Book Section Start -->
{{-- <section class="courses-one" >
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
 
            <h2 class="">كتابي في الرياضيات</h2>
            <p style="margin-top: 20px; color: #666; font-size: 18px;">كتاب شامل ومتكامل في الرياضيات من تأليف مدرس متخصص</p>
        </div>
        
      
        <div class="row justify-content-center" style="margin-top: 60px;">
            <div class="">
                <div class="teacher-book-showcase" style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                    <div class="row align-items-center">
                        <!-- Book Image -->
                        <div class="col-lg-6 col-md-6">
                            <div class="book-image-container" style="text-align: center; position: relative;">
                                    <img src="{{ asset('1759565370312.jpg') }}"  style="max-width: 100%; height: auto; max-height: 450px; border-radius: 10px; box-shadow: 0 15px 40px rgba(0,0,0,0.3);">

                                
                                <!-- Floating Elements -->
                                <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-star" style="color: #ffd700; font-size: 24px;"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Book Details -->
                        <div class="col-lg-6 col-md-6">
                            <div class="book-details" style="padding: 50px 40px;">
                                <!-- Price Badge -->
           
                                
                                <!-- Title -->
                                <h3 style="color: #2d3748; font-size: 32px; font-weight: 700; margin: 0 0 10px; line-height: 1.2;">كتاب الرياضيات الشامل</h3>
                                <h4 style="color: #5a9794; font-size: 20px; font-weight: 500; margin: 0 0 25px; opacity: 0.8;">طريقك نحو التميز</h4>
                                
                                <!-- Author -->
                                <div style="display: flex; align-items: center; margin-bottom: 25px; padding: 15px; background: #f8f9fa; border-radius: 12px;">
                                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; margin-left: 15px;">
                                        <i class="fas fa-user-tie" style="color: white; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <div style="color: #2d3748; font-size: 18px; font-weight: 600;">الأستاذ أشرف شعبان</div>
                                        <div style="color: #718096; font-size: 14px;">مؤلف الكتاب</div>
                                    </div>
                                </div>
                                
                                <!-- Description -->
                                <p style="color: #718096; font-size: 16px; line-height: 1.7; margin-bottom: 30px;">كتاب شامل في الرياضيات يغطي جميع المواضيع الأساسية من الجبر والهندسة وحساب التفاضل والتكامل. مناسب لجميع المستويات التعليمية.</p>
                                
                                <!-- Book Stats -->
                                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px;">
                                    <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border: 1px solid #e2e8f0;">
                                        <div style="color: #5a9794; font-size: 28px; font-weight: 500; margin-bottom: 5px;">170</div>
                                        <div style="color: #718096; font-size: 14px; font-weight: 500;">صفحة</div>
                                    </div>
                                    <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border: 1px solid #e2e8f0;">
                                        <div style="color: #5a9794; font-size: 28px; font-weight: 700; margin-bottom: 5px;">734</div>
                                        <div style="color: #718096; font-size: 14px; font-weight: 500;">تحميل</div>
                                    </div>
                                    <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border: 1px solid #e2e8f0;">
                                        <div style="color: #5a9794; font-size: 16px; font-weight: 600; margin-bottom: 5px;">3</div>
                                        <div style="color: #718096; font-size: 14px; font-weight: 500;">الابواب</div>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                    <a href="#" class="thm-btn" style="    border-radius: 71px;">
                                        <i class="fas fa-book-open" style="margin-left: 10px; font-size: 18px;"></i>قراءة الكتاب
                                    </a>
                                    <a href="#" style="background: #f8f9fa; color: #5a9794; padding: 18px 30px; border-radius: 35px; text-decoration: none; font-weight: 600; font-size: 16px; display: inline-flex; align-items: center; transition: all 0.3s ease; border: 2px solid #e2e8f0; min-width: 150px; justify-content: center;">
                                        <i class="fas fa-download" style="margin-left: 10px; font-size: 18px;"></i>تحميل PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section> --}}
<!-- Teacher's Book Section End -->



        <!-- Counter One Start -->
        <section class="counter-one">
            <div class="counter-one__bg" style="background-image: url(assets/images/backgrounds/counter-one-bg.jpg);">
                <div class="counter-one__video-link">
                    <div class="counter-one__video-shape-1">
                        <img src="{{ asset('assets/images/shapes/counter-one-video-shape-1.png') }}" alt="">
                    </div>
                    <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                        <div class="counter-one__video-icon">
                            <span class="icon-play"></span>
                            <i class="ripple"></i>
                        </div>
                    </a>
                </div>
            </div>
            <div class="counter-one__shape-1"
                style="background-image: url(assets/images/shapes/counter-one-shape-1.png);"></div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-4"></div>
                    <div class="col-xl-8">
                        <div class="counter-one__left">
                            <ul class="counter-one__list list-unstyled">
                                <li>
                               
                                    <div class="counter-one__count count-box">
                                        <h3 class="count-text" data-stop="10" data-speed="1500">00</h3>
                                        <span>k</span>
                                    </div>
                                    <p>طالب مدرب</p>
                                </li>
                                <li>
                                
                                    <div class="counter-one__count count-box">
                                        <h3 class="count-text" data-stop="50" data-speed="1500">00</h3>
                                        <span>+</span>
                                    </div>
                                    <p>دورة مسجلة</p>
                                </li>
                                <li>
                         
                                    <div class="counter-one__count count-box">
                                        <h3 class="count-text" data-stop="15" data-speed="1500">00</h3>
                                        <span>M</span>
                                    </div>
                                    <p>معدل الرضا</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Counter One End -->
<br><br><br>


<!-- Registration Steps Start -->
<section class="steps-register">
    <div class="container">
        <div class="row align-items-start gy-4">
                        <div class="col-lg-4">
                <div class="steps-aside">
                    <div class="section-title sec-title-animation animation-style1">
                        <div class="section-title__tagline-box">
                            <div class="section-title__tagline-shape"></div>
                            <span class="section-title__tagline">خطوات التسجيل</span>
                        </div>
                        <h2>خطوات التسجيل في دوراتنا</h2>
                        <p>للتسجيل في دوراتنا اتبع الخطوات الآتية مع مراعاة ذكر نوع الدورة المراد التسجيل بها أثناء التواصل معنا.</p>
                        <div class="mt-3">
                            <a href="https://wa.me/966565435360" class="thm-btn">تواصل معنا الان</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Left: Steps grid -->
            <div class="col-lg-8">
                <div class="steps-grid">
                    <!-- Step 1 -->
                    <div class="step-item">
                        <div class="step-icon">
                            <i class="fas fa-user-plus"></i>
                            <span class="step-number">01</span>
                        </div>
                        <div class="step-content">
                            <a>قم بتسجيل الدخول على الموقع من خلال حساب الطالب</a>
                            <p>إذا لم يكن لديك حساب، أنشئ حسابًا جديدًا أولًا.</p>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="step-item">
                        <div class="step-icon">
                            <i class="fas fa-book"></i>
                            <span class="step-number">02</span>
                        </div>
                        <div class="step-content">
                            <a>اختر الدورة التي ترغب في الاشتراك بها وتعرّف على تفاصيلها</a>
                            <p>تصفح الدورات وحدد الأنسب لاهتماماتك ومستواك الدراسي.</p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="step-item">
                        <div class="step-icon">
                            <i class="fas fa-credit-card"></i>
                            <span class="step-number">03</span>
                        </div>
                        <div class="step-content">
                            <a>اضغط على "شراء الدورة" وأكمل إجراءات الدفع</a>
                            <p>اختر وسيلة الدفع المناسبة وأكمل العملية بشكل آمن.</p>
                        </div>
                    </div>
                    <!-- Step 4 -->
                    <div class="step-item">
                        <div class="step-icon">
                            <i class="fas fa-user-graduate"></i>
                            <span class="step-number">04</span>
                        </div>
                        <div class="step-content">
                            <a>بعد إتمام الشراء، ادخل إلى صفحة الدورة وانضم إلى مجموعاتها</a>
                            <p>ابدأ التعلم واضغط على الأزرار المخصصة للانضمام والمتابعة.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Title + description + CTA -->

        </div>
    </div>
</section>
<!-- Registration Steps End -->
<!-- Registration Steps End -->



<!-- Success Stories Start -->
<section class="success-stories">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">قصص النجاح</span>
            </div>
            <h2 class="">نتائج طلابنا في <span>الرياضيات</span></h2>
        </div>

        <div class="success-grid">
            <!-- Story 1 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">نواف</div>
                        <div class="success-grade">ثالث ثانوي</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> من 60٪ إلى 95٪</div>
                <p class="success-text">بفضل الشرح المبسّط والتمارين، تحسّنت درجتي بشكل ملحوظ وصرت أحب الاختبارات.</p>
            </div>

            <!-- Story 2 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">رهف</div>
                        <div class="success-grade">ثاني متوسط</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> فهم القوانين وثقة أعلى</div>
                <p class="success-text">كنت أكره المادة، لكن مع أسلوب الأستاذ صارت المعادلات أسهل وصارت عندي ثقة.</p>
            </div>

            <!-- Story 3 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">عبدالله</div>
                        <div class="success-grade">أول ثانوي</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> تثبيت المفاهيم بالأمثلة</div>
                <p class="success-text">الأمثلة من الحياة اليومية خلتني أتذكر الدروس بسرعة وأطبقها بدون صعوبة.</p>
            </div>

            <!-- Story 4 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">سلمان</div>
                        <div class="success-grade">أول متوسط</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> تحسّن في نتائج النهائية</div>
                <p class="success-text">الواجبات والأسئلة المخصصة ساعدتني كثير في الاختبارات النهائية وحسّنت مستواي.</p>
            </div>

            <!-- Story 5 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">ليان</div>
                        <div class="success-grade">ثاني ثانوي</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> ثبات بالفهم وصبر بالتكرار</div>
                <p class="success-text">الأستاذ صبور ويكرر الشرح إلى أن نفهم، هذا الشيء فرّق معي كثير.</p>
            </div>

            <!-- Story 6 -->
            <div class="success-card">
                <div class="success-header">
                    <div class="success-avatar"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <div class="success-name">منار</div>
                        <div class="success-grade">ثالث متوسط</div>
                    </div>
                </div>
                <div class="success-improve"><i class="fas fa-arrow-up"></i> من خوف لاختبارات إلى تفوّق</div>
                <p class="success-text">صرت أواجه الاختبارات بثقة بعد ما فهمت طرق الحل وتدرّبت عليها.</p>
            </div>
        </div>

        <div class="success-cta">
            <a href="{{ route('student.register') }}" class="thm-btn">ابدأ قصّة نجاحك</a>
        </div>
    </div>
</section>
<!-- Success Stories End -->

<!-- Blog One Start -->
<section class="blog-one">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">مدونتي</span>
            </div>
            <h2 class="">
                أفكار ورؤى في عالم الرياضيات 
                    {{-- <img src="{{ asset('assets/images/shapes/section-title-shape-1.png') }}" alt=""></span> --}}
            </h2>
        </div>

        <div class="row">
            @forelse($latestBlogs as $blog)
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="blog-one__single">
                    <div class="blog-one__img">
                        @if($blog->featured_image)
                            <img src="{{ asset('storage/'.$blog->featured_image) }}" alt="{{ $blog->title }}">
                        @else
                            <img src="{{ asset('assets/images/blog/blog-1-3.jpg') }}" alt="{{ $blog->title }}">
                        @endif
                    </div>
                    <div class="blog-one__content">
                        <ul class="blog-one__meta list-unstyled">
                            <li>
                                <a href="{{ route('blog.show', $blog) }}"><span class="icon-calendar"></span> {{ optional($blog->published_at)->format('d M Y') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('blog.show', $blog) }}"><span class="icon-eye"></span> {{ $blog->views_count }} مشاهدة</a>
                            </li>
                        </ul>
                        <h3 class="blog-one__title"><a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a></h3>
                        <p class="blog-one__text">{{ $blog->excerpt }}</p>
                        <div class="blog-one__btn-and-user-box">
                            <div class="blog-one__btn-box">
                                <a href="{{ route('blog.show', $blog) }}" class="thm-btn"><span class="icon-angles-right"></span>اقرأ المزيد</a>
                            </div>
                            <div class="blog-one__user-box">
                                <div class="blog-one__user-img">
                                    <img src="{{ asset('assets/images/blog/blog-one-user-img-1.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center">لا توجد مقالات لعرضها الآن.</p>
            </div>
            @endforelse
        </div>
        <div class="row mt-3">
            <div class="col-12 text-center">
                <a href="{{ route('blog.index') }}" class="thm-btn"><span class="icon-angles-right"></span>عرض جميع المقالات</a>
            </div>
        </div>
    </div>
</section>
<!-- Blog One End -->

        <!-- Blog One End -->




    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="index.html" aria-label="logo image"><img src="{{ asset('assets/images/resources/logo-4.png') }}" width="105"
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

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search"><span class="far fa-times fa-fw"></span></button>
        <form method="post" action="blog.html">
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>









            <!-- Newsletter One Start -->
        {{-- <section class="newsletter-one">
            <div class="container">
                <div class="newsletter-one__inner">
                    <div class="newsletter-one__bg-shape"
                        style="background-image: url(assets/images/shapes/newsletter-one-bg-shape.png);"></div>
                    <div class="newsletter-one__shape-1 float-bob-y">
                        <img src="{{ asset('assets/images/shapes/newsletter-one-shape-1.png') }} alt="">
                    </div>
                    <div class="newsletter-one__shape-2 img-bounce">
                        <img src="{{ asset('assets/images/shapes/newsletter-one-shape-2.png') }} alt="">
                    </div>
                    <div class="newsletter-one__img">
                        <img src="{{ asset('assets/images/resources/newsletter-one-img-1.png') }} alt="">
                    </div>
                    <h2 class="newsletter-one__title">اشترك في نشرتنا الإخبارية</h2>
                    <p class="newsletter-one__text">استكشف مجموعة متنوعة من الدورات في منصة واحدة،<br>
                        مصممة لتلبية احتياجات التعلم المختلفة</p>
                    <form class="newsletter-one__contact-form">
                        <div class="newsletter-one__contact-input-box">
                            <input type="email" placeholder="أدخل عنوان البريد الإلكتروني" name="email">
                            <button type="submit" class="thm-btn"><span
                                    class="icon-angles-right"></span>اشترك</button>
                        </div>
                    </form>
                </div>
            </div>
        </section> --}}
        <!-- Newsletter One End -->

@endsection
