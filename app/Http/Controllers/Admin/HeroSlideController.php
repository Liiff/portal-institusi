<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);
        $q = trim((string) $request->query('q', ''));

        $heroSlides = HeroSlide::query()
            ->when($q !== '', fn ($query) => $query->whereLike('title', "%{$q}%")->orWhereLike('description', "%{$q}%")->orWhereLike('badge', "%{$q}%"))
            ->orderBy('sort_order')->latest()
            ->paginate(10)->withQueryString();

        return view('admin.hero-slides.index', compact('heroSlides', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', ['heroSlide' => new HeroSlide(['is_active' => true])]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['image'] = $request->hasFile('image') ? $this->storeImage($request->file('image'), 'hero-slides') : null;

        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil disimpan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->replaceImage($heroSlide->image, $request->file('image'), 'hero-slides');

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);
        $this->deleteImage($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil dihapus.');
    }
}
