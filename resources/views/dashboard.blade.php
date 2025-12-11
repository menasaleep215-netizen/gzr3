<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحباً - لوحة الطالب</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* إعدادات عامة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-image: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .container {
            max-width: 1000px;
            width: 100%;
        }
        
        /* رأس الصفحة */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 15px 25px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(44, 44, 84, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
            color: #2c2c54;
        }
        
        .logo i {
            margin-left: 10px;
            font-size: 28px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2c2c54, #40407a);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-left: 15px;
            font-size: 18px;
        }
        
        /* محتوى الترحيب */
        .welcome-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .welcome-card {
            background-color: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(44, 44, 84, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2c2c54, #40407a);
        }
        
        .welcome-title {
            font-size: 32px;
            color: #2c2c54;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .welcome-subtitle {
            font-size: 18px;
            color: #666;
            margin-bottom: 25px;
        }
        
        .student-name {
            background: linear-gradient(135deg, #2c2c54, #40407a);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            display: inline-block;
            font-size: 18px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(44, 44, 84, 0.2);
        }
        
        .date-info {
            background-color: #f0f2f5;
            padding: 12px 20px;
            border-radius: 10px;
            display: inline-block;
            color: #2c2c54;
            font-weight: 500;
        }
        
        /* البطاقات الجانبية */
        .side-card {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(44, 44, 84, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .side-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2c2c54, #40407a);
        }
        
        .side-card-title {
            font-size: 20px;
            color: #2c2c54;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .progress-container {
            margin-bottom: 20px;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
        }
        
        .progress-bar {
            background-color: #e9ecef;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
        }
        
        .progress {
            background: linear-gradient(90deg, #2c2c54, #40407a);
            height: 100%;
            border-radius: 10px;
        }
        
        /* أزرار التنقل */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .action-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(44, 44, 84, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border-top: 4px solid #2c2c54;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(44, 44, 84, 0.15);
        }
        
        .action-icon {
            font-size: 36px;
            color: #2c2c54;
            margin-bottom: 15px;
        }
        
        .action-title {
            font-size: 18px;
            color: #2c2c54;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .action-desc {
            font-size: 14px;
            color: #666;
        }
        
        /* الإشعارات */
        .notifications {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(44, 44, 84, 0.1);
        }
        
        .notifications-title {
            font-size: 22px;
            color: #2c2c54;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .notifications-title i {
            margin-left: 10px;
        }
        
        .notification-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 15px;
            color: #2c2c54;
        }
        
        .notification-content {
            flex: 1;
        }
        
        .notification-title {
            font-weight: 600;
            color: #2c2c54;
            margin-bottom: 5px;
        }
        
        .notification-desc {
            font-size: 14px;
            color: #666;
        }
        
        .notification-time {
            font-size: 12px;
            color: #999;
        }
        
        /* تصميم متجاوب */
        @media (max-width: 900px) {
            .welcome-section {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .user-info {
                justify-content: center;
            }
            
            .action-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-title {
                font-size: 26px;
            }
        }
        
        @media (max-width: 480px) {
            .welcome-card, .side-card, .notifications {
                padding: 25px 20px;
            }
            
            .welcome-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- عرض الإشعارات -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; border-radius: 15px; padding: 15px 20px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #dc3545, #e74c3c); color: white; border: none; border-radius: 15px; padding: 15px 20px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #17a2b8, #20c997); color: white; border: none; border-radius: 15px; padding: 15px 20px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);">
            <i class="fas fa-info-circle me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- رأس الصفحة -->
        <div class="header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                نظام التعلم الإلكتروني
            </div>
            <div class="user-info">
                <div class="user-avatar">أ</div>
                <div>الطالب: أحمد محمد</div>
            </div>
        </div>
        
        <!-- قسم الترحيب الرئيسي -->
        <div class="welcome-section">
            <!-- بطاقة الترحيب -->
            <div class="welcome-card">
                <h1 class="welcome-title">مرحباً بعودتك، أحمد!</h1>
                <p class="welcome-subtitle">نتمنى لك يوماً دراسياً مفيداً ومليئاً بالإنجازات</p>
                
                <div class="student-name">مرحلة البكالوريوس - تخصص علوم الحاسوب</div>
                
                <div class="date-info" id="current-date">اليوم: يتم التحميل...</div>
            </div>
            
            <!-- بطاقة التقدم -->
            <div class="side-card">
                <h3 class="side-card-title">تقدمك الدراسي</h3>
                
                <div class="progress-container">
                    <div class="progress-label">
                        <span>معدل الحضور</span>
                        <span>92%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress" style="width: 92%"></div>
                    </div>
                </div>
                
                <div class="progress-container">
                    <div class="progress-label">
                        <span>إنجاز المهام</span>
                        <span>78%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress" style="width: 78%"></div>
                    </div>
                </div>
                
                <div class="progress-container">
                    <div class="progress-label">
                        <span>متوسط الدرجات</span>
                        <span>85%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- أزرار التنقل السريع -->
        <div class="action-grid">
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3 class="action-title">المساقات الدراسية</h3>
                <p class="action-desc">الوصول إلى موادك الدراسية ومحتويات المساقات</p>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="action-title">الواجبات والاختبارات</h3>
                <p class="action-desc">عرض المهام المطلوبة والاختبارات القادمة</p>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="action-title">الجدول الأكاديمي</h3>
                <p class="action-desc">اطلع على جدول المحاضرات والمواعيد المهمة</p>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="action-title">التقارير والإحصائيات</h3>
                <p class="action-desc">تتبع تقدمك الأكاديمي وأدائك الدراسي</p>
            </div>
        </div>
        
        <!-- الإشعارات -->
        <div class="notifications">
            <h2 class="notifications-title">
                <i class="fas fa-bell"></i>
                آخر الإشعارات
            </h2>
            
            <div class="notification-item">
                <div class="notification-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">اختبار الرياضيات</div>
                    <div class="notification-desc">سيتم عقد اختبار الفصل الثالث يوم الثلاثاء القادم</div>
                    <div class="notification-time">منذ 2 يوم</div>
                </div>
            </div>
            
            <div class="notification-item">
                <div class="notification-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">تحديث الجدول الدراسي</div>
                    <div class="notification-desc">تم تحديث الجدول الدراسي للفصل الحالي</div>
                    <div class="notification-time">منذ 4 أيام</div>
                </div>
            </div>
            
            <div class="notification-item">
                <div class="notification-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">تم تسليم الواجب</div>
                    <div class="notification-desc">تم تسجيل تسليم واجب البرمجة بنجاح</div>
                    <div class="notification-time">منذ أسبوع</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // عرض التاريخ الحالي
        function updateDate() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('ar-SA', options);
            document.getElementById('current-date').textContent = `اليوم: ${dateString}`;
        }
        
        // تحديث التاريخ عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', updateDate);
        
        // إضافة تأثيرات تفاعلية للأزرار
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // إخفاء الإشعارات تلقائياً بعد 5 ثوانٍ
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('show')) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 150);
                }
            });
        }, 5000);
    </script>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>