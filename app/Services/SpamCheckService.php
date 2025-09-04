<?php

namespace App\Services;

class SpamCheckService
{
  public function checkForSpam(string $content): bool
  {
    sleep(3);

    $spamKeywords = [
      'visit my profile',
      'click here',
      'subscribe now',
      'free money',
      'work from home',
      'make money now $',
      'limited offer',
      'watch this video',
      'check my website',
      'earn cash fast',
    ];


    foreach ($spamKeywords as $keyword) {
      if (stripos($content, $keyword) !== false) {
        return true;
      }
    }

    return false;
  }
}