<?php

namespace Post;

use Tests\BaseTest;
use Tests\TestCase;

class CreatePostTest extends TestCase
{
    use BaseTest;

    public function test_it_can_create_post()
    {
        $this->setUser();

        $data = [
            'title' => 'Test Post',
            'text' => 'This is a test post content',
            'user_id' => $this->user->id
        ];

        $this->authJson(route('post.create'), data: $data)
            ->assertStatus(200);
    }

    public function test_it_handle_error_create_post()
    {
        $data = [
            'title' => 'Test Post',
            'text' => 'Test Post Text'
        ];
        $this->authJson(route('post.create'), data: $data)
            ->assertStatus(401);

        $this->setUser();

        $data = [
            'title' => 'Test Post',
        ];

        $this->authJson(route('post.create'), data: $data)
            ->assertStatus(422);
    }
}
