@extends('student.master')

@section('content')
<section class="blog-details">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="blog-details__main">
                    <div class="blog-details__img">
                        @if($blog->featured_image)
                            @php($imgPath = $blog->featured_image)
                            @php($hasRoute = \Illuminate\Support\Facades\Route::has('storage.show'))
                            <img src="{{ $hasRoute ? route('storage.show', ['path' => $imgPath]) : asset('storage/'.$imgPath) }}" alt="{{ $blog->title }}" class="img-fluid">
                        @endif
                    </div>
                    <div class="blog-details__content">
                        <ul class="blog-details__meta list-unstyled">
                            <li><span class="icon-calendar"></span> {{ optional($blog->published_at)->format('d M Y') }}</li>
                            <li><span class="icon-user"></span> {{ optional($blog->author)->name ?? 'مدوّن' }}</li>
                            <li><span class="icon-eye"></span> {{ $blog->views_count }} مشاهدة</li>
                        </ul>
                        <h3 class="blog-details__title">{{ $blog->title }}</h3>
                        <div class="blog-details__text">
                            {!! $blog->content !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar__single">
                        <h3 class="sidebar__title">آخر المقالات</h3>
                        <ul class="list-unstyled">
                            @foreach(\App\Models\Blog::published()->orderBy('published_at','desc')->take(5)->get() as $recent)
                                <li><a href="{{ route('blog.show', $recent) }}">{{ $recent->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
