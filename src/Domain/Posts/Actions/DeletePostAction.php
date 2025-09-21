<?php

namespace Src\Domain\Posts\Actions;

use Src\Domain\Posts\Models\Post;

class DeletePostAction
{
    public function __invoke(Post $post)
    {
        return $post->delete();
    }
}
