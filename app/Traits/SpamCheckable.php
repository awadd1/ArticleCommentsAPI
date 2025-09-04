<?php

namespace App\Traits;

use App\Services\SpamCheckService;

trait SpamCheckable
{
  public function isSpam(string $content): bool
  {
    $spamChecker = app(SpamCheckService::class);
    return $spamChecker->checkForSpam($content);
  }
}