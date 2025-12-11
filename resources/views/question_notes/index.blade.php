@extends('layouts.master')
@section('title', 'ملاحظات الأسئلة')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">
            <i class="fas fa-sticky-note me-2"></i>
            ملاحظات الأسئلة
        </h2>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>السؤال</th>
                        <th>الملاحظة</th>
                        @if($teacher)
                        <th>الطالب</th>
                        @endif
                        <th>عدد الردود</th>
                        <th>الحالة</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                        @php($question = $note->question)
                        @php($unread = $unreadNoteIds->contains($note->id))
                        <tr>
                            <td>
                                @if($question)
                                    <div class="fw-semibold mb-1">سؤال #{{ $question->id }}</div>
                                    <div class="question-html" style="max-width: 600px; overflow-x: auto;">
                                        {!! $question->question_text !!}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ \Illuminate\Support\Str::limit(strip_tags($note->content), 120) }}</div>
                            </td>
                            @if($teacher)
                                <td>{{ optional($note->student)->name ?? '—' }}</td>
                            @endif
                            <td>
                                <span class="badge bg-primary">{{ $note->replies_count }}</span>
                            </td>
                            <td>
                                @if($unread)
                                    <span class="badge bg-danger">غير مقروء</span>
                                @else
                                    <span class="badge bg-secondary">مقروء</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('question-notes.show', $note->id) }}" class="btn btn-sm btn-outline-primary">
                                    فتح المحادثة
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $teacher ? 6 : 5 }}" class="text-center text-muted">لا توجد ملاحظات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $notes->links() }}
        </div>
    </div>
    
</div>
@endsection