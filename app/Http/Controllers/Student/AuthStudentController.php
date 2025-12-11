<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use App\Models\SchoolClass;
use App\Models\StudentLoginLog;

class AuthStudentController extends Controller {

    public function showLoginForm() {
        return view('student.auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required'],
        ]);

        if (Auth::guard('student')->attempt($credentials, $request->filled('remember'))) {
            $student = Auth::guard('student')->user();
            if (!$student->is_active) {
                Auth::guard('student')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['username' => 'حسابك غير مفعل. يرجى انتظار تفعيل الحساب.'])->onlyInput('username');
            }
            $request->session()->regenerate();
            try {
                StudentLoginLog::create([
                    'student_id'   => $student->id,
                    'ip_address'   => $request->ip(),
                    'user_agent'   => substr((string) $request->userAgent(), 0, 5000),
                    'session_id'   => $request->session()->getId(),
                    'logged_in_at' => now(),
                ]);
            } catch (\Throwable $e) {
            }
            return redirect()->intended(route('student.dashboard', absolute: false))->with('success', 'مرحباً بك! تم تسجيل الدخول بنجاح 🎉');
        }
        return back()->withErrors([ 'username' => 'بيانات الاعتماد غير صحيحة.',])->onlyInput('username');
    }





    public function showRegisterForm() {
        $classes = SchoolClass::get();
        return view('student.auth.register', compact('classes'));
    }

    public function register(Request $request) {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'classe_id'  => ['required', 'string', 'max:255'],
            'username'   => ['required', 'string', 'max:255', 'unique:students'],
            'email'      => ['nullable', 'string', 'email', 'max:255', 'unique:students'],
            'phone'      => ['nullable', 'string', 'max:255', 'unique:students'],
            'password'   => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'       => 'الاسم مطلوب.',
            'classe_id.required'  => 'الصف مطلوب.',
            'username.required'   => 'اسم المستخدم مطلوب.',
            'username.unique'     => 'اسم المستخدم مستخدم من قبل.',
            'email.email'         => 'يجب إدخال بريد إلكتروني صحيح.',
            'email.unique'        => 'هذا البريد مسجل من قبل.',
            'password.required'   => 'كلمة المرور مطلوبة.',
            'password.min'        => 'كلمة المرور يجب أن لا تقل عن 6 أحرف.',
            'password.confirmed'  => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $student = Student::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'classe_id' => $request->classe_id,
            'password'  => Hash::make($request->password),
            'is_active' => false,
            'status'    => 'pending',
        ]);
        Auth::guard('student')->login($student);
        return redirect('/')->with('success', 'تم إنشاء الحساب بنجاح 🎉');
        // return redirect()->route('/')->with('success', 'تم إنشاء الحساب بنجاح 🎉');
    }













    public function logout(Request $request) {
        $student = Auth::guard('student')->user();
        $sessionId = $request->session()->getId();
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        try {
            if ($student) {
                \DB::table('student_login_logs')
                    ->where('student_id', $student->id)
                    ->whereNull('logged_out_at')
                    ->when($sessionId, function ($q) use ($sessionId) { $q->where('session_id', $sessionId); })
                    ->orderByDesc('logged_in_at')
                    ->limit(1)
                    ->update(['logged_out_at' => now()]);
            }
        } catch (\Throwable $e) {
        }
        return redirect('/')->with('success', 'تم تسجيل الخروج بنجاح. نراك قريباً! 👋');
    }
}