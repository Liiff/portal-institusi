<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'type' => Post::TYPE_NEWS,
            'title' => 'Judul Uji',
            'slug' => '',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan uji',
            'body' => 'Isi konten uji.',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_editor_can_create_and_publish_post_with_auto_slug(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), $this->payload(['title' => 'Berita Editorial Poliban']))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Berita Editorial Poliban',
            'slug' => 'berita-editorial-poliban',
            'status' => Post::STATUS_PUBLISHED,
            'user_id' => $editor->id,
        ]);
    }

    public function test_auto_slug_is_made_unique(): void
    {
        Post::factory()->create(['slug' => 'judul-sama']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), $this->payload(['title' => 'Judul Sama']))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'judul-sama-2']);
    }

    public function test_manual_duplicate_slug_is_rejected(): void
    {
        Post::factory()->create(['slug' => 'slug-duplikat']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), $this->payload(['slug' => 'slug-duplikat']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Post::where('slug', 'slug-duplikat')->count());
    }

    public function test_editor_can_update_status_to_draft_so_post_disappears_publicly(): void
    {
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->published()->create(['user_id' => $editor->id]);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), $this->payload([
                'title' => $post->title,
                'slug' => $post->slug,
                'status' => Post::STATUS_DRAFT,
                'published_at' => '',
            ]))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertSame(Post::STATUS_DRAFT, $post->fresh()->status);
        $this->get(route('news.show', $post->slug))->assertNotFound();
    }

    public function test_valid_image_is_stored_on_configured_disk(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), $this->payload([
                'image' => UploadedFile::fake()->create('sampul.jpg', 512, 'image/jpeg'),
            ]))
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::latest('id')->first();
        $this->assertNotEmpty($post->image);
        Storage::disk($disk)->assertExists($post->image);
    }

    public function test_invalid_image_type_and_oversize_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), $this->payload([
                'image' => UploadedFile::fake()->create('animasi.gif', 100, 'image/gif'),
            ]))
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), $this->payload([
                'image' => UploadedFile::fake()->create('besar.jpg', 2049, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors('image');
    }

    public function test_editor_can_delete_post(): void
    {
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create(['user_id' => $editor->id]);

        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertModelMissing($post);
    }
}
