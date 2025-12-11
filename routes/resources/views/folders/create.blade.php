@php($title = 'إنشاء فصل جديد للدورة: ' . $course->name)
@extends('layouts.master')

@section('title', $title)

@section('content')
    <div class="container-fluid">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">{{ $title }}</h5>
                <a href="{{ route('courses.folders.index', $course) }}" class="btn btn-sm btn-secondary">رجوع إلى الفصلات</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('courses.folders.store', $course) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">اسم الفصل</label>
                            <input type="text" name="name" class="form-control" required />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الفصل الأب (اختياري)</label>
                            <select name="parent_id" class="form-select">
                                <option value="">— لا يوجد —</option>
                                @foreach($parentFolders as $f)
                                    <option value="{{ $f->id }}" {{ request('parent_id') == $f->id ? 'selected' : '' }}>{{ str_repeat('—', $f->depth) }} {{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الترتيب</label>
                            <input type="number" name="order" class="form-control" value="0" min="0" />
                        </div>
                        <div class="col-12">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">إنشاء</button>
                        <a href="{{ route('courses.folders.index', $course) }}" class="btn btn-outline-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection