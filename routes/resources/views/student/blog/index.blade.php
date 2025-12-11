@extends('student.master')

@section('content')
<section class="blog-two">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape"></div>
                <span class="section-title__tagline">المدونة</span>
            </div>
            <h2 class="">أحدث المقالات</h2>
        </div>

        <div class="row">
            @forelse($blogs as $blog)
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            @if($blog->featured_image)
                                <img src="{{ asset('storage/'.$blog->featured_image) }}" alt="{{ $blog->title }}">
                            @else
                                <img src="{{ asset('assets/images/blog/blog-1-3.jpg') }}" alt="{{ $blog->title }}">
                            @endif
                            <div class="blog-two__date">
                                <span class="icon-calendar"></span>
                                <p>{{ optional($blog->published_at)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <div class="blog-two__meta-box">
                                <ul class="blog-two__meta list-unstyled">
                                    <li>
                                        <a href="{{ route('blog.show', $blog) }}"><span class="icon-tags"></span>مقال</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('blog.show', $blog) }}"><span class="icon-clock"></span>{{ $blog->published_at ? $blog->published_at->diffForHumans() : '' }}</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('blog.show', $blog) }}"><span class="icon-comments"></span>{{ $blog->views_count }} مشاهدة</a>
                                    </li>
                                </ul>
                            </div>
                            <h4 class="blog-two__title"><a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a></h4>
                            <p class="blog-two__text">{{ $blog->excerpt }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">لا توجد مقالات منشورة حالياً.</p>
                </div>
            @endforelse
        </div>

        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $blogs->links() }}
            </div>
        </div>
    </div>
</section>
@endsection