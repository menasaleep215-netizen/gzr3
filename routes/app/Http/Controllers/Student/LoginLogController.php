<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentLoginLog;

class LoginLogController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('student.login');
        }

        $logs = StudentLoginLog::where('student_id', $student->id)
            ->orderByDesc('logged_in_at')
            ->paginate(20);

        return view('student.logs.index', compact('logs'));
    }
}