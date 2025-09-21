<?php

namespace Src\Domain\Posts\DTO\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Src\Domain\Comments\DTO\Data\CommentData;
use Src\Domain\Users\DTO\Data\UserData;
use Src\Infrastructure\DTO\Casts\DateFormattingCaster;

class PostWithCommentsData extends Data
{

    public function __construct(
        public string $id,
        public string $title,
        public string $text,
        public UserData $user,
        /** @var array<int, CommentData> */
        public array $comments,
        #[MapInputName('created_at')]
        #[WithCast(DateFormattingCaster::class)]
        public string $date
    )
    {
        $comments = $this->comments;
    }
}
