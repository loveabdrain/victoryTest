<?php

namespace Src\Domain\Comments\Actions;

use Src\Domain\Comments\DTO\Commands\VoteCommentCommand;
use Src\Domain\Comments\Models\Comment;
use Src\Domain\Comments\Models\CommentVote;
use Src\Domain\Users\Models\User;

class VoteCommentAction
{
    public function __invoke(VoteCommentCommand $command, Comment $comment)
    {
        /** @var User $user */
        $user = auth()->user();

        $vote = $comment->votes()->where('user_id', $user->id)->first();

        if ($vote) {
            if ($vote->is_like === $command->isLike) {
                abort(422, 'You have already left such a rating for the comment');
            }
            else {
                $vote->update($command->toArray());
            }
        }
        else {
            $vote = $comment->votes()->create($command->toArray() + ['user_id' => $user->id]);
        }
        return $vote;
    }
}
