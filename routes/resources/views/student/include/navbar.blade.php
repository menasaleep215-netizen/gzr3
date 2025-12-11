<style>
/* التأكد من استخدام RTL */
body {
    direction: rtl;
}
student/quiz/9/submit
.main-menu__wrapper-inner {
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
</style>
<nav class="main-menu">
    <div class="main-menu__wrapper">
        <div class="container">
            <div class="main-menu__wrapper-inner">
                <!-- الشعار -->
                <div class="main-menu__left">
                    <div class="main-menu__logo">
                        <a href="/"><img width="50px" src="{{ asset('logo.png') }}" alt=""></a>
                    </div>
                {{-- </div>

                <!-- الروابط -->
                <div class="main-menu__main-menu-box"> --}}
                    <ul class="main-menu__list">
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
    var toggle = document.getElementById('studentThemeToggle');
    if (!toggle) return;
    var icon = document.getElementById('studentThemeIcon');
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
    // Toggle on click
    toggle.addEventListener('click', function() {
        var next = getTheme() === 'dark' ? 'light' : 'dark';
        setTheme(next);
    });
});
</script>


