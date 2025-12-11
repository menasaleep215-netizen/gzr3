<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str;

class SubscriptionStatusChanged extends Notification
{
    use Queueable;

    protected string $status;
    protected array $payload;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $status, array $payload = [])
    {
        $this->status = $status; // approved | rejected | pending
        $this->payload = $payload;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable): array
    {
        $statusLabel = [
            'approved' => 'تم قبول تسجيلك في المادة ',
            'rejected' => 'تم رفض طلب الاشتراك',
            'pending'  => 'تم استلام طلب الاشتراك بنجاح ',
            'paused'   => 'تم إيقاف الاشتراك مؤقتًا',
            'resumed'  => 'تم تشغيل الاشتراك',
        ][$this->status] ?? 'تحديث طلب الاشتراك';

        // رسائل مخصصة حسب حالة الاشتراك
        $message = null;
        if ($this->status === 'approved') {
            $subjectName = $this->payload['subject_name'] ?? 'المادة';
            $message = "اسم المادة: {$subjectName}\n\nيعطيك العافية، ونتمنى لك التوفيق والنجاح في دراستك 🌟\nولو احتجت أي مساعدة، لا تتردد تتواصل معنا.";
        } elseif ($this->status === 'pending') {
            $subjectName = $this->payload['subject_name'] ?? 'المادة';
            $message = "اسم المادة: {$subjectName}\n\nتم استلام طلب الاشتراك بنجاح، وسيتم مراجعته من قِبل الفريق المختص.\nراح توصلك رسالة تأكيد بعد الانتهاء من المراجعة.\nشكرًا لتعاونك 🙏";
        }

        return [
            'title' => $statusLabel,
            'message' => $message ?? $this->payload['message'] ?? null,
            'subject_id' => $this->payload['subject_id'] ?? null,
            'subject_name' => $this->payload['subject_name'] ?? null,
            'teacher_notes' => $this->payload['teacher_notes'] ?? null,
            'course_url' => $this->payload['course_url'] ?? null,
            'status' => $this->status,
        ];
    }
}