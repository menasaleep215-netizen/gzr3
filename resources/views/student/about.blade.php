@extends('student.master')
@section('title', 'مدرس الرياضيات')
@section('styles')
<style>
  /* تصميم مخصص لسلايدر آراء الطلاب في صفحة من أنا */
  .about-testimonials {
    position: relative;
    background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
  }

  .about-testimonials .testimonial-two__inner {
    max-width: 900px;
    margin: 0 auto;
  }

  .about-testimonials .testimonial-two__carousel {
    padding: 8px 24px; /* مساحة حول العنصر لإظهار الأسهم خارج الكرت */
  }

  .about-testimonials .testimonial-two__item {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(13, 110, 253, 0.08);
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
    padding: 34px 28px;
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .about-testimonials .testimonial-two__item:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.10);
  }

  .about-testimonials .  {
    font-size: 1.06rem;
    line-height: 1.95;
    color: #334155; /* slate-700 */
    margin: 0;
  }

  .about-testimonials .testimonial-two__client-name {
    margin-top: 16px;
    font-weight: 700;
    color: #0d6efd; /* primary */
  }

  /* أسهم السلايدر */
  .about-testimonials .owl-nav {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    transform: translateY(-50%);
    pointer-events: none;
  }

  .about-testimonials .owl-nav button {
    pointer-events: all;
    position: absolute;
    background: #0d6efd;
    color: #fff;
    border: none;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    box-shadow: 0 10px 22px rgba(13, 110, 253, 0.28);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .about-testimonials .owl-nav button i {
    font-size: 18px;
  }

  /* في RTL: السابق يمين، التالي يسار */
  .about-testimonials .owl-nav .owl-prev { right: -24px; }
  .about-testimonials .owl-nav .owl-next { left: -24px; }

  .about-testimonials .owl-nav button:hover {
    transform: scale(1.06);
    box-shadow: 0 10px 24px rgba(13, 110, 253, 0.35);
  }

  /* نقاط السلايدر */
  .about-testimonials .owl-dots {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 10px;
  }

  .about-testimonials .owl-dot span {
    width: 8px;
    height: 8px;
    background: #cbd5e1; /* slate-300 */
    display: block;
    border-radius: 999px;
    transition: all 0.2s ease;
  }

  .about-testimonials .owl-dot.active span {
    width: 26px;
    background: #0d6efd;
  }

  @media (max-width: 576px) {
    .about-testimonials .testimonial-two__item {
      padding: 24px 20px;
    }
    .about-testimonials .owl-nav .owl-prev { right: -12px; }
    .about-testimonials .owl-nav .owl-next { left: -12px; }
  }
</style>
@endsection
@section('content')

<div class="page-wrapper">

    <!-- عن المدرس -->
    <section class="about-three">
        <div class="container">
            <div class="row">
                <!-- صورة -->
                <div class="col-xl-4">
                    <div class="about-three__-left">
                        <img src="{{ asset('مدرس-رياضه.jpg') }}" alt="مدرس رياضيات" class="img-fluid rounded shadow">
                    </div>
                </div>
                <!-- نص -->
                <div class="col-xl-6">
                    <div class="about-three__right">
                        <div class="section-title-two text-left">
                            <span class="">مـــــــــن انا </span>
                            <h2 class="section-title-two__title">الأستاذ <span> أشرف شعبان </span></h2>
                        </div>
                        <p class="about-three__text-1">
أشرف شعبان، معلم رياضيات خبرة تمتد لأكثر من عشرين عامًا في تدريس مناهج الرياضيات بالمملكة العربية السعودية وفي تأسيس وتدريب  الطلاب على اختبارات القدرات والتحصيلي، مؤلف كتاب "سند في تأسيس القدرات الكمية"، وأسعى إلى تقديم المعلومة بروح جديدة تجمع بين الفهم العميق والمتعة في التعلم، لأصنع جيلاً واثقًا من قدراته ومحبًّا للعلم.
                        </p>
                        <ul class="list-unstyled mt-3">
                            <li>📘 أشرح بطريقة مبسطة وواضحة.</li>
                            <li>📐 أربط القوانين بمواقف من الحياة اليومية.</li>
                            <li>📝 أتابع الطالب خطوة بخطوة.</li>
                            <li>🎯 أركز على تحسين الدرجات بشكل ملموس.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ليش تختارني -->
    <section class="why-choose-three about-features py-5">
        <div class="container">
            <div class="section-title-two text-center mb-5">
                <span class="">المميـــــزات </span>
                <h2 class="section-title-two__title">مميزات دروسي في <span>الرياضيات</span></h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon"><i class="fas fa-lightbulb"></i></div>
                        <h4 class="feature-title">شرح مبسّط</h4>
                        <p class="feature-desc">أقدّم القوانين والمعادلات بخطوات سهلة وواضحة تضمن الفهم السريع.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon"><i class="fas fa-tasks"></i></div>
                        <h4 class="feature-title">تمارين متنوعة</h4>
                        <p class="feature-desc">أوفّر واجبات واختبارات قصيرة لترسيخ المعلومة وتنمية المهارة.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon"><i class="fas fa-user-check"></i></div>
                        <h4 class="feature-title">متابعة شخصية</h4>
                        <p class="feature-desc">أتابع كل طالب وفق مستواه وأقدّم له الدعم اللازم لتجاوز أي صعوبات.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                        <h4 class="feature-title">نتائج ملموسة</h4>
                        <p class="feature-desc">تحسّن واضح في مستوى طلابي وارتفاع ملحوظ في درجاتهم بعد الدروس.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- آراء الطلاب -->
    <section class="testimonial-two about-testimonials py-5">
        <div class="container">
            <div class="testimonial-two__inner text-center">
                <div class="section-title-two text-center mb-4">
                    <span class="">آراء طلابنا</span>
                    <h2 class="section-title-two__title">وش قالوا الطلاب عن <span>الأستاذ</span>؟</h2>
                </div>
                <div class="testimonial-two__carousel owl-carousel owl-theme">
                    <div class="testimonial-two__item">
                        <p class=" ">"والله أول مرة أفهم الرياضيات بهالسهولة، الأستاذ يشرح بأسلوب يخلي المعلومة تثبت." </p>
                        <h5 class="testimonial-two__client-name">نواف - ثالث ثانوي</h5>
                    </div>
                    <div class="testimonial-two__item">
                        <p class=" ">"كنت أكره المادة، بس مع الشرح صار عندي ثقة، حتى درجتي ارتفعت كثير." </p>
                        <h5 class="testimonial-two__client-name">رهف - ثاني متوسط</h5>
                    </div>
                    <div class="testimonial-two__item">
                        <p class=" ">"أكثر شي أعجبني إنه يعطينا أمثلة من حياتنا اليومية، كذا ما ننسى الدرس." </p>
                        <h5 class="testimonial-two__client-name">عبدالله - أول ثانوي</h5>
                    </div>
                    <div class="testimonial-two__item">
                        <p class=" ">"بفضل حصصه تحسنت درجتي من 60٪ إلى 95٪، صرت أحب الاختبارات." </p>
                        <h5 class="testimonial-two__client-name">جود - ثالث متوسط</h5>
                    </div>
                    <div class="testimonial-two__item">
                        <p class=" ">"الواجبات والأسئلة اللي يعطينا ساعدتني كثير بالامتحانات النهائية." </p>
                        <h5 class="testimonial-two__client-name">سلمان - أول متوسط</h5>
                    </div>
                    <div class="testimonial-two__item">
                        <p class=" ">"أستاذ صبور ويشرح أكثر من مرة لين نفهم، صراحة فرق معي." </p>
                        <h5 class="testimonial-two__client-name">ليان - ثاني ثانوي</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div><!-- /.page-wrapper -->

@endsection

@push('scripts')
<script>
  jQuery(function($) {
    var $carousel = $('.testimonial-two__carousel');
    if ($carousel.length && !$carousel.data('owl-initialized')) {
      $carousel.owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 5000,
        smartSpeed: 600,
        dots: true,
        nav: true,
        rtl: true,
        margin: 30,
        navText: [
          '<i class="fas fa-chevron-right" aria-hidden="true"></i>',
          '<i class="fas fa-chevron-left" aria-hidden="true"></i>'
        ]
      }).on('initialized.owl.carousel', function(){
        $carousel.data('owl-initialized', true);
      });
    }
  });
</script>
@endpush
@push('styles')
<style>
  /* تنسيق احترافي لقسم المميزات في صفحة من أنا */
  .about-features {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
  }
  .about-features .section-title-two__title span {
    color: #0d6efd;
  }
  .feature-card {
    background: #ffffff;
    border: 1px solid #eef2f7;
    border-radius: 18px;
    padding: 26px 22px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
  }
  .feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.10);
  }
  .feature-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: #eef5ff;
    color: #0d6efd;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: 0 6px 16px rgba(13, 110, 253, 0.18);
    margin-bottom: 12px;
  }
  .feature-title {
    font-weight: 800;
    font-size: 1.05rem;
    margin-bottom: 8px;
    color: #0f172a; /* slate-900 */
  }
  .feature-desc {
    color: #475569; /* slate-600 */
    font-size: 0.98rem;
    line-height: 1.9;
    margin: 0;
  }

  @media (max-width: 576px) {
    .feature-card { padding: 22px 18px; }
    .feature-icon { width: 52px; height: 52px; font-size: 20px; }
  }
</style>
@endpush
