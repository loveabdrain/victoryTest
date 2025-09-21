<?php

namespace Src\Domain\Posts\Actions;

use Src\Domain\Posts\DTO\Data\PostWithCommentsData;
use Src\Domain\Posts\Models\Post;

class GetPostByIdAction
{
    public function __invoke(Post $post)
    {
        $post = Post::query()->with([
            'user',
            'comments',
            'comments.votes',
            'comments.user'
        ])->find($post->id);

        return PostWithCommentsData::from($post);
    }
}
