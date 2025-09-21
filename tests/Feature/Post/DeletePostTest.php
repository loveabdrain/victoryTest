<?php

namespace Post;

use Src\Domain\Posts\Models\Post;
use Src\Domain\Users\Models\User;
use Tests\BaseTest;
use Tests\TestCase;

class DeletePostTest extends TestCase
{
    use BaseTest;

    public function test_it_can_delete_post()
    {
        $this->setUser();

        $post = Post::factory()->create(['user_id' => $this->user->id]);

        $this->authJson(route('post.delete', ['post' => $post->id]), method: 'DELETE')
            ->assertStatus(200);
    }

    public function test_it_handle_error_delete_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $this->authJson(route('post.delete', ['post' => $post->id]), method: 'DELETE')
            ->assertStatus(401);
    }
}
