<?php

namespace App\Notifications;

use App\Models\StudentQuestionNote;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PublicNoteAdded extends Notification
{
    use Queueable;

    public StudentQuestionNote $note;

    public function __construct(StudentQuestionNote $note)
    {
        $this->note = $note;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $question = $this->note->question;
        $author = $this->note->student;
        $courseId = optional(optional($question)->lesson)->course_id;

        $link = route('student.questions.show', ['question' => $question?->id]) . '#public-notes';

        return [
            'type' => 'public_note',
            'note_id' => $this->note->id,
            'question_id' => $question?->id,
            'course_id' => $courseId,
            'author_id' => $author?->id,
            'author_name' => $author?->name,
            'content' => $this->note->content,
            'link' => $link,
        ];
    }
}