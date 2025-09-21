<?php

namespace Src\Domain\Comments\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Src\Domain\Posts\Models\Post;
use Src\Domain\Users\Models\User;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'user_id',
        'post_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(CommentVote::class, 'comment_id');
    }

    public function getRatingAttribute()
    {
        $likes = $this->votes()
            ->where('is_like', true)
            ->select(DB::raw("COUNT(*) as count"))
            ->first();

        $dislikes = $this->votes()
            ->where('is_like', false)
            ->select(DB::raw("COUNT(*) as count"))
            ->first();
        return $likes->count - $dislikes->count;
    }

    protected static function newFactory()
    {
        return \Database\Factories\CommentFactory::new();
    }
}
