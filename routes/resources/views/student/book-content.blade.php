<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كتاب الرياضيات الشامل - المحتوى</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            line-height: 1.8;
        }
        
        .book-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .chapter {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .chapter:hover {
            transform: translateY(-5px);
        }
        
        .chapter-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .chapter-content {
            padding: 30px;
        }
        
        .math-formula {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #495057;
        }
        
        .example-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-right: 5px solid #2196f3;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .exercise-box {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            border-right: 5px solid #9c27b0;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .navigation-buttons {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .nav-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 25px;
            margin: 5px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            transition: all 0.3s ease;
        }
        
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.6);
            color: white;
        }
        
        .table-of-contents {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 40px;
            position: sticky;
            top: 20px;
        }
        
        .toc-item {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .toc-item:hover {
            background: #f8f9fa;
            padding-right: 10px;
        }
        
        .toc-item a {
            text-decoration: none;
            color: #495057;
            font-weight: 500;
        }
        
        .toc-item a:hover {
            color: #667eea;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="book-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 mb-3">كتاب الرياضيات الشامل</h1>
                    <p class="lead mb-0">دليلك الكامل لفهم وإتقان الرياضيات</p>
                    <p class="mt-2 opacity-75">تأليف: أستاذ الرياضيات</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-calculator" style="font-size: 80px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Table of Contents -->
            <div class="col-lg-3">
                <div class="table-of-contents">
                    <h4 class="mb-4" style="color: #667eea; font-weight: 700;">
                        <i class="fas fa-list-ul me-2"></i>فهرس المحتويات
                    </h4>
                    <div class="toc-item">
                        <a href="#chapter1"><i class="fas fa-chevron-left me-2"></i>الفصل الأول: الأعداد والعمليات</a>
                    </div>
                    <div class="toc-item">
                        <a href="#chapter2"><i class="fas fa-chevron-left me-2"></i>الفصل الثاني: الجبر الأساسي</a>
                    </div>
                    <div class="toc-item">
                        <a href="#chapter3"><i class="fas fa-chevron-left me-2"></i>الفصل الثالث: الهندسة</a>
                    </div>
                    <div class="toc-item">
                        <a href="#chapter4"><i class="fas fa-chevron-left me-2"></i>الفصل الرابع: الإحصاء</a>
                    </div>
                    <div class="toc-item">
                        <a href="#chapter5"><i class="fas fa-chevron-left me-2"></i>الفصل الخامس: التفاضل والتكامل</a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Chapter 1 -->
                <div class="chapter" id="chapter1">
                    <div class="chapter-header">
                        <i class="fas fa-calculator me-3"></i>الفصل الأول: الأعداد والعمليات الحسابية
                    </div>
                    <div class="chapter-content">
                        <h5 style="color: #667eea; margin-bottom: 20px;">مقدمة</h5>
                        <p>في هذا الفصل سنتعلم أساسيات الأعداد والعمليات الحسابية التي تشكل الأساس لجميع فروع الرياضيات.</p>
                        
                        <h6 style="color: #495057; margin-top: 30px;">أنواع الأعداد:</h6>
                        <ul>
                            <li><strong>الأعداد الطبيعية:</strong> 1, 2, 3, 4, ...</li>
                            <li><strong>الأعداد الصحيحة:</strong> ..., -2, -1, 0, 1, 2, ...</li>
                            <li><strong>الأعداد النسبية:</strong> الأعداد التي يمكن كتابتها على شكل كسر</li>
                            <li><strong>الأعداد الحقيقية:</strong> جميع الأعداد على خط الأعداد</li>
                        </ul>

                        <div class="math-formula">
                            العمليات الأساسية: الجمع (+)، الطرح (-)، الضرب (×)، القسمة (÷)
                        </div>

                        <div class="example-box">
                            <h6 style="color: #1976d2; margin-bottom: 15px;">
                                <i class="fas fa-lightbulb me-2"></i>مثال تطبيقي
                            </h6>
                            <p><strong>احسب:</strong> 15 + 8 × 3 - 4 ÷ 2</p>
                            <p><strong>الحل:</strong></p>
                            <p>نطبق ترتيب العمليات (الضرب والقسمة أولاً):</p>
                            <p>= 15 + 24 - 2</p>
                            <p>= 39 - 2 = 37</p>
                        </div>

                        <div class="exercise-box">
                            <h6 style="color: #7b1fa2; margin-bottom: 15px;">
                                <i class="fas fa-pencil-alt me-2"></i>تمرين للحل
                            </h6>
                            <p>احسب القيم التالية:</p>
                            <ol>
                                <li>25 - 3 × 4 + 8 ÷ 2</li>
                                <li>(12 + 8) × 3 - 15</li>
                                <li>100 ÷ (5 × 4) + 7</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Chapter 2 -->
                <div class="chapter" id="chapter2">
                    <div class="chapter-header">
                        <i class="fas fa-square-root-alt me-3"></i>الفصل الثاني: الجبر الأساسي
                    </div>
                    <div class="chapter-content">
                        <h5 style="color: #667eea; margin-bottom: 20px;">المتغيرات والمعادلات</h5>
                        <p>الجبر هو فرع من الرياضيات يستخدم الرموز والحروف لتمثيل الأعداد المجهولة.</p>
                        
                        <h6 style="color: #495057; margin-top: 30px;">المفاهيم الأساسية:</h6>
                        <ul>
                            <li><strong>المتغير:</strong> رمز (عادة حرف) يمثل عدداً مجهولاً</li>
                            <li><strong>المعادلة:</strong> جملة رياضية تحتوي على علامة المساواة</li>
                            <li><strong>الحد:</strong> عدد أو متغير أو حاصل ضربهما</li>
                        </ul>

                        <div class="math-formula">
                            المعادلة الخطية البسيطة: ax + b = c
                        </div>

                        <div class="example-box">
                            <h6 style="color: #1976d2; margin-bottom: 15px;">
                                <i class="fas fa-lightbulb me-2"></i>مثال تطبيقي
                            </h6>
                            <p><strong>حل المعادلة:</strong> 2x + 5 = 13</p>
                            <p><strong>الحل:</strong></p>
                            <p>2x + 5 = 13</p>
                            <p>2x = 13 - 5</p>
                            <p>2x = 8</p>
                            <p>x = 4</p>
                        </div>

                        <div class="exercise-box">
                            <h6 style="color: #7b1fa2; margin-bottom: 15px;">
                                <i class="fas fa-pencil-alt me-2"></i>تمارين للحل
                            </h6>
                            <p>حل المعادلات التالية:</p>
                            <ol>
                                <li>3x - 7 = 14</li>
                                <li>5x + 2 = 22</li>
                                <li>4x - 3 = 2x + 9</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Chapter 3 -->
                <div class="chapter" id="chapter3">
                    <div class="chapter-header">
                        <i class="fas fa-shapes me-3"></i>الفصل الثالث: الهندسة
                    </div>
                    <div class="chapter-content">
                        <h5 style="color: #667eea; margin-bottom: 20px;">الأشكال الهندسية والمساحات</h5>
                        <p>الهندسة تدرس الأشكال والمساحات والحجوم والعلاقات المكانية.</p>
                        
                        <h6 style="color: #495057; margin-top: 30px;">الأشكال الأساسية:</h6>
                        <ul>
                            <li><strong>المثلث:</strong> شكل ثلاثي الأضلاع</li>
                            <li><strong>المربع:</strong> شكل رباعي متساوي الأضلاع والزوايا</li>
                            <li><strong>المستطيل:</strong> شكل رباعي بزوايا قائمة</li>
                            <li><strong>الدائرة:</strong> مجموعة النقاط المتساوية البعد عن نقطة مركزية</li>
                        </ul>

                        <div class="math-formula">
                            مساحة المستطيل = الطول × العرض<br>
                            مساحة الدائرة = π × نق²
                        </div>

                        <div class="example-box">
                            <h6 style="color: #1976d2; margin-bottom: 15px;">
                                <i class="fas fa-lightbulb me-2"></i>مثال تطبيقي
                            </h6>
                            <p><strong>احسب مساحة مستطيل طوله 8 سم وعرضه 5 سم</strong></p>
                            <p><strong>الحل:</strong></p>
                            <p>المساحة = الطول × العرض</p>
                            <p>المساحة = 8 × 5 = 40 سم²</p>
                        </div>

                        <div class="exercise-box">
                            <h6 style="color: #7b1fa2; margin-bottom: 15px;">
                                <i class="fas fa-pencil-alt me-2"></i>تمارين للحل
                            </h6>
                            <p>احسب المساحات التالية:</p>
                            <ol>
                                <li>مربع ضلعه 6 سم</li>
                                <li>مستطيل طوله 12 سم وعرضه 7 سم</li>
                                <li>دائرة نصف قطرها 4 سم (π = 3.14)</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Chapter 4 -->
                <div class="chapter" id="chapter4">
                    <div class="chapter-header">
                        <i class="fas fa-chart-bar me-3"></i>الفصل الرابع: الإحصاء والاحتمالات
                    </div>
                    <div class="chapter-content">
                        <h5 style="color: #667eea; margin-bottom: 20px;">تحليل البيانات</h5>
                        <p>الإحصاء يساعدنا في جمع وتنظيم وتحليل البيانات لاتخاذ قرارات مدروسة.</p>
                        
                        <h6 style="color: #495057; margin-top: 30px;">المقاييس الإحصائية:</h6>
                        <ul>
                            <li><strong>المتوسط الحسابي:</strong> مجموع القيم ÷ عددها</li>
                            <li><strong>الوسيط:</strong> القيمة الوسطى عند ترتيب البيانات</li>
                            <li><strong>المنوال:</strong> القيمة الأكثر تكراراً</li>
                        </ul>

                        <div class="math-formula">
                            المتوسط الحسابي = (مجموع القيم) ÷ (عدد القيم)
                        </div>

                        <div class="example-box">
                            <h6 style="color: #1976d2; margin-bottom: 15px;">
                                <i class="fas fa-lightbulb me-2"></i>مثال تطبيقي
                            </h6>
                            <p><strong>احسب المتوسط الحسابي للدرجات:</strong> 85, 92, 78, 95, 88</p>
                            <p><strong>الحل:</strong></p>
                            <p>المتوسط = (85 + 92 + 78 + 95 + 88) ÷ 5</p>
                            <p>المتوسط = 438 ÷ 5 = 87.6</p>
                        </div>
                    </div>
                </div>

                <!-- Chapter 5 -->
                <div class="chapter" id="chapter5">
                    <div class="chapter-header">
                        <i class="fas fa-function me-3"></i>الفصل الخامس: التفاضل والتكامل
                    </div>
                    <div class="chapter-content">
                        <h5 style="color: #667eea; margin-bottom: 20px;">مقدمة في التفاضل</h5>
                        <p>التفاضل والتكامل من أهم فروع الرياضيات المتقدمة ويستخدمان في العلوم والهندسة.</p>
                        
                        <h6 style="color: #495057; margin-top: 30px;">المفاهيم الأساسية:</h6>
                        <ul>
                            <li><strong>المشتقة:</strong> معدل التغير اللحظي للدالة</li>
                            <li><strong>التكامل:</strong> العملية العكسية للتفاضل</li>
                            <li><strong>النهايات:</strong> سلوك الدالة عند نقطة معينة</li>
                        </ul>

                        <div class="math-formula">
                            مشتقة x² = 2x<br>
                            مشتقة x³ = 3x²
                        </div>

                        <div class="example-box">
                            <h6 style="color: #1976d2; margin-bottom: 15px;">
                                <i class="fas fa-lightbulb me-2"></i>مثال تطبيقي
                            </h6>
                            <p><strong>احسب مشتقة الدالة:</strong> f(x) = 3x² + 2x + 1</p>
                            <p><strong>الحل:</strong></p>
                            <p>f'(x) = 6x + 2</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="navigation-buttons">
        <a href="{{ url('/') }}" class="nav-btn">
            <i class="fas fa-home me-2"></i>الرئيسية
        </a>
        <button class="nav-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
            <i class="fas fa-arrow-up me-2"></i>أعلى
        </button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling for table of contents links
        document.querySelectorAll('.toc-item a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Highlight current section in table of contents
        window.addEventListener('scroll', function() {
            const chapters = document.querySelectorAll('.chapter');
            const tocItems = document.querySelectorAll('.toc-item a');
            
            let currentChapter = '';
            chapters.forEach(chapter => {
                const rect = chapter.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom >= 100) {
                    currentChapter = '#' + chapter.id;
                }
            });
            
            tocItems.forEach(item => {
                item.style.color = item.getAttribute('href') === currentChapter ? '#667eea' : '#495057';
                item.style.fontWeight = item.getAttribute('href') === currentChapter ? '700' : '500';
            });
        });
    </script>
</body>
</html>