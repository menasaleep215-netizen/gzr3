
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

.sidebar {
    width: 280px;
    height: 100vh;
    background: linear-gradient(145deg, #ffffff, #f0f4f8);
    border-radius: 39px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    padding: 30px 0;
    position: fixed;
    right: 0;
    top: 0;
    overflow: hidden;
    transition: all 0.3s 
ease;
    margin: 21px;
}

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(145deg, rgba(168, 203, 255, 0.1), rgba(255, 255, 255, 0.1));
            pointer-events: none;
        }

        .sidebar-header {
            text-align: center;
            padding: 0 25px 30px;
            border-bottom: 2px solid rgba(168, 203, 255, 0.2);
            margin-bottom: 30px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #a8cbff, #7fb3ff);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            font-weight: bold;
            box-shadow: 0 8px 20px rgba(127, 179, 255, 0.3);
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 5px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #9ca3af;
        }

        .menu-list {
            list-style: none;
            padding: 0 15px;
        }

        .menu-item {
            margin-bottom: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            text-decoration: none;
            color: #6b7280;
            border-radius: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .menu-link::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(168, 203, 255, 0.1), rgba(127, 179, 255, 0.15));
            transition: width 0.4s ease;
            z-index: -1;
        }

        .menu-link:hover::before {
            width: 100%;
        }

        .menu-link:hover {
            color: #4c51bf;
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(168, 203, 255, 0.2);
        }

        .menu-link.active {
            background: linear-gradient(135deg, #a8cbff, #7fb3ff);
            color: white;
            box-shadow: 0 8px 25px rgba(127, 179, 255, 0.4);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            margin-left: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-text {
            font-size: 14px;
            font-weight: 500;
        }

        /* .badge {
            margin-right: auto;
            background: linear-gradient(135deg, #fecaca, #f87171);
            color: white;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        } */

        .sidebar-footer {
            position: absolute;
            bottom: 30px;
            width: 100%;
            padding: 0 25px;
        }

        .user-info {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            background: linear-gradient(135deg, rgba(168, 203, 255, 0.1), rgba(255, 255, 255, 0.8));
            border-radius: 15px;
            border: 1px solid rgba(168, 203, 255, 0.2);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border-radius: 50%;
            margin-left: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #059669;
        }

        .user-details h4 {
            font-size: 13px;
            color: #374151;
            margin-bottom: 2px;
        }

        .user-details p {
            font-size: 11px;
            color: #9ca3af;
        }
.sidebar {
    min-height: 100vh;
    background: #0d6efd;
    border-radius: 20px;
    margin: 10px;
}

.sidebar {
    min-height: 100vh;
    background: #26a668;
    margin: 20px;
    border-radius: 19px;
    width: 260px;
}
        /* تأثيرات إضافية */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .menu-item {
            animation: slideIn 0.5s ease forwards;
        }

        .menu-item:nth-child(1) { animation-delay: 0.1s; }
        .menu-item:nth-child(2) { animation-delay: 0.2s; }
        .menu-item:nth-child(3) { animation-delay: 0.3s; }
        .menu-item:nth-child(4) { animation-delay: 0.4s; }
        .menu-item:nth-child(5) { animation-delay: 0.5s; }
        .menu-item:nth-child(6) { animation-delay: 0.6s; }
        .menu-item:nth-child(7) { animation-delay: 0.7s; }
        .menu-item:nth-child(8) { animation-delay: 0.8s; }
        .menu-item:nth-child(9) { animation-delay: 0.9s; }

        /* Content area for demo */
        .main-content {
            margin-right: 300px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            min-height: 200px;
        }

        .main-content h1 {
            color: #4a5568;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .main-content p {
            color: #6b7280;
            line-height: 1.6;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">م</div>
            <h3 class="sidebar-title">لوحة التحكم</h3>
            <p class="sidebar-subtitle">النسخة 2.0</p>
        </div>

        <ul class="menu-list">
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-light fa-house menu-icon"></i>
                    <span class="menu-text">الرئيسية</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('/') }}" class="menu-link" target="_blank">
                    <i class="fa-light fa-globe menu-icon"></i>
                    <span class="menu-text">الموقع</span>
                </a>
            </li>
            <li class="menu-item">

               <a class="menu-link {{ request()->routeIs('educational-stages.*') ? 'active' : '' }}" 
                    href="{{ route('educational-stages.index') }}">
                    <i class="fa-light fa-books menu-icon"></i>
                    <span class="menu-text"> المراحل الدراسية</span>
                </a>

                <!-- <a href="#" class="menu-link">
                    <span class="menu-icon">📊</span>
                    <span class="menu-text"> المراحل الدراسية</span>
                    <span class="badge">جديد</span>
                </a> -->
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}" 
                   href="{{ route('students.index') }}">
                    <i class="fa-light fa-graduation-cap menu-icon"></i>
                    <span class="menu-text">الطلاب</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('students.notify.*') ? 'active' : '' }}" 
                   href="{{ route('students.notify.form') }}">
                    <i class="fa-light fa-bell menu-icon"></i>
                    <span class="menu-text">إشعارات الطلاب</span>
                </a>
            </li>
            {{-- <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" 
                   href="{{ route('teachers.index') }}">
                    <i class="fa-light fa-chalkboard-user menu-icon"></i>
                    <span class="menu-text">المدرسون</span>
                </a>
            </li> --}}
            <li class="menu-item">
                <a href="{{ route('school-classes.index') }}" class="menu-link">
                    <i class="fa-light fa-users-class menu-icon"></i>
                    <span class="menu-text">الصفوف الدراسية</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" 
                   href="{{ route('courses.index') }}">
                    <i class="fa-light fa-book-open menu-icon"></i>
                    <span class="menu-text">الدورات</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}" 
                   href="{{ route('lessons.index') }}">
                    <i class="fa-light fa-play menu-icon"></i>
                    <span class="menu-text">الدروس</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('questions.*') ? 'active' : '' }}" 
                   href="{{ route('questions.index') }}">
                    <i class="fa-light fa-question-circle menu-icon"></i>
                    <span class="menu-text">بنك الأسئلة</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('question-folders.*') ? 'active' : '' }}" 
                   href="{{ route('question-folders.index') }}">
                    <i class="fa-light fa-folder menu-icon"></i>
                    <span class="menu-text">مجلد بنك الأسئلة</span>
                </a>
            </li>
            ككككك
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}" 
                   href="{{ route('dashboard.settings.edit') }}">
                    <i class="fa-light fa-gear menu-icon"></i>
                    <span class="menu-text">الإعدادات</span>
                </a>
            </li>
            <!-- <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-calendar-days menu-icon"></i>
                    <span class="menu-text">الجدول الدراسي</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-clipboard-list menu-icon"></i>
                    <span class="menu-text">الحضور والغياب</span>
                </a>
            </li> -->
            <!-- <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-star menu-icon"></i>
                    <span class="menu-text">الدرجات والتقييم</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-file-invoice menu-icon"></i>
                    <span class="menu-text">الرسوم الدراسية</span>
                </a>
            </li> -->
            <!-- <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-envelope menu-icon"></i>
                    <span class="menu-text">الرسائل</span>
                    <span class="badge">5</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-chart-line menu-icon"></i>
                    <span class="menu-text">التقارير</span>
                </a>
            </li> -->
            <!-- <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-gear menu-icon"></i>
                    <span class="menu-text">الإعدادات</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fa-light fa-circle-question menu-icon"></i>
                    <span class="menu-text">المساعدة</span>
                </a>
            </li> -->
        </ul>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">أ</div>
                <div class="user-details">
                    <h4>أحمد محمد</h4>
                    <p>مدير النظام</p>
                </div>
            </div>
        </div>
    </div>




