<?php

namespace App\Repositories\Eloquent;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentRepository implements CommentRepositoryInterface
{
  public function create(array $data): Comment
  {
    return Comment::create($data);
  }

  public function updateStatus(Comment $comment, string $status): Comment
  {
    $comment->status = $status;
    $comment->save();

    return $comment;
  }
}