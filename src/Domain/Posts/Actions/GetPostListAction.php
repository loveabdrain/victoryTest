<?php

namespace Src\Domain\Posts\Actions;

use Illuminate\Support\Facades\DB;
use Src\Domain\Posts\DTO\Data\PostData;
use Src\Domain\Posts\DTO\Query\GetListPostQuery;
use Src\Domain\Posts\Models\Post;

class GetPostListAction
{
    public function __invoke(GetListPostQuery $query)
    {
        $posts = Post::query()
            ->with('user');

        $this->filters($posts, $query);

        $posts->orderBy($query->sortBy, $query->sortType);

        return PostData::collect($posts->paginate($query->limit));
    }

    public function filters(mixed $posts, GetListPostQuery $query)
    {
        if ($query->keyword) {
            $posts->where(DB::raw("LOWER(title)"), 'LIKE', "%$query->keyword%")
                ->orWhere(DB::raw("LOWER(text)"), 'LIKE', "%$query->keyword%");
        }
        if ($query->user_id) {
            $posts->where('user_id', $query->user_id);
        }
    }
}
