<?php

namespace Src\Domain\Users\Actions;

use Src\Domain\Users\DTO\Commands\RegisterUserCommand;
use Src\Domain\Users\Models\User;

class RegisterAction
{
    public function __invoke(RegisterUserCommand $command)
    {
        User::query()->create($command->toArray());
    }
}
