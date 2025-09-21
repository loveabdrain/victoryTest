<?php

namespace Src\Domain\Posts\DTO\Commands;

use Spatie\LaravelData\Data;


class UpdatePostCommand extends Data
{

    public function __construct(
        public ?string $title,
        public ?string $text,
    ){}
}
