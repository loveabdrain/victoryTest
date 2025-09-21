<?php

namespace Src\Controllers;

use Illuminate\Http\JsonResponse;
use Src\Domain\Comments\Actions\CreateCommentAction;
use Src\Domain\Comments\Actions\DeleteCommentAction;
use Src\Domain\Comments\Actions\GetCommentListAction;
use Src\Domain\Comments\Actions\VoteCommentAction;
use Src\Domain\Comments\DTO\Commands\CreateCommentCommand;
use Src\Domain\Comments\DTO\Commands\VoteCommentCommand;
use Src\Domain\Comments\DTO\Query\GetListCommentQuery;
use Src\Domain\Comments\Models\Comment;
use Src\Domain\Posts\Models\Post;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    public function create(CreateCommentAction $action, CreateCommentCommand $command, Post $post)
    {
        return new JsonResponse($action($command, $post), Response::HTTP_OK);
    }

    public function delete(DeleteCommentAction $action, Comment $comment)
    {
        return new JsonResponse($action($comment), Response::HTTP_OK);
    }

    public function getList(GetCommentListAction $action, GetListCommentQuery $query, Post $post)
    {
        return new JsonResponse($action($query, $post), Response::HTTP_OK);
    }

    public function vote(VoteCommentAction $action, VoteCommentCommand $command, Comment $comment)
    {
        \Log::debug('xd', $command->toArray());
        return new JsonResponse($action($command, $comment), Response::HTTP_OK);
    }
}
