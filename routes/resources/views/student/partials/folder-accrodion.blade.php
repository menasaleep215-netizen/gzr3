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
                                    return ($l->quiz()->exists() || $l->lessonQuestions()->exists());
                                } catch (\Throwable $e) {
                                    return false;
                                }
                            })
                            : null;
                    @endphp
                    @if(isset($quizLesson) && $quizLesson && isset($isAuthenticated) && $isAuthenticated && isset($hasApprovedSubscription) && $hasApprovedSubscription)
                        <a href="{{ route('student.folder.quiz', $folder->id) }}" class="thm-btn" style="margin-inline-start:.5rem; padding:.2rem .6rem; font-size:.85rem; background-color:#f59e0b; color:#111827; border-radius:999px;">
                            اختبار الفصل
                        </a>
                    @endif
                </h4>
            </div>
        </div>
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
                        {{ $item->title }}
                        @if(!$isAuthenticated || !$hasApprovedSubscription)
                            <span class="badge" title="مغلق">
                                <i class="far fa-lock-alt"></i>
                            </span>
                        @endif
                    </p>
                    <div class="accrodion-content__points-btn d-flex align-items-center gap-2">
                        @if($isAuthenticated && $hasApprovedSubscription)
                            <a href="{{ route('lesson', $item->id) }}">معاينة</a>
                            @php
                                // إذا كان للدرس اختبار أو أسئلة، أظهر رابط "اختبار الدرس"
                                $hasLessonQuiz = false;
                                try {
                                    $hasLessonQuiz = ($item->quiz()->exists() || $item->lessonQuestions()->exists());
                                } catch (\Throwable $e) {
                                    $hasLessonQuiz = false;
                                }
                            @endphp
                            @if($hasLessonQuiz)
                                <a href="{{ route('student.lesson.quiz', $item->id) }}?origin=lesson" class="thm-btn" style="padding:.2rem .6rem; font-size:.85rem; background-color:#3b82f6; color:#ffffff; border-radius:999px;">
                                    اختبار الدرس
                                </a>
                            @endif
                            <span class="accrodion-duration small text-muted" title="مدة الدرس" style="display:inline-flex; align-items:center; gap:4px;">
                                <i class="icon-clock"></i>
                                {{ $item->formatted_duration ?? ($item->duration ? $item->duration . ' دقيقة' : 'غير محدد') }}
                            </span>
                        @else
                            <a href="javascript:void(0)" class="disabled" aria-disabled="true" title="سجّل دخولك واشترك لفتح الدرس" onclick="return false;">مغلق</a>
                        @endif
                    </div>
                    <div class="accrodion-content__icon">
                        @if($isAuthenticated && $hasApprovedSubscription)
                            <span class="far fa-unlock"></span>
                        @else
                            <span class="far fa-lock-alt"></span>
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

            @if(isset($quizLesson) && $quizLesson)
            <div class="accrodion" style="margin-top:10px;">
                <div class="accrodion-title">
                    <div class="accrodion-title-box">
                        <div class="accrodion-title__count"></div>
                        <div class="accrodion-title-text">
                            <h4>اختبار الفصل</h4>
                        </div>
                    </div>
                </div>
                <div class="accrodion-content">
                    <div class="inner">
                        @if(isset($isAuthenticated) && $isAuthenticated && isset($hasApprovedSubscription) && $hasApprovedSubscription)
                            <a href="{{ route('student.folder.quiz', $folder->id) }}" class="thm-btn" style="padding:.35rem .8rem; font-size:.9rem; background-color:#3b82f6; color:#ffffff; border-radius:10px;">
                                بدء اختبار الفصل
                            </a>
                            <p class="small text-muted" style="margin-top:.5rem">يشمل أسئلة من دروس هذا الفصل.</p>
                        @else
                            <a href="javascript:void(0)" class="disabled" aria-disabled="true" title="سجّل دخولك واشترك لفتح اختبار الفصل" onclick="return false;">مغلق</a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div><!-- /.inner -->
    </div>
</div>