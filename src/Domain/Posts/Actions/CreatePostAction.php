<?php

namespace Src\Domain\Posts\Actions;

use Src\Domain\Posts\DTO\Commands\CreatePostCommand;
use Src\Domain\Users\Models\User;

class CreatePostAction
{
    public function __invoke(CreatePostCommand $command)
    {
        /** @var User $user */
        $user = auth()->user();

        $post = $user->posts()->create($command->toArray());

        return $post;
    }
}
