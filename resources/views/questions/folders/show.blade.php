@extends('layouts.master')

@section('title', 'مجلد: ' . ($folder->name ?? ''))

@section('content')
<div class="container py-4">
  <h1 class="mb-3">مجلد: {{ $folder->name }}</h1>
  @if(!empty($folder->description))
    <p class="text-muted">{{ $folder->description }}</p>
  @endif
يييييييييييييييييييييييييييييييييي
  <div class="card mb-4">
    <div class="card-header">أحدث الأسئلة في هذا المجلد</div>
    <div class="list-group list-group-flush">
      @forelse($folder->questions as $q)
        <a href="{{ route('questions.show', $q->id) }}" class="list-group-item list-group-item-action">
          <div class="d-flex justify-content-between">
            <div>
              <strong>{{ \Illuminate\Support\Str::limit($q->title ?? strip_tags($q->question_text), 80) }}</strong>
              <div class="small text-muted">{{ $q->created_at->diffForHumans() }}</div>
            </div>
            <span class="badge text-bg-secondary">{{ $q->type ?? 'غير محدد' }}</span>
          </div>
        </a>
      @empty
        <div class="list-group-item"><span class="text-muted">لا توجد أسئلة مضافة لهذا المجلد بعد.</span></div>
      @endforelse
    </div>
  </div>

  @if($folder->children && $folder->children->count())
    <div class="card">
      <div class="card-header">المجلدات الفرعية</div>
      <ul class="list-group list-group-flush">
        @foreach($folder->children as $child)
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <a href="{{ route('question-bank-folders.show', $child->id) }}">{{ $child->name }}</a>
            <span class="badge text-bg-light">عمق: {{ $child->depth }}</span>
          </li>
        @endforeach
      </ul>
    </div>
  @endif
</div>
@endsection