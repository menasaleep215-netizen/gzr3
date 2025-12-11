<style>
/* التأكد من استخدام RTL */
body {
    direction: rtl;
}

.logo-text {
    display: none
}

.nav-icon-btn .notif-count {
    border-radius: 27px;
    WIDTH: 25px;
    height: 25px;
}

.small-footer {
    display: none;
}

.logo-text strong {
    font-weight: bolder;
    color: #649694;
    font-size: 21px;
    margin-right: 10px;
    margin-top: 4px;
    display: inline-block;
}

.logo-text span {
    font-weight: 800;
    margin-right: 10px;
    font-size: 15px;
}.main-menu__wrapper-inner {
    display: flex;
    justify-content: space-between; /* يوزع المساحة بين الشعار، الروابط، والأزرار */
    align-items: center;
}

.question-text-box {
    background: transte;
    border: px solid #e5e7eb;
}

.main-menu .main-menu__list > li + li, .stricky-header .main-menu__list > li + li {
    margin-left: 0px;
}

.main-menu__left {
    display: flex;
    align-items: center;
    gap: 60px; /* مسافة بين الشعار والقائمة */
}

.main-menu__main-menu-box {
    flex: 1; /* لتوسيع القائمة في الوسط */
}

.main-menu__list {
    display: flex;
    justify-content: center; /* لجعل الروابط في الوسط */
    gap: 30px; /* مسافة بين الروابط */
    list-style: none;
    margin: 0;
    padding: 0;
}

.main-menu__right {
    display: flex;
    align-items: center;
    gap: 10px;
    display: block
}

#studentNavToggle {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background-color: #f3f4f6;
    color: #374151;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 18px;
    margin-inline-start: 12px;
}
#studentNavToggle:hover { background-color: #519894; color: #fff; }
#studentNavClose {
    border: none;
    background: #f3f4f6;
    color: #374151;
    border-radius: 10px;
    padding: 8px 12px;
}

.fa-lock-alt {
    left: 51px;
    position: fixed;
}

.banner-one__title {
    font-size: 45px !important;
    font-weight: 400 !important;
}

@media only screen and (min-width: 1200px) and (max-width: 1320px) {
    .main-menu__btn-boxes {
        display: block;
    }
}

    
    @media (max-width: 575.98px) {
        .banner-one__title .headline-main { font-size: clamp(22px, 7vw, 28px); }
        .banner-one__title .tagline-thin { font-size: clamp(14px, 4vw, 18px); }
        .auth-btn { padding: 5px 10px !important; margin: 0px !important  }
        .counter-one__list li {padding: 20px !important;}
        .why-choose-one__shape-5 img, .why-choose-one__shape-4 img, .why-choose-one__shape-3 img, .scroll-to-top.show { display: none;}
    .site-footer {display: none}
    .small-footer  {display: block}

    .blog-list__client-and-meta {
        display: none
    }


  .banner-one__title-clr-1 { 
    font-size: 31px !important;
        display: block;
}


    .main-menu__wrapper>.container {

        padding: 18px !important;
    }

.logo-text {
    display: block
}

}

</style>


















<div class="main-menu__top">
                <div class="container">
                    <div class="main-menu__top-inner">
                        <style>
                            .main-menu__top-inner { display: flex; align-items: center; gap: 20px; }
                            /* ادفع قائمة السوشيال إلى اليسار */
                            .main-menu__social { margin-right: auto; display: flex; align-items: center; gap: 12px; }
                            .main-menu__social a { display: inline-flex; width: 32px; height: 32px; border-radius: 50%; background: #519894; color: #fff; justify-content: center; align-items: center; text-decoration: none; font-size: 14px; transition: opacity .2s; }
                            .main-menu__social a:hover { opacity: .8; }
                        </style>
                        <ul class="list-unstyled main-menu__contact-list">
                            <li>
                                <div class="icon">
                                    <i class="icon-contact"></i>
                                </div>
                                <div class="text">
                                    <p><a href="https://wa.me/966565435360">+966565435360</a></p>
                                </div>
                            </li>
                        </ul>

                        <ul class="list-unstyled main-menu__social" aria-label="روابط السوشيال">
                            <li>
                                <a href="https://t.me/gzr3sanad" target="_blank" rel="noopener" aria-label="Facebook">
                                    <i class="fab fa-telegram-plane"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@shefaamr" target="_blank" aria-label="TikTok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/ashraf_shaban1" target="_blank" rel="noopener" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/channel/UCoYyvX1H4lVjK9woNQTE5hA" target="_blank" rel="noopener" aria-label="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            
<style>
 .main-menu__left { display:flex; align-items:center; gap:20px; padding:0; }
 .main-menu__wrapper-inner { display:flex; align-items:center; justify-content:space-between; gap:16px; }
 .main-menu__wrapper { border-bottom:1px solid #e5e7eb; background:transparent; }
 .main-menu__list { display:flex; align-items:center; gap:8px; }
 .main-menu__list > li { margin:0; }
 .main-menu__list > li > a { position:relative; display:inline-flex; align-items:center; gap:6px; padding:8px 10px; color:#374151; text-decoration:none; font-weight:600; border-radius:10px; transition:color .2s ease, background-color .2s ease; }
 .main-menu__list > li > a::after { content:""; position:absolute; left:10px; right:10px; bottom:2px; height:2px; background:#16a34a; transform:scaleX(0); transform-origin:center; transition:transform .2s ease; }
 .main-menu__list > li > a:hover { color:#111827; background:rgba(22,163,74,.08); }
 .main-menu__list > li > a:hover::after, .main-menu__list > li > a.is-active::after { transform:scaleX(1); }
 .theme-toggle-btn, .notif-btn { display:inline-flex; align-items:center; gap:6px; background:transparent; border:none; box-shadow:none; padding:6px; color:#374151; border-radius:10px; transition:background-color .2s ease, color .2s ease; }
 .theme-toggle-btn:hover, .notif-btn:hover { color:#111827; background:rgba(0,0,0,.04); }
 .notif-count { position:absolute; top:-6px; right:-6px; background:#ef4444; color:#fff; border-radius:999px; font-size:10px; padding:0 6px; }
 html[data-theme='dark'] .main-menu__wrapper { border-bottom-color:#334155; }
 html[data-theme='dark'] .main-menu__list > li > a { color:#e5e7eb; }
 html[data-theme='dark'] .main-menu__list > li > a:hover { color:#ffffff; background:rgba(34,197,94,.12); }
 html[data-theme='dark'] .main-menu__list > li > a::after { background:#22c55e; }
 html[data-theme='dark'] .theme-toggle-btn, html[data-theme='dark'] .notif-btn { color:#e5e7eb; }
 html[data-theme='dark'] .theme-toggle-btn:hover, html[data-theme='dark'] .notif-btn:hover { background:rgba(255,255,255,.06); }
 html[data-theme='dark'] .notif-count { background:#f97316; }
@media (max-width: 992px) {
  .main-menu__list { gap:6px; }
  .main-menu__list > li > a { padding:8px 8px; }
}
/* إظهار/إخفاء الروابط على الجوال */
@media (max-width: 991.98px) {
  #studentNavToggle { display: inline-flex; }
  .main-menu__wrapper-inner { flex-wrap: nowrap; }
  .main-menu__left { width: 100%; justify-content: space-between; }
  .main-menu__logo { order: 2; }
  #studentNavToggle { order: 1; margin-inline-start: 0; }
  .main-menu__right { display: none; }
  #studentNavOverlay { position: fixed; inset: 0; background: rgba(15,23,42,.45); backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: opacity .2s ease; z-index: 9990; }
  #studentNavOverlay.open { opacity: 1; pointer-events: auto; }
  .main-menu__wrapper .main-menu__list { display: none !important; }
  #studentNavOverlay .drawer-panel { position: absolute; inset-block-start: 0; inset-inline-end: 0; height: 100vh; width: 280px; background: #ffffff; box-shadow: -16px 0 40px rgba(15,23,42,.12); border-inline-start: 1px solid #e5e7eb; display: flex; flex-direction: column; align-items: stretch; gap: 0; padding: 14px; transform: translateX(100%); transition: transform .22s ease; z-index: 10000; }
  #studentNavOverlay.open .drawer-panel { transform: translateX(0); }
  #studentNavOverlay .drawer-panel .main-menu__list { display: flex; flex-direction: column; gap: 0; }
  #studentNavOverlay .drawer-panel .main-menu__list > li { border-bottom: 1px dashed #eef2f7; }
  #studentNavOverlay .drawer-panel .main-menu__list > li:last-child { border-bottom: none; }
  #studentNavOverlay .drawer-panel .main-menu__list > li > a { display: block; padding: 12px 8px; }
  .drawer-header { display: flex; justify-content: space-between; align-items: center; padding: 6px 8px; }
  #studentNavClose { border: none; background: #f3f4f6; color: #374151; border-radius: 10px; padding: 8px 12px; }
}
@media (min-width: 992px) {
  #studentNavToggle { display: none; }
  #studentNavOverlay { display: none; }
  .main-menu__wrapper-inner { flex-wrap: nowrap; }
  .main-menu__list { position: static; height: auto; width: auto; box-shadow: none; border: 0; transform: none; flex-direction: row; align-items: center; gap: 30px; padding: 0; justify-content: flex-end; flex: 1 1 auto; }
  .drawer-header { display: none !important; }
  .main-menu__left { order: 1; }
  .main-menu__list { order: 2; }
  .main-menu__right { order: 3; }
  .main-menu__left, .main-menu__right { flex: 0 0 auto; }

}
</style>
<nav class="main-menu">
    <div class="main-menu__wrapper">
        <div class="container">
            <div class="main-menu__wrapper-inner">
                <!-- الشعار -->
                <div class="main-menu__left">
                    <div class="main-">
                        <div style="display: flex">
                            @php
                                $bookImg = \Illuminate\Support\Facades\DB::table('settings')->where('key','site_book_image')->value('value');
                                $bookUrl = null;
                                if ($bookImg) {
                                    if (preg_match('/^https?:\/\//', $bookImg)) {
                                        $bookUrl = $bookImg;
                                    } elseif (file_exists(public_path('storage/' . $bookImg))) {
                                        $bookUrl = asset('storage/' . $bookImg);
                                    } elseif (file_exists(public_path($bookImg))) {
                                        $bookUrl = asset($bookImg);
                                    }
                                }
                            @endphp
                            <a href="/"><img width="50px" src="{{ $bookUrl ?? asset('logo.png') }}" alt=""></a>
                            <div class="logo-text">
                                <strong> جذر ثلاثة</strong> <br>
                                <span>مع أشرف شعبان</span>
                            </div>
                        </div>

                    </div>
                    <button type="button" id="studentNavToggle" class="nav-icon-btn" aria-label="فتح القائمة" title="القائمة">
                        <i class="fas fa-bars"></i>
                    </button>
                {{-- </div>

                <!-- الروابط -->
                <div class="main-menu__main-menu-box"> --}}
                    <ul class="main-menu__list" id="studentNavList">

                        <li><a href="/" class="{{ request()->is('/') ? 'is-active' : '' }}">الرئيسية</a></li>
                        @guest('student')
                        <li><a href="/about" class="{{ request()->is('about') ? 'is-active' : '' }}">من انا </a></li>
                        @endguest
                        <li><a href="/course" class="{{ request()->is('course*') ? 'is-active' : '' }}">الدورات</a></li>
                        @guest('student')
                        <li><a href="{{ route('blog.index') }}" class="{{ request()->is('blog*') ? 'is-active' : '' }}">المدونة</a></li>
                        @endguest
                        @auth('student')
                        <!-- <li><a href="{{ route('student.chat') }}">الشات</a></li> -->
                        <li><a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'is-active' : '' }}">حسابى</a></li>
                        <li><a href="{{ route('student.zoom-lectures.index') }}" class="{{ request()->routeIs('student.zoom-lectures.index') ? 'is-active' : '' }}">المحاضرات</a></li>
                        <li><a href="{{ route('student.quizzes.index') }}" class="{{ request()->routeIs('student.quizzes.index') ? 'is-active' : '' }}">اختباراتي</a></li>
                        <li><a href="{{ route('student.quizzes.available') }}" class="{{ request()->routeIs('student.quizzes.available') ? 'is-active' : '' }}">الاختبارات</a></li>
                        <li><a href="{{ route('student.question-folders.index') }}" class="{{ request()->routeIs('student.question-folders.index') ? 'is-active' : '' }}">مجلد الأسئلة</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- أزرار الحساب بحسب حالة الطالب -->
                <div class="main-menu__right">
                    @auth('student')
                        <style>
                            .nav-icon-btn {
                                width: 42px;
                                height: 42px;
                                border-radius: 12px;
                                background-color: #f3f4f6;
                                color: #374151;
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                transition: all 0.3s ease;
                                border: none;
                                cursor: pointer;
                                text-decoration: none !important;
                                font-size: 18px;
                                margin: 0 4px;
                            }
                            .nav-icon-btn:hover {
                                background-color: #519894;
                                color: #fff;
                                transform: translateY(-2px);
                                box-shadow: 0 4px 12px rgba(81, 152, 148, 0.2);
                            }
                            .nav-icon-btn .notif-count {
                                position: absolute;
                                top: -5px;
                                right: -5px;
                                background-color: #ef4444;
                                color: white;
                                font-size: 10px;
                                font-weight: bold;
                                padding: 2px 5px;
                                border-radius: 10px;
                                border: 2px solid #fff;
                                min-width: 18px;
                                text-align: center;
                            }
                        </style>
                        <div class="main-menu__btn-boxes" style="display:flex; align-items:center; gap:8px;">
                            <!-- زر تبديل الوضع الليلي/النهاري -->
                            <button type="button" id="studentThemeToggle" class="nav-icon-btn" aria-label="تبديل الوضع" title="تبديل الوضع">
                                <i id="studentThemeIcon" class="fa-solid fa-sun"></i>
                            </button>

                            <!-- إشعارات الطالب -->
                            <div class="notif" id="studentNotif" style="position:relative;">
                                <button type="button" class="nav-icon-btn notif-btn" aria-label="الإشعارات" title="الإشعارات">
                                    <i class="fas fa-bell"></i>
                                    @if(($studentUnreadCount ?? 0) > 0)
                                        <span class="notif-count">{{ $studentUnreadCount }}</span>
                                    @endif
                                </button>
                                <div class="notif-menu" aria-hidden="true" role="menu">
                                    <div class="notif-header">
                                        <span class="notif-title">الإشعارات</span>
                                        <a href="{{ route('student.notifications') }}" class="notif-view-all">عرض الكل</a>
                                        <form method="POST" action="{{ route('student.notifications.read_all') }}" style="display:inline; margin-right:8px;">
                                            @csrf
                                            <button type="submit" class="notif-view-all" title="تعليم الكل كمقروء">تعليم الكل</button>
                                        </form>
                                    </div>
                                    <ul class="notif-list">
                                        @forelse(($studentNotifications ?? collect()) as $notification)
                                            <li class="notif-item {{ is_null($notification->read_at) ? 'unread' : '' }}">
                                                <i class="fa-solid fa-bell notif-item-icon" aria-hidden="true"></i>
                                                <div class="notif-item-content">
                                                    <div class="notif-item-title">
                                                        {{ data_get($notification->data, 'title') ?? data_get($notification->data, 'message') ?? 'إشعار' }}
                                                    </div>
                                                    <div class="notif-item-time">{{ optional($notification->created_at)->diffForHumans() }}</div>
                                                    @if(data_get($notification->data, 'teacher_notes'))
                                                        <div class="notif-item-notes" style="font-size:12px; color:#374151; margin-top:6px;">
                                                            <span style="font-weight:500;">ملاحظات المعلم:</span>
                                                            <div style="white-space: pre-wrap;">{{ data_get($notification->data, 'teacher_notes') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </li>
                                        @empty
                                            <li class="notif-item">
                                                <div class="notif-item-content">
                                                    <div class="notif-item-title">لا توجد إشعارات حالياً</div>
                                                </div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>

                            <!-- تحديث الملف الشخصي -->
                            <a href="{{ route('student.profile') }}" class="nav-icon-btn" title="الملف الشخصي" aria-label="تحديث الملف الشخصي">
                                <i class="fas fa-user-cog"></i>
                            </a>

                            <!-- تسجيل الخروج -->
                            <form method="POST" action="{{ route('student.logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="nav-icon-btn" title="تسجيل الخروج" aria-label="تسجيل الخروج">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <style>
                            .auth-btn {
                                padding: 8px 24px;
                                border-radius: 50px; /* Rounded pill shape */
                                font-weight: 700;
                                font-size: 15px;
                                text-decoration: none !important;
                                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                letter-spacing: 0.5px;
                            }

                            .login-link {
                                color: #519894;
                                background: transparent;
                                border: 2px solid #519894;
                                margin-left: 10px;
                            }

                            .login-link:hover {
                                background: #519894;
                                color: #fff;
                                transform: translateY(-2px);
                                box-shadow: 0 4px 12px rgba(81, 152, 148, 0.2);
                            }

                            .register-link {
                                background: linear-gradient(135deg, #519894 0%, #3d7a76 100%);
                                color: #fff;
                                border: none;
                                box-shadow: 0 4px 15px rgba(81, 152, 148, 0.3);
                            }

                            .register-link:hover {
                                background: linear-gradient(135deg, #3d7a76 0%, #2c5c59 100%);
                                color: #fff;
                                transform: translateY(-2px);
                                box-shadow: 0 6px 20px rgba(81, 152, 148, 0.4);
                            }
                        </style>
                        <div class="main-menu__btn-boxes" style="display: flex; align-items: center; gap: 15px;">
                            <!-- زر تبديل الوضع الليلي/النهاري (للزوار) -->
                            <button type="button" id="studentThemeToggle" class="nav-icon-btn" aria-label="تبديل الوضع" title="تبديل الوضع" style="width: 40px; height: 40px; border-radius: 50%; background: #f3f4f6; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                                <i id="studentThemeIcon" class="fa-solid fa-sun" style="font-size: 18px; color: #374151;"></i>
                            </button>
                            
                            <a href="{{ auth('student')->check() ? route('student.dashboard') : route('student.login') }}" class="auth-btn login-link">
                                <i class="fas fa-sign-in-alt" style="margin-left: 8px;"></i>
                                تسجيل الدخول
                            </a>
                            
                            <a href="{{ route('student.register') }}" class="auth-btn register-link">
                                <i class="fas fa-user-plus" style="margin-left: 8px;"></i>
                                انشاء حساب
                            </a>

                            @if(auth()->check() && auth()->user()->user_type === 'teacher')
                                <div class="main-menu__btn-box-3">
                                    <a href="{{ route('dashboard') }}" class="" style="padding:0;">لوحة التحكم</a>
                                </div>
                            @endif
                        </div>
                    @endauth

                </div>

            </div>
        </div>
    </div>
</nav>


<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&family=Zain:ital,wght@0,200;0,300;0,400;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">

<style>
body {
    font-family: "Tajawal", sans-serif !important; 
}

h1, h2, h3, h4, h5, h6 {
        font-family: "Tajawal", sans-serif !important; 

}

.about-one .male, .about-one .girl {
    width: 200px;
}
.about-one .male { margin-top: 75px; }
.about-three__right li { padding: 10px; }


.site-footer__top {
    position: relative;
    display: block;
    padding: 78px 0px 0px;
}

.why-choose-one__shape-5 img {
    width: 344px;
    margin-top: 100px;
    border-radius: 56px;
}

.thm-btn, .counter-one, .course-details__tag-box,
.course-details__main-tab-box .tab-buttons .tab-btn p:before {
    background: #519894;
}

.banner-one__title-clr-2, .course-details__doller {
    color: #519894;
}

.faq-one-accrodion .accrodion-title::after {
    background: #519894;
    color: #fff
}

.banner-one__title {
    font-size: 70px;
}

.banner-one  {
        padding: 50px 0px 100px;
}

.card-header {
    padding: .5rem 1rem;
    margin-bottom: 0;
    background-color: rgb(81 152 148);
    border-bottom: 1px solid rgba(0, 0, 0, .125);
    border-radius: 22px !important;
    color: #fff;
    margin: 10px;
}
ul {
    padding-right: 0px
}
.sidebar__category-list li>a::before {background: #519894}
.blog-list__btn-box .thm-btn-two span  {background: #519894}
.course-details__review-box  { max-width: 338px; }
.section-title-two__tagline { color: #519894 }


.section-title-two__title span { background-color: #519894; }
.about-three img {
    border-radius: 68px;
    width: 100%;
    padding: 32px;
}


.main-menu__top-inner {
    padding: 10px 0;
}
</style>

<!-- سكربت بسيط لفتح/إغلاق قائمة الإشعارات -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const notif = document.getElementById('studentNotif');
    if (!notif) return;
    const btn = notif.querySelector('.notif-btn');
    const menu = notif.querySelector('.notif-menu');

    const closeMenu = () => {
        menu.classList.remove('open');
        menu.setAttribute('aria-hidden', 'true');
    };
    const openMenu = () => {
        menu.classList.add('open');
        menu.setAttribute('aria-hidden', 'false');
    };

    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (menu.classList.contains('open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.addEventListener('click', function(e) {
        if (!notif.contains(e.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });
});
</script>

<div id="studentNavOverlay">
    <div class="drawer-panel">
        <ul class="main-menu__list" id="studentNavListDrawer">

            <li><a href="/" class="{{ request()->is('/') ? 'is-active' : '' }}">الرئيسية</a></li>
            @guest('student')
            <li><a href="/about" class="{{ request()->is('about') ? 'is-active' : '' }}">من انا </a></li>
            @endguest
            <li><a href="/course" class="{{ request()->is('course*') ? 'is-active' : '' }}">الدورات</a></li>
            @guest('student')
            <li><a href="{{ route('blog.index') }}" class="{{ request()->is('blog*') ? 'is-active' : '' }}">المدونة</a></li>
            @endguest
            @auth('student')
            <!-- <li><a href="{{ route('student.chat') }}">الشات</a></li> -->
            <li><a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'is-active' : '' }}">حسابى</a></li>
            <li><a href="{{ route('student.zoom-lectures.index') }}" class="{{ request()->routeIs('student.zoom-lectures.index') ? 'is-active' : '' }}">المحاضرات</a></li>
            <li><a href="{{ route('student.quizzes.index') }}" class="{{ request()->routeIs('student.quizzes.index') ? 'is-active' : '' }}">اختباراتي</a></li>
            <li><a href="{{ route('student.quizzes.available') }}" class="{{ request()->routeIs('student.quizzes.available') ? 'is-active' : '' }}">الاختبارات</a></li>
            <li><a href="{{ route('student.question-folders.index') }}" class="{{ request()->routeIs('student.question-folders.index') ? 'is-active' : '' }}">مجلد الأسئلة</a></li>
            @endauth
        </ul>
        @auth('student')
        <div class="drawer-auth" style="margin-top:12px; display:flex; align-items:center; gap:8px; flex-wrap: wrap;">
            <button type="button" id="studentThemeToggleDrawer" class="nav-icon-btn" aria-label="تبديل الوضع" title="تبديل الوضع">
                <i id="studentThemeIconDrawer" class="fa-solid fa-sun"></i>
            </button>
            <a href="{{ route('student.notifications') }}" class="nav-icon-btn" aria-label="الإشعارات" title="الإشعارات" style="position:relative;">
                <i class="fas fa-bell"></i>
                @if(($studentUnreadCount ?? 0) > 0)
                    <span class="notif-count">{{ $studentUnreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('student.profile') }}" class="nav-icon-btn" title="الملف الشخصي" aria-label="تحديث الملف الشخصي">
                <i class="fas fa-user-cog"></i>
            </a>
            <form method="POST" action="{{ route('student.logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="nav-icon-btn" title="تسجيل الخروج" aria-label="تسجيل الخروج">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
        @endauth
        @guest('student')
        <div class="drawer-auth" style="margin-top:12px; display:flex; flex-direction:column; gap:8px;">
            <a href="{{ route('student.login') }}" class="thm-btn" style="width:100%; text-align:center;">تسجيل الدخول</a>
            <a href="{{ route('student.register') }}" class="btn btn-outline-primary" style="width:100%;">إنشاء حساب</a>
        </div>
        @endguest
    </div>
</div>

<!-- فتح/إغلاق قائمة الروابط على الجوال -->
<script>
document.addEventListener('DOMContentLoaded', function(){
  var toggle = document.getElementById('studentNavToggle');
  var list = document.getElementById('studentNavList');
  var overlay = document.getElementById('studentNavOverlay');
  var closeBtn = document.getElementById('studentNavClose');
  if (!toggle || !list) return;
  toggle.addEventListener('click', function(){
    var opened = !overlay.classList.contains('open');
    overlay.classList.toggle('open', opened);
    toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
  });
  if (closeBtn) {
    closeBtn.addEventListener('click', function(){
      overlay.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function(e){
      if (e.target === overlay) {
        overlay.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') {
      overlay.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });
});
</script>

<style>
/* أنماط قائمة الإشعارات */
.notif-btn { padding: 10px 14px; }
.notif-count {
    position: absolute;
    top: -6px; inset-inline-end: -6px;
    background: #e63946; color: #fff;
    border-radius: 999px; font-size: 11px; line-height: 1;
    padding: 3px 6px; min-width: 18px; text-align: center;
}
.notif-menu {
    position: absolute; inset-inline-end: 0; inset-block-start: calc(100% + 8px);
    width: 320px; max-width: 85vw; background: #fff; color: #1b1b18;
    border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.08);
    border: 1px solid #eef2f7; display: none; z-index: 9999; overflow: hidden;
}
.notif-menu.open { display: block; }
.notif-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 10px 12px; background: #f8fafc; border-bottom: 1px solid #eef2f7;
}
.notif-title { font-weight: 600; }
.notif-view-all { font-size: 13px; color: #519894; text-decoration: none; }
.notif-view-all:hover { text-decoration: underline; }
.notif-list { list-style: none; margin: 0; padding: 0; max-height: 340px; overflow: auto; }
.notif-item { display: flex; gap: 10px; padding: 10px 12px; border-bottom: 1px dashed #eef2f7; }
.notif-item:last-child { border-bottom: none; }
.notif-item-icon { color: #519894; margin-top: 3px; }
.notif-item-title { font-size: 14px; }
.notif-item-time { font-size: 12px; color: #6b7280; }
.course-grid, .about-three, .testimonial-two, .why-choose-three, .login-one, .success-stories, .login-container, .blog-one { background : none !important}
</style>

<!-- تبديل ثيم الطالب (نهاري/ليلي) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggles = Array.prototype.slice.call(document.querySelectorAll('#studentThemeToggle, #studentThemeToggleDrawer'));
    if (!toggles.length) return;
    var icon = document.getElementById('studentThemeIcon');
    var iconDrawer = document.getElementById('studentThemeIconDrawer');
    var label = document.getElementById('studentThemeLabel');
    var getTheme = function() {
        var cur = document.documentElement.getAttribute('data-theme');
        return (cur === 'dark' || cur === 'light') ? cur : 'light';
    };
    var applyUI = function(theme) {
        if (!icon || !label) return;
        if (theme === 'dark') {
            icon.className = 'fa-solid fa-moon';
            label.textContent = 'ليلي';
        } else {
            icon.className = 'fa-solid fa-sun';
            label.textContent = 'نهاري';
        }
    };
    var setTheme = function(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try { localStorage.setItem('theme', theme); } catch (e) {}
        applyUI(theme);
    };
    // Initialize UI based on current theme (set by header)
    applyUI(getTheme());
    toggles.forEach(function(btn){
        btn.addEventListener('click', function() {
            var next = getTheme() === 'dark' ? 'light' : 'dark';
            setTheme(next);
        });
    });
});
</script>


