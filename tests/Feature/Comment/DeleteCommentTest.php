<?php

namespace Comment;

use Src\Domain\Comments\Models\Comment;
use Src\Domain\Posts\Models\Post;
use Src\Domain\Users\Models\User;
use Tests\BaseTest;
use Tests\TestCase;

class DeleteCommentTest extends TestCase
{
    use BaseTest;

    public function test_it_can_delete_comment()
    {
        $this->setUser();

        $post = Post::factory()->create(['user_id' => $this->user->id]);
        $comment = Comment::factory()->create(['user_id' => $this->user->id, 'post_id' => $post->id]);

        $this->authJson(route('comments.delete', ['comment' => $comment->id]), method: 'DELETE')
            ->assertStatus(200);
    }

    public function test_it_handle_error_delete_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $comment = Comment::factory()->create(['user_id' => $user->id, 'post_id' => $post->id]);

        $this->authJson(route('comments.delete', ['comment' => $comment->id]), method: 'DELETE')
            ->assertStatus(401);
    }
}
