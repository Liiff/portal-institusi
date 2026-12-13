<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    private Post $published;

    private Post $draft;

    private Post $announcement;

    protected function setUp(): void
    {
        parent::setUp();

        $this->published = Post::factory()->published()->news()->create([
            'title' => 'Berita Terbit Uji',
            'slug' => 'berita-terbit-uji',
            'excerpt' => 'Ringkasan terbit',
            'body' => "Paragraf pertama terbit.\n\nParagraf kedua terbit.",
        ]);
        $this->draft = Post::factory()->draft()->news()->create([
            'title' => 'Berita Draft Rahasia',
            'slug' => 'berita-draft-rahasia',
        ]);
        $this->announcement = Post::factory()->published()->announcement()->create([
            'title' => 'Pengumuman Resmi Uji',
            'slug' => 'pengumuman-resmi-uji',
        ]);

        HeroSlide::factory()->create(['title' => 'Slide Utama Uji', 'is_active' => true]);
        Page::create([
            'key' => Page::KEY_WELCOME,
            'title' => 'Sambutan Pimpinan',
            'content' => 'Selamat datang di portal uji.',
        ]);
        Page::create([
            'key' => Page::KEY_VISION_MISSION,
            'title' => 'Visi & Misi',
            'content' => "Visi: Visi Uji 2030.\n\nMisi:\n1. Misi pertama uji.\n2. Misi kedua uji.",
        ]);
        Event::factory()->upcoming()->create(['title' => 'Agenda Mendatang Uji']);
        Event::factory()->past()->create(['title' => 'Agenda Lampau Uji']);
    }

    public function test_homepage_shows_published_content_from_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Terbit Uji')
            ->assertSee('Pengumuman Resmi Uji')
            ->assertSee('Slide Utama Uji')
            ->assertSee('Selamat datang di portal uji.')
            ->assertSee('Agenda Mendatang Uji')
            ->assertDontSee('Berita Draft Rahasia')
            ->assertDontSee('Agenda Lampau Uji');
    }

    public function test_published_detail_is_visible_and_draft_is_not_found(): void
    {
        $this->get(route('news.show', $this->published->slug))
            ->assertOk()
            ->assertSee('Paragraf pertama terbit.')
            ->assertSee('Paragraf kedua terbit.');

        $this->get(route('news.show', $this->draft->slug))->assertNotFound();
    }

    public function test_news_search_and_type_filter_only_return_published(): void
    {
        $this->get(route('news.index', ['q' => 'Terbit']))
            ->assertOk()
            ->assertSee('Berita Terbit Uji');

        $this->get(route('news.index', ['q' => 'Rahasia']))
            ->assertOk()
            ->assertDontSee('Berita Draft Rahasia');

        $this->get(route('news.index', ['type' => 'pengumuman']))
            ->assertOk()
            ->assertSee('Pengumuman Resmi Uji')
            ->assertDontSee('Berita Terbit Uji');
    }

    public function test_profile_shows_vision_and_mission_from_database(): void
    {
        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi Uji 2030.')
            ->assertSee('Misi pertama uji.')
            ->assertSee('Misi kedua uji.');
    }

    public function test_events_page_only_shows_upcoming_events(): void
    {
        $this->get(route('events'))
            ->assertOk()
            ->assertSee('Agenda Mendatang Uji')
            ->assertDontSee('Agenda Lampau Uji');
    }
}
