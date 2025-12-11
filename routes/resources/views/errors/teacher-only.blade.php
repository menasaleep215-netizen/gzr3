<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>هذه الصفحة مخصصة للمدرسين فقط</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="max-w-xl w-full bg-white shadow-lg rounded-2xl p-8 text-center">
        <div class="mx-auto mb-4 w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-8 h-8 text-indigo-600">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3m0 4h.01M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" />
            </svg>
        </div>
        <h1 class="text-2xl font-semibold text-gray-900 mb-2">وصول غير مصرح</h1>
        <p class="text-gray-600 mb-6">
            هذه الصفحة مخصصة للمدرسين فقط. إذا كنت طالباً، استخدم لوحة الطالب.
        </p>

        <div class="flex flex-wrap gap-3 justify-center">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                تسجيل الدخول كمدرس
            </a>
            <a href="{{ route('student.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                الذهاب إلى لوحة الطالب
            </a>
        </div>

        @if(auth()->check())
            <p class="mt-6 text-xs text-gray-500">
                تسجيل الدخول الحالي: {{ auth()->user()->name }}
            </p>
        @endif
    </div>
    <footer class="absolute bottom-4 text-center w-full text-xs text-gray-400">
        رمز الحالة: 403
    </footer>
    </body>
</html>