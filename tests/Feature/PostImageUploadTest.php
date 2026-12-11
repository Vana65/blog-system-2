<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_post_with_an_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('posts.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false);

        $this->actingAs($user)
            ->post(route('posts.store'), [
                'title' => 'A post with an image',
                'body' => 'Post content',
                'image' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->assertRedirect();

        $post = Post::query()->firstOrFail();

        $this->assertSame($user->getKey(), $post->user_id);
        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);

        $imageUrl = Storage::disk('public')->url($post->image_path);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee($imageUrl);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($imageUrl);
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'A post without a valid image',
                'body' => 'Post content',
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('posts.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_image_larger_than_five_megabytes_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'A post with an oversized image',
                'body' => 'Post content',
                'image' => UploadedFile::fake()->image('oversized.jpg')->size(5121),
            ])
            ->assertRedirect(route('posts.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_guests_cannot_create_posts(): void
    {
        $this->get(route('posts.create'))
            ->assertRedirect(route('login'));
    }
}
