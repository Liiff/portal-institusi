<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'heroSlides' => HeroSlide::active()->get(),
            'welcome' => Page::where('key', Page::KEY_WELCOME)->first(),
            'latestNews' => Post::published()->ofType(Post::TYPE_NEWS)->take(3)->get(),
            'announcements' => Post::published()->ofType(Post::TYPE_ANNOUNCEMENT)->take(3)->get(),
            'studyPrograms' => StudyProgram::query()->orderBy('sort_order')->orderBy('name')->take(6)->get(),
            'facilities' => Facility::query()->orderBy('sort_order')->take(3)->get(),
            'testimonials' => Testimonial::active()->get(),
            'upcomingEvents' => Event::upcoming()->take(3)->get(),
            'stats' => $this->stats(),
            'siteLinks' => SiteLink::active()->get(),
        ]);
    }

    public function profile(): View
    {
        $visionMission = Page::where('key', Page::KEY_VISION_MISSION)->first();
        [$vision, $missions] = $this->parseVisionMission($visionMission?->content);

        return view('public.profile', [
            'vision' => $vision,
            'missions' => $missions,
            'visionMissionPage' => $visionMission,
            'welcome' => Page::where('key', Page::KEY_WELCOME)->first(),
            'stats' => $this->stats(),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', [
            'studyPrograms' => StudyProgram::query()->orderBy('department')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function events(): View
    {
        return view('public.events', [
            'events' => Event::upcoming()->get(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $type = $request->query('type');
        $query = trim((string) $request->query('q', ''));

        $posts = Post::published()
            ->when($type === 'berita', fn ($items) => $items->ofType(Post::TYPE_NEWS))
            ->when($type === 'pengumuman', fn ($items) => $items->ofType(Post::TYPE_ANNOUNCEMENT))
            ->when($query !== '', function ($items) use ($query) {
                $items->whereLike('title', "%{$query}%")
                    ->orWhereLike('excerpt', "%{$query}%")
                    ->orWhereLike('category', "%{$query}%");
            })
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', [
            'posts' => $posts,
            'activeType' => in_array($type, ['berita', 'pengumuman'], true) ? $type : '',
            'query' => $query,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->first();

        abort_if($post === null, 404);

        $relatedPosts = Post::published()
            ->ofType($post->type)
            ->whereKeyNot($post->id)
            ->take(3)
            ->get();

        return view('public.news.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'paragraphs' => preg_split('/\R{2,}/', trim($post->body)) ?: [],
        ]);
    }

    private function stats(): array
    {
        return [
            ['value' => (string) StudyProgram::query()->distinct()->count('department'), 'label' => 'Jurusan'],
            ['value' => (string) StudyProgram::count(), 'label' => 'Program Studi'],
            ['value' => (string) Facility::count(), 'label' => 'Fasilitas'],
            ['value' => (string) Event::upcoming()->count(), 'label' => 'Agenda Mendatang'],
        ];
    }

    /**
     * @return array{0: ?string, 1: array<int, string>}
     */
    private function parseVisionMission(?string $content): array
    {
        if ($content === null || trim($content) === '') {
            return [null, []];
        }

        $vision = null;
        $missions = [];

        foreach (preg_split('/\R/', $content) ?: [] as $line) {
            $line = trim($line);

            if ($vision === null && str_starts_with($line, 'Visi:')) {
                $vision = trim(substr($line, strlen('Visi:')));
            } elseif (preg_match('/^\d+[.)]\s*(.+)$/', $line, $match)) {
                $missions[] = $match[1];
            }
        }

        return [$vision ?? trim($content), $missions];
    }
}
