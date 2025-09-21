<?php

namespace Src\Domain\Comments\DTO\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Src\Domain\Users\DTO\Data\UserData;
use Src\Infrastructure\DTO\Casts\DateFormattingCaster;

class CommentData extends Data
{
    public function __construct(
        public string $id,
        public string $text,
        public int $rating,
        public UserData $user,
        #[MapInputName('created_at')]
        #[WithCast(DateFormattingCaster::class)]
        public string $date
    ){}
}
