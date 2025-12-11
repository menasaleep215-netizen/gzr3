@extends('layouts.master')
@section('title', 'تعديل الدرس')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0">
                <div class="">
                    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>تعديل الدرس</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('lessons.update', $lesson->id) }}" method="POST" enctype="multipart/form-data" id="lessonForm">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- عنوان الدرس -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">عنوان الدرس</label>
                            <input type="text" name="title" id="title" class="form-control" 
                                   value="{{ old('title', $lesson->title) }}" required>
                        </div>

                        <!-- وصف الدرس -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">وصف الدرس</label>
                            <textarea name="description" id="description" rows="5" class="form-control">{{ old('description', $lesson->description) }}</textarea>
                        </div>

                        <!-- رابط YouTube -->
                        <div class="mb-3">
                            <label for="video_url" class="form-label fw-bold">رابط فيديو YouTube</label>
                            <input type="url" name="video_url" id="video_url" class="form-control" 
                                   value="{{ old('video_url', $lesson->video_url) }}" 
                                   placeholder="مثال: https://www.youtube.com/watch?v=XXXX">
                            <div id="youtube-preview" class="mt-3 text-center">
                                @if ($lesson->video_url)
                                    @php
                                        preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([\w-]{11})/', $lesson->video_url, $match);
                                    @endphp
                                    @if(!empty($match[1]))
                                        <iframe width="400" height="230" src="https://www.youtube.com/embed/{{ $match[1] }}" frameborder="0" allowfullscreen></iframe>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- وقت الفيديو -->
                        <div class="mb-3">
                            <label for="duration_mmss" class="form-label fw-bold">الوقت بالدقيقة والثانية (MM:SS)</label>
@php
    $__mm = is_numeric($lesson->duration) ? (int)$lesson->duration : null;
@endphp                            @php
                                $__mm = is_numeric($lesson->duration) ? (int)$lesson->duration : null;
                            @endphp
                            <input type="text" name="duration_mmss" id="duration_mmss" class="form-control" 
                                   value="{{ old('duration_mmss', ($__mm !== null ? $__mm . ':00' : '') ) }}" placeholder="مثال: 3:40">
                            <input type="hidden" name="duration" id="duration_minutes" value="{{ old('duration', $lesson->duration) }}">
                            <small class="text-muted">أدخل الوقت بصيغة دقيقة:ثانية، مثل 3:40</small>
                        </div>

                        <!-- المرفقات -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">المرفقات الجديدة (اختياري)</label>
                            <div id="file-drop-zone" class="border border-2 border-dashed rounded-3 p-5 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                                <p class="mt-2 mb-1">اسحب الملفات هنا أو انقر للاختيار</p>
                                <p class="small text-muted">يمكنك رفع صور، PDF، أو فيديوهات (حتى 50MB لكل ملف)</p>
                                <input type="file" id="attachments" name="attachments[]" class="d-none" multiple>
                            </div>
                            <div id="file-preview" class="d-flex flex-wrap mt-3 justify-content-start"></div>

                            @if ($lesson->attachments && count($lesson->attachments) > 0)
                                <div class="mt-4">
                                    <label class="fw-bold">المرفقات الحالية:</label>
                                    <div class="d-flex flex-wrap mt-2">
                                        @foreach ($lesson->attachments as $index => $attachment)
                                            @php
                                                $path = is_string($attachment) ? $attachment : ($attachment['path'] ?? ($attachment['url'] ?? null));
                                                $ext = $path ? pathinfo($path, PATHINFO_EXTENSION) : null;
                                                $isExternal = $path && (\Illuminate\Support\Str::startsWith($path, ['http://','https://']));
                                                if ($path) {
                                                    if ($isExternal) {
                                                        $url = $path;
                                                    } else {
                                                        $url = \Illuminate\Support\Facades\Route::has('storage.show')
                                                            ? route('storage.show', ['path' => $path])
                                                            : \Illuminate\Support\Facades\Storage::url($path);
                                                    }
                                                } else {
                                                    $url = null;
                                                }
                                                $name = is_array($attachment) ? ($attachment['name'] ?? basename($path ?? '')) : basename($path ?? '');
                                                $sizeText = '';
                                                if (is_array($attachment) && isset($attachment['size'])) {
                                                    $bytes = (int) $attachment['size'];
                                                    if ($bytes >= 1048576) {
                                                        $sizeText = number_format($bytes/1048576, 1) . ' MB';
                                                    } elseif ($bytes >= 1024) {
                                                        $sizeText = number_format($bytes/1024, 1) . ' KB';
                                                    } else {
                                                        $sizeText = $bytes . ' B';
                                                    }
                                                }
                                            @endphp
                                            @if ($url)
                                                <div class="m-2 text-center">
                                                    @if ($ext && in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp']))
                                                        <img src="{{ $url }}" width="150" class="rounded shadow-sm">
                                                        <div class="file-caption small text-muted">{{ $name }}@if($sizeText) — {{ $sizeText }} @endif</div>
                                                    @elseif ($ext && in_array(strtolower($ext), ['mp4','mov','avi']))
                                                        <video width="150" controls>
                                                            <source src="{{ $url }}">
                                                        </video>
                                                        <div class="file-caption small text-muted">{{ $name }}@if($sizeText) — {{ $sizeText }} @endif</div>
                                                    @else
                                                        <a href="{{ $url }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                            <i class="bi bi-file-earmark-text"></i> {{ $name }}
                                                        </a>
                                                        @if($sizeText)
                                                            <div class="file-caption small text-muted">{{ $sizeText }}</div>
                                                        @endif
                                                    @endif
                                                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="deleteExistingAttachment({{ $lesson->id }}, {{ $index }});">
                                                        <i class="bi bi-trash"></i> حذف
                                                    </button>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- زر التحديث -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-save me-2"></i>تحديث الدرس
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
    .file-caption{max-width:150px;margin:4px auto 0}
</style>
@endpush

@push('scripts')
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
                removePlugins: [
                    'CKBox', 'CKFinder', 'EasyImage', 'CloudServices',
                    'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeEditing', 'RealTimeCollaborativeRevisionHistory',
                    'PresenceList', 'Comments', 'TrackChanges', 'TrackChangesData', 'RevisionHistory',
                    'ExportPdf', 'ExportWord', 'AIAssistant', 'Pagination', 'WProofreader', 'DocumentOutline',
                    'TableOfContents', 'FormatPainter', 'Template', 'SlashCommand', 'PasteFromOfficeEnhanced'
                ]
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('file-drop-zone');
    const fileInput = document.getElementById('attachments');
    const previewContainer = document.getElementById('file-preview');
    let selectedFiles = [];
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
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', (e) => { e.preventDefault(); dropZone.classList.remove('dragover'); });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const files = Array.from(e.dataTransfer.files);
        selectedFiles = selectedFiles.concat(files);
        syncInputFiles();
        renderPreviews();
    });
    fileInput.addEventListener('change', (e) => {
        selectedFiles = Array.from(e.target.files);
        renderPreviews();
    });

    function renderPreviews() {
        previewContainer.innerHTML = '';
        selectedFiles.forEach((file, i) => {
            const div = document.createElement('div');
            div.classList.add('m-2', 'text-center');
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-sm btn-outline-danger mb-1';
            remove.innerHTML = '<i class="bi bi-x"></i> إزالة';
            remove.addEventListener('click', () => { removeFileAt(i); });
            const caption = document.createElement('div');
            caption.className = 'file-caption small text-muted';
            caption.textContent = `${file.name} — ${formatSize(file.size)}`;
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                div.appendChild(img);
                div.appendChild(caption);
            } else if (file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                div.appendChild(video);
                div.appendChild(caption);
            } else {
                const icon = document.createElement('div');
                icon.innerHTML = `<i class="bi bi-file-earmark-text fs-1 text-primary"></i><p class="small">${file.name}</p>`;
                div.appendChild(icon);
                div.appendChild(caption);
            }
            div.appendChild(remove);
            previewContainer.appendChild(div);
        });
    }
    function removeFileAt(idx) {
        selectedFiles.splice(idx, 1);
        syncInputFiles();
        renderPreviews();
    }
    function syncInputFiles() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    }
    function formatSize(bytes){
        if(bytes < 1024) return `${bytes} B`;
        if(bytes < 1048576) return `${(bytes/1024).toFixed(1)} KB`;
        return `${(bytes/1048576).toFixed(1)} MB`;
    }

    window.deleteExistingAttachment = function(lessonId, attachmentIndex) {
        if (!confirm('هل تريد حذف هذا المرفق؟')) return;
        const form = document.createElement('form');
        form.method = 'POST';
        const base = `{{ url('/') }}`.replace(/\/$/, '');
        form.action = `${base}/lessons/${lessonId}/attachments/${attachmentIndex}`;
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(tokenInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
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
