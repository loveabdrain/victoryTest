<?php

namespace Src\Domain\Posts\DTO\Commands;

use Spatie\LaravelData\Data;


class CreatePostCommand extends Data
{

    public function __construct(
        public string $title,
        public string $text,
    ){}
}
