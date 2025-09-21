<?php

namespace Src\Domain\Comments\Actions;

use Src\Domain\Comments\DTO\Commands\CreateCommentCommand;
use Src\Domain\Posts\Models\Post;
use Src\Domain\Users\Models\User;

class CreateCommentAction
{
    public function __invoke(CreateCommentCommand $command, Post $post)
    {
        /** @var User $user */
        $user = auth()->user();

        $comment = $post->comments()->create($command->toArray() + ['user_id' => $user->id]);

        return $comment;
    }
}
