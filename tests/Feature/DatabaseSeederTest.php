<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_create_models_with_relations(): void
    {
        $post = Post::factory()->published()->create();
        $this->assertSame(Post::STATUS_PUBLISHED, $post->status);
        $this->assertInstanceOf(User::class, $post->user);
        $this->assertSame(User::ROLE_EDITOR, $post->user->role);

        $admin = User::factory()->admin()->create();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->posts()->exists() === false);
    }

    public function test_published_scope_excludes_drafts(): void
    {
        Post::factory()->published()->count(2)->create();
        Post::factory()->draft()->count(3)->create();

        $this->assertSame(2, Post::published()->count());
        $this->assertSame(5, Post::query()->count());
    }

    public function test_upcoming_scope_excludes_past_events(): void
    {
        Event::factory()->upcoming()->count(2)->create();
        Event::factory()->past()->count(2)->create();

        $this->assertSame(2, Event::upcoming()->count());
    }

    public function test_seeder_is_idempotent_and_creates_admin_from_config(): void
    {
        config([
            'admin.name' => 'Admin Uji',
            'admin.email' => 'admin-uji@example.com',
            'admin.password' => 'rahasia-uji',
        ]);

        $this->seed();

        $admin = User::where('email', 'admin-uji@example.com')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('rahasia-uji', $admin->password));

        $counts = [
            'users' => User::count(),
            'posts' => Post::count(),
            'events' => Event::count(),
        ];

        $this->seed();

        $this->assertSame($counts['users'], User::count());
        $this->assertSame($counts['posts'], Post::count());
        $this->assertSame($counts['events'], Event::count());
        $this->assertSame(1, User::where('email', 'admin-uji@example.com')->count());
        $this->assertSame(7, Post::published()->count());
    }
}
