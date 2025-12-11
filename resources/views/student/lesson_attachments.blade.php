@extends('student.master')
@section('title', 'مرفقات: ' . ($lesson->title ?? 'درس'))
@section('content')
<div class="page-wrapper">
    <section class="blog-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="blog-list__left">
                        <div class="blog-list__single">
                            <div class="blog-list__content">
<div class="d-flex justify-content-between align-items-center w-100">
    <h3 class="blog-list__title-1">
        مرفقات الدرس: {{ $lesson->title }}
    </h3>

    <button type="button" id="toggleDrawingBtn" class="thm-btn ms-auto">
        إظهار لوحة الرسم
    </button>
</div>

                                @if(empty($attachments))
                                    <p class="text-muted">لا توجد مرفقات لهذا الدرس.</p>
                                @else
                                    <ul class="list-group mb-3">
                                        @foreach($attachments as $i => $attachment)
                                            @php
                                                $mime = $attachment['type'] ?? 'application/octet-stream';
                                                $name = $attachment['name'] ?? 'مرفق';
                                                $size = ($attachment['size'] ?? 0) / 1024;
                                                
                                                // تحديد أيقونة الملف حسب النوع
                                                $icon = '📄'; // أيقونة افتراضية
                                                $iconColor = '#6c757d';
                                                $isSupported = false;
                                                
                                                if (str_starts_with($mime, 'image/')) {
                                                    $icon = '🖼️';
                                                    $iconColor = '#28a745';
                                                    $isSupported = true;
                                                } elseif ($mime === 'application/pdf') {
                                                    $icon = '📕';
                                                    $iconColor = '#dc3545';
                                                    $isSupported = true;
                                                } elseif (str_starts_with($mime, 'text/')) {
                                                    $icon = '📝';
                                                    $iconColor = '#17a2b8';
                                                    $isSupported = true;
                                                } elseif (str_starts_with($mime, 'audio/')) {
                                                    $icon = '🎵';
                                                    $iconColor = '#fd7e14';
                                                    $isSupported = true;
                                                } elseif (str_starts_with($mime, 'video/')) {
                                                    $icon = '🎬';
                                                    $iconColor = '#6f42c1';
                                                    $isSupported = true;
                                                } elseif (in_array($mime, [
                                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                    'application/msword'
                                                ])) {
                                                    $icon = '📘';
                                                    $iconColor = '#0d6efd';
                                                    $isSupported = true;
                                                } elseif (in_array($mime, [
                                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                                    'application/vnd.ms-excel'
                                                ])) {
                                                    $icon = '📊';
                                                    $iconColor = '#198754';
                                                    $isSupported = true;
                                                } elseif (in_array($mime, [
                                                    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                                    'application/vnd.ms-powerpoint'
                                                ])) {
                                                    $icon = '📋';
                                                    $iconColor = '#fd7e14';
                                                    $isSupported = true;
                                                } elseif ($mime === 'application/rtf') {
                                                    $icon = '📄';
                                                    $iconColor = '#6610f2';
                                                    $isSupported = true;
                                                }
                                            @endphp
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <span style="font-size: 24px; margin-left: 10px;">{{ $icon }}</span>
                                                    <div>
                                                        <strong>{{ $name }}</strong>
                                                        <small class="text-muted d-block">
                                                            {{ $mime }} — {{ number_format($size, 1) }} KB
                                                            @if(!$isSupported)
                                                                <span class="badge bg-warning text-dark ms-1">غير مدعوم للعرض</span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                                <button class="thm-btn" onclick="loadFileInFrame('{{ route('lesson.attachments.view', ['lessonId' => $lesson->id, 'index' => $i]) }}')">
                                                    @if($isSupported)
                                                        عرض
                                                    @else
                                                        معاينة
                                                    @endif
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="embed-responsive" style="height: calc(100vh - 180px); border: 1px solid #eee; border-radius: 8px; overflow: hidden;">
                                        <iframe name="viewerFrame" style="width:100%; height:100%; user-select: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;" referrerpolicy="no-referrer" allow="clipboard-write; encrypted-media; fullscreen" oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;"></iframe>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-muted mb-2">يتم فتح الملفات داخل العارض المدمج لمنع التنزيل.</p>
                                        <div class="alert alert-info py-2">
                                            <small>
                                                <strong>الأنواع المدعومة للعرض:</strong> 
                                                PDF 📕، الصور 🖼️، النصوص 📝، الصوت 🎵، الفيديو 🎬، 
                                                Word 📘، Excel 📊، PowerPoint 📋، RTF 📄
                                            </small>
                                        </div>
                                    </div>
                                @endif
                                <div class="mt-3 d-flex gap-2">
                                    <a href="{{ route('lesson', ['id' => $lesson->id]) }}" class="thm-btn-two">العودة للدرس</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@include('student.include.drawing')
<style>#toolbar, #canvas { display: none; }</style>

<script>
// دالة لتحميل الملف في الإطار مع منع التحميل

function loadFileInFrame(url) {
    const iframe = document.querySelector('iframe[name="viewerFrame"]');
    
    // تحميل المحتوى مباشرة في الإطار
    iframe.src = url;
    
    // إضافة headers للحماية
    iframe.onload = function() {
        try {
            // إضافة حماية إضافية للمحتوى المحمل
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            if (iframeDoc) {
                // منع النقر بالزر الأيمن
                iframeDoc.addEventListener('contextmenu', function(e) {
                    e.preventDefault();
                    return false;
                });
                
                // منع التحديد
                iframeDoc.addEventListener('selectstart', function(e) {
                    e.preventDefault();
                    return false;
                });
                
                // منع السحب والإفلات
                iframeDoc.addEventListener('dragstart', function(e) {
                    e.preventDefault();
                    return false;
                });
            }
        } catch (e) {
            // تجاهل أخطاء CORS - المحتوى محمي بالفعل
            console.log('Content is protected by CORS');
        }
    };
}

document.addEventListener('DOMContentLoaded', function() {
    const iframe = document.querySelector('iframe[name="viewerFrame"]');
    
    // منع جميع أنواع التحميل
    iframe.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        e.stopPropagation();
        return false;
    });
    
    // منع السحب والإفلات
    iframe.addEventListener('dragstart', function(e) {
        e.preventDefault();
        return false;
    });
    
    // منع التحديد
    iframe.addEventListener('selectstart', function(e) {
        e.preventDefault();
        return false;
    });
    
    // منع اختصارات لوحة المفاتيح
    document.addEventListener('keydown', function(e) {
        // منع Ctrl+S (حفظ)
        if (e.ctrlKey && (e.key === 's' || e.key === 'S')) {
            e.preventDefault();
            e.stopPropagation();
            alert('التحميل غير مسموح');
            return false;
        }
        // منع Ctrl+A (تحديد الكل)
        if (e.ctrlKey && (e.key === 'a' || e.key === 'A')) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
        // منع F12 (أدوات المطور)
        if (e.key === 'F12') {
            e.preventDefault();
            return false;
        }
        // منع Ctrl+Shift+I (أدوات المطور)
        if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i')) {
            e.preventDefault();
            return false;
        }
        // منع Ctrl+U (عرض المصدر)
        if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
            e.preventDefault();
            return false;
        }
    });
    
    // منع النقر بالزر الأيمن على الصفحة كاملة
    document.addEventListener('contextmenu', function(e) {
        if (e.target.closest('iframe')) {
            e.preventDefault();
            return false;
        }
    });
    
    // مراقبة تحميل الإطار
    iframe.addEventListener('load', function() {
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            
            // منع جميع الأحداث داخل الإطار
            iframeDoc.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                return false;
            });
            
            iframeDoc.addEventListener('keydown', function(e) {
                if (e.ctrlKey && (e.key === 's' || e.key === 'S' || e.key === 'a' || e.key === 'A')) {
                    e.preventDefault();
                    return false;
                }
            });
            
            iframeDoc.addEventListener('dragstart', function(e) {
                e.preventDefault();
                return false;
            });
            
            iframeDoc.addEventListener('selectstart', function(e) {
                e.preventDefault();
                return false;
            });
            
        } catch(e) {
            // تجاهل أخطاء CORS
            console.log('Cannot access iframe content due to CORS policy');
        }
    });
});

// منع فتح أدوات المطور
(function() {
    let devtools = {open: false, orientation: null};
    const threshold = 160;
    
    setInterval(function() {
        if (window.outerHeight - window.innerHeight > threshold || 
            window.outerWidth - window.innerWidth > threshold) {
            if (!devtools.open) {
                devtools.open = true;
                alert('أدوات المطور غير مسموحة');
                window.location.reload();
            }
        } else {
            devtools.open = false;
        }
    }, 500);
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var btn = document.getElementById('toggleDrawingBtn');
  var toolbar = document.getElementById('toolbar');
  var canvas = document.getElementById('canvas');
  if (!btn || !toolbar || !canvas) return;
  function updateBtnText() {
    var hidden = getComputedStyle(toolbar).display === 'none';
    btn.textContent = hidden ? 'إظهار لوحة الرسم' : 'إخفاء لوحة الرسم';
  }
  btn.addEventListener('click', function() {
    var hidden = getComputedStyle(toolbar).display === 'none';
    toolbar.style.display = hidden ? 'flex' : 'none';
    canvas.style.display = hidden ? 'block' : 'none';
    updateBtnText();
  });
  updateBtnText();
});
</script>

@endsection
