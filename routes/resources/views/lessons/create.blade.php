@extends('layouts.master')
@section('title', 'إضافة درس جديد')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0">
                <div class="">
                    <h4 class="mb-0"><i class="bi bi-journal-plus me-2"></i>إضافة درس جديد</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('lessons.store') }}" method="POST" enctype="multipart/form-data" id="lessonForm">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <input type="hidden" name="folder_id" id="" value="{{ request('folder_id') }}" hidden>
                        <!-- عنوان الدرس -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">عنوان الدرس</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="أدخل عنوان الدرس" required>
                        </div>

                        <!-- وصف الدرس -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">وصف الدرس</label>
                            <textarea name="description" id="description" rows="5" class="form-control" placeholder="أدخل وصف الدرس..."></textarea>
                        </div>

                        <!-- رابط YouTube -->
                        <div class="mb-3">
                            <label for="video_url" class="form-label fw-bold">رابط فيديو YouTube (اختياري)</label>
                            <input type="url" name="video_url" id="video_url" class="form-control" placeholder="مثال: https://www.youtube.com/watch?v=XXXX">
                            <div id="youtube-preview" class="mt-3 text-center"></div>
                        </div>

                        <div class="mb-3">
                            <label for="duration_mmss" class="form-label fw-bold">الوقت بالدقيقة والثانية (MM:SS)</label>
                            <input type="text" name="duration_mmss" id="duration_mmss" class="form-control" placeholder="مثال: 3:40">
                            <input type="hidden" name="duration" id="duration_minutes">
                            <small class="text-muted">أدخل الوقت بصيغة دقيقة:ثانية، مثل 3:40</small>
                            <div id="youtube-preview" class="mt-3 text-center"></div>
                        </div>
                        <!-- منطقة رفع الملفات -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">المرفقات (صور / ملفات / فيديوهات)</label>
                            <div id="file-drop-zone" class="border border-2 border-dashed rounded-3 p-5 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                                <p class="mt-2 mb-1">اسحب الملفات هنا أو انقر للاختيار</p>
                                <p class="small text-muted">يمكنك رفع صور، PDF، أو فيديوهات (حتى 50MB لكل ملف)</p>
                                <input type="file" id="attachments" name="attachments[]" class="d-none" multiple>
                            </div>
                            <div id="file-preview" class="d-flex flex-wrap mt-3 justify-content-start"></div>
                        </div>

                        <!-- زر الإرسال -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-5">
                                <i class="bi bi-save me-2"></i>حفظ الدرس
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #file-drop-zone {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    #file-drop-zone.dragover {
        background-color: #e7f1ff;
        border-color: #0d6efd !important;
    }
    #file-preview img, 
    #file-preview video {
        max-width: 150px;
        border-radius: 10px;
        margin: 8px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<!-- CKEditor5 (مطابق لمحرر إضافة السؤال) -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/super-build/ckeditor.js"></script>
<script>
(function initLessonEditor() {
    window.__CKE_CLASSIC__ = (window.CKEDITOR && window.CKEDITOR.ClassicEditor) ? window.CKEDITOR.ClassicEditor : window.ClassicEditor;
    const createEditor = (el, allowImage = true) => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const baseItems = ['heading','|','bold','italic','link','bulletedList','numberedList','|','undo','redo'];
        const items = allowImage ? [...baseItems, 'imageUpload'] : baseItems;
        const config = {
            language: 'ar',
            toolbar: { items },
            htmlSupport: { allow: [ { name: /.*/, attributes: true, classes: true, styles: true } ] },
            removePlugins: ['CKBox','CKFinder','EasyImage','CloudServices','RealTimeCollaborativeComments','RealTimeCollaborativeTrackChanges','RealTimeCollaborativeEditing','RealTimeCollaborativeRevisionHistory','PresenceList','Comments','TrackChanges','TrackChangesData','RevisionHistory','ExportPdf','ExportWord','AIAssistant','Pagination','WProofreader','DocumentOutline','TableOfContents','FormatPainter','Template','SlashCommand','PasteFromOfficeEnhanced']
        };
        if (allowImage) {
            config.simpleUpload = { uploadUrl: '{{ route('upload.image') }}', headers: { 'X-CSRF-TOKEN': csrfToken } };
        }
        return window.__CKE_CLASSIC__ && window.__CKE_CLASSIC__.create ? window.__CKE_CLASSIC__.create(el, config) : Promise.reject(new Error('ClassicEditor غير متوفر'));
    };
    const descEl = document.getElementById('description');
    if (descEl && !descEl.dataset.editorInitialized) {
        createEditor(descEl, true)
            .catch(() => createEditor(descEl, false))
            .then(() => { descEl.dataset.editorInitialized = '1'; })
            .catch(err => console.error('فشل تهيئة محرر الوصف:', err));
    }
})();
</script>

<!-- سكربت YouTube + رفع الملفات -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('file-drop-zone');
    const fileInput = document.getElementById('attachments');
    const previewContainer = document.getElementById('file-preview');
    const youtubeLink = document.getElementById('video_url');
    const youtubePreview = document.getElementById('youtube-preview');
    const durationMmss = document.getElementById('duration_mmss');
    const durationMinutes = document.getElementById('duration_minutes');

    // ✅ YouTube Preview
    youtubeLink.addEventListener('input', function() {
        const url = youtubeLink.value;
        const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([\w-]{11})/);
        youtubePreview.innerHTML = match
            ? `<iframe width="400" height="230" src="https://www.youtube.com/embed/${match[1]}" frameborder="0" allowfullscreen></iframe>`
            : '';
    });

    // ✅ رفع الملفات بالسحب والإفلات
    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        fileInput.files = files;
        showFilePreviews(files);
    });

    fileInput.addEventListener('change', (e) => {
        showFilePreviews(e.target.files);
    });

    // ✅ عرض المعاينة
    function showFilePreviews(files) {
        previewContainer.innerHTML = '';
        Array.from(files).forEach(file => {
            const fileType = file.type;
            const div = document.createElement('div');
            div.classList.add('m-2', 'text-center');

            if (fileType.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                div.appendChild(img);
            } else if (fileType.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                div.appendChild(video);
            } else {
                const icon = document.createElement('div');
                icon.innerHTML = `<i class="bi bi-file-earmark-text fs-1 text-primary"></i><p class="small">${file.name}</p>`;
                div.appendChild(icon);
            }

            previewContainer.appendChild(div);
        });
    }
    // ✅ تحويل MM:SS إلى دقائق قبل الإرسال
    const form = document.getElementById('lessonForm');
    form.addEventListener('submit', function() {
        if (durationMmss) {
            const val = (durationMmss.value || '').trim();
            const m = val.match(/^([0-9]{1,3}):([0-5][0-9])$/);
            if (m) {
                const minutes = parseInt(m[1], 10);
                const seconds = parseInt(m[2], 10);
                const totalMinutes = minutes + Math.round(seconds/60);
                durationMinutes.value = String(totalMinutes);
            } else if (val) {
                const num = parseInt(val, 10);
                if (!isNaN(num)) {
                    durationMinutes.value = String(num);
                }
            }
        }
    });
});
</script>
@endpush
