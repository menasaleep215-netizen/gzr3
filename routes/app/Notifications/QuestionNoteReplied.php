<?php

namespace App\Notifications;

use App\Models\QuestionNoteReply;
use App\Models\StudentQuestionNote;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuestionNoteReplied extends Notification
{
    use Queueable;

    public function __construct(public StudentQuestionNote $note, public QuestionNoteReply $reply)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $question = $this->note->question;
        $questionTitle = $question ? str(strip_tags($question->question_text))->limit(60) : __('سؤال');
        $fullTitle = __('رد جديد على ملاحظة السؤال') . ': ' . ($question ? ('السؤال #' . $question->id . ' — ' . $questionTitle) : $questionTitle);

        return [
            'title' => $fullTitle,
            'message' => str($this->reply->content)->limit(140),
            'note_id' => $this->note->id,
            'question_id' => $this->note->question_id,
            'sender_type' => $this->reply->sender_type,
            'link' => route('question-notes.show', $this->note->id),
        ];
    }
}