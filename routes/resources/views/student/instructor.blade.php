@extends('layouts.student')

@section('title', 'المدربين')

@section('content')
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg">
    </div>
    <div class="page-header__shape-1">
        <img src="{{ asset('assets/images/shapes/page-header-shape-1.png') }}" alt="">
    </div>
    <div class="page-header__shape-2">
        <img src="{{ asset('assets/images/shapes/page-header-shape-2.png') }}" alt="">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <div class="page-header__img">
                <img src="{{ asset('assets/images/resources/page-header-img-1.png') }}" alt="">
                <div class="page-header__shape-1">
                    <img src="{{ asset('assets/images/shapes/page-header-shape-1.png') }}" alt="">
                </div>
                <div class="page-header__shape-2">
                    <img src="{{ asset('assets/images/shapes/page-header-shape-2.png') }}" alt="">
                </div>
                <div class="page-header__shape-3">
                    <img src="{{ asset('assets/images/shapes/page-header-shape-3.png') }}" alt="">
                </div>
            </div>
            <h2>المدربين</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('home') }}">الرئيسية</a></li>
                    <li><span>//</span></li>
                    <li>المدربين</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!-- قسم مجلد الأسئلة -->
<section class="question-folders-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="section-title__title">مجلد الأسئلة</h2>
                    <p class="section-title__text">يمكنك إنشاء وإدارة مجلدات الأسئلة الخاصة بك</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <!-- نموذج إنشاء مجلد جديد -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>إنشاء مجلد جديد</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('question-folders.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">اسم المجلد</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <button type="submit" class="thm-btn mt-3">إنشاء المجلد</button>
                        </form>
                    </div>
                </div>

                <!-- قائمة المجلدات -->
                <div class="card">
                    <div class="card-header">
                        <h4>المجلدات الحالية</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(isset($folders) && $folders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>اسم المجلد</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($folders as $index => $folder)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $folder->name }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editModal{{ $folder->id }}">
                                                        تعديل
                                                    </button>
                                                    <form action="{{ route('question-folders.destroy', $folder->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المجلد؟')">حذف</button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal تعديل المجلد -->
                                            <div class="modal fade" id="editModal{{ $folder->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $folder->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel{{ $folder->id }}">تعديل المجلد</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('question-folders.update', $folder->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="form-group">
                                                                    <label for="edit_name{{ $folder->id }}">اسم المجلد</label>
                                                                    <input type="text" name="name" id="edit_name{{ $folder->id }}" class="form-control" value="{{ $folder->name }}" required>
                                                                </div>
                                                                <button type="submit" class="thm-btn mt-3">حفظ التغييرات</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                لا توجد مجلدات حالياً. قم بإنشاء مجلد جديد.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Team Page Start-->
<section class="team-page">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="section-title__title">تعرف على مدربينا المتميزين</h2>
            <p class="section-title__text">نخبة من المدربين المتخصصين في مختلف المجالات</p>
        </div>
        <div class="row">
            <!--Team One Single Start-->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="team-one__single">
                    <div class="team-one__img-box">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/images/team/team-1-1.jpg') }}" alt="">
                        </div>
                        <div class="team-one__social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-one__content">
                        <div class="team-one__shape">
                            <img src="{{ asset('assets/images/shapes/team-one-shape.png') }}" alt="">
                        </div>
                        <h3 class="team-one__title"><a href="instructor-details.html">أحمد محمد</a></h3>
                        <p class="team-one__sub-title">مدرس الرياضيات</p>
                    </div>
                </div>
            </div>
            <!--Team One Single End-->
            <!--Team One Single Start-->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                <div class="team-one__single">
                    <div class="team-one__img-box">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/images/team/team-1-2.jpg') }}" alt="">
                        </div>
                        <div class="team-one__social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-one__content">
                        <div class="team-one__shape">
                            <img src="{{ asset('assets/images/shapes/team-one-shape.png') }}" alt="">
                        </div>
                        <h3 class="team-one__title"><a href="instructor-details.html">سارة أحمد</a></h3>
                        <p class="team-one__sub-title">مدرسة اللغة العربية</p>
                    </div>
                </div>
            </div>
            <!--Team One Single End-->
            <!--Team One Single Start-->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                <div class="team-one__single">
                    <div class="team-one__img-box">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/images/team/team-1-3.jpg') }}" alt="">
                        </div>
                        <div class="team-one__social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-one__content">
                        <div class="team-one__shape">
                            <img src="{{ asset('assets/images/shapes/team-one-shape.png') }}" alt="">
                        </div>
                        <h3 class="team-one__title"><a href="instructor-details.html">محمد علي</a></h3>
                        <p class="team-one__sub-title">مدرس العلوم</p>
                    </div>
                </div>
            </div>
            <!--Team One Single End-->
        </div>
    </div>
</section>
<!--Team Page End-->
@endsection