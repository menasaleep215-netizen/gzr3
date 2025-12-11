@php($title = $course->name)
@extends('layouts.master')

@section('title', $title)

@section('content')
    <div class="container-fluid">
        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card mb-4 bank-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-layer-group text-secondary"></i>
                    <h5 class="mb-0">مجلدات الدورة</h5>
                </div>
                <a href="{{ route('courses.folders.create', $course) }}" class="btn btn-sm btn-add">
                    <i class="fas fa-folder-plus"></i> إضافة مجلد جديد
                </a>
            </div>

            <div class="card-body">
                <div class="toolbar p-3 mb-3 rounded">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-8">
                            <label class="form-label mb-1">البحث</label>
                            <input id="searchInput" type="text" class="form-control" placeholder="ابحث في أسماء المجلدات..." />
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button id="applyFilter" class="btn btn-primary"><i class="fas fa-search"></i> بحث</button>
                        </div>
                    </div>
                </div>

                <div id="folderList" class="d-flex flex-column gap-2">
                    @foreach($folders as $folder)
                        @php($rootQuestions = $folder->lessons->sum('questions_count'))
                        <div class="folder-item" data-depth="0" data-name="{{ Str::lower($folder->name) }}">
                            <div class="row align-items-center">
                                <div class="col-auto actions order-1">
                                    <form method="POST" action="{{ route('courses.folders.destroy', [$course, $folder]) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المجلد؟');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn danger" title="حذف"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <a href="{{ route('courses.folders.edit', [$course, $folder]) }}" class="icon-btn" title="تعديل"><i class="fas fa-edit"></i></a>
                    <a href="{{ route('folder-bank-questions.index') }}" class="icon-btn" title="إنشاء سؤال في بنك الأسئلة"><i class="fas fa-question-circle"></i></a>
                    <a href="{{ route('courses.folders.questions', [$course->id, $folder->id]) }}" class="icon-btn" title="أسئلة المجلد"><i class="fas fa-list-check"></i></a>
                                    <a href="{{ route('lessons.create', ['folder_id' => $folder->id]) }}" class="icon-btn" title="إضافة درس"><i class="fas fa-plus"></i></a>
                                    <a href="{{ route('lessons.create', ['folder_id' => $folder->id, 'is_quiz' => 1]) }}" class="icon-btn" title="إضافة اختبار"><i class="fas fa-file-alt"></i></a>
                                    <a href="{{ route('courses.folders.edit', [$course, $folder]) }}" class="icon-btn" title="عرض"><i class="fas fa-eye"></i></a>
                                </div>
                                <div class="col order-3 text-end">
                                    <div class="name-box" role="button" data-bs-toggle="collapse" data-bs-target="#children-{{ $folder->id }}" aria-expanded="false" aria-controls="children-{{ $folder->id }}">
                                        <i class="fas fa-folder me-2 text-secondary"></i>
                                        <span class="fw-bold">{{ $folder->name }}</span>
                                    </div>
                                </div>
                                <div class="col-auto order-2">
                                    @if($rootQuestions > 0)
                                        <span class="badge rounded-pill bg-light text-dark border">{{ $rootQuestions }} سؤال</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="children-{{ $folder->id }}" class="collapse mt-2">
                            <!-- عرض الأسئلة التابعة لدروس هذا المجلد -->
                            @if($folder->lessons->count())
                                <div class="mb-2">
                                    <h6 class="mb-2">أسئلة دروس هذا الفصل</h6>
                                    @foreach($folder->lessons as $lesson)
                                        <div class="border rounded p-2 mb-2" style="background:#f8fafc">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="fw-bold">{{ $lesson->title }}</div>
                                                <div class="d-flex gap-2">
                                                    <form method="POST" action="{{ route('lessons.destroy', $lesson->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس؟');" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف الدرس">
                                                            <i class="fas fa-trash"></i> حذف
                                                        </button>
                                                    </form>
                                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('lessons.edit', $lesson) }}" title="تعديل الدرس">
                                                        <i class="fas fa-edit"></i> تعديل 
                                                    </a>

                                                    <a class="btn btn-sm btn-outline-dark" href="{{ route('courses.lessons.preview', [$course->id, $lesson->id]) }}" title="معاينة الدرس بدون تسجيل كطالب">
                                                        <i class="fas fa-eye"></i> معاينة 
                                                    </a>
                                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('lessons.questions', $lesson->id) }}"> الأسئلة ({{ $lesson->questions_count }} سؤال)</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted">لا توجد دروس في هذا الفصل.</div>
                            @endif

                            @if($folder->children->count())
                                <div class="accordion accordion-flush" id="subAccordion-{{ $folder->id }}">
                                    @foreach($folder->children as $child)
                                        @php($childQuestions = $child->lessons->sum('questions_count'))
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="subHeading-{{ $child->id }}">
                                                <button class="accordion-button collapsed p-0" type="button" data-bs-toggle="collapse" data-bs-target="#subCollapse-{{ $child->id }}" aria-expanded="false" aria-controls="subCollapse-{{ $child->id }}">
                                                    <div class="child-row w-100" data-name="{{ Str::lower($child->name) }}">
                                                        <div class="row align-items-center m-0 p-2">
                                                            <div class="col-auto actions order-1">
                                                                <form method="POST" action="{{ route('courses.folders.destroy', [$course, $child]) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المجلد؟');" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="icon-btn danger" title="حذف"><i class="fas fa-trash"></i></button>
                                                                </form>
                                                                <a href="{{ route('courses.folders.edit', [$course, $child]) }}" class="icon-btn" title="تعديل"><i class="fas fa-edit"></i></a>
                            <a href="{{ route('folder-bank-questions.index') }}" class="icon-btn" title="إنشاء سؤال في بنك الأسئلة"><i class="fas fa-question-circle"></i></a>
                            <a href="{{ route('courses.folders.questions', [$course->id, $child->id]) }}" class="icon-btn" title="أسئلة المجلد"><i class="fas fa-list-check"></i></a>
                                                                <a href="{{ route('lessons.create', ['folder_id' => $child->id]) }}" class="icon-btn" title="إضافة درس"><i class="fas fa-plus"></i></a>
                                                                <a href="{{ route('lessons.create', ['folder_id' => $child->id, 'is_quiz' => 1]) }}" class="icon-btn" title="إضافة اختبار"><i class="fas fa-file-alt"></i></a>
                                                                <a href="{{ route('courses.folders.edit', [$course, $child]) }}" class="icon-btn" title="عرض"><i class="fas fa-eye"></i></a>
                                                            </div>
                                                            <div class="col order-3 text-end">
                                                                <div class="name-box">
                                                                    <i class="fas fa-folder-open me-2 text-secondary"></i>
                                                                    <span class="fw-bold">{{ $child->name }}</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-auto order-2">
                                                                @if($childQuestions > 0)
                                                                    <span class="badge rounded-pill bg-light text-dark border">{{ $childQuestions }} سؤال</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="subCollapse-{{ $child->id }}" class="accordion-collapse collapse" aria-labelledby="subHeading-{{ $child->id }}" data-bs-parent="#subAccordion-{{ $folder->id }}">
                                                <div class="accordion-body py-2">
                                                    @if($child->lessons->count())
                                                        @foreach($child->lessons as $lesson)
                                                            <div class="border rounded p-2 mb-2" style="background:#f8fafc">
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <div class="fw-bold">{{ $lesson->title }}</div>
                                                                <div class="d-flex gap-2">
                                                                    <form method="POST" action="{{ route('lessons.destroy', $lesson->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس؟');" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف الدرس">
                                                                            <i class="fas fa-trash"></i> حذف
                                                                        </button>
                                                                    </form>
                                                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('lessons.edit', $lesson) }}" title="تعديل الدرس">
                                                                        <i class="fas fa-edit"></i> تعديل الدرس
                                                                    </a>
                                                                    <a class="btn btn-sm btn-outline-info" href="{{ route('courses.lessons.show', [$course->id, $lesson->id]) }}" title="معاينة الدرس كطالب">
                                                                        <i class="fas fa-eye"></i> معاينة الدرس كطالب
                                                                    </a>
                                                                    <a class="btn btn-sm btn-outline-dark" href="{{ route('courses.lessons.preview', [$course->id, $lesson->id]) }}" title="معاينة الدرس بدون تسجيل كطالب">
                                                                        <i class="fas fa-eye"></i> معاينة كمدرس
                                                                    </a>
                                                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('lessons.questions', $lesson->id) }}">إدارة الأسئلة ({{ $lesson->questions_count }} سؤال)</a>
                                                                </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="text-muted">لا توجد دروس في هذا الفصل الفرعي.</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <style>
        .bank-card { border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); }
        .toolbar { background: #f8fafc; border: 1px solid #e9ecef; }
        .btn-add { background: #5f6af8; color: #fff; border-radius: 10px; box-shadow: 0 6px 16px rgba(95,106,248,0.3); }
        .btn-add:hover { color: #fff; filter: brightness(0.95); }
        .folder-item { background: #e9f0f3; border-radius: 10px; padding: 10px; border: 1px solid #d7dee2; }
        .folder-item.child { background: #eef3f6; }
        .child-row { background: #eef3f6; border: 1px solid #d7dee2; border-radius: 10px; }
        .name-box { background: #dde4e9; border: 1px solid #cfd6db; border-radius: 8px; padding: 8px 12px; }
        .actions .icon-btn { background: #ffffff; color: #6c757d; border: 1px solid #dee2e6; width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; margin-inline-start: 6px; box-shadow: 0 3px 8px rgba(0,0,0,0.08); }
        .actions .icon-btn:hover { background: #f1f3f5; color: #343a40; }
        .actions .icon-btn.danger { color: #dc3545; }
        .accordion-button { background: transparent; box-shadow: none; }
        .accordion-button::after { display: none; }
    </style>

    <script>
        (function() {
            const input = document.getElementById('searchInput');
            const apply = document.getElementById('applyFilter');

            function applyFilters() {
                const q = (input.value || '').trim().toLowerCase();
                document.querySelectorAll('#folderList [data-name]').forEach(el => {
                    const name = el.getAttribute('data-name');
                    const matchName = q === '' || (name && name.indexOf(q) !== -1);
                    el.style.display = matchName ? '' : 'none';
                });
            }
            apply.addEventListener('click', applyFilters);
            input.addEventListener('input', applyFilters);
        })();
    </script>
@endsection