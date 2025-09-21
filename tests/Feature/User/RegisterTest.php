<?php

namespace User;

use Src\Domain\Users\Models\User;
use Tests\BaseTest;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use BaseTest;

    public function test_it_can_register_user(): void
    {
        $this->postJson(route('user.register'), data: [
            'name' => fake()->name,
            'email' => fake()->email,
            'password' => $passw = fake()->password,
            'password_confirmation' => $passw,
        ])->assertStatus(200);
    }

    public function test_it_handle_error_register_user(): void
    {
        $this->postJson(route('user.register'), data: [
            'name' => fake()->name,
            'password' => $passw = fake()->password,
            'password_confirmation' => $passw,
        ])->assertStatus(422);
    }
}
