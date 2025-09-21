<?php

namespace User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Users\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_login_user(): void
    {
        User::factory()->create([
            'name' => fake()->name,
            'email' => $email = fake()->email,
            'password' => $password = fake()->password,
        ]);
        $this->postJson(route('user.login'), [
            'email' => $email,
            'password' => $password,
        ])->assertStatus(200)->assertJsonStructure([
            'user', 'token', 'token_type', 'expires_in'
        ]);
    }

    public function test_it_handle_error_login_user(): void
    {
        User::factory()->create(['email' => 'testlogin@gmail.com']);
        $this->postJson(route('user.login'), [
            'email' => 'fakelogin@gmail.com',
            'password' => '123456'
        ])->assertStatus(422);
    }
}
