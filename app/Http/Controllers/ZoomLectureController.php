<?php

namespace App\Http\Controllers;

use App\Models\ZoomLecture;
use App\Models\Course;
use App\Models\CourseSubscription;
use Illuminate\Http\Request;
use App\Services\ZoomService;
use App\Services\TeamsService;

class ZoomLectureController extends Controller
{
    public function index(Request $request)
    {
        $course = $request->filled('course_id') ? Course::find($request->course_id) : null;
        $platform = $request->filled('platform') ? $request->platform : null;

        $query = ZoomLecture::with(['course','participants'])->orderBy('starts_at', 'desc');
        if ($course) {
            $query->where('course_id', $course->id);
        }
        if ($platform) {
            $query->where('platform', $platform);
        }
        $lectures = $query->paginate(15);

        $courses = Course::orderBy('order')->get();
        return view('zoom.index', compact('lectures', 'course', 'courses'));
    }

    public function create(Request $request)
    {
        $courses = Course::orderBy('order')->with(['approvedSubscriptions.student'])->get();
        $selectedCourse = null;
        if ($request->filled('course_id')) {
            $selectedCourse = Course::findOrFail($request->course_id);
        }
        // تحديد ما إذا كانت مفاتيح تيمز مضبوطة لتمكين خيار تيمز في الواجهة
        $teamsCfg = config('services.teams');
        $teamsConfigured = !empty($teamsCfg['tenant_id'])
            && !empty($teamsCfg['client_id'])
            && !empty($teamsCfg['client_secret'])
            && !empty($teamsCfg['organizer_id']);

        return view('zoom.create', compact('courses', 'selectedCourse', 'teamsConfigured'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'platform' => ['required', 'in:zoom,teams'],
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'participant_ids' => ['nullable', 'array'],
            'participant_ids.*' => ['integer', 'exists:students,id'],
            'manual_mode' => ['nullable', 'boolean'],
            'zoom_url' => ['nullable', 'url'],
            'zoom_meeting_id' => ['nullable', 'string', 'max:255'],
            'zoom_password' => ['nullable', 'string', 'max:255'],
            'teams_url' => ['nullable', 'url'],
            'teams_meeting_id' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_published'] = $data['is_published'] ?? true;
        $manualMode = (bool)($request->input('manual_mode'));

        // إنشاء الاجتماع وفق المنصة المختارة أو حفظ يدوي
        $startsAt = \Illuminate\Support\Carbon::parse($data['starts_at']);
        if ($manualMode) {
            if ($data['platform'] === 'teams') {
                if (empty($data['teams_url'])) {
                    return back()->withErrors(['teams_url' => 'يرجى إدخال رابط تيمز يدوياً.'])->withInput();
                }
            } else {
                if (empty($data['zoom_url'])) {
                    return back()->withErrors(['zoom_url' => 'يرجى إدخال رابط زووم يدوياً.'])->withInput();
                }
            }
        } else {
            if ($data['platform'] === 'teams') {
                $teamsConfig = config('services.teams');
                $missingKeys = [];
                if (empty($teamsConfig['tenant_id'])) $missingKeys[] = 'AZURE_TENANT_ID';
                if (empty($teamsConfig['client_id'])) $missingKeys[] = 'AZURE_CLIENT_ID';
                if (empty($teamsConfig['client_secret'])) $missingKeys[] = 'AZURE_CLIENT_SECRET';
                if (empty($teamsConfig['organizer_id'])) $missingKeys[] = 'MS_TEAMS_ORGANIZER_ID';

                if (!empty($missingKeys)) {
                    return back()
                        ->withErrors(['platform' => $missingKeys])
                        ->withInput();
                }
                try {
                    $teams = app(TeamsService::class);
                    $meeting = $teams->createMeeting($data['title'], $startsAt, $data['duration'] ?? null);
                } catch (\Throwable $e) {
                    return back()
                        ->withErrors(['platform' => 'تعذر إنشاء اجتماع تيمز: ' . $e->getMessage()])
                        ->withInput();
                }
                $data['teams_url'] = $meeting['join_url'] ?? null;
                $data['teams_meeting_id'] = $meeting['id'] ?? null;
            } else {
                $zoom = app(ZoomService::class);
                $meeting = $zoom->createMeeting($data['title'], $startsAt, $data['duration'] ?? null);
                $data['zoom_url'] = $meeting['join_url'] ?? null;
                $data['zoom_meeting_id'] = $meeting['id'] ?? null;
                $data['zoom_password'] = $meeting['password'] ?? null;
            }
        }

        $lecture = ZoomLecture::create($data);

        // ربط المشاركين الموافقين فقط لهذه الدورة
        $participantIds = collect($request->input('participant_ids', []))
            ->map(fn($id) => (int) $id)
            ->filter()
            ->unique();
        if ($participantIds->isNotEmpty()) {
            $allowedIds = CourseSubscription::where('course_id', $data['course_id'])
                ->where('status', 'approved')
                ->whereIn('student_id', $participantIds)
                ->pluck('student_id')
                ->all();
            $lecture->participants()->sync($allowedIds);
        }


        return redirect()->route('zoom-lectures.index', ['course_id' => $lecture->course_id])
            ->with('success', 'تم إنشاء المحاضرة وربطها بمنصة ' . $lecture->platform_label);
    }

    public function show(ZoomLecture $zoomLecture)
    {
        return view('zoom.show', compact('zoomLecture'));
    }

    public function edit(ZoomLecture $zoomLecture)
    {
        $courses = Course::orderBy('order')->get();
        return view('zoom.edit', compact('zoomLecture', 'courses'));
    }

    public function update(Request $request, ZoomLecture $zoomLecture)
    {
        // في حال عدم إرسال course_id من النموذج لأي سبب، نستخدم قيمة المحاضرة الحالية لتجنب فشل التحقق
        if (!$request->filled('course_id')) {
            $request->merge(['course_id' => $zoomLecture->course_id]);
        }
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'zoom_url' => ['nullable', 'url'],
            'zoom_meeting_id' => ['nullable', 'string', 'max:255'],
            'zoom_password' => ['nullable', 'string', 'max:255'],
            'teams_url' => ['nullable', 'url'],
            'teams_meeting_id' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_published'] = $data['is_published'] ?? true;
        $zoomLecture->update($data);
        return redirect()->route('zoom-lectures.index', ['course_id' => $zoomLecture->course_id])
            ->with('success', 'تم تحديث محاضرة زوم بنجاح');
    }

    public function destroy(ZoomLecture $zoomLecture)
    {
        $courseId = $zoomLecture->course_id;
        // حذف الاجتماع من المنصة إن أمكن
        try {
            if ($zoomLecture->platform === 'teams' && $zoomLecture->teams_meeting_id) {
                app(TeamsService::class)->deleteMeeting($zoomLecture->teams_meeting_id);
            } elseif ($zoomLecture->platform === 'zoom' && $zoomLecture->zoom_meeting_id) {
                app(ZoomService::class)->deleteMeeting($zoomLecture->zoom_meeting_id);
            }
        } catch (\Throwable $e) {
            // تجاهل الأخطاء لضمان حذف المحاضرة محلياً
        }
        $zoomLecture->delete();
        return redirect()->route('zoom-lectures.index', ['course_id' => $courseId])
            ->with('success', 'تم حذف المحاضرة');
    }

    public function studentIndex()
    {
        $student = auth('student')->user();
        // الدورات التي الطالب مشترك فيها ومقبول
        $courseIds = CourseSubscription::where('student_id', $student->id)
            ->where('status', 'approved')
            ->pluck('course_id');

        $lectures = ZoomLecture::with('course')
            ->whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->where(function($q) use ($student) {
                // إما أن المحاضرة ليست مخصصة لطلاب محددين (للجميع)
                $q->doesntHave('participants')
                // أو أن الطالب موجود ضمن قائمة المشاركين
                  ->orWhereHas('participants', function($sq) use ($student) {
                      $sq->where('students.id', $student->id);
                  });
            })
            ->orderBy('starts_at', 'desc')
            ->paginate(10);

        return view('student.zoom.index', compact('lectures'));
    }
}
