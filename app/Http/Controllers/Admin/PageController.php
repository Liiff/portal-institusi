<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);
        $q = trim((string) $request->query('q', ''));

        $pages = Page::query()
            ->when($q !== '', fn ($query) => $query->whereLike('title', "%{$q}%")->orWhereLike('key', "%{$q}%")->orWhereLike('content', "%{$q}%"))
            ->latest()
            ->paginate(10)->withQueryString();

        return view('admin.pages.index', compact('pages', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.create', ['page' => new Page]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image') ? $this->storeImage($request->file('image'), 'pages') : null;

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil disimpan.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('admin.pages.edit', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->replaceImage($page->image, $request->file('image'), 'pages');

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);
        $this->deleteImage($page->image);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus.');
    }
}
