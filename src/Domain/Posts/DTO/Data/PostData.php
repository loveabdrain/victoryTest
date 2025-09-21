<?php

namespace Src\Domain\Posts\DTO\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Src\Domain\Users\DTO\Data\UserData;
use Src\Infrastructure\DTO\Casts\DateFormattingCaster;

class PostData extends Data
{

    public function __construct(
        public string $id,
        public string $title,
        public string $text,
        public UserData $user,
        #[MapInputName('created_at')]
        #[WithCast(DateFormattingCaster::class)]
        public string $date
    ){}
}
