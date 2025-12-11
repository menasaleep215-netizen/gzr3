@extends('layouts.master')

@section('title', 'إدارة بنك الأسئلة')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة بنك الأسئلة: {{ $folder->name }}</h3>
                    <div class="d-flex gap-2">
                        <button type="button" id="openSubFolderModalBtn" class="btn btn-success" data-toggle="modal" data-target="#addSubFolderModal" data-bs-toggle="modal" data-bs-target="#addSubFolderModal">
                            <i class="fas fa-plus"></i> إضافة بنك فرعي
                        </button>
                        <a href="{{ route('questions.create', ['folder_id' => $folder->id, 'from_folder' => 1]) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> إضافة سؤال
                        </a>

                    </div>
                </div>
                
                <div class="card-body">
                    <!-- المجلدات الفرعية (جدول) -->
                    <div class="mb-4">
                        @if($folder->children && $folder->children->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 28%;">الاسم</th>
                                            <!-- <th style="width: 12%;">عدد البنوك </th>
                                            <th style="width: 12%;">عدد الأسئلة</th> -->
                                            <th style="width: 16%;">إجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($folder->children as $child)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('folder-bank-questions.show', $child) }}" >
                                                         <strong>{{ $child->name }}</strong>
                                                    </a>
                                                   
                                                </td>
                                                <!-- <td class="text-muted">{{ $child->description ? Str::limit($child->description, 120) : '—' }}</td> -->
                                                <!-- <td>
                                                    <span class="badge badge-info">{{ $child->children_count ?? $child->children()->count() }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-secondary">{{ $child->questions_count ?? $child->questions()->count() }}</span>
                                                </td> -->
                                                <td>
                                                    <!-- <a href="{{ route('folder-bank-questions.show', $child) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-folder-open"></i> فتح
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-success open-subfolder-modal" data-toggle="modal" data-target="#addSubFolderModal" data-parent-id="{{ $child->id }}" data-parent-name="{{ $child->name }}">
                                                        <i class="fas fa-plus"></i> إضافة فرعي
                                                    </button> -->
                                                    <a href="{{ route('folder-bank-questions.edit', $child) }}" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-edit"></i> تعديل
                                                    </a>
                                                    <a href="{{ route('questions.create', ['folder_id' => $child->id, 'from_folder' => 1]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-plus"></i> إضافة سؤال
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteFolder({{ $child->id }}, '{{ addslashes($child->name) }}')">
                                                        <i class="fas fa-trash"></i> حذف
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted">لا توجد مجلدات فرعية لهذا المجلد.</div>
                        @endif
                    </div>
                    <!-- شجرة مجلدات بنك الأسئلة -->
                   
                    <!-- فلاتر البحث -->
                    <!-- <form method="GET" action="{{ route('questions.index') }}" class="mb-4">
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
                    </form> -->

                    

                    <!-- جدول الأسئلة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th> السؤال</th>
                                    <th>الباركود</th>
                                    {{-- <th>المرحلة</th>
                                    <th>الصف</th> --}}
                                    <!-- <th>الصعوبة</th>
                                    <th>النقاط</th>
                                    <th>الحالة</th> -->
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($questions as $question)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="question-content d-flex align-items-start gap-3">
                                                <div class="flex-grow-1">
                                                    @if(!empty($question->name))
                                                        <div class="fw-bold mb-2">{{ $question->name }}</div>
                                                    @endif
                                                    <a href="{{ route('questions.show', $question) }}" class="d-block">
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
                                            
                                            </div>
                                        </td>
                                        <td>
                                                <div class="p-2 qr-wrapper" style="position:relative;width:130px;height:130px;">
                                                    <div class="qr-code" data-url="{{ route('questions.show', $question) }}" style="width:100%;height:100%;"></div>
                                                    <img src="{{ asset('logo.png') }}" alt="logo" style="position: absolute;
    inset: 0;
    margin: auto;
    width: 33px;
    height: 33px;
    border-radius: 50%;
    box-shadow: 0 0 0 2px #fff;
    margin: 39px 37px 1px 3px;
    background: #fff;">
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
                                        <!-- <td> {{ $question->getTypeLabel() }}</td> -->
                                        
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
                                        <!-- <td>{{ $question->getDiffLevelLabel() }}</td>
                                        <td><span >{{ $question->points }}</span></td>
                                        <td> {{ ($question->is_active) ? 'نشط' : 'ydv ka' }}</td> -->
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('questions.show', $question) }}" class="btn-action btn-action" style="color: var(--bs-indigo);" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('questions.edit', $question) }}" class="btn-action" title="تعديل">
                                                    <i class="fas fa-edit"></i>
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

<!-- Modal: إضافة مجلد فرعي -->
<div class="modal fade" id="addSubFolderModal" tabindex="-1" role="dialog" aria-labelledby="addSubFolderModalLabel" aria-hidden="true">
 <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addSubFolderModalLabel"><i class="fas fa-folder-plus"></i> إضافة مجلد فرعي داخل: <span id="modal-parent-name">{{ $folder->name }}</span></h5>
        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" action="{{ route('folder-bank-questions.store') }}">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="parent_id" id="modal-parent-id" value="{{ $folder->id }}">

          <div class="form-group">
            <label for="subfolder-name">اسم المجلد الفرعي</label>
            <input type="text" class="form-control" id="subfolder-name" name="name" required placeholder="أدخل اسم المجلد">
          </div> <br>

          <div class="form-group">
            <label for="subfolder-description">الوصف (اختياري)</label>
            <textarea class="form-control" id="subfolder-description" name="description" rows="3" placeholder="وصف مختصر"></textarea>
          </div> <br>

          <div class="form-group">
            <label for="subfolder-order">الترتيب (اختياري)</label>
            <input type="number" class="form-control" id="subfolder-order" name="order" min="0" placeholder="يُحسب تلقائيًا إن تركته فارغًا">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
 </div>

@push('styles')
<style>
.folder-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
}
.folder-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    border-color: #d1d5db;
}
.folder-icon {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
}
.folder-meta {
    font-size: 13px;
    color: #6b7280;
}
.folder-badge {
    font-weight: 500;
    border: 1px solid #e5e7eb;
    background-color: #fff;
}
.qr-wrapper{min-width:90px}
</style>
@endpush

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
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

// ضبط المجلد الأب ديناميكياً قبل فتح المودال
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('addSubFolderModal');
    var modalParentIdInput = document.getElementById('modal-parent-id');
    var modalParentNameSpan = document.getElementById('modal-parent-name');

    function openSubFolderModal() {
        if (window.bootstrap && typeof bootstrap.Modal !== 'undefined') {
            var instance = bootstrap.Modal.getOrCreateInstance(modalEl);
            instance.show();
        } else if (typeof $ !== 'undefined' && typeof $('#addSubFolderModal').modal === 'function') {
            $('#addSubFolderModal').modal('show');
        }
    }

    // زر الرأس
    var openBtn = document.getElementById('openSubFolderModalBtn');
    if (openBtn) {
        openBtn.addEventListener('click', function (e) {
            e.preventDefault();
            // يظل الأب الحالي كما هو
            openSubFolderModal();
        });
    }

    // أزرار داخل الجدول (تغيير الأب ديناميكياً ثم فتح)
    var triggers = document.querySelectorAll('.open-subfolder-modal');
    triggers.forEach(function(btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var pid = this.getAttribute('data-parent-id');
            var pname = this.getAttribute('data-parent-name');
            if (modalParentIdInput && pid) modalParentIdInput.value = pid;
            if (modalParentNameSpan && pname) modalParentNameSpan.textContent = pname;
            openSubFolderModal();
        });
    });

    // فتح تلقائي للمودال إذا كان هناك باراميتر add_sub=1
    var params = new URLSearchParams(window.location.search);
    if (params.get('add_sub') === '1') {
        openSubFolderModal();
    }
});
</script>
<script>
// إنشاء أكواد QR لجميع الأسئلة بجانب السؤال
document.addEventListener('DOMContentLoaded', function(){
  var nodes = document.querySelectorAll('.qr-code');
  nodes.forEach(function(n){
    var url = n.getAttribute('data-url');
    if(!url) return;
    try {
      new QRCode(n, { text: url, width: 90, height: 90, correctLevel: QRCode.CorrectLevel.H });
    } catch(e) {}
  });
});
</script>
@endsection
