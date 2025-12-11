@extends('student.master')
@section('title', (request()->query('origin') === 'folder' ? 'اختبار المجلد: ' : 'اختبار الدرس: ') . $lesson->title)
@section('hide_navbar', true)
@section('hide_footer', true)
@section('content')
@php($origin = request()->query('origin'))
<style>
    .nice-select {height: 35px;}
    figure {width: 100% !important;}
    .question-text img {
            width: 100% !important;
    display: table !important;
    margin: auto !important;
    }

    .question-card {
    padding: 0px;
    }
    .question-card {
        box-shadow: 0 0 0 0 !important;
        background: transparent !important;
        border: none !important;
    }
    .form-check .form-check-input {
    float: unset;
    margin-left: initial;
}
</style>
<div class="container quiz-header quiz-hero mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:12px;">
        <div class="d-flex align-items-center" style="gap:8px;">
            <h3 class="mb-0">{{ $origin === 'folder' ? 'اختبار المجلد' : 'اختبار الدرس' }}: {{ $lesson->title }}</h3>
            <span class="badge badge-origin {{ $origin === 'folder' ? 'badge-origin-folder' : 'badge-origin-lesson' }}" style="color: black">
                {{ $origin === 'folder' ? 'مصدر: مجلد' : 'مصدر: درس' }}
            </span>
        </div>
        <div class="d-flex align-items-center" style="gap:10px;">
            <!-- <div class="mini-progress">
                <div class="mini-progress-bar" id="progressBar" style="width: {{ 100 / max(1, $questions->count()) }}%" aria-valuenow="{{ 100 / max(1, $questions->count()) }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div> -->
            <span class="text-white">السؤال <strong id="currentQuestion">1</strong> من <strong id="totalQuestions">{{ $questions->count() }}</strong></span>
            @php($durationMinutes = isset($durationMinutes) ? $durationMinutes : (($origin === 'folder' && empty($previewMode)) ? (optional($lesson->quiz)->duration ?? 20) : null))
            @if($durationMinutes)
            <div class="mini-progress" id="timerBar" data-minutes="{{ (int)$durationMinutes }}">
                <div class="mini-progress-bar" id="timerBarFill" style="width: 100%"></div>
            </div>
            <span class="badge bg-danger" id="timerBarText">{{ (int)$durationMinutes }}:00</span>
            @endif
            <button type="button" class="btn btn-outline-light btn-sm" id="toggleDrawingBtn" title="لوحة الرسم">
                لوحة لوحة الرسم
            </button>
            <!-- @if($lesson->folder_id)
            <a href="{{ route('student.folder.quiz', $lesson->folder_id) }}" class="btn btn-outline-warning btn-sm" title="اختبار الفصل">اختبار الفصل</a>
            @endif -->
            @if(isset($folders))
            <select id="globalFolderSelect" class="form-select form-select-sm" style="max-width:160px" {{ ($folders->count() === 0) ? 'disabled' : '' }}>
                <option value="">{{ $folders->count() ? 'اختر مجلدًا لحفظ السؤال' : 'لا توجد مجلدات' }}</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}">{{ $folder->name }}</option> 
                @endforeach
            </select>
            <button type="button" class="btn btn-primary btn-sm" id="globalSaveToFolderBtn" {{ ($folders->count() === 0) ? 'disabled' : '' }}>حفظ السؤال</button>
            <span class="text-success small ms-2 d-none" id="global-link-success">تم الحفظ ✅</span>
            <span class="text-danger small ms-2 d-none" id="global-link-error"></span>
            @endif
        </div>
    </div>
    
</div>

<div class="container">
    <div class="row">
        <div class="">
            <div class="card">

                <div class="card-body">
                    @if(isset($error_message))
                        <div class="alert alert-warning">
                            {{ $error_message }}
                        </div>
                        <a href="{{ route('lesson', $lesson->id) }}" class="btn btn-primary">العودة إلى الدرس</a>
                    @else
                    <form action="{{ isset($previewMode) && $previewMode ? '#' : route('student.quiz.submit', $lesson->id) }}" method="POST" id="quizForm">
                        @csrf
                        <input type="hidden" name="origin" value="{{ request()->query('origin') }}">
                        <input type="hidden" name="auto_submit" id="autoSubmit" value="0">
                        
                        @if(!empty($maxAttemptsReached))
                            <div class="d-flex justify-content-center align-items-center" style="min-height:280px;">
                                <div class="text-center">
                                    <div class="mb-3" style="font-size:56px; color:#ef4444;"><i class="fas fa-ban"></i></div>
                                    <h4 class="mb-2">لقد تجاوزت عدد مرات الاختبار المسموح بها</h4>
                                    <p class="text-muted">الحد الأقصى: {{ (int)$maxAttempts }} محاولة</p>
                                </div>
                            </div>
                        @elseif($questions->isEmpty())
                            <div class="alert alert-warning">
                                لا توجد أسئلة متاحة لهذا الاختبار
                            </div>
                        @else
                     

                            @if(empty($maxAttemptsReached))
                            @foreach($questions as $index => $lessonQuestion)
                            <div class="question-card mb-4" id="question-{{ $index }}" style="{{ $index == 0 ? 'display: block;' : 'display: none;' }}">
        
                                <div class="question-body">
                                    <div style="        box-shadow: 0 0 0 0 !important;
        background: transparent !important;
        border: none !important;" class="question-text-box d-flex align-items-start gap-2">
                                        <span class="question-icon"><i class="fas fa-question-circle"></i></span>
                                        @if($lessonQuestion->question)
                                            <div class="question-text">{!! html_entity_decode($lessonQuestion->question->question_text) !!}</div>
                                            <input type="hidden" name="question_ids[]" value="{{ $lessonQuestion->question_id }}">
                                        @else
                                            <div class="alert alert-warning mb-0">السؤال غير متاح حالياً.</div>
                                        @endif
                                    </div>
                                    
                                    

                                    <div class="row g-2 options mt-3 col-md-8">
                                        @foreach($lessonQuestion->question->options as $optionIndex => $option)
                                            <div class="col-12 col-md-6">
                                                <div class="form-check option-block mb-2 p-2">
                                                    <input class="form-check-input question-option" type="radio"
                                                        name="question_{{ $lessonQuestion->question_id }}" 
                                                        id="q{{ $lessonQuestion->question_id }}_{{ $option->id }}" 
                                                        value="{{ $option->id }}" 
                                                        data-question-index="{{ $index }}"
                                                        >
                                                    <label class="form-check-label" for="q{{ $lessonQuestion->question_id }}_{{ $option->id }}">
                                                        <span class="option-text">{{ $option->option_text }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <!-- Navigation Buttons -->
                            <!-- Navigation Buttons & Submit -->
                            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                                <!-- Right: Submit Button -->
                                <div id="submitSection">
                                    @if(empty($previewMode) && empty($maxAttemptsReached))
                                        <button type="submit" class="btn btn-success" id="submitBtn" style="{{ !empty($requireAllAnswered) ? 'display:none' : '' }}">تسليم الاختبار</button>
                                        @if(!empty($requireAllAnswered))
                                            <span class="ms-2 text-danger small" id="submitHint">يجب الإجابة على جميع الأسئلة قبل التسليم</span>
                                        @endif
                                    @endif
                                </div>

                                <!-- Center: Question Numbers -->
                                <div class="question-navigation d-flex justify-content-center flex-wrap gap-1">
                                    @for($i = 0; $i < $questions->count(); $i++)
                                        <button type="button" class="btn btn-outline-primary btn-sm question-nav-btn" 
                                                onclick="goToQuestion({{ $i }})" data-question="{{ $i }}">
                                            {{ $i + 1 }}
                                        </button>
                                    @endfor
                                </div>

                                <!-- Left: Prev/Next Buttons -->
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeQuestion(-1)" disabled>
                                        <i class="fas fa-arrow-right"></i> السابق
                                    </button>
                                    <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeQuestion(1)">
                                        التالي <i class="fas fa-arrow-left"></i>
                                    </button>
                                </div>
                            </div>
                            @endif
                        @endif
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<br>
@include('student.include.drawing')
<style>
/* إخفاء لوحة الرسم بالكامل افتراضياً */
#toolbar, #canvas { display: none; }
</style>
<script>
// زر إظهار/إخفاء لوحة الرسم مع تغيير النص
document.addEventListener('DOMContentLoaded', function() {
  var btn = document.getElementById('toggleDrawingBtn');
  var toolbar = document.getElementById('toolbar');
  var canvas = document.getElementById('canvas');
  if (!btn || !toolbar || !canvas) return;

  function updateBtnText() {
    var hidden = getComputedStyle(toolbar).display === 'none';
    btn.textContent = hidden ? 'إظهار اللوحة' : 'إخفاء اللوحة';
  }

  btn.addEventListener('click', function() {
    var hidden = getComputedStyle(toolbar).display === 'none';
    toolbar.style.display = hidden ? 'flex' : 'none';
    canvas.style.display = hidden ? 'block' : 'none';
    updateBtnText();
  });

  updateBtnText();
});
 (function(){
   var bar = document.getElementById('timerBar');
   var form = document.getElementById('quizForm');
   if (!bar || !form) return;
   var minutes = parseInt(bar.getAttribute('data-minutes')) || 0;
   var fill = document.getElementById('timerBarFill');
   var text = document.getElementById('timerBarText');
   var start = minutes * 60 * 1000;
   var end = Date.now() + start;
   var interval = setInterval(function(){
     var diff = Math.max(0, end - Date.now());
     var m = Math.floor(diff/60000);
     var s = Math.floor((diff%60000)/1000);
     text.textContent = (m<10?'0'+m:m)+":"+(s<10?'0'+s:s);
     var pct = (diff / start) * 100;
     fill.style.width = pct + '%';
     if(diff <= 0){
       clearInterval(interval);
       var prevBtn = document.getElementById('prevBtn');
       var nextBtn = document.getElementById('nextBtn');
       if (prevBtn) prevBtn.disabled = true;
       if (nextBtn) nextBtn.disabled = true;
       var autoField = document.getElementById('autoSubmit');
       if (autoField) autoField.value = '1';
       form.submit();
     }
   }, 250);
 })();
 (function(){
   var requireAll = !!({{ !empty($requireAllAnswered) ? 'true' : 'false' }});
   var form = document.getElementById('quizForm');
   var submitBtn = document.getElementById('submitBtn');
   if (!form || !submitBtn) return;
   var ids = Array.prototype.slice.call(document.querySelectorAll('input[name="question_ids[]"]')).map(function(i){ return parseInt(i.value); });
   function isAnswered(id){
     var name = 'question_'+id;
     var inputs = document.querySelectorAll('[name="'+name+'"]');
     if (!inputs.length) return false;
     var type = (inputs[0].type||'').toLowerCase();
     if (type === 'radio' || type === 'checkbox'){
       for (var i=0;i<inputs.length;i++){ if (inputs[i].checked) return true; }
       return false;
     }
     var val = inputs[0].value||'';
     return String(val).trim() !== '';
   }
   function updateSubmitState(){
     if (!requireAll) return;
     var answered = 0;
     ids.forEach(function(id){ if (isAnswered(id)) answered++; });
     var all = answered === ids.length;
     if (all) { submitBtn.style.display = ''; } else { submitBtn.style.display = 'none'; }
     var hint = document.getElementById('submitHint');
     if (hint) hint.style.display = all ? 'none' : 'inline';
   }
   form.addEventListener('input', function(){ updateSubmitState(); });
   form.addEventListener('change', function(){ updateSubmitState(); });
   form.addEventListener('submit', function(e){
     if (requireAll){
       var auto = document.getElementById('autoSubmit');
       var isAuto = auto && auto.value==='1';
       if (!isAuto){ var ok = ids.every(isAnswered); if (!ok){ e.preventDefault(); updateSubmitState(); } }
     }
   });
   updateSubmitState();
 })();
</script>
@endsection

@section('styles')
<style>
    :root {
        --quiz-primary: #6C5CE7; /* بنفسجي */
        --quiz-accent: #00D4FF;  /* سماوي */
        --quiz-dark: #0f172a;    /* خلفية داكنة */
        --quiz-surface: #ffffff; /* سطح فاتح */
        --quiz-muted: #6b7280;   /* رمادي */
        --quiz-success: #22c55e; /* أخضر */
    }

    .question-text-box { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; }
    .question-icon { color: #2563eb; font-size: 1.25rem; line-height: 1; margin-top: 2px; }
    .option-text { color: #111827; font-weight: 800; font-size: 1.2rem; }
    /* محاذاة خيار الإجابة بحيث يكون الحقل والاسم على اليمين */
    .option-block {
        display: flex;
        flex-direction: row-reverse;
        align-items: center;
        gap: 10px;
        border-right: 4px solid #e5e7eb;
        background-color: #f8fafc;
        border-radius: 8px;
        transition: background-color .2s ease, border-color .2s ease;
        direction: rtl;
        justify-content: flex-start;
        width: 100%;
        padding: 20px !important;
        min-height: 80px;
    }
    .option-block:hover { background-color: #f1f5f9; border-right-color: #cbd5e1; }
    .option-block.selected { border-right-color: #cbd5e1; background-color: #eef2f7; }
    .form-check-input { margin-inline-start: 0; margin-inline-end: 0; }
    .form-check-label { flex: 1; text-align: right; direction: rtl; }
    .quiz-header { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px 18px; }
    .quiz-hero { 
        background: linear-gradient(120deg, var(--quiz-primary), var(--quiz-accent)); 
        color: #fff; 
        border: none; 
        border-radius: 18px; 
        padding: 18px 20px; 
        box-shadow: 0 10px 24px rgba(108,92,231,0.25);
    }
    .badge-origin { border-radius: 999px; padding: 6px 10px; font-size: .85rem; }
    .badge-origin-folder { background-color: rgba(255,255,255,.85); color: #111827; }
    .badge-origin-lesson { background-color: rgba(255,255,255,.85); color: #111827; }
    .mini-progress { width: 150px; height: 8px; background: #e5e7eb; border-radius: 999px; overflow: hidden; }
    .mini-progress-bar { height: 100%; background: linear-gradient(90deg, var(--quiz-accent), var(--quiz-success)); }
    .question-card {
        border: none;
        border-radius: 16px;
        padding: 22px;
        background-color: var(--quiz-surface);
        box-shadow: 0 12px 28px rgba(17,24,39,0.12);
    }
    
    .question-header {
        border-bottom: 2px dashed #eef2ff;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }
    
    .question-text {
        font-size: 1.1rem;
        font-weight: 600;
        color: #0f172a;
    }
    
    .options {
        padding-right: 8px;
    }
    
    .form-check {
        margin-bottom: 10px;
    }
    
    .question-navigation {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }
    
    .question-nav-btn {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(120deg, #f1f5f9, #eef2ff);
        border: 1px solid #e5e7eb;
        color: #111827;
        transition: transform .12s ease, box-shadow .12s ease;
    }
    .question-nav-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(0,0,0,0.08); }
    
    .question-nav-btn.answered {
        background: linear-gradient(90deg, #34d399, #22c55e);
        border-color: #16a34a;
        color: #fff;
    }
    
    .question-nav-btn.current {
        background: linear-gradient(90deg, var(--quiz-primary), var(--quiz-accent));
        border-color: #3b82f6;
        color: #fff;
    }
    
    .progress-indicator {
        font-size: 1.1rem;
        color: #1f2937;
    }

    /* تثبيت شريط أدوات الرسم في أسفل الشاشة وجعل الأدوات بجانب بعضها */
    #toolbar { 
        position: fixed !important; 
        bottom: 0 !important; 
        top: auto !important; 
        left: 0; 
        right: 0; 
        transform: none !important; 
        width: 100% !important; 
        justify-content: center; 
        gap: 10px; 
        flex-wrap: nowrap !important; 
        overflow-x: auto; 
        z-index: 10000; 
        border-radius: 0; 
        box-shadow: 0 -6px 18px rgba(0,0,0,0.08);
        background: rgba(255,255,255,0.97);
    }
    .tool-group { display: flex; align-items: center; gap: 8px; }
    /* أزرار السابق/التالي بتصميم حديث */
    #prevBtn, #nextBtn {
        border: none;
        border-radius: 12px;
        padding: 10px 16px;
        background: linear-gradient(120deg, var(--quiz-primary), var(--quiz-accent));
        color: #fff;
        box-shadow: 0 10px 22px rgba(108,92,231,0.22);
    }
    #prevBtn[disabled] { opacity: 0.6; cursor: not-allowed; }
    #submitSection .btn-success { 
        border-radius: 14px; 
        padding: 12px 18px; 
        background: linear-gradient(90deg, #22c55e, #16a34a); 
        box-shadow: 0 10px 22px rgba(34,197,94,0.25);
    }
</style>
@endsection

@section('scripts')
<script>
let currentQuestionIndex = 0;
const totalQuestions = {{ $questions->count() }};
const userAnswers = {};

document.addEventListener('DOMContentLoaded', function() {
    try {
        updateNavigationButtons();
        updateProgressIndicator();
        updateQuestionNavigation();
        loadSavedAnswers();
    } catch (e) {
        console.error('Initialization error:', e);
    }

    document.querySelectorAll('.question-option').forEach(option => {
        option.addEventListener('change', function() {
            saveAnswer(this);
            const block = this.closest('.option-block');
            if (block) {
                const siblings = block.parentElement.querySelectorAll('.option-block');
                siblings.forEach(s => s.classList.remove('selected'));
                block.classList.add('selected');
            }
            updateQuestionNavigation();
        });
    });
});

function changeQuestion(direction) {
    const newIndex = currentQuestionIndex + direction;
    if (newIndex >= 0 && newIndex < totalQuestions) {
        goToQuestion(newIndex);
    }
}

function goToQuestion(index) {
    try {
        const currentCard = document.getElementById(`question-${currentQuestionIndex}`);
        const newCard = document.getElementById(`question-${index}`);
        
        if (currentCard) currentCard.style.display = 'none';
        if (newCard) newCard.style.display = 'block';
        
        currentQuestionIndex = index;
        
        updateNavigationButtons();
        updateProgressIndicator();
        updateQuestionNavigation();
    } catch (e) {
        console.error('Navigation error:', e);
    }
}

function updateNavigationButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitSection = document.getElementById('submitSection');
    
    if (prevBtn) prevBtn.disabled = currentQuestionIndex === 0;
    if (nextBtn) nextBtn.style.display = (currentQuestionIndex === totalQuestions - 1) ? 'none' : 'block';
    if (submitSection) submitSection.style.display = 'block';
}

function updateProgressIndicator() {
    const currentEl = document.getElementById('currentQuestion');
    const totalEl = document.getElementById('totalQuestions');
    if (currentEl) currentEl.textContent = currentQuestionIndex + 1;
    if (totalEl) totalEl.textContent = totalQuestions;
}

function updateQuestionNavigation() {
    document.querySelectorAll('.question-nav-btn').forEach((btn, index) => {
        btn.classList.remove('current', 'answered');
        if (index === currentQuestionIndex) btn.classList.add('current');
        else if (isQuestionAnswered(index)) btn.classList.add('answered');
    });
}

function saveAnswer(optionElement) {
    const questionName = optionElement.name;
    const value = optionElement.value;
    userAnswers[questionName] = value;
    try {
        localStorage.setItem('quiz_answers_{{ $lesson->id }}', JSON.stringify(userAnswers));
    } catch (e) {
        console.error('Save error:', e);
    }
}

function loadSavedAnswers() {
    try {
        const savedAnswers = localStorage.getItem('quiz_answers_{{ $lesson->id }}');
        if (savedAnswers) {
            const answers = JSON.parse(savedAnswers);
            Object.keys(answers).forEach(questionName => {
                const option = document.querySelector(`input[name="${questionName}"][value="${answers[questionName]}"]`);
                if (option) {
                    option.checked = true;
                    userAnswers[questionName] = answers[questionName];
                    // Highlight selected block
                    const block = option.closest('.option-block');
                    if (block) block.classList.add('selected');
                }
            });
            updateQuestionNavigation();
        }
    } catch (e) {
        console.error('Load answers error:', e);
    }
}

function isQuestionAnswered(index) {
    const questionCard = document.getElementById(`question-${index}`);
    if (!questionCard) return false;
    return questionCard.querySelector('input[type="radio"]:checked') !== null;
}

const quizFormEl = document.getElementById('quizForm');
if (quizFormEl) {
    quizFormEl.addEventListener('submit', () => {
        localStorage.removeItem('quiz_answers_{{ $lesson->id }}');
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft' && currentQuestionIndex < totalQuestions - 1) changeQuestion(1);
    else if (e.key === 'ArrowRight' && currentQuestionIndex > 0) changeQuestion(-1);
});

const globalSaveBtn = document.getElementById('globalSaveToFolderBtn');
if (globalSaveBtn) {
    globalSaveBtn.addEventListener('click', function(){
        var qId = null;
        try {
            var card = document.getElementById('question-' + (typeof currentQuestionIndex !== 'undefined' ? currentQuestionIndex : 0));
            var input = card ? card.querySelector('.form-check-input[name^="question_"]') : null;
            var m = input ? input.getAttribute('name').match(/question_(\d+)/) : null;
            qId = m ? parseInt(m[1], 10) : null;
        } catch(e) { qId = null; }
        if (!qId) {
            var ge = document.getElementById('global-link-error');
            if (ge) { ge.classList.remove('d-none'); ge.textContent = 'تعذّر تحديد السؤال الحالي'; setTimeout(function(){ ge.classList.add('d-none'); ge.textContent=''; }, 2500); }
            return;
        }
        linkQuestionToFolder(qId);
    });
}

// ربط السؤال بمجلد
function linkQuestionToFolder(questionId) {
    const select = document.querySelector(`select[name="folder_select_${questionId}"]`) || document.getElementById('globalFolderSelect');
    const successEl = document.getElementById(`link-success-${questionId}`);
    const errorEl = document.getElementById(`link-error-${questionId}`);
    const globalSuccess = document.getElementById('global-link-success');
    const globalError = document.getElementById('global-link-error');
    if (!select) return;

    const folderId = select.value;
    if (!folderId) {
        if (errorEl) { errorEl.classList.remove('d-none'); errorEl.textContent = 'يرجى اختيار مجلد أولاً'; setTimeout(() => { errorEl.classList.add('d-none'); errorEl.textContent = ''; }, 2500); }
        if (globalError) { globalError.classList.remove('d-none'); globalError.textContent = 'يرجى اختيار مجلد أولاً'; setTimeout(() => { globalError.classList.add('d-none'); globalError.textContent = ''; }, 2500); }
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    fetch(`{{ route('student.question-folders.link') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            folder_id: folderId,
            question_id: questionId
        })
    })
    .then(res => res.json())
    .then(data => {
        const ok = data && data.success;
        if (ok) {
            if (successEl) { successEl.classList.remove('d-none'); setTimeout(() => successEl.classList.add('d-none'), 2000); }
            if (errorEl) { errorEl.classList.add('d-none'); errorEl.textContent = ''; }
            if (globalSuccess) { globalSuccess.classList.remove('d-none'); setTimeout(() => globalSuccess.classList.add('d-none'), 2000); }
            if (globalError) { globalError.classList.add('d-none'); globalError.textContent = ''; }
        } else {
            const msg = (data && data.message) ? data.message : 'حدث خطأ أثناء الحفظ';
            if (errorEl) { errorEl.classList.remove('d-none'); errorEl.textContent = msg; }
            if (globalError) { globalError.classList.remove('d-none'); globalError.textContent = msg; }
            setTimeout(() => { if (errorEl) { errorEl.classList.add('d-none'); errorEl.textContent = ''; } if (globalError) { globalError.classList.add('d-none'); globalError.textContent=''; } }, 2500);
        }
    })
    .catch(err => {
        if (errorEl) { errorEl.classList.remove('d-none'); errorEl.textContent = 'فشل الاتصال بالخادم'; }
        if (globalError) { globalError.classList.remove('d-none'); globalError.textContent = 'فشل الاتصال بالخادم'; }
        setTimeout(() => { if (errorEl) { errorEl.classList.add('d-none'); errorEl.textContent = ''; } if (globalError) { globalError.classList.add('d-none'); globalError.textContent=''; } }, 2500);
        console.error('Link error', err);
    });
}
</script>
@endsection
