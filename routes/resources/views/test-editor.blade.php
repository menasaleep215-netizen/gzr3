@extends('layouts.master')

@section('title', 'اختبار المحرر')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>اختبار محرر CKEditor</h4>
                </div>
                <div class="card-body">
                    <form>
                        <div class="form-group">
                            <label for="content">المحتوى</label>
                            <textarea class="form-control" id="content" name="content" rows="8">مرحباً بك في المحرر!</textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    console.log('بدء تحميل صفحة الاختبار...');
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('تم تحميل الصفحة بالكامل');
        
        // التحقق من وجود العنصر
        const contentElement = document.querySelector('#content');
        console.log('عنصر المحرر:', contentElement);
        
        if (!contentElement) {
            console.error('لم يتم العثور على عنصر المحرر #content');
            return;
        }

        // التحقق من وجود CKEditor
        if (typeof ClassicEditor === 'undefined') {
            console.error('مكتبة CKEditor غير محملة');
            return;
        }
        
        console.log('بدء تحميل CKEditor...');

        // تكوين محرر CKEditor
        ClassicEditor
            .create(contentElement, {
                language: 'ar',
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'fontSize', 'fontColor', '|',
                        'numberedList', 'bulletedList', '|',
                        'link', 'imageUpload', '|',
                        'undo', 'redo'
                    ]
                }
            })
            .then(editor => {
                console.log('تم تحميل CKEditor بنجاح!', editor);
                window.editor = editor;
            })
            .catch(error => {
                console.error('خطأ في تحميل المحرر:', error);
            });
    });
</script>
@endpush