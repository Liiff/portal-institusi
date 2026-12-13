@props(['currentPath' => null])

<div>
    <label for="image" class="mb-1.5 block text-sm font-semibold text-primary">Gambar Sampul</label>

    @if ($currentPath)
        <div class="mb-3">
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($currentPath) }}" alt="Gambar saat ini" class="h-40 rounded-md border border-outline-variant object-cover">
            <p class="mt-1 font-mono text-xs text-on-surface-variant">{{ $currentPath }}</p>
        </div>
    @endif

    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
           class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white hover:file:bg-primary-container @error('image') border-error @enderror">

    @error('image')
        <p class="mt-1 text-sm text-error">{{ $message }}</p>
    @enderror

    <p class="mt-1 text-xs text-on-surface-variant">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan bila tidak ingin mengganti gambar saat ini.</p>
</div>
