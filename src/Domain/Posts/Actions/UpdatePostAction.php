<?php

namespace Src\Domain\Posts\Actions;

use Src\Domain\Posts\DTO\Commands\UpdatePostCommand;
use Src\Domain\Posts\DTO\Data\PostData;
use Src\Domain\Posts\Models\Post;

class UpdatePostAction
{
    public function __invoke(Post $post, UpdatePostCommand $command)
    {
        $post->update(array_filter($command->toArray()));
        $post = Post::query()->with('user')->find($post->id);

        return PostData::from($post);
    }
}
