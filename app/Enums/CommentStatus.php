<?php

namespace App\Enums;

enum CommentStatus: string
{
  case PENDING = 'pending';
  case APPROVED = 'approved';
  case SPAM = 'spam';

  public static function all(): array
  {
    return [
      self::PENDING,
      self::APPROVED,
      self::SPAM,
    ];
  }
}