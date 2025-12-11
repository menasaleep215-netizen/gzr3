<div class="accrodion">
    <div class="accrodion-title">
        <div class="accrodion-title-box">
            <div class="accrodion-title__count"></div>
            <div class="accrodion-title-text" style="padding-right: {{ ($level ?? 0) * 24 }}px;">
                <h4>
                    {{ $folder->name }}
                    @php
                        // إيجاد أول درس بالمجلد لديه اختبار أو أسئلة
                        $quizLesson = isset($folder->lessons)
                            ? $folder->lessons->first(function ($l) {
                                try {
                                    $hasStatic = ($l->quiz()->exists() || $l->lessonQuestions()->exists());
                                    $hasFolderPool = $l->folder && $l->folder->questions()->exists();
                                    return ($hasStatic || $hasFolderPool);
                                } catch (\Throwable $e) {
                                    return false;
                                }
                            })
                            : null;
                    @endphp
                    
                </h4>
            </div>
        </div>
        @if(isset($quizLesson) && $quizLesson)
        <div class="accrodion-actions" style="margin-inline-start:auto; display:flex; align-items:center; gap:8px;">
            <a href="{{ route('student.folder.quiz', $folder->id) }}?mode=static" class="btn btn-warning btn-sm" title="اختبار الفصل - الأسئلة المرتبطة">اختبار الفصل</a>
            <a href="{{ route('student.folder.quiz', $folder->id) }}?mode=banks" class="btn btn-outline-warning btn-sm" title="اختبار الفصل - بنوك">اختبار الفصل (بنوك)</a>
        </div>
        @endif
        <ul class="accrodion-meta list-unstyled">
            <li>
                <p><span class="icon-book"></span>{{ $folder->lessons->count() }} درس</p>
            </li>
            @if($folder->children->count() > 0)
            <li>
                <p><span class="icon-folder"></span>{{ $folder->children->count() }} مجلد فرعي</p>
            </li>
            @endif
        </ul>
    </div>
    <div class="accrodion-content">
        <div class="inner">
            @if($folder->lessons->count() > 0)
            <ul class="accrodion-content__points list-unstyled">
                @foreach ($folder->lessons as $item)
                <li>
                    <p class="accrodion-content__points-text">
                        <span class="fal fa-video"></span>
                        <a href="{{ route('lesson', $item->id) }}" class="lesson-link" style="text-decoration:none; color:#2563eb; font-weight:700;">
                            {{ $item->title }}
                        </a>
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
            @endif

            @foreach($folder->children as $child)
                @include('student.partials.folder-accrodion', [
                    'folder' => $child,
                    'level' => ($level ?? 0) + 1,
                    'isAuthenticated' => $isAuthenticated,
                    'hasApprovedSubscription' => $hasApprovedSubscription,
                ])
            @endforeach
            
        </div><!-- /.inner -->
    </div>
</div>
