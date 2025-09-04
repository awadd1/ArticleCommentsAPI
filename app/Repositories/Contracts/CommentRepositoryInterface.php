<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;

interface CommentRepositoryInterface
{
  public function create(array $data): Comment;
  public function updateStatus(Comment $comment, string $status): Comment;
}