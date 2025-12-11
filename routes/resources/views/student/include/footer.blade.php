<footer class="site-footer">
    <div class="site-footer__shape-bg" style="background-image: url(assets/images/shapes/site-footer-shape-bg.png);"></div>

    <!-- الشعار و التواصل -->
    <div class="site-footer__logo-and-contact-box">
        <div class="container">
            <div class="site-footer__logo-and-contact-box-inner">
                <div class="site-footer__logo-box wow fadeInLeft" data-wow-delay="100ms">
                    <div class="site-footer__logo">
                        <a href="index.html">
                            <img src="{{ asset('logo.png') }}" width="100px" alt="شعار الموقع">
                        </a>
                    </div>
                    <p class="site-footer__text">      
                    منصة جذر ثلاثة
                    <br>  
                    الأستاذ / أشرف شعبان
                    </p>
                </div>
                <div class="site-footer__contact-box wow fadeInRight" data-wow-delay="100ms">
                    <a href="contact.html"> اتصل بنا</a>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات التواصل -->
    <div class="site-footer__top">
        <div class="container">
            <div class="site-footer__top-inner">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="site-footer__top-left">
                            <div class="site-footer__contact-info">
                                <ul class="list-unstyled site-footer__contact-info-list">
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-envelope"></span>
                                                <p class="site-footer__contact-info-icon-text">البريد الإلكتروني:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">
                                                <a href="mailto:ashragzr3@gmail.com<">ashragzr3@gmail.com</a>
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-location"></span>
                                                <p class="site-footer__contact-info-icon-text">الموقع:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">جده– المملكة العربية السعودية</p>
                                        </div>
                                    </li>
                                </ul>
                                <ul class="list-unstyled site-footer__contact-info-list site-footer__contact-info-list--two">
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-phone"></span>
                                                <p class="site-footer__contact-info-icon-text">رقم الجوال:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">
                                                <a href="tel:+966565435360">966565435360</a>
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-clock"></span>
                                                <p class="site-footer__contact-info-icon-text">ساعات العمل:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">السبت – الخميس <br> 4:00 مساءً – 10:00 مساءً</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <!-- روابط سوشيال -->
                            <div class="site-footer__app-and-social-box">
                                <div class="site-footer__social-box">
                                    <h4 class="site-footer__app-and-social-title">تابعني على:</h4>
                                    <div class="site-footer__social-box-inner">
                                        {{-- <a href="#"><span class="fab fa-facebook-f"></span></a> --}}
                                        <a href="https://www.instagram.com/ashraf_shaban1"><span class="fab fa-instagram"></span></a>
                                        <a href="https://www.youtube.com/channel/UCoYyvX1H4lVjK9woNQTE5hA"><i class="fab fa-youtube"></i></span></a>
                                        <a href="https://www.tiktok.com/@shefaamr"><i class="fab fa-tiktok"></i></a>
                                        <a href="https://t.me/gzr3sanad"><i class="fab fa-telegram-plane"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- روابط سريعة -->
                    <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="site-footer__top-right">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="site-footer__links">
                                        <h4 class="site-footer__title">روابط سريعة</h4>
                                        <ul class="site-footer__links-list list-unstyled">
                                            <li><a href="/"><span class="icon-plus"></span> الرئيسية</a></li>
                                            <li><a href="/about"><span class="icon-plus"></span> من أنا</a></li>
                                            <li><a href="/courses"><span class="icon-plus"></span> الدورات</a></li>
                                            {{-- <li><a href="/faq"><span class="icon-plus"></span> الأسئلة الشائعة</a></li>
                                            <li><a href="/contact"><span class="icon-plus"></span> تواصل معي</a></li> --}}
                                            <li><a href="{{ route('student.login') }}"><span class="icon-plus"></span> تسجيل الدخول</a></li>
                                            <li><a href="{{ route('student.register') }}"><span class="icon-plus"></span> إنشاء حساب</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- روابط مساعدة -->
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="site-footer__useful-links">
                                        <h4 class="site-footer__title">روابط مساعدة</h4>
                                        <ul class="site-footer__links-list list-unstyled">
                                            <li><a href="{{ route('policy.privacy') }}"><span class="icon-plus"></span> سياسة الخصوصية</a></li>
                                            <li><a href="{{ route('policy.terms') }}"><span class="icon-plus"></span> الشروط والأحكام</a></li>
                                            <li><a href="{{ route('policy.refund') }}"><span class="icon-plus"></span> سياسة الاسترجاع</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- النشرة -->
                            {{-- <div class="site-footer__newsletter-box">
                                <h4 class="site-footer__title">النشرة البريدية</h4>
                                <form class="site-footer__newsletter-form">
                                    <div class="site-footer__newsletter-input">
                                        <input type="email" placeholder="أدخل بريدك الإلكتروني">
                                    </div>
                                    <button type="submit" class="thm-btn">
                                        <span class="icon-angles-right"></span> اشترك
                                    </button>
                                </form>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- الحقوق -->
    <div class="site-footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="site-footer__bottom-inner">
                        <div class="site-footer__copyright">
                            <p class="site-footer__copyright-text">
                                جميع الحقوق محفوظة © 2025 <a href="#"> الأستاذ / أشرف شعبان </a>
                            </p>
                        </div>
                        <div class="site-footer__bottom-card-box">
                            <ul class="list-unstyled site-footer__card-menu">
                                <li><img src="{{ asset('assets/images/icon/card-icon-1.png') }}" alt=""></li>
                                <li><img src="{{ asset('assets/images/icon/card-icon-2.png') }}" alt=""></li>
                                <li><img src="{{ asset('assets/images/icon/card-icon-3.png') }}" alt=""></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
<footer class="site-footer">
    <div class="site-footer__shape-bg" style="background-image: url(assets/images/shapes/site-footer-shape-bg.png);"></div>

    <!-- الشعار و التواصل -->
    <div class="site-footer__logo-and-contact-box">
        <div class="container">
            <div class="site-footer__logo-and-contact-box-inner">
                <div class="site-footer__logo-box wow fadeInLeft" data-wow-delay="100ms">
                    <div class="site-footer__logo">
                        <a href="index.html">
                            <img src="{{ asset('logo.png') }}" width="100px" alt="شعار الموقع">
                        </a>
                    </div>
                    <p class="site-footer__text">      
                    منصة جذر ثلاثة
                    <br>  
                    الأستاذ / أشرف شعبان
                    </p>
                </div>
                <div class="site-footer__contact-box wow fadeInRight" data-wow-delay="100ms">
                    <a href="contact.html"> اتصل بنا</a>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات التواصل -->
    <div class="site-footer__top">
        <div class="container">
            <div class="site-footer__top-inner">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="site-footer__top-left">
                            <div class="site-footer__contact-info">
                                <ul class="list-unstyled site-footer__contact-info-list">
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-envelope"></span>
                                                <p class="site-footer__contact-info-icon-text">البريد الإلكتروني:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">
                                                <a href="mailto:ashragzr3@gmail.com<">ashragzr3@gmail.com</a>
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-location"></span>
                                                <p class="site-footer__contact-info-icon-text">الموقع:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">جده– المملكة العربية السعودية</p>
                                        </div>
                                    </li>
                                </ul>
                                <ul class="list-unstyled site-footer__contact-info-list site-footer__contact-info-list--two">
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-phone"></span>
                                                <p class="site-footer__contact-info-icon-text">رقم الجوال:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">
                                                <a href="tel:+966565435360">966565435360</a>
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="site-footer__contact-info-icon-box">
                                            <div class="site-footer__contact-info-icon">
                                                <span class="icon-clock"></span>
                                                <p class="site-footer__contact-info-icon-text">ساعات العمل:</p>
                                            </div>
                                            <p class="site-footer__contact-info-text">السبت – الخميس <br> 4:00 مساءً – 10:00 مساءً</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <!-- روابط سوشيال -->
                            <div class="site-footer__app-and-social-box">
                                <div class="site-footer__social-box">
                                    <h4 class="site-footer__app-and-social-title">تابعني على:</h4>
                                    <div class="site-footer__social-box-inner">
                                        {{-- <a href="#"><span class="fab fa-facebook-f"></span></a> --}}
                                        <a href="https://www.instagram.com/ashraf_shaban1"><span class="fab fa-instagram"></span></a>
                                        <a href="https://www.youtube.com/channel/UCoYyvX1H4lVjK9woNQTE5hA"><i class="fab fa-youtube"></i></span></a>
                                        <a href="https://www.tiktok.com/@shefaamr"><i class="fab fa-tiktok"></i></a>
                                        <a href="https://t.me/gzr3sanad"><i class="fab fa-telegram-plane"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- روابط سريعة -->
                    <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="site-footer__top-right">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="site-footer__links">
                                        <h4 class="site-footer__title">روابط سريعة</h4>
                                        <ul class="site-footer__links-list list-unstyled">
                                            <li><a href="/"><span class="icon-plus"></span> الرئيسية</a></li>
                                            <li><a href="/about"><span class="icon-plus"></span> من أنا</a></li>
                                            <li><a href="/courses"><span class="icon-plus"></span> الدورات</a></li>
                                            {{-- <li><a href="/faq"><span class="icon-plus"></span> الأسئلة الشائعة</a></li>
                                            <li><a href="/contact"><span class="icon-plus"></span> تواصل معي</a></li> --}}
                                            <li><a href="{{ route('student.login') }}"><span class="icon-plus"></span> تسجيل الدخول</a></li>
                                            <li><a href="{{ route('student.register') }}"><span class="icon-plus"></span> إنشاء حساب</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- روابط مساعدة -->
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="site-footer__useful-links">
                                        <h4 class="site-footer__title">روابط مساعدة</h4>
                                        <ul class="site-footer__links-list list-unstyled">
                                            <li><a href="{{ route('policy.privacy') }}"><span class="icon-plus"></span> سياسة الخصوصية</a></li>
                                            <li><a href="{{ route('policy.terms') }}"><span class="icon-plus"></span> الشروط والأحكام</a></li>
                                            <li><a href="{{ route('policy.refund') }}"><span class="icon-plus"></span> سياسة الاسترجاع</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- النشرة -->
                            {{-- <div class="site-footer__newsletter-box">
                                <h4 class="site-footer__title">النشرة البريدية</h4>
                                <form class="site-footer__newsletter-form">
                                    <div class="site-footer__newsletter-input">
                                        <input type="email" placeholder="أدخل بريدك الإلكتروني">
                                    </div>
                                    <button type="submit" class="thm-btn">
                                        <span class="icon-angles-right"></span> اشترك
                                    </button>
                                </form>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- الحقوق -->
    <div class="site-footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="site-footer__bottom-inner">
                        <div class="site-footer__copyright">
                            <p class="site-footer__copyright-text">
                                جميع الحقوق محفوظة © 2025 <a href="#"> الأستاذ / أشرف شعبان </a>
                            </p>
                        </div>
                        <div class="site-footer__bottom-card-box">
                            <ul class="list-unstyled site-footer__card-menu">
                                <li><img src="{{ asset('assets/images/icon/card-icon-1.png') }}" alt=""></li>
                                <li><img src="{{ asset('assets/images/icon/card-icon-2.png') }}" alt=""></li>
                                <li><img src="{{ asset('assets/images/icon/card-icon-3.png') }}" alt=""></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
@include('student.include.scripts')