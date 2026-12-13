<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    use GeneratesSlug;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Event::class);
        $q = trim((string) $request->query('q', ''));

        $events = Event::query()
            ->when($q !== '', fn ($query) => $query->whereLike('title', "%{$q}%")->orWhereLike('location', "%{$q}%")->orWhereLike('description', "%{$q}%"))
            ->orderBy('start_date')
            ->paginate(10)->withQueryString();

        return view('admin.events.index', compact('events', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Event::class);

        return view('admin.events.create', ['event' => new Event]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title'], Event::class, null, $data['slug'] ?? null);

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil disimpan.');
    }

    public function edit(Event $event): View
    {
        $this->authorize('update', $event);

        return view('admin.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], Event::class, $event->id, $data['slug']);
        } elseif ($data['title'] !== $event->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], Event::class, $event->id);
        } else {
            $data['slug'] = $event->slug;
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil dihapus.');
    }
}
