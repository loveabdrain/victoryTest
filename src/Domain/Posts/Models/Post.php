<?php

namespace Src\Domain\Posts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Comments\Models\Comment;
use Src\Domain\Users\Models\User;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id')
            ->select('comments.*')
            ->selectRaw('COUNT(CASE WHEN comment_votes.is_like = true THEN 1 END) -
                     COUNT(CASE WHEN comment_votes.is_like = false THEN 1 END) as rating')
            ->leftJoin('comment_votes', 'comments.id', '=', 'comment_votes.comment_id')
            ->groupBy('comments.id')
            ->orderBy('rating', 'desc');
    }

    protected static function newFactory()
    {
        return \Database\Factories\PostFactory::new();
    }
}
