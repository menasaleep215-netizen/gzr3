@extends('master')
@section('title', 'الأسئلة الشائعة')
@section('content')

<body class="custom-cursor">
<br><br><br><br>
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="page-wrapper">

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div>
        </div>

        <!--Faq Page Start-->
        <section class="faq-page">
            <div class="container col-md-7">
                <div class="row">
                    <!-- العمود الأول -->
                    <div class="col-xl-12 col-lg-12">
                        <div class="faq-page__left">
                            <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion-1">
                                <div class="accrodion active">
                                    <div class="accrodion-title">
                                        <h4>ما هي الخدمات التي تقدمونها؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>نقدم مجموعة واسعة من الخدمات التعليمية مثل الدورات التدريبية،
                                               الفصول المباشرة، والدروس المسجلة لمساعدتك على تطوير مهاراتك.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>كيف تساعدونني على تحسين مستواي؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>نحن نوفر محتوى تعليمي متدرج يبدأ من الأساسيات وحتى المستويات المتقدمة،
                                               بالإضافة إلى متابعة مستمرة ودعم من المدربين.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>هل الشهادات معتمدة؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>نعم، جميع الشهادات التي نقدمها معتمدة ويمكنك استخدامها لإثبات خبرتك
                                               ومهاراتك في سوق العمل.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>هل أستطيع التعلم بالوقت الذي يناسبني؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>بالتأكيد، يمكنك متابعة الدروس المسجلة في أي وقت يناسبك ومن أي مكان
                                               باستخدام أي جهاز.</p>
                                        </div>
                                    </div>
                                </div> <br>
                            </div>
                        </div>
                    </div>
                    

                    <!-- العمود الثاني -->
                    <div class="col-xl-12 col-lg-12">
                        <div class="faq-page__right">
                            <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion-2">
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>هل توجد دورات مجانية؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>نعم، نوفر مجموعة من الدورات المجانية لتمكين الجميع من البدء في التعلم
                                               وتجربة منصتنا قبل الاشتراك في الدورات المدفوعة.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>ما هي طرق الدفع المتاحة؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>يمكنك الدفع عبر البطاقات البنكية (فيزا وماستر كارد)، التحويل البنكي،
                                               أو من خلال المحافظ الإلكترونية المدعومة.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>هل يوجد دعم فني للطلاب؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>نعم، لدينا فريق دعم متاح لمساعدتك على حل أي مشكلة تواجهك سواء في
                                               المنصة أو أثناء الدراسة.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>كيف أستطيع التسجيل في دورة؟</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            <p>يمكنك اختيار الدورة التي ترغب بها من صفحة الدورات، ثم الضغط على زر
                                               "سجّل الآن" وإتمام عملية الدفع.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--Faq Page End-->
<br><br><br><br>

 
    </div>

    <!-- زر العودة للأعلى -->
    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text">العودة للأعلى</span>
    </a>
@endsection
