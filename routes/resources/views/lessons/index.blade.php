@extends('layouts.master')
@section('title', 'إدارة الدروس')
@section('content')
<div class="container-fluid">
    <div class="row">
         <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة الدروس</h3>
                    <a href="{{ route('lessons.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة درس جديد
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- فلاتر البحث -->
          
                    <!-- جدول الدروس -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>عنوان الدرس</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $lesson)
                                    <tr>
                                        <td>{{ $lesson->order }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $lesson->title }}</strong>
                                                {{-- @if($lesson->title_en)
                                                    <br><small class="text-muted">{{ $lesson->title_en }}</small>
                                                @endif
                                                @if($lesson->video_url)
                                                    <br><small class="text-info"><i class="fas fa-video"></i> فيديو</small>
                                                @endif
                                                @if($lesson->attachments && count($lesson->attachments) > 0)
                                                    <br><small class="text-success"><i class="fas fa-paperclip"></i> {{ count($lesson->attachments) }} مرفق</small>
                                                @endif --}}
                                            </div>
                                        </td>

                                        <td>
                                            @if($lesson->duration)
                                                {{ $lesson->formatted_duration }}
                                            @else
                                                -
                                            @endif
                                        </td>
                      
                                        <td>
                                            <div>
                                                <form action="{{ route('lessons.toggle-publish', $lesson) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm {{ $lesson->is_published ? 'btn-success' : 'btn-warning' }}">
                                                        {{ $lesson->is_published ? 'منشور' : 'مسودة' }}
                                                    </button>
                                                </form>
                                                @if($lesson->is_free)
                                                    <br><span class="badge badge-info mt-1">مجاني</span>
                                                @endif
                                            </div>
                                        </td>

                                <td>
                                    <div class="" style="width: 180px">
                                        <a class="btn-action" style="color: #233446" href="{{ route('lessons.show', $lesson->id) }}" title="عرض">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a class="btn-action" href="{{ route('lessons.edit', $lesson->id) }}" title="تعديل">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                        <a class="btn-action" style="color: #28a745" href="{{ route('lessons.questions', $lesson->id) }}" title="إدارة الأسئلة">
                                            <i class="fa-regular fa-circle-question"></i>
                                        </a>
                                        <a class="btn-action" style="color:#ff3e1d" href="javascript:void(0);" onclick="confirmDelete('{{ $lesson->id }}')" title="حذف">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                
                                    <form id="delete-form-{{ $lesson->id }}" 
                                          action="{{ route('lessons.destroy', $lesson->id) }}" 
                                          method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">لا توجد دروس</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- الترقيم -->
                    <div class="d-flex justify-content-center">
                        {{ $lessons->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // تأكيد الحذف
    function confirmDelete(lessonId) {
        if (confirm('هل أنت متأكد من حذف هذا الدرس؟')) {
            document.getElementById('delete-form-' + lessonId).submit();
        }
    }
</script>
@endpush
