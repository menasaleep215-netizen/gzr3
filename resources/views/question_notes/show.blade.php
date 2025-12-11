@extends(auth('student')->check() ? 'student.master' : 'layouts.master')

@section('title', 'محادثة الملاحظة')

@section('content')
<style>
        .card { border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; }
        .card-header { background: #f8fafc; color: #111827; border-radius: 10px 10px 0 0; border-bottom: 1px solid #e5e7eb; padding: 16px 20px; }
        .card-title { margin: 0; font-weight: 800; color: #111827; }
        .card-title i { color: var(--accent); margin-left: 6px; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .attached-image { max-width: 100%; height: auto; border-radius: 8px; margin-top: 8px; }
        /* Upload area styles */
        .upload-area { border: 2px dashed #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; cursor: pointer; background: #f8fafc; }
        .upload-area.dragover { background: #eef2ff; border-color: #7c3aed; }
        .upload-instructions { color: #334155; }
        .upload-instructions i { font-size: 24px; color: #7c3aed; margin-bottom: 6px; display: block; }
        .upload-preview-img { max-width: 180px; border-radius: 8px; margin-top: 8px; display: block; }
    </style>






<div class="sidebar container py-4">



                        <!-- رابط الاختبار والمرفقات -->
                        <div class="sidebar__single sidebar__category mt-4">
                            <div class="sidebar__title-box">
                                <div class="sidebar__title-icon">
                                    <img src="assets/images/icon/sidebar-title-icon.png" alt="">
                                </div>
                                <h3 class="sidebar__title">
                                    <i class="fas fa-sticky-note me-1"></i> محادثة الملاحظة للسؤال #{{ $question->id }}
                                </h3>
                                @php($lesson = $question->lesson ?? ($question->lessons->first() ?? null))
                                @php($course = $lesson ? $lesson->course : null)
                                @if($lesson || $course)
                                    <div class="text-muted small mb-1">
                                        @if($course)
                                            <span><i class="fas fa-book me-1"></i> {{ $course->title }}</span>
                                        @endif
                                        @if($lesson)
                                            <span class="ms-2"><i class="fas fa-chalkboard me-1"></i> {{ $lesson->title }}</span>
                                        @endif
                                    </div>
                                @endif
                                <div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($question->question_text), 90) }}</small>
                                </div>
                                @if(auth('student')->check())
                                    <a href="{{ route('student.questions.show', $question) }}" class="thm-btn">
                                        <i class="fas fa-arrow-left"></i> رجوع للسؤال
                                    </a>
                                @else
                                    <a href="{{ route('questions.show', $question) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-arrow-left"></i> رجوع للسؤال
                                    </a>
                                @endif
                            </div>
                            <div class="mt-3">
            <div class="card-body">
            <!-- عرض محتوى السؤال قبل الملاحظة -->
            @if($question && $question->question_text)
            <div class="mb-3 p-3 rounded bg-white border">
                <strong class="d-block mb-2">محتوى السؤال</strong>
                <div class="question-html" style="max-width: 100%; overflow-x: auto;">
                    {!! $question->question_text !!}
                </div>
            </div>
            @endif
            
            <div class="mb-3 p-3 rounded bg-light border">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong class="d-block mb-2">ملاحظة الطالب</strong>
                                <div class="d-flex align-items-center mb-2">
                                    <img src="{{ $note->student && $note->student->photo ? \Illuminate\Support\Facades\Storage::url($note->student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg') }}" alt="صورة الطالب" class="avatar me-2">
                                    <div>
                                        <strong class="d-block mb-0">{{ optional($note->student)->name ?? 'طالب' }}</strong>
                                        @php($ampm = $note->created_at->format('A') === 'AM' ? 'ص' : 'م')
                                        <small class="text-muted">{{ $note->created_at->format('Y-m-d h:i') }} {{ $ampm }}</small>
                                    </div>
                                </div>
                                <div>{{ $note->content }}</div>
                                @if($note->image_path)
                                    <div>
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($note->image_path) }}" alt="صورة الملاحظة" class="attached-image">
                                    </div>
                                @endif
                    </div>
                    <span class="badge {{ $note->visible_to_teacher ? 'bg-info text-dark' : 'bg-warning text-dark' }}">{{ $note->visible_to_teacher ? 'مرئية للمعلم' : 'غير مرئية للمعلم' }}</span>
                </div>
            </div>
            

            <!-- فورم الرد في الأعلى تحت الملاحظة -->
            <div class="border rounded p-3 mb-4">
                <h6 class="mb-2 card-title"><i class="fas fa-reply me-1"></i> إضافة رد</h6>
                <form action="{{ route('question-notes.reply', $note->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <textarea name="content" class="form-control" rows="3" placeholder="اكتب ردك هنا..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">إرفاق صورة (اختياري)</label>
                        <div id="replyUploadArea" class="upload-area">
                            <input type="file" name="image" accept="image/*" id="replyImageInput" class="d-none">
                            <div class="upload-instructions">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>اسحب الصورة هنا أو اضغط للاختيار</span>
                                <small class="text-muted d-block">الحد الأقصى 4MB، الصيغ المدعومة: JPG، PNG</small>
                            </div>
                            <img id="replyUploadPreview" class="upload-preview-img d-none" alt="معاينة الصورة">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="{{ auth('student')->check() ? 'thm-btn' : 'btn btn-primary' }}">
                            <i class="fas fa-paper-plane"></i> إرسال
                        </button>
                    </div>
                </form>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        function initUploadArea(areaId, inputId, previewId) {
                            var area = document.getElementById(areaId);
                            var input = document.getElementById(inputId);
                            var preview = document.getElementById(previewId);
                            if (!area || !input || !preview) return;

                            function showPreview(file) {
                                if (!file) return;
                                if (!file.type.startsWith('image/')) return alert('يرجى اختيار صورة فقط');
                                if (file.size > 4 * 1024 * 1024) return alert('الحد الأقصى لحجم الصورة 4MB');
                                var reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                    preview.classList.remove('d-none');
                                };
                                reader.readAsDataURL(file);
                            }

                            area.addEventListener('click', function() { input.click(); });
                            input.addEventListener('change', function(e) { showPreview(e.target.files && e.target.files[0]); });

                            area.addEventListener('dragover', function(e) { e.preventDefault(); area.classList.add('dragover'); });
                            area.addEventListener('dragleave', function() { area.classList.remove('dragover'); });
                            area.addEventListener('drop', function(e) {
                                e.preventDefault();
                                area.classList.remove('dragover');
                                var file = e.dataTransfer.files && e.dataTransfer.files[0];
                                if (file) {
                                    showPreview(file);
                                    var dt = new DataTransfer();
                                    dt.items.add(file);
                                    input.files = dt.files;
                                }
                            });
                        }

                        initUploadArea('replyUploadArea', 'replyImageInput', 'replyUploadPreview');
                        initUploadArea('newNoteUploadArea', 'newNoteImageInput', 'newNoteUploadPreview');
                    });
                </script>
                @if(session('status'))
                    <div class="alert alert-success mt-3">{{ session('status') }}</div>
                @endif
            </div>

            <div class="mb-4">
                <h6 class="mb-3 card-title"><i class="fas fa-comments me-1"></i> الردود</h6>
                <div class="list-group">
                    @forelse($note->replies->sortByDesc('created_at') as $reply)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            @php($isTeacher = $reply->sender_type === 'teacher')
                                            @php($avatar = $isTeacher ? asset('assets/images/blog/blog-one-user-img-1.jpg') : ($reply->student && $reply->student->photo ? \Illuminate\Support\Facades\Storage::url($reply->student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg')))
                                            <div class="d-flex align-items-center mb-2">
                                                <img src="{{ $avatar }}" alt="صورة" class="avatar me-2">
                                                <div>
                                                    <strong class="d-block mb-0">
                                                        @if($isTeacher)
                                                            {{ optional($reply->teacher)->name ?? 'مدرس' }}
                                                        @else
                                                            {{ optional($reply->student)->name ?? 'طالب' }}
                                                        @endif
                                                    </strong>
                                                    @php($replyAmPm = $reply->created_at->format('A') === 'AM' ? 'ص' : 'م')
                                                    <small class="text-muted">{{ $reply->created_at->format('Y-m-d h:i') }} {{ $replyAmPm }}</small>
                                                </div>
                                            </div>
                                            <div>{{ $reply->content }}</div>
                                            @if($reply->image_path)
                                                <div>
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($reply->image_path) }}" alt="صورة الرد" class="attached-image">
                                                </div>
                                            @endif
                                        </div>
                                        <span class="badge {{ $reply->sender_type === 'teacher' ? 'bg-info text-dark' : 'bg-success' }}">
                                            {{ $reply->sender_type === 'teacher' ? 'رد المدرس' : 'رد الطالب' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted">لا توجد ردود بعد.</div>
                            @endforelse
                </div>
            </div>
        </div>
                            </div>
                        </div>



    </div>







@endsection