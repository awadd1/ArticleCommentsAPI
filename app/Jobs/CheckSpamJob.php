<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Notifications\NewCommentNotification;
use App\Services\SpamCheckService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Enums\CommentStatus;

class CheckSpamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $commentId;


    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(int $commentId)
    {
        $this->commentId = $commentId;
    }

    public function handle(SpamCheckService $spamCheckService, CommentRepositoryInterface $commentRepository)
    {

        $comment = Comment::find($this->commentId);

        if (!$comment) {
            return;
        }


        $isSpam = $spamCheckService->checkForSpam($comment->content);

        if ($isSpam) {
            $commentRepository->updateStatus($comment, CommentStatus::SPAM->value);
        } else {
            $commentRepository->updateStatus($comment, CommentStatus::APPROVED->value);


            $articleAuthor = $comment->article?->author;

            if ($articleAuthor) {

                $articleAuthor->notify(new NewCommentNotification($comment));
            }
        }
    }
}
