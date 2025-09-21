<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Testing\TestResponse;
use Src\Domain\Users\Models\User;

trait BaseTest
{
    use RefreshDatabase;

    protected mixed $user = null;
    protected ?string $token = null;

    protected function authJson(string $uri, string $method = 'POST', array $data = [], array $headers = []): TestResponse
    {
        $headers['Authorization'] = 'Bearer '.$this->token;
        return $this->json($method, $uri, data: $data, headers: $headers);
    }

    private function setUser(): void
    {
        $this->withoutMiddleware(
            ThrottleRequests::class
        );

        /** @var User $user */
        $user = User::factory()->create();
        $this->token = auth('api')->fromUser($user);

        $this->user = $user;
    }
}
