<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Lesson;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    /**
     * الحصول على معرف المستخدم الحالي من أي جارد
     */
    private function getCurrentUserId()
    {
        // التحقق من جارد الطلاب أولاً
        if (Auth::guard('student')->check()) {
            return Auth::guard('student')->id();
        }
        
        // التحقق من جارد المستخدمين العاديين (المعلمين والإداريين)
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        }
        
        return null;
    }

    /**
     * الحصول على معلومات المستخدم الحالي (النوع والمعرف)
     */
    private function getCurrentUserInfo()
    {
        // التحقق من جارد الطلاب أولاً
        if (Auth::guard('student')->check()) {
            return [
                'type' => 'App\\Models\\Student',
                'id' => Auth::guard('student')->id()
            ];
        }
        
        // التحقق من جارد المستخدمين العاديين (المعلمين والإداريين)
        if (Auth::guard('web')->check()) {
            return [
                'type' => 'App\\Models\\User',
                'id' => Auth::guard('web')->id()
            ];
        }
        
        return null;
    }

    /**
     * جلب رسائل الدرس
     */
    public function getLessonMessages($lessonId)
    {
        $messages = Chat::lessonChats($lessonId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'user_id' => $message->user_id,
                    'user' => [
                        'name' => $message->user->name ?? 'مستخدم',
                        'photo' => $message->user->photo ?? null,
                    ],
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                    'time_ago' => $message->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /**
     * جلب رسائل المجلد
     */
    public function getFolderMessages($folderId)
    {
        $messages = Chat::folderChats($folderId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->message,
                    'student_name' => $message->user->name ?? 'مستخدم',
                    'student_photo' => $message->user->photo ?? null,
                    'time_ago' => $message->created_at->diffForHumans(),
                    'created_at' => $message->created_at->format('Y-m-d H:i:s')
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /**
     * إرسال رسالة للدرس
     */
    public function sendLessonMessage(Request $request, $lessonId)
    {
        $userInfo = $this->getCurrentUserInfo();
        
        if (!$userInfo) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $chat = Chat::create([
            'chatter_type' => $userInfo['type'],
            'chatter_id' => $userInfo['id'],
            'lesson_id' => $lessonId,
            'message' => $request->message,
            'type' => 'lesson'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال الرسالة بنجاح',
            'chat' => $chat
        ]);
    }

    /**
     * إرسال رسالة للمجلد
     */
    public function sendFolderMessage(Request $request, $folderId)
    {
        $userInfo = $this->getCurrentUserInfo();
        
        if (!$userInfo) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $chat = Chat::create([
            'chatter_type' => $userInfo['type'],
            'chatter_id' => $userInfo['id'],
            'folder_id' => $folderId,
            'message' => $request->message,
            'type' => 'folder'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال الرسالة بنجاح',
            'chat' => $chat
        ]);
    }

    /**
     * حذف رسالة
     */
    public function deleteMessage($messageId)
    {
        $userInfo = $this->getCurrentUserInfo();
        
        if (!$userInfo) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $chat = Chat::where('id', $messageId)
                   ->where('chatter_type', $userInfo['type'])
                   ->where('chatter_id', $userInfo['id'])
                   ->first();

        if (!$chat) {
            return response()->json([
                'success' => false,
                'message' => 'الرسالة غير موجودة أو ليس لديك صلاحية لحذفها'
            ], 404);
        }

        $chat->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الرسالة بنجاح'
        ]);
    }

    /**
     * عرض صفحة الشات المنفصلة
     */
    public function chatPage()
    {
        return view('student.chat');
    }

    /**
     * عرض صفحة شات الدرس المنفصلة
     */
    public function lessonChatPage($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        
        return view('student.lesson-chat', compact('lesson'));
    }

    /**
     * جلب رسائل الشات العام
     */
    public function getGeneralMessages()
    {
        $messages = Chat::generalChats()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->message,
                    'student_name' => $message->user->name ?? 'مستخدم',
                    'student_photo' => $message->user->photo ?? null,
                    'time_ago' => $message->created_at->diffForHumans(),
                    'created_at' => $message->created_at->format('Y-m-d H:i:s')
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /**
     * إرسال رسالة للشات العام
     */
    public function sendGeneralMessage(Request $request)
    {
        $userInfo = $this->getCurrentUserInfo();
        
        if (!$userInfo) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $chat = Chat::create([
            'chatter_type' => $userInfo['type'],
            'chatter_id' => $userInfo['id'],
            'message' => $request->message,
            'type' => 'general'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال الرسالة بنجاح',
            'chat' => $chat
        ]);
    }
}