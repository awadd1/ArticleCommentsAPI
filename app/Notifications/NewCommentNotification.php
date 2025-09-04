<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $article = $this->comment->article;
        return [
            'article_id' => $article->id,
            'article_title' => $article->title,
            'comment_id' => $this->comment->id,
            'comment_content' => $this->comment->content,
            'commented_by' => $this->comment->user->name,
        ];
    }
}