<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - نظام إدارة المدارس</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            min-height: 00px;
            border: 1px solid
        }
        
        .login-left {
            background: #519894;
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }
        
        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
            opacity: 0.3;
        }
        
        .login-right {
            padding: 60px 50px;
        }
        
        .school-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }
        
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .welcome-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .form-title {
            color: #2d3748;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .form-subtitle {
            color: #718096;
            margin-bottom: 40px;
        }
        
        .form-floating {
            margin-bottom: 20px;
        }
        
        .form-floating > .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 15px 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-floating > .form-control:focus {
            border-color: #519894;
            box-shadow: 0 0 0 0.2rem rgba(81, 152, 148, 0.25);
        }
        
        .form-floating > label {
            color: #718096;
            font-weight: 500;
        }
        
        .btn-login {
            background: #519894;
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(81, 152, 148, 0.3);
            color: white;
        }
        
        .remember-me {
            margin: 20px 0;
        }
        
        .remember-me .form-check-input {
            border-radius: 6px;
            border: 2px solid #e2e8f0;
        }
        
        .remember-me .form-check-input:checked {
            background-color: #4facfe;
            border-color: #4facfe;
        }
        
        .forgot-password {
            color: #4facfe;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #00f2fe;
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: linear-gradient(45deg, #48bb78, #38a169);
            color: white;
        }
        
        .alert-danger {
            background: linear-gradient(45deg, #f56565, #e53e3e);
            color: white;
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 20%;
            animation-delay: 2s;
        }
        
        .shape:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 20%;
            left: 30%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }
        
        @media (max-width: 768px) {
            .login-container {
                margin: 10px;
                min-height: auto;
            }
            
            .login-left {
                padding: 40px 30px;
            }
            
            .login-right {
                padding: 40px 30px;
            }
            
            .welcome-title {
                font-size: 2rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0 h-100">
            <!-- Left Side - Welcome Section -->
            <div class="col-lg-6 login-left">
                <div class="floating-shapes">
                    <div class="shape"></div>
                    <div class="shape"></div>
                    <div class="shape"></div>
                </div>
                
                <div class="school-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                
                <h1 class="welcome-title">لوحة تحكم المدرس</h1>
                <p class="welcome-subtitle">
                    <!-- نظام إدارة المدارس المتطور<br> -->
                    لإدارة العملية التعليمية بكفاءة وسهولة
                </p>
                
                <div class="mt-4">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class="bi bi-shield-check me-2"></i>
                        <span>نظام آمن ومحمي</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class="bi bi-people me-2"></i>
                        <span>إدارة شاملة للطلاب والدورات</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-graph-up me-2"></i>
                        <span>تقارير وإحصائيات متقدمة</span>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="col-lg-6 login-right">
                <div class="h-100 d-flex flex-column justify-content-center">
                    <div class="text-center mb-4">
                        <h2 class="form-title">تسجيل الدخول</h2>
                        <p class="form-subtitle">أدخل بياناتك للوصول إلى النظام</p>
                    </div>
                    
                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <!-- Username -->
                        <div class="form-floating">
                            <input type="text" 
                                   class="form-control @error('username') is-invalid @enderror" 
                                   id="username" 
                                   name="username" 
                                   value="{{ old('username') }}" 
                                   placeholder="اسم المستخدم"
                                   autofocus 
                                   autocomplete="username">
                            <label for="username">
                                <i class="bi bi-person me-2"></i>
                                اسم المستخدم
                            </label>
                        </div>

                        <!-- Email field removed: login by username only -->
                        
                        <!-- Password -->
                        <div class="form-floating">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="كلمة المرور"
                                   required 
                                   autocomplete="current-password">
                            <label for="password">
                                <i class="bi bi-lock me-2"></i>
                                كلمة المرور
                            </label>
                        </div>
                        
                        <!-- Remember Me -->
                        <div class="remember-me">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                                <label class="form-check-label" for="remember_me">
                                    تذكرني
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            تسجيل الدخول
                        </button>
                        
                        <!-- Forgot Password -->
                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a href="{{ route('password.request') }}" class="forgot-password">
                                    <i class="bi bi-question-circle me-1"></i>
                                    نسيت كلمة المرور؟
                                </a>
                            </div>
                        @endif
                        

                    </form>

                    <!-- Telegram Login Widget -->
                    <div class="text-center mt-4">
                        @php($botUsername = config('services.telegram.bot_username'))
                        @if($botUsername)
                            <div class="mb-2 text-muted">أو سجّل الدخول عبر تيليجرام</div>
                            <script async src="https://telegram.org/js/telegram-widget.js?22"
                                    data-telegram-login="{{ $botUsername }}"
                                    data-size="large"
                                    data-userpic="false"
                                    data-auth-url="{{ route('login.telegram') }}"
                                    data-request-access="write"></script>
                        @else
                            <div class="alert alert-warning" role="alert">
                                لم يتم ضبط بوت تيليجرام. يرجى إضافة TELEGRAM_BOT_TOKEN و TELEGRAM_BOT_USERNAME إلى ملف .env
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
