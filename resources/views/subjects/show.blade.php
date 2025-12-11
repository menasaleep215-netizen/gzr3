@extends('layouts.master')

@section('title', 'تفاصيل المادة: ' . $subject->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- معلومات المادة -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">معلومات المادة</h3>
                    <div class="card-tools">
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Subject Image -->
                    @if($subject->image)
                        <div class="text-center mb-3">
                            <img src="{{ $subject->image_url }}" alt="{{ $subject->name }}" class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: cover;">
                        </div>
                    @endif

                    <!-- Subject Intro Video -->
                    @if($subject->video_url)
                        @php
                            $url = $subject->video_url;
                            $embed = null;
                            if (str_contains($url, 'youtu.be/')) {
                                $videoId = trim(parse_url($url, PHP_URL_PATH), '/');
                                $embed = 'https://www.youtube.com/embed/' . $videoId;
                            } elseif (str_contains($url, 'youtube.com/watch')) {
                                parse_str(parse_url($url, PHP_URL_QUERY), $query);
                                if (!empty($query['v'])) {
                                    $embed = 'https://www.youtube.com/embed/' . $query['v'];
                                }
                            }
                        @endphp
                        <div class="mb-3">
                            <label class="d-block font-weight-bold mb-2">الفيديو التعريفي</label>
                            @if($embed)
                                <div class="embed-responsive embed-responsive-16by9">
                                    <iframe class="embed-responsive-item" src="{{ $embed }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            @else
                                @php $isVideoFile = preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url); @endphp
                                @if($isVideoFile)
                                    <video controls style="width:100%;height:auto;" controlsList="nodownload" oncontextmenu="return false;">
                                        <source src="{{ $url }}" type="video/mp4">
                                        متصفحك لا يدعم عرض الفيديو
                                    </video>
                                @else
                                    <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-video"></i> مشاهدة الفيديو
                                    </a>
                                @endif
                            @endif
                        </div>
                    @endif
                    
                    <div class="text-center mb-3">
                        @if($subject->color)
                            <div class="mb-2">
                                <span class="badge" style="background-color: {{ $subject->color }}; width: 50px; height: 50px; border-radius: 50%; display: inline-block;">
                                    @if($subject->icon)
                                        <i class="{{ $subject->icon }} text-white" style="font-size: 24px; line-height: 50px;"></i>
                                    @endif
                                </span>
                            </div>
                        @endif
                        <h4>{{ $subject->name }}</h4>
                        @if($subject->name_en)
                            <p class="text-muted">{{ $subject->name_en }}</p>
                        @endif
                        
                        <!-- Price -->
                        <div class="mb-2">
                            <span class="h5 text-success fw-bold">{{ $subject->formatted_price }}</span>
                        </div>
                        
                        <!-- Level Badge -->
                        @if($subject->level)
                            <span class="badge bg-{{ $subject->level_color }} mb-2">{{ $subject->level }}</span>
                        @endif
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td><strong>كود المادة:</strong></td>
                            <td><span class="badge badge-info">{{ $subject->code }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>الساعات المعتمدة:</strong></td>
                            <td>{{ $subject->credit_hours }}</td>
                        </tr>
                        <tr>
                            <td><strong>مدة الدورة:</strong></td>
                            <td>{{ $subject->formatted_hours }}</td>
                        </tr>
                        <tr>
                            <td><strong>الترتيب:</strong></td>
                            <td>{{ $subject->order }}</td>
                        </tr>
                        <tr>
                            <td><strong>الحالة:</strong></td>
                            <td>
                                <span class="badge {{ $subject->is_active ? 'badge-success' : 'badge-warning' }}">
                                    {{ $subject->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>عدد الدروس:</strong></td>
                            <td>
                                <span class="badge badge-secondary">{{ $subject->lessons_count }}</span>
                                <small class="text-muted">({{ $subject->published_lessons_count }} منشور)</small>
                            </td>
                        </tr>
                    </table>

                    @if($subject->description)
                        <div class="mt-3">
                            <strong>الوصف:</strong>
                            <p class="mt-2">{{ $subject->description }}</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('subjects.index') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-arrow-left"></i> العودة للقائمة
                            </a>
                        </div>
                        <div class="col-6">
                            <form action="{{ route('subjects.toggle-status', $subject) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $subject->is_active ? 'btn-warning' : 'btn-success' }} btn-block">
                                    <i class="fas fa-toggle-{{ $subject->is_active ? 'off' : 'on' }}"></i>
                                    {{ $subject->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- دروس المادة -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">دروس المادة ({{ $subject->lessons->count() }})</h3>
                    <div class="card-tools">
                        <a href="{{ route('lessons.create', ['subject_id' => $subject->id]) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> إضافة درس جديد
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($subject->lessons->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>عنوان الدرس</th>
                                        <th>المرحلة</th>
                                        <th>الصف</th>
                                        <th>المعلم</th>
                                        <th>المدة</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subject->lessons as $lesson)
                                        <tr>
                                            <td>{{ $lesson->order }}</td>
                                            <td>
                                                <div>
                                                    <strong>{{ $lesson->title }}</strong>
                                                    @if($lesson->title_en)
                                                        <br><small class="text-muted">{{ $lesson->title_en }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($lesson->educationalStage)
                                                    <span class="badge badge-info">{{ $lesson->educationalStage->name }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($lesson->schoolClass)
                                                    <span class="badge badge-secondary">{{ $lesson->schoolClass->name }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($lesson->teacher)
                                                    {{ $lesson->teacher->name }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($lesson->duration)
                                                    {{ $lesson->formatted_duration }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $lesson->is_published ? 'badge-success' : 'badge-warning' }}">
                                                    {{ $lesson->is_published ? 'منشور' : 'مسودة' }}
                                                </span>
                                                @if($lesson->is_free)
                                                    <span class="badge badge-info">مجاني</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('lessons.toggle-publish', $lesson) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm {{ $lesson->is_published ? 'btn-secondary' : 'btn-success' }}">
                                                            <i class="fas fa-{{ $lesson->is_published ? 'eye-slash' : 'eye' }}"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد دروس لهذه المادة بعد</h5>
                            <p class="text-muted">ابدأ بإضافة الدروس لهذه المادة</p>
                            <a href="{{ route('lessons.create', ['subject_id' => $subject->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> إضافة أول درس
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-book"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">إجمالي الدروس</span>
                    <span class="info-box-number">{{ $subject->lessons_count }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-eye"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">الدروس المنشورة</span>
                    <span class="info-box-number">{{ $subject->published_lessons_count }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">الساعات المعتمدة</span>
                    <span class="info-box-number">{{ $subject->credit_hours }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-{{ $subject->is_active ? 'success' : 'danger' }}"><i class="fas fa-toggle-{{ $subject->is_active ? 'on' : 'off' }}"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">الحالة</span>
                    <span class="info-box-number">{{ $subject->is_active ? 'نشط' : 'غير نشط' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection