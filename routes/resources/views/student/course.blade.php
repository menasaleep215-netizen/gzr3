
@extends('student.master')
@section('title', 'الدورات')
@section('content')

       
<!-- Course Grid Start -->
<section class="course-grid" style="position:relative; z-index:1; padding-bottom:4rem">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="course-grid__right">
                    <div class="course-grid__right-content-box">
                        <div class="row">

                            @foreach ($courses as $item)
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">

                                    <div class="courses-two__single">

                                        <!-- Image -->
                                        <div class="courses-two__img-box">
                                            <div class="courses-two__img">
                                                <img src="{{ $item->image ? $item->image_url : asset('assets/images/resources/course-list-img-1.jpg') }}" alt="{{ $item->name }}">
                                            </div>

                                            <div class="courses-two__heart">
                                                <a href="{{ route('course.details', ['id' => $item->id]) }}">
                                                    <span class="icon-heart"></span>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Content -->
                                        <div class="courses-two__content">

                                            <!-- Price + Reviews -->
                                            <div class="courses-two__doller-and-review">
                                                <div class="courses-two__doller">
                                                    <p>{{ $item->price }} ر . س</p>
                                                </div>
                                                <div class="courses-two__review">
                                                    <p>
                                                        <i class="icon-star"></i> 
                                                        4.5 <span>(129 Reviews)</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <h3 class="courses-two__title">
                                                <a href="{{ route('course.details', ['id' => $item->id]) }}">
                                                    {{ $item->name }}
                                                </a>
                                            </h3>

                                            <!-- Button -->
                                            <div class="courses-two__btn-and-client-box">
                                                <div class="courses-two__btn-box">
                                                    <a href="{{ route('course.details', ['id' => $item->id]) }}" class="thm-btn-two">
                                                        <span>تابع الدورة</span>
                                                        <i class="icon-angles-right"></i>
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- Meta -->
                                            <ul class="courses-two__meta list-unstyled">

                                                <li>
                                                    <div class="icon">
                                                        <span class="icon-chart-simple"></span>
                                                    </div>
                                                    <p>
                                                        {{ $item->hours_count ? 'عدد الساعات: ' . $item->hours_count : 'مدة الدورة غير محددة' }}
                                                    </p>
                                                </li>

                                                <li>
                                                    <div class="icon">
                                                        <span class="icon-book"></span>
                                                    </div>
                                                    <p>{{ $item->lessons_count ?? 0 }} درس</p>
                                                </li>

                                                <li>
                                                    <div class="icon">
                                                        <span class="icon-clock"></span>
                                                    </div>
                                                    <p>
                                                        @if(isset($item->approved_subscriptions_count))
                                                            {{ $item->approved_subscriptions_count }} طالب
                                                        @elseif(isset($item->students_count))
                                                            {{ $item->students_count }} طالب
                                                        @else
                                                            طلاب مسجلون
                                                        @endif
                                                    </p>
                                                </li>

                                            </ul>
                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Course Grid End -->









@endsection