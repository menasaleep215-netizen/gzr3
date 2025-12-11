<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'gzr3'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Quill.js CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/dashbord.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('theme');
                var theme = saved === 'dark' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>
    @php(
            $assets = [
                'vendor/css/core.css' => 'template-customizer-core-css',
                'vendor/css/theme-default.css' => 'template-customizer-theme-css',
                'css/demo.css' => null,
            ]
        )
        @foreach($assets as $path => $class)
            @php($full = public_path('assets/' . $path))
            @if(file_exists($full))
                <link rel="stylesheet" href="{{ asset('assets/' . $path) }}" {{ $class ? 'class="'.$class.'"' : '' }} />
            @endif
        @endforeach
<link href="https://fonts.googleapis.com/css2?family=Zain:ital,wght@0,200;0,300;0,400;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">

        @php(
            $localStyles = [
                'css/core.css',
                'css/theme-default.css',
                'css/style.css',
            ]
        )
        @foreach($localStyles as $path)
            @php($full = public_path('assets/' . $path))
            @if(file_exists($full))
                <link rel="stylesheet" href="{{ asset('assets/' . $path) }}">
            @endif
        @endforeach
    <!-- Custom CSS -->
    <style>
        body {
              font-family: "Zain", sans-serif;

            background-color: #f8f9fa;
            direction: rtl;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .btn {
            border-radius: 0.375rem;
        }
        .table th {
            border-top: none;
            font-weight: 600;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .main-content {
            padding: 2rem;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-right: 0;
            }
        }
.sidebar .nav-link {
    color: rgba(255, 255, 255, 0.8);
    padding: 6px 0px;
    margin: 0px;
    border-radius: 0.375rem;
    transition: all 0.3s 
ease;
    font-size: 16px;
    font-weight: 800;
}

        
.sidebar {
    min-height: 100vh;
    background: #519894;
    margin: 0px 0px 20px 20px;
    border-radius: 19px;
    width: 100%;
}

.me-2 {
    margin-left: 0.5rem !important;
}

.bg-success {
    color: #000 !important; --bs-bg-opacity: 1;
    background-color: #71dd3766 !important;
    border-radius: 44px !important;
    font-size: 13px;
    padding: 7px 16px;
}

.bg-warning {
    color: #000 !important; --bs-bg-opacity: 1;
    background-color: #ffe69c !important;
    border-radius: 44px !important;
    font-size: 13px;
    padding: 7px 16px;
}

.btn-success {
    color: #000 !important; --bs-bg-opacity: 1;
    background-color: var(--bs-green);
    background-color: #71dd3766 !important;
    box-shadow: 0 0.125rem 0.25rem 0 rgba(113, 221, 55, 0.4);
    margin: 0px 5px;
}

.btn-danger {
    color: #000 !important; --bs-bg-opacity: 1;
    background-color: #ff3e1d82;
    border-color: #ff3e1d;
    box-shadow: 0 0.125rem 0.25rem 0 rgba(255, 62, 29, 0.4);
}

.bg-secondary {
    --bs-bg-opacity: 1;
    background-color: rgb(193 197 201) !important;
        font-size: 13px;
    padding: 7px 16px;
        border-radius: 44px !important;


}


input, select, textarea {
        background: #ffe4c412 !important;
}



    </style>
    
    @stack('styles')
    <style>
        /* Dark theme overrides */
        html[data-theme='dark'] body {
            background-color: #0f172a; /* slate-900 */
            color: #e5e7eb; /* gray-200 */
        }
        html[data-theme='dark'] .upper-bar {
            background: #0b2f32 !important;
            color: #e5e7eb;
        }
        html[data-theme='dark'] .sidebar {
            background: #0b2f32;
        }
        html[data-theme='dark'] .sidebar .nav-link {
            color: #cbd5e1;
        }
        html[data-theme='dark'] .sidebar .nav-link:hover,
        html[data-theme='dark'] .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        html[data-theme='dark'] .card {
            background-color: #111827; /* gray-900 */
            color: #e5e7eb;
            box-shadow: none;
            border: 1px solid #334155;
        }
        html[data-theme='dark'] .btn,
        html[data-theme='dark'] .thm-btn {
            background-color: #1f2937; /* gray-800 */
            color: #e5e7eb;
            border-color: #334155;
        }
        html[data-theme='dark'] .btn-outline-secondary,
        html[data-theme='dark'] .btn-outline-light {
            color: #e5e7eb;
            border-color: #e5e7eb;
        }
        .theme-toggle-btn { display: inline-flex; align-items: center; gap: 6px; }
    </style>
</head>
<body>
    <!-- Navigation -->

    <!-- Sidebar -->

<div class="upper-bar" style="background: #519894">
    <div class="container py-2" style="text-align: left;">
        <button id="themeToggleAdmin" class="btn btn-sm btn-outline-light theme-toggle-btn" type="button">
            <i class="fas fa-moon"></i>
            <span>الوضع الليلي</span>
        </button>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('themeToggleAdmin');
            if (!btn) return;
            function render() {
                var t = document.documentElement.getAttribute('data-theme') || 'light';
                btn.innerHTML = t === 'dark'
                    ? '<i class="fas fa-sun"></i> <span>الوضع النهاري</span>'
                    : '<i class="fas fa-moon"></i> <span>الوضع الليلي</span>';
            }
            render();
            btn.addEventListener('click', function() {
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                try { localStorage.setItem('theme', next); } catch (e) {}
                render();
            });
        });
    </script>
</div>
    <!-- Main Content -->
    <div class="main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-3">
                <div class="sidebar" style=" right: 0; z-index: 1000;">
                    <div class="p-3">

                        <nav class="nav flex-column">

                            <a class="nav-link " href="/public">
                                <i class="fas fa-home me-2"></i>
                                 الرئيسية
                            </a>
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-home me-2"></i>
                                لوحة الاحصائيات
                            </a>
                            <!-- <a class="nav-link {{ request()->routeIs('educational-stages.*') ? 'active' : '' }}" href="{{ route('educational-stages.index') }}">
                                <i class="fas fa-layer-group me-2"></i>
                                المراحل الدراسية
                            </a>
                            <a class="nav-link {{ request()->routeIs('school-classes.*') ? 'active' : '' }}" href="{{ route('school-classes.index') }}">
                                <i class="fas fa-door-open me-2"></i>
                                الصفوف الدراسيه
                            </a> -->
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                                <i class="fas fa-book me-2"></i>
                                الدورات
                            </a>
                            <a class="nav-link {{ request()->routeIs('folder-bank-questions.*') ? 'active' : '' }}" href="{{ route('folder-bank-questions.index') }}">
                                <i class="fas fa-folder me-2"></i>
                                  بنوك الأسئلة
                            </a>
                            <a class="nav-link {{ request()->routeIs('question-notes.*') ? 'active' : '' }}" href="{{ route('question-notes.index') }}">
                                <i class="fas fa-sticky-note me-2"></i>
                                ملاحظات الأسئلة
                            </a>
                            <a class="nav-link {{ request()->routeIs('zoom-lectures.*') ? 'active' : '' }}" href="{{ route('zoom-lectures.index') }}">
                                <i class="fas fa-video me-2"></i>
                                المحاضرات المباشرة
                            </a>
                            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                                <i class="fas fa-user-graduate me-2"></i>
                                الطلاب
                            </a>
                            <a class="nav-link {{ request()->routeIs('students.notify.*') ? 'active' : '' }}" href="{{ route('students.notify.form') }}">
                                <i class="fas fa-bell me-2"></i>
                                إشعارات الطلاب
                            </a>
                            <a class="nav-link {{ request()->routeIs('teacher.quiz.attempts') ? 'active' : '' }}" href="{{ route('teacher.quiz.attempts') }}">
                                <i class="fas fa-clipboard-list me-2"></i>
                                اختبارات الطلاب
                            </a>
                            <a class="nav-link {{ request()->routeIs('courses.subscriptions') ? 'active' : '' }}" href="{{ route('courses.subscriptions') }}">
                                <i class="fas fa-door-open me-2"></i>
                                 المشتركين
                            </a>

                            <!-- <a class="nav-link {{ request()->routeIs('pause-requests.*') ? 'active' : '' }}" href="{{ route('pause-requests.index') }}">
                                <i class="fas fa-pause-circle me-2"></i>
                                طلبات الإيقاف المؤقت
                            </a> -->

                            {{-- <a class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" href="{{ route('teachers.index') }}">
                                <i class="fas fa-chalkboard-teacher me-2"></i>
                                المدرسين
                            </a> --}}

                            <!-- <a class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}" href="{{ route('lessons.index') }}">
                                <i class="fas fa-play-circle me-2"></i>
                                الدروس
                            </a> -->

                            <!-- <a class="nav-link {{ request()->routeIs('questions.*') ? 'active' : '' }}" href="{{ route('questions.index') }}">
                                <i class="fas fa-question-circle me-2"></i>
                                 الأسئلة
                            </a> -->

                            <a class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}" href="{{ route('blogs.index') }}">
                                <i class="fas fa-blog me-2"></i>
                                المدونة
                            </a>

                            <a class="nav-link {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}" href="{{ route('dashboard.settings.edit') }}">
                                <i class="fas fa-gear me-2"></i>
                                الإعدادات
                            </a>

                            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">

                            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                تسجيل الخروج
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
@yield('content')
            </div>
        </div>

        <!-- Page Content -->
        
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Quill.js -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @stack('scripts')
</body>
</html>
