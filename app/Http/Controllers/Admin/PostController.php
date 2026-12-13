<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlug;
use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use GeneratesSlug, HandlesImageUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $type = $request->query('type');
        $q = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('user')
            ->when(in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true), fn ($query) => $query->where('type', $type))
            ->when($q !== '', function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('excerpt', "%{$q}%")
                    ->orWhereLike('category', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'type', 'q'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'post' => new Post(['type' => $request->query('type', Post::TYPE_NEWS), 'status' => Post::STATUS_DRAFT]),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title'], Post::class, null, $data['slug'] ?? null);
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? Post::STATUS_DRAFT;
        $data['published_at'] = ($data['status'] === Post::STATUS_PUBLISHED)
            ? ($data['published_at'] ?? now())
            : ($data['published_at'] ?? null);
        $data['image'] = $request->hasFile('image') ? $this->storeImage($request->file('image'), 'posts') : null;

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita/pengumuman berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], Post::class, $post->id, $data['slug']);
        } elseif ($data['title'] !== $post->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], Post::class, $post->id);
        } else {
            $data['slug'] = $post->slug;
        }

        $data['image'] = $this->replaceImage($post->image, $request->file('image'), 'posts');

        if (($data['status'] ?? Post::STATUS_DRAFT) === Post::STATUS_DRAFT && empty($data['published_at'] ?? null)) {
            $data['published_at'] = $post->published_at;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->deleteImage($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita/pengumuman berhasil dihapus.');
    }
}
