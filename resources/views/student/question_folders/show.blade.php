@extends('student.master')
@section('title', 'أسئلة المجلد: ' . $question_folder->name)
@section('content')
<section class="team-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">{{ $question_folder->name }}</h2>
                    <p class="section-title__text">الأسئلة المحفوظة في هذا المجلد</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- زر العودة -->
                <div class="mb-4">
                    <a href="{{ route('student.question-folders.index') }}" class="thm-btn">
                        <i class="fas fa-arrow-right"></i> العودة للمجلدات
                    </a>
                </div>

                <!-- معلومات المجلد -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $question_folder->name }}</h4>
                            @if($question_folder->course)
                                <small class="text-muted">الدورة: {{ $question_folder->course->name }}</small>
                            @endif
                        </div>
                        <span class="badge bg-primary">{{ $questions->count() }} سؤال</span>
                    </div>
                </div>

                <!-- قائمة الأسئلة (تصميم مبسط) -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">الأسئلة المحفوظة</h5>
                        <span class="badge bg-primary">{{ $questions->count() }} سؤال</span>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if($questions->count() > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($questions as $index => $item)
                                    @php
                                        $question = $item->question;
                                        $difficultyColors = [
                                            'سهل' => 'success',
                                            'متوسط' => 'warning',
                                            'صعب' => 'danger'
                                        ];
                                        $difficultyColor = $difficultyColors[$question->difficulty_level] ?? 'secondary';
                                    @endphp
                                    <li class="list-group-item py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($question->first_image_url)
                                                <img src="{{ $question->first_image_url }}" alt="صورة السؤال" class="rounded" style="width: 220px; height: 160px; object-fit: cover;">
                                            @else
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center" style="width: 220px; height: 160px;">
                                                    <i class="fas fa-file-alt text-muted"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold">سؤال #{{ $index + 1 }}</span>
                                                    <span class="badge bg-{{ $difficultyColor }}">{{ $question->difficulty_level }}</span>
                                                </div>
                                                <p class="mb-2 text-muted">{{ $question->preview_text }}</p>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('student.questions.show', ['question' => $question->id, 'folder' => $question_folder->id]) }}" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-eye"></i> عرض التفاصيل
                                                    </a>
                                                    <form action="{{ route('student.question-folders.remove-question', ['folder' => $question_folder->id, 'question' => $question->id]) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل تريد إزالة هذا السؤال من المجلد؟')">
                                                            <i class="fas fa-trash"></i> إزالة
                                                        </button>
                                                    </form>
                                                     <div class="qr-wrapper-sm ms-2" style="position:relative;width:90px;height:90px;">
                                                        <div class="qr-code" data-url="{{ route('student.questions.show', $question->id) }}" style="width:100%;height:100%;"></div>
                                                        <img src="{{ asset('logo.png') }}" alt="logo" style="position:absolute;inset:0;margin:auto;width:24px;height:24px;border-radius:50%;box-shadow:0 0 0 2px #fff;">
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="alert alert-info text-center">
                                <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                <h5>لا توجد أسئلة في هذا المجلد</h5>
                                <p class="mb-0">يمكنك إضافة أسئلة إلى هذا المجلد أثناء حل الاختبارات</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            
        </div>
    </div>
</section>

<style>
.badge { font-size: 0.75em; }
.list-group-item { transition: background-color .2s ease-in-out; }
.list-group-item:hover { background-color: #f8f9fa; }
.btn-outline-danger:hover { color: #fff; }
.btn-outline-primary:hover { color: #fff; }
</style>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var nodes = document.querySelectorAll('.qr-code');
  nodes.forEach(function(n){
    var url = n.getAttribute('data-url');
    if(!url) return;
    new QRCode(n, { text: url, width: 90, height: 90, correctLevel: QRCode.CorrectLevel.H });
  });
});
</script>

@endsection