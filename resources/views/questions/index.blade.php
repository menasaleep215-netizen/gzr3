@extends('layouts.master')

@section('title', 'إدارة بنك الأسئلة')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة بنك الأسئلة</h3>
                    <a href="{{ route('folder-bank-questions.index') }}" class="btn btn-primary">
                        <i class="fas fa-folder"></i> اختر مجلدًا لإضافة سؤال
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- شجرة مجلدات بنك الأسئلة -->
                    <div class="row mb-4">

                        <script>
                        // بناء شجرة بسيطة قابلة للطي من JSON عبر API
                        document.addEventListener('DOMContentLoaded', function() {
                            fetch('/api/question-bank/folders')
                                .then(r => r.json())
                                .then(data => {
                                    const container = document.getElementById('qb-folder-tree');
                                    function renderNode(node) {
                                        const li = document.createElement('li');
                                        li.className = 'mb-1';
                                        const toggle = document.createElement('span');
                                        toggle.style.cursor = 'pointer';
                                        toggle.innerHTML = `<i class="fas fa-folder"></i> ${node.name}`;
                                        const actions = document.createElement('span');
                                        actions.className = 'ml-2';
                                        actions.innerHTML = `<a href="{{ route('questions.index') }}?${new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), folder_id: ''}).toString()}" class="badge badge-info">تصفية</a>`;
                                        // عند النقر على تصفية نمرر folder_id
                                        actions.querySelector('a').href = `{{ route('questions.index') }}?${new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), folder_id: node.id}).toString()}`;
                                        // زر تعيين parent عند إضافة مجلد
                                        const setParent = document.createElement('button');
                                        setParent.type = 'button';
                                        setParent.className = 'btn btn-sm btn-light ml-2';
                                        setParent.textContent = 'كمجلد أب';
                                        setParent.addEventListener('click', () => {
                                            document.getElementById('newFolderParentId').value = node.id;
                                            alert('سيتم إضافة المجلد الجديد داخل: ' + node.name);
                                        });
                                        actions.appendChild(setParent);

                                        const childrenContainer = document.createElement('ul');
                                        childrenContainer.style.listStyle = 'none';
                                        childrenContainer.style.paddingLeft = '18px';
                                        childrenContainer.style.display = 'none';

                                        toggle.addEventListener('click', () => {
                                            const visible = childrenContainer.style.display === 'block';
                                            childrenContainer.style.display = visible ? 'none' : 'block';
                                        });

                                        li.appendChild(toggle);
                                        li.appendChild(actions);
                                        li.appendChild(childrenContainer);
                                        if (node.children && node.children.length) {
                                            node.children.forEach(child => {
                                                childrenContainer.appendChild(renderNode(child));
                                            });
                                        }
                                        return li;
                                    }
                                    const rootUl = document.createElement('ul');
                                    rootUl.style.listStyle = 'none';
                                    rootUl.style.paddingLeft = '0';
                                    data.forEach(node => rootUl.appendChild(renderNode(node)));
                                    container.appendChild(rootUl);
                                });
                        });
                        </script>
                    </div>
             
                    

                    <!-- جدول الأسئلة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th> السؤال</th>
                                    <th>النوع</th>
                                    <th>الدورة</th>
                                    <!-- <th>المرحلة</th> -->
                                    <!-- <th>الصعوبة</th>
                                    <th>النقاط</th> -->
                                    <!-- <th>الحالة</th> -->
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($questions as $question)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="question-content">
                                                <a href="{{ route('questions.show', $question) }}" class="fw-bold d-block mb-1">
                                                    <div class="p-2 bg-light rounded border">
                                                        <span class="badge badge-info" style="margin-bottom: 5px; display: block;">{{ $question->name }}</span>
                                                        {!! $question->question_text !!}
                                                    </div>
                                                </a>
                                            </div>
                                        </td>
                                        {{-- <td>
                                            <div>
                                                <strong>{{ Str::limit($question->question_text, 60) }}</strong>
                                                @if($question->question_text_en)
                                                    <br><small class="text-muted">{{ Str::limit($question->question_text_en, 60) }}</small>
                                                @endif
                                                @if($question->image)
                                                    <br><small class="text-info"><i class="fas fa-image"></i> صورة</small>
                                                @endif
                                            </div>
                                        </td> --}}
                                        <td>
                                            <span class="badge rounded-pill text-bg-info" style="font-size: 0.85rem;">
                                                {{ $question->getTypeLabel() }}
                                            </span> <br>
                                            <span class="badge rounded-pill {{ $question->is_active ? 'text-bg-success' : 'text-bg-secondary' }}"
                                                  style="cursor: pointer;"
                                                  onclick="toggleStatus({{ $question->id }})">
                                                {{ $question->is_active ? 'نشط' : 'غير نشط' }}
                                            </span> <br>
                                            <span class="badge rounded-pill text-bg-{{ $question->difficulty_level === 'easy' ? 'success' : ($question->difficulty_level === 'medium' ? 'warning' : ($question->difficulty_level === 'hard' ? 'danger' : 'secondary')) }}" style="font-size: 0.85rem;">
                                                {{ \App\Models\Question::getDifficultyLevels()[$question->difficulty_level] ?? $question->difficulty_level }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ optional(optional($question->lesson)->course)->name ?? '-' }}
                                        </td>
                                        
                                        {{-- <td>
                                            @if($question->educationalStage)
                                                <span class="badge badge-info">{{ $question->educationalStage->name }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($question->schoolClass)
                                                {{ $question->schoolClass->name }}
                                            @endif
                                        </td> --}}

                                        <!-- <td><span >{{ $question->points }}</span></td> -->

                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('questions.show', $question) }}" class="btn-action btn-action" style="color: var(--bs-indigo);" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('questions.edit', $question) }}" class="btn-action" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                            
                                                
                                                <form action="{{ route('questions.destroy', $question) }}" method="POST" style="display: inline;" 
                                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا السؤال؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action" style="background: transparent; border: none; color : red" title="حذف">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">لا توجد أسئلة</h5>
                                                <p class="text-muted">لم يتم العثور على أي أسئلة. يمكنك إنشاء سؤال عبر اختيار مجلد.</p>
                                                <a href="{{ route('folder-bank-questions.index') }}" class="btn btn-primary">
                                                    <i class="fas fa-folder"></i> الذهاب لمجلدات بنك الأسئلة
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($questions->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $questions->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(questionId) {
    fetch(`/questions/${questionId}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.success) {
            location.reload();
        } else {
            // إذا عاد رد غير JSON (مثلاً Redirect)، نعيد تحميل الصفحة أيضًا
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // في حال الخطأ، نعيد تحميل الصفحة كحل بديل
        location.reload();
    });
}
</script>
@endsection
