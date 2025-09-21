<?php

namespace Comment;

use Src\Domain\Posts\Models\Post;
use Tests\BaseTest;
use Tests\TestCase;

class CreateCommentTest extends TestCase
{
    use BaseTest;

    public function test_it_can_create_comment()
    {
        $this->setUser();

        $data = [
            'text' => 'Test comment'
        ];

        $post = Post::factory()->create();

        $this->authJson(route('comments.create', ['post' => $post->id]), data: $data)
            ->assertStatus(200);
    }

    public function test_it_handle_error_create_comment()
    {
        $post = Post::factory()->create();

        $data = [
            'text' => 'Test comment'
        ];
        $this->authJson(route('comments.create', ['post' => $post->id]), data: $data)
            ->assertStatus(401);

        $this->setUser();

        $data = [
            'title' => 'Test comment',
        ];

        $this->authJson(route('comments.create', ['post' => $post->id]), data: $data)
            ->assertStatus(422);
    }
}
