<x-layouts.public title="Fasilitas" description="Fasilitas pendidikan dan praktik Politeknik Negeri Banjarmasin.">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary-container">Fasilitas Pendidikan &amp; Praktik</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Fasilitas Kampus</h1>
            <p class="mt-3 max-w-3xl leading-7 text-on-primary-container">Ruang praktik, laboratorium, dan layanan penunjang pembelajaran vokasi di Politeknik Negeri Banjarmasin.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($facilities as $facility)
                <article class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest shadow-sm">
                    @if ($facility->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image) }}" alt="{{ $facility->name }}" class="h-36 w-full object-cover">
                    @else
                        <div class="flex h-36 items-end bg-gradient-to-br from-primary-container to-primary p-4">
                            <span class="rounded-full bg-secondary-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container">{{ $facility->location }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <h2 class="font-display text-lg font-bold text-primary">{{ $facility->name }}</h2>
                        <p class="mt-1.5 text-sm leading-6 text-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                </article>
            @empty
                <p class="text-sm text-on-surface-variant">Belum ada fasilitas.</p>
            @endforelse
        </div>
    </section>
</x-layouts.public>
