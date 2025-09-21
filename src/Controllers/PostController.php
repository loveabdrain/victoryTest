<?php

namespace Src\Controllers;

use Illuminate\Http\JsonResponse;
use Src\Domain\Posts\Actions\CreatePostAction;
use Src\Domain\Posts\Actions\DeletePostAction;
use Src\Domain\Posts\Actions\GetPostByIdAction;
use Src\Domain\Posts\Actions\GetPostListAction;
use Src\Domain\Posts\Actions\UpdatePostAction;
use Src\Domain\Posts\DTO\Commands\CreatePostCommand;
use Src\Domain\Posts\DTO\Commands\UpdatePostCommand;
use Src\Domain\Posts\DTO\Query\GetListPostQuery;
use Src\Domain\Posts\Models\Post;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    public function create(CreatePostAction $action, CreatePostCommand $command)
    {
        return new JsonResponse($action($command), Response::HTTP_OK);
    }

    public function update(UpdatePostAction $action, UpdatePostCommand $command, Post $post)
    {
        return new JsonResponse($action($post, $command), Response::HTTP_OK);
    }

    public function delete(DeletePostAction $action, Post $post)
    {
        return new JsonResponse($action($post), Response::HTTP_OK);
    }

    public function getList(GetPostListAction $action, GetListPostQuery $query)
    {
        return new JsonResponse($action($query), Response::HTTP_OK);
    }

    public function getById(GetPostByIdAction $action, Post $post)
    {
        return new JsonResponse($action($post), Response::HTTP_OK);
    }
}
