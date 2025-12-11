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
                   
                    <!-- فلاتر البحث -->
                    <form method="GET" action="{{ route('questions.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="البحث في الأسئلة..." 
                                       value="{{ request('search') }}">
                            </div>
                            
    
                            <div class="col-md-2">
                                <select name="type" class="form-control">
                                    <option value="">جميع الأنواع</option>
                                    <option value="multiple_choice" {{ request('type') === 'multiple_choice' ? 'selected' : '' }}>اختيار متعدد</option>
                                    <option value="true_false" {{ request('type') === 'true_false' ? 'selected' : '' }}>صح/خطأ</option>
                                    <option value="essay" {{ request('type') === 'essay' ? 'selected' : '' }}>مقالي</option>
                                    <option value="fill_blank" {{ request('type') === 'fill_blank' ? 'selected' : '' }}>املأ الفراغ</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="folder_id" class="form-control">
                                    <option value="">جميع المجلدات</option>
                                    @php
                                        $folderOptions = \App\Models\QuestionBankFolder::orderBy('name')->get();
                                    @endphp
                                    @foreach($folderOptions as $fo)
                                        <option value="{{ $fo->id }}" {{ request('folder_id') == $fo->id ? 'selected' : '' }}>
                                            {{ $fo->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            </div>
                        </div>
                    </form>

                    

                    <!-- جدول الأسئلة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th> السؤال</th>
                                    <th>النوع</th>
                                    {{-- <th>المرحلة</th>
                                    <th>الصف</th> --}}
                                    <th>الصعوبة</th>
                                    <th>النقاط</th>
                                    <th>الحالة</th>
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
                                                        {!! $question->question_text !!}
                                                    </div>
                                                </a>
                                                @if($question->image)
                                                    <div class="mt-1">
                                                        <img src="{{ asset('storage/' . $question->image) }}" alt="صورة السؤال" class="img-thumbnail" style="max-height: 60px;">
                                                    </div>
                                                @endif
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
                                        <td> {{ $question->getTypeLabel() }}</td>
                                        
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
                                        <td>{{ $question->getDiffLevelLabel() }}</td>
                                        <td><span >{{ $question->points }}</span></td>
                                        <td> {{ ($question->is_active) ? 'نشط' : 'ydv ka' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('questions.show', $question) }}" class="btn-action btn-action" style="color: var(--bs-indigo);" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('questions.edit', $question) }}" class="btn-action" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('questions.duplicate', $question) }}" class="btn-action" style="color: var(--bs-yellow);" title="نسخ" >
                                                    <i class="fas fa-copy"></i>
                                                </a>
                                                <span type="button" class="btn-action" 
                                                        onclick="toggleStatus({{ $question->id }})" 
                                                        title="{{ $question->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                                    <i class="fas {{ $question->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                                </span>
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
                                        <td colspan="7" class="text-center">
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
   
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(questionId) {
    fetch(`/questions/${questionId}/toggle-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('حدث خطأ أثناء تغيير حالة السؤال');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ أثناء تغيير حالة السؤال');
    });
}
</script>
@endsection
