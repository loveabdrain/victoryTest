<?php

namespace Src\Domain\Comments\DTO\Query;

use Spatie\LaravelData\Data;


class GetListCommentQuery extends Data
{
    public function __construct(
        public ?int $page = 1,
        public ?int $limit = 10,
        public ?string $sortBy,
        public ?string $sortType,
    ){
        $this->sortBy = $this->sortBy ?? 'created_at';
        $this->sortType = $this->sortType ?? 'asc';
    }
}
