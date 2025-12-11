@extends('student.master')
@section('title', 'سجل الدخول')
@section('content')
<div class="page-wrapper">
    <section class="course-details" style="position:relative; z-index:1; padding-bottom:2rem">
        <div class="container">
            <div class="content-card">
                <h3 class="card-title"><i class="fas fa-clock"></i> سجل الدخول</h3>
                @if($logs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>وقت الدخول</th>
                                <th>وقت الخروج</th>
                                <th>عنوان IP</th>
                                <th>المتصفح</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>{{ optional($log->logged_in_at)->format('Y-m-d H:i') }}</td>
                                <td>{{ optional($log->logged_out_at)->format('Y-m-d H:i') ?? '—' }}</td>
                                <td>{{ $log->ip_address ?? '—' }}</td>
                                <td style="max-width:500px">{{ Str::limit($log->user_agent, 120) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div>
                    {{ $logs->links() }}
                </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-list"></i>
                        <p>لا توجد سجلات دخول حالياً.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection