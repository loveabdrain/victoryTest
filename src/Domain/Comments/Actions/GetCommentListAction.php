<?php

namespace Src\Domain\Comments\Actions;

use Src\Domain\Comments\DTO\Data\CommentData;
use Src\Domain\Comments\DTO\Query\GetListCommentQuery;
use Src\Domain\Posts\Models\Post;

class GetCommentListAction
{
    public function __invoke(GetListCommentQuery $query, Post $post)
    {
        $comments = $post->comments();

        $comments->with('user')->orderBy($query->sortBy, $query->sortType);

        return CommentData::collect($comments->paginate($query->limit));
    }
}
