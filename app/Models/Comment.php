<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Traits\SpamCheckable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory,  SpamCheckable;

    protected $fillable = ['article_id', 'user_id', 'content', 'status'];

    protected $casts = [
        'status' => CommentStatus::class
    ];


    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
