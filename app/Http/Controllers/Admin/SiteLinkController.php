<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);
        $q = trim((string) $request->query('q', ''));

        $siteLinks = SiteLink::query()
            ->when($q !== '', fn ($query) => $query->whereLike('label', "%{$q}%")->orWhereLike('url', "%{$q}%"))
            ->orderBy('sort_order')->latest()
            ->paginate(10)->withQueryString();

        return view('admin.site-links.index', compact('siteLinks', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.site-links.create', ['siteLink' => new SiteLink(['is_active' => true])]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        SiteLink::create($data);

        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil disimpan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return view('admin.site-links.edit', compact('siteLink'));
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $siteLink->update($data);

        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil dihapus.');
    }
}
