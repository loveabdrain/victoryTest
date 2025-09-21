<?php

namespace Post;

use Src\Domain\Posts\Models\Post;
use Tests\BaseTest;
use Tests\TestCase;

class GetPostTest extends TestCase
{
    use BaseTest;

    public function test_it_can_get_list_post()
    {
        $this->setUser();

        Post::factory(10)->create(['user_id' => $this->user->id]);

        $this->authJson(route('post.getList'), method: 'GET')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'text',
                        'user' => [
                            'id',
                            'name',
                            'email',
                        ],
                        'date'
                    ]
                ]
            ])
            ->assertStatus(200);
    }

    public function test_it_can_get_by_id_post()
    {
        $this->setUser();

        $post = Post::factory()->create(['user_id' => $this->user->id]);

        $result = $this->authJson(route('post.getById', ['post' => $post->id]), method: 'GET')
            ->assertStatus(200);

        $this->assertEquals($result['id'], $post->id);
    }

    public function test_it_handle_error_get_by_id_post()
    {
        $this->authJson(route('post.getById', ['post' => 222]), method: 'GET')
            ->assertStatus(404);
    }
}
