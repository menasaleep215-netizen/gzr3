@extends('student.master')
@section('title', 'إشعاراتي')
@section('content')
<body class="custom-cursor">
    <div class="page-wrapper">
        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div>
        </div>

        <section class="course-details">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" style="border-radius:16px; border:1px solid #eef2f7; box-shadow:0 10px 30px rgba(0,0,0,.06);">
                            <div class="card-header" style="border-radius:16px 16px 0 0;">
                                <h5 class="mb-0">إشعاراتي</h5>
                            </div>
                            <div class="card-body" style="padding:0;">
                                <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 16px; border-bottom:1px solid #eef2f7;">
                                    <span>لديك {{ $unreadCount ?? 0 }} إشعار غير مقروء</span>
                                    <form method="POST" action="{{ route('student.notifications.read_all') }}">
                                        @csrf
                                        <button type="submit" class="thm-btn" style="padding:6px 10px;">تعليم الكل كمقروء</button>
                                    </form>
                                </div>
                                <ul class="notif-list" style="list-style:none; margin:0; padding:0;">
                                    @forelse(($notifications ?? collect()) as $notification)
                                        <li class="notif-item" style="display:flex; gap:10px; padding:14px 16px; border-bottom:1px dashed #eef2f7;">
                                            <i class="fa-solid fa-bell notif-item-icon" aria-hidden="true" style="color: {{ is_null($notification->read_at) ? '#3498db' : '#95a5a6' }}; margin-top:3px;"></i>
                                            <div>
                                                <div class="notif-item-title" style="font-size:15px; font-weight:500;">{{ data_get($notification->data, 'title') ?? 'إشعار' }}</div>
                                                @if(data_get($notification->data, 'message'))
                                                    <div class="notif-item-message" style="font-size:14px; color:#374151; margin-top:8px;">
                                                        {!! data_get($notification->data, 'message') !!}
                                                    </div>
                                                @endif
                                                <div class="notif-item-time" style="font-size:12px; color:#6b7280; margin-top:6px;">{{ optional($notification->created_at)->diffForHumans() }}</div>
                                                @if(data_get($notification->data, 'teacher_notes'))
                                                    <div class="notif-item-notes" style="font-size:13px; color:#374151; margin-top:6px;">
                                                        <span style="font-weight:500;">ملاحظات المعلم:</span>
                                                        <div style="white-space: pre-wrap;">{{ data_get($notification->data, 'teacher_notes') }}</div>
                                                    </div>
                                                @endif
                                                @if(data_get($notification->data, 'course_url'))
                                                    <div class="mt-2">
                                                        <a href="{{ data_get($notification->data, 'course_url') }}" class="thm-btn" style="padding:6px 10px;">
                                                            الذهاب إلى صفحة المادة
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </li>
                                    @empty
                                        <li class="notif-item" style="padding:14px 16px;">لا توجد إشعارات حالياً</li>
                                    @endforelse
                                </ul>
                                @if(method_exists(($notifications ?? null), 'links'))
                                    <div style="padding:14px 16px;">
                                        {{ $notifications->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
@endsection
