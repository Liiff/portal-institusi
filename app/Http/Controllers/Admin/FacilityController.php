<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);
        $q = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%")->orWhereLike('description', "%{$q}%")->orWhereLike('location', "%{$q}%"))
            ->orderBy('sort_order')->latest()
            ->paginate(10)->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image') ? $this->storeImage($request->file('image'), 'facilities') : null;

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil disimpan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->replaceImage($facility->image, $request->file('image'), 'facilities');

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);
        $this->deleteImage($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
