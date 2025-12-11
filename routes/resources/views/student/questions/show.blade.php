@extends('student.master')
@section('title', 'تفاصيل السؤال')
@section('content')
<style>
    .card { border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; }
    .card-header {
        background: #f8fafc;
        color: #111827;
        border-radius: 10px 10px 0 0;
        border-bottom: 1px solid #e5e7eb;
        padding: 16px 20px;
        margin-bottom: 0;
    }
    .card-title { margin: 0; font-weight: 800; color: #111827; }
    [style*="--accent: #2563eb"]{--accent-r:37;--accent-g:99;--accent-b:235}
    .section-title{font-weight:800;color:#0f172a}
    .section-title i{color:var(--accent);margin-left:6px}

    .badge { border-radius: 30px !important; padding: 5px 10px; font-size: 13px; }
    .question-box { background: #fff; border: 1px solid #e0e6ef; border-radius: 10px; padding: 18px; line-height: 1.9; }
    .option-item { border: 1px solid #dee3eb; border-radius: 8px; padding: 12px 16px; margin-bottom: 10px; background: #fff; display: flex; justify-content: space-between; align-items: center; }
    .info-table td { padding: 6px 0; }
    .answer-box, .explanation-box { background: #fff; border: 1px solid #e1e6ef; border-radius: 8px; padding: 15px; }
    iframe { border-radius: 10px; width: 100%; height: 360px; }

    /* Image upload UI */
    .upload-area { border: 2px dashed #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .upload-area.active { border-color: var(--accent, #2563eb); background: #f1f5f9; }
    .upload-instructions i { color: var(--accent, #2563eb); font-size: 20px; margin-left: 8px; }
    .upload-preview-img { max-width: 240px; border-radius: 8px; margin-top: 12px; display: block; }
    .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .unread-note { background: #fff7cc; }
</style>

<section class="team-page">
    <div class="container py-4">
        <div class="card p-5 shadow" style="--accent: {{ $question->subject->color ?? '#2563eb' }}">
            <!-- Header -->
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">السؤال #{{ $question->id }}</h3>
                    <small>{{ \Illuminate\Support\Str::limit(strip_tags($question->question_text ?: $question->question_text_en), 120) }}</small>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0">
                                  <td>
                                        @switch($question->type)
                                            @case('multiple_choice') <span class="badge bg-primary">اختيار متعدد</span> @break
                                            @case('true_false') <span class="badge bg-info text-dark">صح / خطأ</span> @break
                                            @case('essay') <span class="badge bg-warning text-dark">مقالي</span> @break
                                            @case('fill_blank') <span class="badge bg-secondary">املأ الفراغ</span> @break
                                            @default <span class="badge bg-light text-dark">{{ $question->type }}</span>
                                        @endswitch
                                    </td>
                    @if($question->points)
                        <span class="badge bg-dark">{{ $question->points }} نقطة</span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <!-- نص السؤال -->
                    <div class="col-md-8">
                        <h5 class="section-title"><i class="fas fa-align-left"></i> نص السؤال</h5>
                        <div class="question-box">
                            {!! $question->question_text ?: $question->question_text_en !!}
                        </div>

                        @if($question->image)
                            <div class="mt-3">
                                <h6>صورة السؤال:</h6>
                        <img src="{{ asset('storage/' . $question->image) }}" alt="صورة السؤال" class="img-fluid rounded shadow-sm" style="max-width: 400px;">
                        </div>
                        @endif
                        </div>

                    <div class="col-md-4">
                        <h5 class="section-title"><i class="fas fa-qrcode me-1 text-primary"></i> الباركود</h5>
                        <div class="qr-wrapper" style="position:relative;width:180px;height:180px;">
                            <div id="question-qr" data-url="{{ route('student.questions.show', $question->id) }}" style="width:100%;height:100%;"></div>
                            <img src="{{ asset('logo.png') }}" alt="logo" class="qr-logo" style="position:absolute;inset:0;margin:auto;width:48px;height:48px;border-radius:50%;box-shadow:0 0 0 4px #fff;">
                        </div>
                        <div class="mt-2 text-muted small">امسح الباركود لفتح صفحة السؤال</div>
                    </div>

                </div>

                <!-- الخيارات -->
                @if(in_array($question->type, ['multiple_choice', 'true_false']) && $question->options->count())
                    <div class="mt-4">
                        <h5 class="section-title"><i class="fas fa-list-check me-1 text-primary"></i> خيارات السؤال</h5>
                        @foreach($question->options->sortBy('order_index') as $option)
                            <div class="option-item">
                                <div>
                                    <strong>{{ $option->option_text }}</strong>
                                    @if($option->option_text_en)
                                        <div class="text-muted small">{{ $option->option_text_en }}</div>
                                    @endif
                                </div>
                                @if($option->is_correct)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> صحيح</span>
                                @else
                                    <span class="badge bg-light text-dark"><i class="far fa-circle"></i></span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- إجابة الطالب -->
                <div class="">
                    <h5 class="section-title">
                      
                        </h5>
                    <div class="option-item">
                           إجابة الطالب
                        @if(isset($studentAnswer) && $studentAnswer)
                            @if(in_array($question->type, ['multiple_choice','true_false']) && $studentAnswer->option)
                                {{ $studentAnswer->option->option_text }}
                                @if($studentAnswer->is_correct)
                                    <span class="badge bg-success ms-2"><i class="fas fa-check"></i> صحيح</span>
                                @else
                                    <span class="badge bg-danger ms-2"><i class="fas fa-times"></i> خطأ</span>
                                @endif
                            @else
                                {{ $studentAnswer->answer_text ?? '—' }}
                            @endif
                        @else
                            <span class="text-muted">لم تجب بعد</span>
                        @endif
                    </div>
                </div>



                <!-- التفسير -->
                @if($question->explanation)
                    <div class="mt-3">
                        <h6 class="section-title"><i class="fas fa-lightbulb text-warning me-1"></i> التفسير</h6>
                        <div class="explanation-box">{{ $question->explanation }}</div>
                    </div>
                @endif

                @if(!empty($question->correct_answer_image))
                    <div class="mt-3">
                        <h6 class="section-title"><i class="fas fa-image me-1"></i> صورة الإجابة الصحيحة</h6>
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($question->correct_answer_image) }}" alt="صورة الإجابة الصحيحة" class="img-fluid rounded shadow-sm" style="max-width: 500px;">
                    </div>
                @endif

                <!-- تم نقل الملاحظات إلى أسفل الصفحة -->

   

            </div>





                    @php
                        $videoLink = $question->video_url;
                        $embedHtml = '';
                        if ($videoLink) {
                            $raw = trim($videoLink);
                            if (stripos($raw, '<iframe') !== false) {
                                if (stripos($raw, 'youtube.com') !== false || stripos($raw, 'youtu.be') !== false || stripos($raw, 'vimeo.com') !== false || stripos($raw, 'player.vimeo.com') !== false) {
                                    $embedHtml = $raw;
                                }
                            } else {
                                $host = parse_url($raw, PHP_URL_HOST) ?? '';
                                $path = parse_url($raw, PHP_URL_PATH) ?? '';
                                $query = parse_url($raw, PHP_URL_QUERY) ?? '';
                                if ($host && strpos($host, 'youtu.be') !== false) {
                                    $vid = ltrim($path, '/');
                                    if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'youtube.com') !== false) {
                                    parse_str($query, $q); $vid = $q['v'] ?? ''; if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="YouTube video" allowfullscreen></iframe>'; }
                                } elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                    $segments = explode('/', trim($path, '/')); $vid = !empty($segments) ? end($segments) : ''; if ($vid && preg_match('/^[0-9]+$/', $vid)) { $src = 'https://player.vimeo.com/video/' . $vid; $embedHtml = '<iframe src="' . e($src) . '" title="Vimeo video" allowfullscreen></iframe>'; }
                                }
                            }
                        }
                    @endphp
                    @if ($embedHtml)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <button class="btn btn-primary thm-btn mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVideo" aria-expanded="false" aria-controls="collapseVideo">
                                <i class="fas fa-play-circle me-1"></i>
                                عرض الفيديو
                            </button>
                        </div>
                        <div class="collapse" id="collapseVideo">
                            <div class="ratio ratio-16x9">
                                {!! $embedHtml !!}
                            </div>
                        </div>
                    @endif
                    <br>
                    <a href="#add-note" class="thm-btn">
                        <i class="fas fa-plus-circle me-1"></i> إضافة ملاحظة جديدة
                    </a>

                    <!-- نموذج إضافة ملاحظة جديدة مع صورة -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 id="add-note" class="section-title"><i class="fas fa-comment-medical me-1"></i> إضافة ملاحظة</h6>
                            <form action="{{ route('student.questions.notes.store', $question->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <textarea name="content" class="form-control" rows="3" placeholder="اكتب ملاحظتك هنا..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">إرفاق صورة (اختياري)</label>
                                    <div id="uploadArea" class="upload-area">
                                        <input type="file" name="image" accept="image/*" id="noteImageInput" class="d-none">
                                        <div class="upload-instructions">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>اسحب الصورة هنا أو اضغط للاختيار</span>
                                            <small class="text-muted d-block">الحد الأقصى 4MB، الصيغ المدعومة: JPG، PNG</small>
                                        </div>
                                        <img id="uploadPreview" class="upload-preview-img d-none" alt="معاينة الصورة">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">خصوصية الملاحظة</label>
                                    <select name="privacy" class="form-select" required>
                                        <option value="private">خاصة (لك فقط)</option>
                                        <option value="shared" selected>بينك وبين المدرس</option>
                                        <option value="public">عامة (تظهر للجميع)</option>
                                    </select>
                                    <small class="text-muted d-block mt-1">اختر من بين: خاصة، مشتركة مع المدرس، أو عامة.</small>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="thm-btn">
                                        <i class="fas fa-paper-plane"></i> حفظ الملاحظة
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ملاحظاتك مع رابط المحادثة -->
                    @if(isset($notes) && $notes->count())
                        <div class="card mt-4">
                            <div class="card-body">
                                <h6 class="section-title"><i class="fas fa-comments me-1"></i> ملاحظاتك</h6>
                                <ul class="list-group">
                                    @foreach($notes as $note)
                                        @php($isUnread = isset($unreadNoteIds) && $unreadNoteIds->contains($note->id))
                                        @php($privacy = $note->privacy ?? ($note->visible_to_teacher ? 'shared' : 'private'))
                                        <li class="list-group-item d-flex justify-content-between align-items-start {{ $isUnread ? 'unread-note' : '' }}">
                                            <div>
                                                @php($avatar = $note->student && $note->student->photo ? \Illuminate\Support\Facades\Storage::url($note->student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg'))
                                                <div class="d-flex align-items-center mb-2">
                                                    <img src="{{ $avatar }}" alt="صورة الطالب" class="avatar me-2">
                                                    <div>
                                                        <strong class="d-block mb-0">{{ optional($note->student)->name ?? 'طالب' }}</strong>
                                                        @php($ampm = $note->created_at->format('A') === 'AM' ? 'ص' : 'م')
                                                        <small class="text-muted">{{ $note->created_at->format('Y-m-d h:i') }} {{ $ampm }}</small>
                                                    </div>
                                                </div>
                                                <div>{{ $note->content }}</div>
                                                @if($note->image_path)
                                                    <div class="mt-2">
                                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($note->image_path) }}" alt="صورة الملاحظة" style="max-width: 160px; border-radius: 6px;">
                                                    </div>
                                                @endif
                                                <div class="mt-2">
                                                    @if($privacy === 'private')
                                                        <span class="badge bg-secondary">خاصة</span>
                                                    @elseif($privacy === 'shared')
                                                        <span class="badge bg-info text-dark">بينك وبين المدرس</span>
                                                    @elseif($privacy === 'public')
                                                        <span class="badge bg-success">عامة</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="ms-3 d-flex align-items-center gap-2">
                                                <a href="{{ route('question-notes.show', $note->id) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-comments"></i> الردود ({{ $note->replies_count ?? $note->replies()->count() }})
                                                </a>
                                                @if($isUnread)
                                                    <span class="badge bg-danger">جديد</span>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @else
                        <div class="mt-4">
                            <div class="alert alert-light border">لا توجد ملاحظات بعد.</div>
                        </div>
                    @endif




        @if(isset($publicNotes) && $publicNotes->count())
            <div class="card mt-4">
                <div class="card-body">
                    <h6 id="public-notes" class="section-title"><i class="fas fa-users me-1"></i> ملاحظات عامة من الطلاب</h6>
                    <ul class="list-group">
                        @foreach($publicNotes as $note)
                            @php($avatar = $note->student && $note->student->photo ? \Illuminate\Support\Facades\Storage::url($note->student->photo) : asset('assets/images/blog/blog-one-user-img-1.jpg'))
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ $avatar }}" alt="صورة الطالب" class="avatar me-2">
                                        <div>
                                            <strong class="d-block mb-0">{{ optional($note->student)->name ?? 'طالب' }}</strong>
                                            @php($ampm = $note->created_at->format('A') === 'AM' ? 'ص' : 'م')
                                            <small class="text-muted">{{ $note->created_at->format('Y-m-d h:i') }} {{ $ampm }}</small>
                                        </div>
                                    </div>
                                    <div>{{ $note->content }}</div>
                                    @if($note->image_path)
                                        <div class="mt-2">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($note->image_path) }}" alt="صورة الملاحظة" style="max-width: 160px; border-radius: 6px;">
                                        </div>
                                    @endif
                                    <div class="mt-2">
                                        <span class="badge bg-success">عامة</span>
                                    </div>
                                </div>
                                <div class="ms-3 d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark">الردود ({{ $note->replies_count ?? $note->replies()->count() }})</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


        </div>
    </div>





            </section>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function(){
  var el = document.getElementById('question-qr');
  if(!el) return;
  var url = el.getAttribute('data-url');
  new QRCode(el, { text: url, width: 180, height: 180, correctLevel: QRCode.CorrectLevel.H });
})();
</script>
<script>
(function(){
  const area = document.getElementById('uploadArea');
  const input = document.getElementById('noteImageInput');
  const preview = document.getElementById('uploadPreview');

  if(!area || !input || !preview) return;

  const activate = () => area.classList.add('active');
  const deactivate = () => area.classList.remove('active');

  area.addEventListener('click', () => input.click());
  area.addEventListener('dragover', (e) => { e.preventDefault(); activate(); });
  area.addEventListener('dragleave', (e) => { e.preventDefault(); deactivate(); });
  area.addEventListener('drop', (e) => {
    e.preventDefault(); deactivate();
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      input.files = e.dataTransfer.files;
      renderPreview(e.dataTransfer.files[0]);
    }
  });

  input.addEventListener('change', () => {
    if (input.files && input.files[0]) renderPreview(input.files[0]);
  });

  function renderPreview(file) {
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = (e)=> {
       preview.src = e.target.result;
       preview.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
  }
})();
</script>
@endsection