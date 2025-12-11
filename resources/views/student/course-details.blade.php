@extends('student.master')
@section('title', 'تفاصيل الماده')
@section('content')

<body class="custom-cursor">

  



    <div class="page-wrapper">
    






        <!--Course Details Start-->
        <section class="course-details">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <style>
                    }
.faq-one-accrodion .accrodion {
    border-radius: 12px;
}
                    .lesson-breadcrumb {
                        background: #f8f9fa;
                        padding: 12px 16px;
                        border-radius: 12px;
                        border: 1px solid #e9ecef;
                    }
                    .lesson-breadcrumb__list {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 8px;
                        margin: 0;
                        padding: 0;
                        list-style: none;
                    }
                    .lesson-breadcrumb__item a,
                    .lesson-breadcrumb__item span {
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        padding: 6px 10px;
                        border-radius: 10px;
                        color: #333;
                        text-decoration: none;
                        font-weight: 500;
                    }
                    .lesson-breadcrumb__item a:hover {
                        border-color: #cfd4da;
                        background: #fefefe;
                    }
              
                    .lesson-breadcrumb__separator i {
                        color: #b0b6bb;
                    }
                    .lesson-breadcrumb__icon {
                        color: #667eea;
                    }
                </style>

                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="course-details__left">
                            <div class="course-details__img" style="position:relative">
                                @if($course && $course->image)
                                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}">
                                @else
                                    <img src="{{ asset('assets/images/resources/course-details-img-1.jpg') }}" alt="صورة الدورة">
                                @endif
                                @if($course && $course->video_url)
                                    @php
                                        $raw = trim($course->video_url);
                                        $host = parse_url($raw, PHP_URL_HOST) ?? '';
                                        $path = parse_url($raw, PHP_URL_PATH) ?? '';
                                        $query = parse_url($raw, PHP_URL_QUERY) ?? '';
                                        $embedHtml = '';
                                        if ($host && strpos($host, 'youtu.be') !== false) {
                                            $vid = ltrim($path, '/');
                                            if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe width="100%" height="420" src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>'; }
                                        } elseif ($host && strpos($host, 'youtube.com') !== false) {
                                            parse_str($query, $q);
                                            $vid = $q['v'] ?? '';
                                            if ($vid) { $src = 'https://www.youtube.com/embed/' . $vid; $embedHtml = '<iframe width="100%" height="420" src="' . e($src) . '" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>'; }
                                        } elseif ($host && strpos($host, 'vimeo.com') !== false) {
                                            $segments = explode('/', trim($path, '/'));
                                            $vid = !empty($segments) ? end($segments) : '';
                                            if ($vid && preg_match('/^[0-9]+$/', $vid)) { $src = 'https://player.vimeo.com/video/' . $vid . '?dnt=1&title=0&byline=0&portrait=0'; $embedHtml = '<iframe width="100%" height="420" src="' . e($src) . '" title="Vimeo video" allow="autoplay; fullscreen; picture-in-picture; clipboard-write" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>'; }
                                        } elseif (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $raw)) {
                                            $embedHtml = '<video controls style="width:100%;max-height:420px"><source src="' . e($raw) . '"></video>';
                                        } elseif (stripos($raw, '<iframe') !== false) {
                                            $embedHtml = $raw;
                                        }
                                    @endphp
                                    @if($embedHtml)
                                        <div class="mb-3">{!! $embedHtml !!}</div>
                                    @endif
                                @endif
                            </div>
                            <div class="course-details__content">
        
                                <h3 class="course-details__title">{{ $course->name ?? 'اسم الدورة' }}</h3>
                                <div class="course-details__client-and-ratting-box">
                                    {{-- <div class="course-details__client-box">
                                        <div class="course-details__client-img">
                                            <img src="assets/images/resources/course-details-client-img-1.jpg" alt="">
                                        </div>
                                        <div class="course-details__client-content">
                                            <p><span class="odometer" data-count="20">00</span>+
                                                سنوات خبرة</p>
                                            <h4>جوردان ووك</h4>
                                        </div>
                                    </div> --}}
                                    <div class="course-details__ratting-box-1">
                                        <ul class="course-details__ratting-list-1 list-unstyled">
                                            <!-- <li>
                                                <p>آخر تحديث</p>
                                                <h4>{{ $course->updated_at ? $course->updated_at->format('j F، Y') : 'غير محدد' }}</h4>
                                            </li>
                                            <li>
                                                <p>متاح</p>
                                                <h4>{{ $course->students_count ?? 0 }} طالب</h4>
                                            </li> -->
                                            <!-- <li>
                                                <p>({{ $course->rating ?? '0.0' }} / {{ $course->reviews_count ?? 0 }} تقييم)</p>
                                                <ul class="course-details__ratting list-unstyled">
                                                    @php
                                                        $rating = $course->rating ?? 0;
                                                        $fullStars = floor($rating);
                                                        $halfStar = $rating - $fullStars >= 0.5;
                                                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                    @endphp
                                                    @for($i = 0; $i < $fullStars; $i++)
                                                        <li><span class="icon-star"></span></li>
                                                    @endfor
                                                    @if($halfStar)
                                                        <li><span class="icon-star-half"></span></li>
                                                    @endif
                                                    @for($i = 0; $i < $emptyStars; $i++)
                                                        <li><span class="icon-star fill-white"></span></li>
                                                    @endfor
                                                </ul>
                                            </li> -->
                                        </ul>
                                    </div>
                                </div>
                                <div class="course-details__main-tab-box tabs-box">
                                    <style>
                                        .course-details {padding-top: 40px}
                                        .course-details .tabs-box .tab { display: block !important; }
                                        .course-details .tab-buttons { display: none !important; }
                                        .course-details #review { display: none !important; }
                                        .course-details .course-details__ratting-and-review-box { display: none !important; }
                                        .course-details__curriculam-faq { margin-top: 10px; }
                                        .course-details__curriculam-faq .accrodion { border: 1px solid #e9ecef; border-radius: 14px; overflow: hidden; background: #ffffff; box-shadow: 0 6px 16px rgba(17,24,39,0.06); }
                                        .course-details__curriculam-faq .accrodion + .accrodion { margin-top: 12px; }
                                        .course-details__curriculam-faq .accrodion-title { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; background: linear-gradient(120deg,#f8fafc,#eef2ff); border-bottom: 1px dashed #e5e7eb; }
                                        .course-details__curriculam-faq .accrodion-title-box { display: flex; align-items: center; gap: 10px; }
                                        .course-details__curriculam-faq .accrodion-title-text h4 { margin: 0; font-weight: 700; color: #0f172a; }
                                        .course-details__curriculam-faq .accrodion-meta { display: flex; align-items: center; gap: 8px; margin: 0; }
                                        .course-details__curriculam-faq .accrodion-meta li p { display: inline-flex; align-items: center; gap: 6px; margin: 0; padding: 6px 10px; border-radius: 999px; background: #f1f5f9; color: #111827; font-weight: 600; }
                                        .course-details__curriculam-faq .accrodion-content { background: #ffffff; }
                                        .course-details__curriculam-faq .accrodion-content .inner { padding: 14px 16px; }
                                        .course-details__curriculam-faq .accrodion-content__points { display: flex; flex-direction: column; gap: 8px; }
                                        .course-details__curriculam-faq .accrodion-content__points li { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; background: linear-gradient(120deg,#f8fafc,#ffffff); border: 1px solid #e9ecef; border-radius: 12px; direction: rtl; }
                                        .course-details__curriculam-faq .accrodion-content__points-text { display: inline-flex; align-items: center; gap: 8px; margin: 0; font-weight: 600; color: #0f172a; }
                                        .course-details__curriculam-faq .accrodion-content__points-text a { color: #2563eb; text-decoration: none; font-weight: 700; }
                                        .course-details__curriculam-faq .accrodion-content__points-text a:hover { color: #1d4ed8; }
                                        .course-details__curriculam-faq .accrodion-content__points-btn a { display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 10px; text-decoration: none; }
                                        .course-details__curriculam-faq .accrodion-duration { color: #6b7280 !important; }
                                        @media (max-width: 576px){ .course-details__curriculam-faq .accrodion-content__points li{ flex-direction: column; align-items: flex-start; } }
                                    </style>
                                    <ul class="tab-buttons list-unstyled">
                                        <li data-tab="#overview" class="tab-btn tab-btn-one">
                                            <p><span class="icon-pen-ruler"></span>نظرة عامة</p>
                                        </li>
                                        <li data-tab="#instructor" class="tab-btn tab-btn-three">
                                            <p><span class="icon-graduation-cap"></span>المتطلبات</p>
                                        </li>
                                        <li data-tab="#curriculum" class="tab-btn tab-btn-two active-btn">
                                            <p><span class="icon-book"></span>الدروس</p>
                                        </li>
    
                                        <!-- <li data-tab="#review" class="tab-btn  tab-btn-four">
                                            <p><span class="icon-comments"></span>المراجعات</p>
                                        </li> -->
                                    </ul>
                                    <div class="tabs-content">
                                        <div class="tab active-tab" id="overview">
                                            <div class="course-details__tab-inner">
                                                <div class="course-details__overview">
                                                    <h3 class="course-details__overview-title">نظرة عامة على الدورة</h3>
                                                    @if($course && $course->description)
                                                        <div class="course-details__overview-text-1">{!! $course->description !!}</div>
                                                    @else
                                                        <p class="course-details__overview-text-1">وصف الدورة غير متوفر حالياً.</p>
                                                    @endif
                                                 

                                                </div>
                                            </div>
                                        </div>
                                        <!--Tab-->
                                        <div class="tab" id="curriculum">
                                            <div class="course-details__tab-inner">
                                                <div class="course-details__curriculam">
                                                    <h3 class="course-details__curriculam-title">منهج الدورة</h3>
                                
                                                    <div class="course-details__curriculam-faq">
                                                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                                                            @if(isset($folders) && $folders->count())
                                                                @foreach($folders as $folder)
                                                                    @include('student.partials.folder-accrodion', [
                                                                        'folder' => $folder,
                                                                        'level' => 0,
                                                                        'isAuthenticated' => $isAuthenticated,
                                                                        'hasApprovedSubscription' => $hasApprovedSubscription,
                                                                    ])
                                                                @endforeach
                                                            @else
                                                                <div class="accrodion active">
                                                                    <div class="accrodion-title">
                                                                        <div class="accrodion-title-box">
                                                                            <div class="accrodion-title__count"></div>
                                                                            <div class="accrodion-title-text">
                                                                                <h4>الدروس</h4>
                                                                            </div>
                                                                        </div>
                                                                        <ul class="accrodion-meta list-unstyled">
                                                                            <li>
                                                                                <p><span class="icon-book"></span>{{ $lessons->count() }} درس</p>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div class="accrodion-content">
                                                                        <div class="inner">
                                                                            <ul class="accrodion-content__points list-unstyled">
                                                                                @foreach ($lessons as $item)
                                                                                <li>
                                                                                    <p class="accrodion-content__points-text">
                                                                                        <span class="fal fa-video"></span>
                                                                                        <a href="{{ route('lesson', $item->id) }}" style="text-decoration:none; color:inherit; font-weight:600;">{{ $item->title }}</a>
                                                                                    </p>
                                                                                    <div class="accrodion-content__points-btn d-flex align-items-center gap-2">
                                                                                        @if($isAuthenticated && $hasApprovedSubscription)
                                                                                            <span class="accrodion-duration small text-muted" title="مدة الدرس" style="display:inline-flex; align-items:center; gap:4px;">
                                                                                                <i class="icon-clock"></i>
                                                                                                {{ $item->formatted_duration ?? ($item->duration ? $item->duration . ' دقيقة' : 'غير محدد') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                              
                                                                                </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div><!-- /.inner -->
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Tab-->
                                        {{-- <div class="tab" id="instructor">
                                            <div class="course-details__tab-inner">
                                                <div class="course-details__Instructor">
                               
                                                    <div class="course-details__Instructor-content">
                                            
                                                    <h3 class="course-details__overview-title-3">المتطلبات؟</h3>
                                                    @if($course && $course->requirements)
                                                        <div class="course-details__overview-text-3">{!! $course->requirements !!}</div>
                                                    @else
                                                        <p class="course-details__overview-text-3">متطلبات الدورة غير محددة حالياً.</p>
                                                    @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                        <!--Tab-->
                                        <div class="tab" id="review">
                                            <div class="course-details__tab-inner">
                                                <div class="course-details__ratting-and-review-box">
                                                    <ul class="course-details__ratting-box list-unstyled">
                                                        <li>
                                                            <div class="course-details__ratting-list">
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                            </div>
                                                            <div class="progress-levels">
                                                                <!--Skill Box-->
                                                                {{-- <div class="progress-box">
                                                                    <div class="inner count-box">
                                                                        <div class="bar">
                                                                            <div class="bar-innner">
                                                                                <div class="skill-percent">
                                                                                    <span class="count-text"
                                                                                        data-speed="3000"
                                                                                        data-stop="90">0</span>
                                                                                    <span class="percent">%</span>
                                                                                </div>
                                                                                <div class="bar-fill" data-percent="90">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="course-details__ratting-list">
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                            </div>
                                                            <div class="progress-levels">
                                                                <!--Skill Box-->
                                                                {{-- <div class="progress-box">
                                                                    <div class="inner count-box">
                                                                        <div class="bar">
                                                                            <div class="bar-innner">
                                                                                <div class="skill-percent">
                                                                                    <span class="count-text"
                                                                                        data-speed="3000"
                                                                                        data-stop="70">0</span>
                                                                                    <span class="percent">%</span>
                                                                                </div>
                                                                                <div class="bar-fill" data-percent="70">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="course-details__ratting-list">
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                            </div>
                                                            <div class="progress-levels">
                                                                <!--Skill Box-->
                                                                {{-- <div class="progress-box">
                                                                    <div class="inner count-box">
                                                                        <div class="bar">
                                                                            <div class="bar-innner">
                                                                                <div class="skill-percent">
                                                                                    <span class="count-text"
                                                                                        data-speed="3000"
                                                                                        data-stop="60">0</span>
                                                                                    <span class="percent">%</span>
                                                                                </div>
                                                                                <div class="bar-fill" data-percent="60">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="course-details__ratting-list">
                                                                <span class="icon-star"></span>
                                                                <span class="icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                            </div>
                                                            <div class="progress-levels">
                                                                <!--Skill Box-->
                                                                {{-- <div class="progress-box">
                                                                    <div class="inner count-box">
                                                                        <div class="bar">
                                                                            <div class="bar-innner">
                                                                                <div class="skill-percent">
                                                                                    <span class="count-text"
                                                                                        data-speed="3000"
                                                                                        data-stop="40">0</span>
                                                                                    <span class="percent">%</span>
                                                                                </div>
                                                                                <div class="bar-fill" data-percent="40">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="course-details__ratting-list">
                                                                <span class="icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                                <span class="fill-white icon-star"></span>
                                                            </div>
                                                            <div class="progress-levels">
                                                                <!--Skill Box-->
                                                                {{-- <div class="progress-box">
                                                                    <div class="inner count-box">
                                                                        <div class="bar">
                                                                            <div class="bar-innner">
                                                                                <div class="skill-percent">
                                                                                    <span class="count-text"
                                                                                        data-speed="3000"
                                                                                        data-stop="30">0</span>
                                                                                    <span class="percent">%</span>
                                                                                </div>
                                                                                <div class="bar-fill" data-percent="30">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <div class="course-details__review-box">
                                                        <div class="course-details__review-count">
                                                            <span class="odometer" data-count="{{ $course->rating ?? 0 }}">{{ number_format($course->rating ?? 0, 1) }}</span>
                                                        </div>
                                                        <div class="course-details__review-content">
                                                            <p>{{ $course->reviews_count ?? 0 }} تقييم</p>
                                                            <ul class="course-details__review-ratting list-unstyled">
                                                                @php
                                                                    $rating = $course->rating ?? 0;
                                                                    $fullStars = floor($rating);
                                                                    $halfStar = $rating - $fullStars >= 0.5;
                                                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                                @endphp
                                                                @for($i = 0; $i < $fullStars; $i++)
                                                                    <li><span class="icon-star"></span></li>
                                                                @endfor
                                                                @if($halfStar)
                                                                    <li><span class="icon-star-half"></span></li>
                                                                @endif
                                                                @for($i = 0; $i < $emptyStars; $i++)
                                                                    <li><span class="icon-star fill-white"></span></li>
                                                                @endfor
                                                            </ul>
                                                            <div class="course-details__review-text">
                                                                <p><span class="icon-star"></span>
                                                                    @if($course->rating >= 4.5)
                                                                        ممتاز
                                                                    @elseif($course->rating >= 3.5)
                                                                        جيد جداً
                                                                    @elseif($course->rating >= 2.5)
                                                                        جيد
                                                                    @elseif($course->rating >= 1.5)
                                                                        مقبول
                                                                    @else
                                                                        ضعيف
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="comment-one">
                                                    <h3 class="comment-one__title">Total Reviews (165)</h3>
                                                    <ul class="comment-one__single-list list-unstyled">
                                                        <li>
                                                            <div class="comment-one__single">
                                                                <div class="comment-one__image-box">
                                                                    <div class="comment-one__image">
                                                                        <img src="assets/images/blog/comment-1-1.jpg"
                                                                            alt="">
                                                                    </div>
                                                                </div>
                                                                <div class="comment-one__content">
                                                                    <div class="comment-one__name-box">
                                                                        <h4>Alisa Manama <span>Product Designer</span>
                                                                        </h4>
                                                                    </div>
                                                                    <p>This article really resonates with me! As a
                                                                        working parent,
                                                                        online
                                                                        learning has been a game-changer. I’m able to
                                                                        continue my
                                                                        education
                                                                        without sacrificing family time. I genuinely
                                                                        believe that this
                                                                        is
                                                                        the
                                                                        future of education.</p>
                                                                    <div class="comment-one__btn-box">
                                                                        <a href="blog-details.html"
                                                                            class="comment-one__btn">Reply</a>
                                                                        <span>18 July, 2025</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="comment-one__single">
                                                                <div class="comment-one__image-box">
                                                                    <div class="comment-one__image">
                                                                        <img src="assets/images/blog/comment-1-2.jpg"
                                                                            alt="">
                                                                    </div>
                                                                </div>
                                                                <div class="comment-one__content">
                                                                    <div class="comment-one__name-box">
                                                                        <h4>Jordan Walk <span>By Author</span></h4>
                                                                    </div>
                                                                    <p>Absolutely! It’s amazing how online learning
                                                                        adapts to our lives,
                                                                        isn’t it? Being able to balance work, family,
                                                                        and education is
                                                                        such a huge advantage. Glad it’s working so well
                                                                        for you!</p>
                                                                    <div class="comment-one__btn-box">
                                                                        <a href="blog-details.html"
                                                                            class="comment-one__btn">Reply</a>
                                                                        <span>18 July, 2025</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <ul
                                                        class="comment-one__single-list comment-one__single-list-2 list-unstyled">
                                                        <li>
                                                            <div class="comment-one__single">
                                                                <div class="comment-one__image-box">
                                                                    <div class="comment-one__image">
                                                                        <img src="assets/images/blog/comment-1-3.jpg"
                                                                            alt="">
                                                                    </div>
                                                                </div>
                                                                <div class="comment-one__content">
                                                                    <div class="comment-one__name-box">
                                                                        <h4>Lisa Oliva <span>Fashion Designer</span>
                                                                        </h4>
                                                                    </div>
                                                                    <p>This article really resonates with me! As a
                                                                        working parent,
                                                                        online learning has been a game-changer. I’m
                                                                        able to continue my
                                                                        education without sacrificing family time. I
                                                                        genuinely believe
                                                                        that this is the future of education.</p>
                                                                    <div class="comment-one__btn-box">
                                                                        <a href="blog-details.html"
                                                                            class="comment-one__btn">Reply</a>
                                                                        <span>18 July, 2025</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div> --}}
                                                {{-- <div class="comment-form">
                                                    <h3 class="comment-form__title">Submit Your Reviews</h3>
                                                    <div class="comment-form__text-and-ratting">
                                                        <p class="comment-form__text">Your Ratings </p>
                                                        <ul class="comment-form__ratting list-unstyled">
                                                            <li>
                                                                <span class="icon-star"></span>
                                                            </li>
                                                            <li>
                                                                <span class="icon-star"></span>
                                                            </li>
                                                            <li>
                                                                <span class="icon-star"></span>
                                                            </li>
                                                            <li>
                                                                <span class="icon-star"></span>
                                                            </li>
                                                            <li>
                                                                <span class="icon-star"></span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <form action="assets/inc/sendemail.php"
                                                        class="comment-form__form contact-form-validated"
                                                        novalidate="novalidate">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6">
                                                                <div class="comment-form__input-box">
                                                                    <input type="text" placeholder="Full Name"
                                                                        name="name">
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6">
                                                                <div class="comment-form__input-box">
                                                                    <input type="email" placeholder="Email Address"
                                                                        name="email">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xl-12">
                                                                <div class="comment-form__input-box text-message-box">
                                                                    <textarea name="message"
                                                                        placeholder="Write Review"></textarea>
                                                                </div>
                                                                <div class="comment-form__btn-box">
                                                                    <button type="submit"
                                                                        class="comment-form__btn"><span
                                                                            class="icon-arrow-circle"></span>Submit
                                                                        Review</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <div class="result"></div>
                                                </div> --}}
                                            </div>
                                        </div>
                                        <!--Tab-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-5">
                            <div class="course-details__right">
                            <div class="course-details__info-box">
                                <div class="course-details__video-link">
                                    @if($course && $course->video_url)
                                        @php
                                            preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([\w-]{11})/', $course->video_url, $match);
                                            $ytId = $match[1] ?? null;
                                        @endphp
                                        @if($ytId)
                                            <div class="mb-2">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/{{ $ytId }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                            </div>
                                        @else
                                            <div class="mb-2">
                                                <video controls style="width:100%;max-height:200px">
                                                    <source src="{{ $course->video_url }}">
                                                </video>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                <div class="course-details__doller-and-btn-box">
                                    <h3 class="course-details__doller">{{ $course->price ?? 'مجاني' }} ر.س</h3>
                                    <div class="course-details__doller-btn-box">
                                        {{-- <a href="{{ route('subjects.subscriptions') }}" class="thm-btn-two">
                                            <span>سجّل الآن</span>
                                            <i class="icon-angles-right"></i>
                                        </a> --}}
                    @auth('student')
                        @if($hasApprovedSubscription)
                            {{-- الطالب لديه اشتراك مفعل: لا نعرض زر الاشتراك --}}
                        @elseif($studentSubscription && $subscriptionStatus === 'pending')
                            <div class="alert alert-warning" role="alert" style="margin-top:10px;">
                                طلب الاشتراك قيد المراجعة. سيتم إشعارك عند الموافقة.
                            </div>
                            {{-- لا نعرض زر الاشتراك طالما الطلب معلق --}}
                        @elseif($studentSubscription && $subscriptionStatus === 'rejected')
                            <div class="alert alert-danger" role="alert" style="margin-top:10px;">
                                تم رفض طلب الاشتراك.
                                @if(!empty($studentSubscription->teacher_notes))
                                    <br>السبب: {{ $studentSubscription->teacher_notes }}
                                @endif
                            </div>
                            {{-- لا نعرض زر الاشتراك لوجود طلب سابق مرفوض --}}
                        @else
                            <form action="{{ route('student.courses.subscribe', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="thm-btn-two">
                                    <span>اشترك الان</span>
                                    <i class="icon-angles-right"></i>
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ url('student/login') }}" class="thm-btn-two">
                            <span>اشترك الان</span>
                            <i class="icon-angles-right"></i>
                        </a>
                    @endauth

                                    </div>
                                </div>
                                {{-- <div class="course-details__social-box">
                                    <h5 class="course-details__social-title">شارك الدورة</h5>
                                    @php
                                        $shareUrl = urlencode(url()->current());
                                        $shareTitle = urlencode($course->name ?? '');
                                        $shareDesc = urlencode(strip_tags($course->description ?? ''));
                                    @endphp
                                    <div class="course-details__social-list" data-share-url="{{ url()->current() }}" data-share-title="{{ $course->name ?? '' }}">
                                        {{-- <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" title="شارك على فيسبوك"><span class="fab fa-facebook-f"></span></a> --}}
                                        {{-- <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" title="شارك على تويتر"><span class="fab fa-twitter"></span></a> --}}
                                        {{-- <a href="#" data-share="youtube" title="انسخ الرابط وانشره على يوتيوب"><span class="fab fa-youtube"></span></a> --}}
                                        {{-- <a href="#" data-share="tiktok" title="انسخ الرابط وانشره على تيك توك"><span class="fab fa-tiktok"></span></a> 
                                        <a href="#" class="copy-link" title="انسخ رابط الدورة"><span class="icon-link"></span></a>
                                    </div>
                                </div> --}}
                                <div class="course-details__info-list">
                                    <h3 class="course-details__info-list-title">محتويات هذه الدورة</h3>
                                    <ul class="course-details__info-list-1 list-unstyled">
                                        <li>
                                            <p><i class="icon-book"></i>الدروس</p>
                                            <span>{{ $course->lessons_count ?? 0 }}</span>
                                        </li>
                                        <li>
                                            <p><i class="icon-clock"></i>المدة</p>
                                            <span>{{ $course->hours_count ?? 'غير محدد' }} ساعة</span>
                                        </li>
                                        <li>
                                            <p><i class="icon-chart-simple"></i>المستوى</p>
                                            <span>{{ $course->level ?? 'غير محدد' }}</span>
                                        </li>
                                        <li>
                                            <p><i class="icon-globe"></i>اللغة</p>
                                            <span>العربية</span>
                                        </li>
                                        <li>
                                            <p><i class="icon-stamp"></i>الساعات المعتمدة</p>
                                            <span>{{ $course->credit_hours ?? 'غير محدد' }}</span>
                                        </li>
                                        <li>
                                            <p><i class="icon-hourglass"></i>عدد الطلاب</p>
                                            <span>{{ $course->students_count ?? 0 }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Course Details End-->





    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="index.html" aria-label="logo image"><img src="assets/images/resources/logo-4.png" width="105"
                        alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:needhelp@packageName__.com">needhelp@fistudy.com</a>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <a href="tel:666-888-0000">666 888 0000</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-facebook-square"></a>
                    <a href="#" class="fab fa-pinterest-p"></a>
                    <a href="#" class="fab fa-instagram"></a>
                </div><!-- /.mobile-nav__social -->
            </div><!-- /.mobile-nav__top -->



        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search"><span class="far fa-times fa-fw"></span></button>
        <form method="post" action="blog.html">
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->


@endsection