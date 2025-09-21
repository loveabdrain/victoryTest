<?php

namespace Src\Domain\Comments\DTO\Commands;

use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;

class VoteCommentCommand extends Data
{
    public function __construct(
        #[MapOutputName('is_like')]
        public bool $isLike,
    ){}
}
