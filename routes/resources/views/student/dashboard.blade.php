@extends('student.master')

@section('title', 'لوحة التحكم')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        direction: rtl;
    }
    
    .dashboard-container {
        padding: 2rem 1rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .welcome-header {
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .welcome-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-right: 4px solid;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .stat-card.subjects { border-right-color: #667eea; }
    .stat-card.lessons { border-right-color: #f093fb; }
    .stat-card.completed { border-right-color: #4facfe; }
    .stat-card.pending { border-right-color: #43e97b; }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: #666;
        font-size: 1rem;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .content-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #333;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .lesson-item, .quiz-item {
        padding: 1rem;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }
    
    .lesson-item:hover, .quiz-item:hover {
        border-color: #667eea;
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.1);
    }
    
    .lesson-title, .quiz-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
    }
    
    .lesson-meta, .quiz-meta {
        color: #666;
        font-size: 0.9rem;
    }
    
    .subject-card {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .subject-card:hover {
        transform: translateY(-3px);
    }
    
    .subject-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .subject-lessons {
        opacity: 0.9;
        font-size: 0.9rem;
    }
    
    /* إصلاح خروج قسم الاشتراكات عن الشاشة: إبقائه داخل الحاوية */
    .full-bleed {
        width: 100%;
        position: static;
        margin: 0;
        border-radius: 15px;
        padding-left: 1rem;
        padding-right: 1rem;
        box-sizing: border-box;
        overflow: hidden;
    }

    /* السماح بتمرير أفقي آمن عند اتساع الجدول */
    .full-bleed .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #666;
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    @media (max-width: 768px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-title {
            font-size: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
</style>

<div class="dashboard-container">
    @if(session('success') || session('status') || session('message'))
        <div class="alert alert-success" role="alert" style="margin-bottom: 1rem;">
            {{ session('success') ?? session('status') ?? session('message') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
            <div>يرجى تصحيح الأخطاء التالية:</div>
            <ul style="margin: 0.5rem 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- رأس الترحيب -->
    <div class="welcome-header">
        <h1 class="welcome-title">مرحباً بك، {{ $student->name }}</h1>
        <p class="welcome-subtitle">نتمنى لك يوماً دراسياً مفيداً ومليئاً بالإنجازات</p>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="stats-grid">
        <div class="stat-card subjects">
            <div class="stat-number">{{ $stats['total_subjects'] }}</div>
            <div class="stat-label">المواد المشترك فيها</div>
        </div>
        <div class="stat-card lessons">
            <div class="stat-number">{{ $stats['total_lessons'] }}</div>
            <div class="stat-label">إجمالي الدروس</div>
        </div>
        <div class="stat-card completed">
            <div class="stat-number">{{ $stats['completed_quizzes'] }}</div>
            <div class="stat-label">الاختبارات المكتملة</div>
        </div>
        <div class="stat-card pending">
            <div class="stat-number">{{ $stats['pending_quizzes'] }}</div>
            <div class="stat-label">الاختبارات المعلقة</div>
        </div>
    </div>

    <div class="content-card">
                <h3 class="card-title">
                    <i class="fas fa-graduation-cap"></i>
                    دوراتـــــى
                </h3>
                
                @if($subscribedSubjects->count() > 0)
                    @foreach($subscribedSubjects as $subject)
                        <div class="">
                            <div class="subject-title">
                                <a href="{{ route('course.details', ['id' => $subject->id]) }}" class="text-decoration-none">{{ $subject->name }}</a>
                            </div>
                                <hr>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="fas fa-graduation-cap"></i>
                        <p>لم تشترك في أي مادة بعد</p>
                        <a href="/course" class="thm-btn">
                             تصفح المواد
                        </a>
                    </div>
                @endif
            </div>
            <br>

    <!-- اشتراكاتي بعرض الشاشة: عرض المدة والمتبقي وطلب إيقاف مؤقت -->
    <div class="content-card full-bleed" style="border: 1px solid #ccc">
        <h3 class="card-title">
            <i class="fas fa-id-card"></i>
            اشتراكاتي
        </h3>
        @if(($subscriptions ?? collect())->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>الدورة</th>
                            <th>الحالة</th>
                            <th>المدة</th>
                            <th>المتبقي</th>
                            <th>بدء</th>
                            <th>انتهاء</th>
                            <th class="text-end">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subscriptions as $s)
                            <tr>
                                <td>
                                    @if($s->course)
                                        <a href="{{ route('course.details', ['id' => $s->course->id]) }}" class="text-decoration-none">{{ $s->course->name }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($s->status === 'approved')
                                        <span class="badge bg-success">مقبول</span>
                                    @elseif($s->status === 'paused')
                                        <span class="badge bg-secondary">موقوف مؤقتًا</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $s->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($s->duration_days)
                                        {{ $s->duration_days }} يوم
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @php($rem = $s->remaining_days)
                                    @if(!is_null($rem))
                                        <span class="{{ $rem > 0 ? 'text-success' : 'text-danger' }}">{{ $rem }} يوم</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($s->starts_at)
                                        <span class="small text-muted">{{ $s->starts_at->locale('ar')->translatedFormat('j F Y، g:i a') }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($s->ends_at)
                                        <span class="small text-muted">{{ $s->ends_at->locale('ar')->translatedFormat('j F Y، g:i a') }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($s->status === 'approved')
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="openPauseRequestModal({{ $s->id }})">
                                            <i class="fas fa-pause"></i> طلب إيقاف مؤقت
                                        </button>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-id-card"></i>
                <p>لا توجد اشتراكات نشطة لعرضها</p>
            </div>
        @endif
    </div>
</div>

<script>
    // إضافة تأثيرات تفاعلية
    document.addEventListener('DOMContentLoaded', function() {
        // تأثير hover للبطاقات
        const cards = document.querySelectorAll('.stat-card, .content-card, .subject-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // تعطيل زر الإرسال عند تقديم نموذج طلب الإيقاف لتفادي الإرسال المكرر
        const prForm = document.getElementById('pauseRequestForm');
        if (prForm) {
            prForm.addEventListener('submit', function() {
                const submitBtn = prForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'جارٍ الإرسال...';
                }
            });
        }
    });

    // فتح نافذة طلب الإيقاف المؤقت
    function openPauseRequestModal(id) {
        try {
            const form = document.getElementById('pauseRequestForm');
            if (!form) { alert('تعذر العثور على نموذج طلب الإيقاف'); return; }
            form.action = `/student/subscriptions/${id}/pause-request`;

            const modalEl = document.getElementById('pauseRequestModal');
            if (!modalEl) { alert('تعذر العثور على نافذة الطلب'); return; }

            // دعم عدة إصدارات من Bootstrap وبدونها
            if (window.bootstrap && bootstrap.Modal) {
                let modalInstance;
                if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                    modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                } else if (typeof bootstrap.Modal.getInstance === 'function') {
                    modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                } else {
                    modalInstance = new bootstrap.Modal(modalEl);
                }
                modalInstance.show();
            } else if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                jQuery(modalEl).modal('show');
            } else {
                // fallback بدائي في حال عدم توفر Bootstrap
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                modalEl.removeAttribute('aria-hidden');
                modalEl.setAttribute('aria-modal', 'true');
            }
        } catch (e) {
            console.error(e);
            alert('حدث خطأ عند فتح نافذة طلب الإيقاف');
        }
    }
</script>

<!-- نافذة طلب الإيقاف المؤقت -->
<div class="modal fade" id="pauseRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="pauseRequestForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">طلب إيقاف الاشتراك مؤقتًا</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">عدد أيام الإيقاف</label>
                    <input type="number" name="days" class="form-control" min="1" max="60" value="7" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">سبب الإيقاف (إلزامي)</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="اذكر سببك بوضوح" required></textarea>
                </div>
                <p class="small text-muted">سيتم مراجعة الطلب من الإدارة، ولن يتم إيقاف الاشتراك تلقائيًا حتى الموافقة.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-outline-secondary">إرسال الطلب</button>
            </div>
        </form>
    </div>
 </div>
@endsection
