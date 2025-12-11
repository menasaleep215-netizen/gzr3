@extends('layouts.master')
@section('title', 'تعديل سؤال')
@section('content')
<style>
.form-check-input:checked {
    background-color: #198754 !important; /* لون أخضر عند التحديد */
    border-color: #198754 !important;
}
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-light">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i> تعديل سؤال</h4>
                </div>

                <form action="{{ route('questions.update', $question->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @if(isset($selectedFolderId))
                        <input type="hidden" name="from_folder" value="1">
                    @endif

                    <input type="hidden" name="folder_id" value="{{ request('folder_id') ?? $question->folder_id }}">

                    <div class="card-body p-4">

                        {{-- الأخطاء --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            {{-- اسم السؤال --}}
                            <div class="col-12">
                                <label class="fw-bold mb-1">اسم السؤال</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $question->name) }}" placeholder="اكتب اسمًا مختصرًا للسؤال">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- نص السؤال --}}
                            <div class="col-12">
                                <label class="fw-bold mb-1">نص السؤال <span class="text-danger">*</span></label>
                                <textarea class="form-control ckeditor @error('question_text') is-invalid @enderror" 
                                          id="question_text" name="question_text" rows="5" >{{ old('question_text', $question->question_text) }}</textarea>
                                @error('question_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- نوع السؤال --}}
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">نوع السؤال <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required onchange="toggleQuestionOptions()">
                                    <option value="">اختر نوع السؤال</option>
                                    <option value="multiple_choice" {{ old('type', $question->type) == 'multiple_choice' ? 'selected' : '' }}>اختيار متعدد</option>
                                    <option value="true_false" {{ old('type', $question->type) == 'true_false' ? 'selected' : '' }}>صح / خطأ</option>
                                    <option value="essay" {{ old('type', $question->type) == 'essay' ? 'selected' : '' }}>مقالي</option>
                                    <option value="fill_blank" {{ old('type', $question->type) == 'fill_blank' ? 'selected' : '' }}>املأ الفراغ</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- مستوى الصعوبة --}}
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">مستوى الصعوبة <span class="text-danger">*</span></label>
                                <select class="form-select @error('difficulty_level') is-invalid @enderror" id="difficulty_level" name="difficulty_level" >
                                    <option value="">اختر المستوى</option>
                                    <option value="easy" {{ old('difficulty_level', $question->difficulty_level) == 'easy' ? 'selected' : '' }}>سهل</option>
                                    <option value="medium" {{ old('difficulty_level', $question->difficulty_level) == 'medium' ? 'selected' : '' }}>متوسط</option>
                                    <option value="hard" {{ old('difficulty_level', $question->difficulty_level) == 'hard' ? 'selected' : '' }}>صعب</option>
                                </select>
                                @error('difficulty_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- النقاط --}}
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">النقاط <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('points') is-invalid @enderror" 
                                       id="points" name="points" value="{{ old('points', $question->points) }}" min="1" max="100" required>
                                @error('points')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- الوقت --}}
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">الوقت المقدر (بالدقائق)</label>
                                <input type="number" class="form-control @error('estimated_time') is-invalid @enderror" 
                                       id="estimated_time" name="estimated_time" value="{{ old('estimated_time', $question->estimated_time) }}" min="1" placeholder="مثلاً: 5">
                                @error('estimated_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- خيارات السؤال --}}
                        <div id="question-options" class="mt-4" style="display:none;">
                            <hr>
                            <h5 class="fw-bold"><i class="fas fa-list me-1"></i> خيارات السؤال</h5>
                            <div id="options-container" class="mt-3"></div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-option" onclick="addOption()">
                                <i class="fas fa-plus"></i> إضافة خيار
                            </button>
                        </div>

                        {{-- الإجابة النموذجية --}}
                        <div id="essay-answer" class="mt-4" style="display:none;">
                            <hr>
                            <h5 class="fw-bold"><i class="fas fa-pen me-1"></i> الإجابة النموذجية</h5>
                            <textarea class="form-control ckeditor @error('correct_answer') is-invalid @enderror" 
                                      id="correct_answer" name="correct_answer" rows="4">{{ old('correct_answer', $question->correct_answer) }}</textarea>
                            @error('correct_answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        {{-- الفيديو --}}
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">رابط الفيديو (اختياري)</label>
                                <input type="url" class="form-control @error('video_url') is-invalid @enderror"
                                       id="video_url" name="video_url" value="{{ old('video_url', $question->video_url) }}"
                                       placeholder="https://www.youtube.com/watch?v=...">
                                <small class="text-muted">يظهر الفيديو بعد الإجابة وفق الإعداد أدناه</small>
                                @error('video_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold mb-1">إظهار الفيديو</label>
                                <select class="form-select @error('video_visibility') is-invalid @enderror" id="video_visibility" name="video_visibility">
                                    <option value="always" {{ old('video_visibility', $question->video_visibility ?? 'always') == 'always' ? 'selected' : '' }}>في جميع الحالات</option>
                                    <option value="on_correct" {{ old('video_visibility', $question->video_visibility) == 'on_correct' ? 'selected' : '' }}>عند الإجابة الصحيحة فقط</option>
                                    <option value="on_wrong" {{ old('video_visibility', $question->video_visibility) == 'on_wrong' ? 'selected' : '' }}>عند الإجابة الخاطئة فقط</option>
                                </select>
                                @error('video_visibility')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- صورة الإجابة الصحيحة --}}
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">إرفاق صورة الإجابة الصحيحة</label>
                                <div class="border rounded p-3" style="background:#fafafa">
                                    <input type="file" accept="image/*" class="form-control @error('correct_answer_image') is-invalid @enderror" id="correct_answer_image" name="correct_answer_image">
                                    <small class="text-muted d-block mt-1">اختر صورة؛ ستظهر معاينة مباشرة هنا</small>
                                    @error('correct_answer_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-2 text-center" id="correct-image-preview-wrap" style="{{ ($question->correct_answer_image ?? false) ? '' : 'display:none' }}">
                                        <img id="correct-image-preview" src="{{ ($question->correct_answer_image ?? false) ? asset('storage/'.$question->correct_answer_image) : '#' }}" alt="معاينة صورة الإجابة الصحيحة" class="img-fluid rounded" style="max-height:240px; object-fit:contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-end">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> حفظ التعديلات
                        </button>
                        <a href="{{ route('questions.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-1"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- تحميل CKEditor عبر CDN لهذه الصفحة لضمان التوفر دون الحاجة للبناء المحلي --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/super-build/ckeditor.js"></script>

{{-- سكربت المحرر + منطق الأسئلة --}}
<script>
let optionCount = 0;

(function initPage() {
    // استخدم سكربت CKEditor المحمّل مسبقًا من الـ CDN دون أي تحميل إضافي
    window.__CKE_CLASSIC__ = (window.CKEDITOR && window.CKEDITOR.ClassicEditor) ? window.CKEDITOR.ClassicEditor : window.ClassicEditor;

    const createEditor = (el, allowImage = true) => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const baseItems = ['heading','|','bold','italic','link','bulletedList','numberedList','|','undo','redo'];
        const items = allowImage ? [...baseItems, 'imageUpload'] : baseItems;
const config = {
    language: 'ar',
    toolbar: { items },
    htmlSupport: {
        allow: [ { name: /.*/, attributes: true, classes: true, styles: true } ]
    },
    removePlugins: [
        // 🔹 مكونات رفع الصور والربط السحابي
        'CKBox', 'CKFinder', 'EasyImage', 'CloudServices',

        // 🔹 مكونات التعاون في الوقت الحقيقي
        'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
        'RealTimeCollaborativeEditing', 'RealTimeCollaborativeRevisionHistory',
        'PresenceList', 'Comments', 'TrackChanges', 'TrackChangesData', 'RevisionHistory',

        // 🔹 مكونات مدفوعة أو تتطلب تراخيص
        'ExportPdf', 'ExportWord', 'AIAssistant', 'Pagination', 'WProofreader', 'DocumentOutline',
        'TableOfContents', 'FormatPainter', 'Template', 'SlashCommand', 'PasteFromOfficeEnhanced'
    ]
};

        if (allowImage) {
            config.simpleUpload = { uploadUrl: '{{ route('upload.image') }}', headers: { 'X-CSRF-TOKEN': csrfToken } };
        }
        return window.__CKE_CLASSIC__ && window.__CKE_CLASSIC__.create ? window.__CKE_CLASSIC__.create(el, config) : Promise.reject(new Error('ClassicEditor غير متوفر'));
    };

    const initEditorsAndHandlers = function () {
        if (!window.__CKE_CLASSIC__) {
            console.error('CKEditor غير محمّل. تأكد من سكربت CDN الواحد وعدم وجود تكرار.');
            return;
        }

        // محرر نص السؤال (يُفعل دائمًا)
        const questionTextEl = document.getElementById('question_text');
        if (questionTextEl && !questionTextEl.dataset.editorInitialized) {
            createEditor(questionTextEl, true)
                .catch(() => createEditor(questionTextEl, false))
                .then(() => { questionTextEl.dataset.editorInitialized = '1'; })
                .catch(err => console.error('فشل تهيئة محرر نص السؤال:', err));
        }

        // منع الإرسال بدون اختيار الإجابة الصحيحة
        var formEl = document.querySelector('form');
        if (formEl && !formEl.dataset.submitHandlerBound) {
            formEl.addEventListener('submit', function (e) {
                const type = document.getElementById('type').value;
                if (type === 'multiple_choice' || type === 'true_false') {
                    const selected = document.querySelector('input[name="correct_option"]:checked');
                    if (!selected) {
                        e.preventDefault();
                        alert('يرجى اختيار الإجابة الصحيحة.');
                        return;
                    }
                    updateCorrectAnswer(selected.value);
                }
            });
            formEl.dataset.submitHandlerBound = '1';
        }

        toggleQuestionOptions();
        loadExistingOptions();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEditorsAndHandlers);
    } else {
        initEditorsAndHandlers();
    }
})();

function addOption(text = '', isCorrect = false) {
    optionCount++;
    const container = document.getElementById('options-container');
    const div = document.createElement('div');
    div.className = 'row mb-2 option-row';
    div.innerHTML = `
        <div class="col-md-8">
            <input type="text" class="form-control" name="options[${optionCount}][option_text]" placeholder="نص الخيار" value="${text}" required>
        </div>
        <div class="col-md-2 d-flex align-items-center">
            <div class="form-check">
                <input type="radio" class="form-check-input" name="correct_option" value="${optionCount}" id="correct_${optionCount}" ${isCorrect ? 'checked' : ''} onchange="updateCorrectAnswer(${optionCount})">
                <label class="form-check-label" for="correct_${optionCount}">صحيح</label>
                <input type="hidden" name="options[${optionCount}][is_correct]" value="${isCorrect ? 1 : 0}" id="is_correct_${optionCount}">
            </div>
        </div>
        <div class="col-md-2 d-flex align-items-center">
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.option-row').remove();"><i class="fas fa-trash"></i></button>
        </div>`;
    container.appendChild(div);
}

function updateCorrectAnswer(value) {
    document.querySelectorAll('input[name*="[is_correct]"]').forEach(el => el.value = 0);
    const correctInput = document.getElementById(`is_correct_${value}`);
    if (correctInput) correctInput.value = 1;
}

function toggleQuestionOptions() {
    const type = document.getElementById('type').value;
    const optionsSection = document.getElementById('question-options');
    const essaySection = document.getElementById('essay-answer');
    const container = document.getElementById('options-container');
    const correctAnswerEl = document.getElementById('correct_answer');

    optionsSection.style.display = 'none';
    essaySection.style.display = 'none';
    
    if (type === 'multiple_choice' || type === 'true_false') {
        optionsSection.style.display = 'block';
    } else if (type === 'essay' || type === 'fill_blank') {
        essaySection.style.display = 'block';
        // فعّل محرر الإجابة النموذجية عند العرض فقط
        if (correctAnswerEl && !correctAnswerEl.dataset.editorInitialized) {
            if (!window.__CKE_CLASSIC__) {
                console.error('CKEditor غير محمّل، لن يتم تهيئة محرر الإجابة.');
            } else {
                createEditor(correctAnswerEl, true)
                    .catch(() => createEditor(correctAnswerEl, false))
                    .then(() => { correctAnswerEl.dataset.editorInitialized = '1'; })
                    .catch(err => console.error('فشل تهيئة محرر الإجابة النموذجية:', err));
            }
        }
    }
}

// دالة جديدة لتحميل الخيارات الموجودة في قاعدة البيانات
function loadExistingOptions() {
    @if($question->type === 'multiple_choice' || $question->type === 'true_false')
        @php
            $options = $question->options ?? [];
        @endphp
        @foreach($options as $index => $option)
            addOption('{{ $option->option_text }}', {{ $option->is_correct ? 'true' : 'false' }});
        @endforeach
    @endif
}
</script>
<script>
// معاينة صورة الإجابة الصحيحة عند التعديل
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('correct_answer_image');
    const wrap = document.getElementById('correct-image-preview-wrap');
    const img = document.getElementById('correct-image-preview');
    if (input) {
        input.addEventListener('change', function() {
            const file = this.files && this.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                img.src = url;
                wrap.style.display = 'block';
            } else if (!img.src || img.src === '#') {
                wrap.style.display = 'none';
            }
        });
    }
});
</script>
@endsection