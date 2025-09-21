<?php

namespace Post;

use Src\Domain\Posts\Models\Post;
use Src\Domain\Users\Models\User;
use Tests\BaseTest;
use Tests\TestCase;

class UpdatePostTest extends TestCase
{
    use BaseTest;

    public function test_it_can_update_post()
    {
        $this->setUser();

        $post = Post::factory()->create(['user_id' => $this->user->id]);

        $data = [
            'title' => 'Test Post Edit',
        ];

        $result = $this->authJson(route('post.update', ['post' => $post->id]), method: 'PATCH', data: $data)
            ->assertStatus(200);
        $this->assertEquals($result['title'], $data['title']);
    }

    public function test_it_handle_error_update_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $data = [
            'title' => 'Test Post Edit'
        ];

        $this->authJson(route('post.update', ['post' => $post->id]), method: 'PATCH', data: $data)
            ->assertStatus(401);
    }
}
