<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_update_and_delete_any_users_post(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $post = $owner->posts()->create([
            'title' => 'Original title',
            'body' => 'Post body',
        ]);

        $this->actingAs($admin)
            ->putJson("/admin/posts/{$post->id}", ['title' => 'Updated title'])
            ->assertOk()
            ->assertJsonPath('title', 'Updated title');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated title',
        ]);

        $this->actingAs($admin)
            ->deleteJson("/admin/posts/{$post->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Post deleted');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_delete_a_user(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->deleteJson("/admin/users/{$user->id}")
            ->assertOk()
            ->assertJsonPath('message', 'User deleted');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_non_admin_receives_403_on_admin_post_routes(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = $owner->posts()->create([
            'title' => 'Original title',
            'body' => 'Post body',
        ]);

        $this->actingAs($otherUser)
            ->putJson("/admin/posts/{$post->id}", ['title' => 'Changed title'])
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original title',
        ]);
    }

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $this->delete('/admin/posts/1')->assertRedirect('/login');
    }

    public function test_admin_post_update_requires_a_title(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $post = $admin->posts()->create([
            'title' => 'Original title',
            'body' => 'Post body',
        ]);

        $this->actingAs($admin)
            ->putJson("/admin/posts/{$post->id}", ['title' => ''])
            ->assertUnprocessable()
            ->assertJsonPath('errors.title.0', 'The title field is required.');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original title',
        ]);
    }
}
