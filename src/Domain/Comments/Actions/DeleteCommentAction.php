<?php

namespace Src\Domain\Comments\Actions;

use Src\Domain\Comments\Models\Comment;
use Src\Domain\Users\Models\User;

class DeleteCommentAction
{
    public function __invoke(Comment $comment)
    {
        /** @var User $user */
        $user = auth()->user();

        if ($comment->user()->first()->id === $user->id) {
            return $comment->delete();
        }

        abort(403, "You can't delete a comment that wasn't left by you.");
    }
}
