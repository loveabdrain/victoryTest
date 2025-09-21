<?php

namespace Src\Domain\Comments\DTO\Commands;

use Spatie\LaravelData\Data;


class CreateCommentCommand extends Data
{
    public function __construct(
        public string $text,
    ){}
}
