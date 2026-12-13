<x-layouts.public title="Agenda" description="Agenda akademik dan kegiatan kampus Politeknik Negeri Banjarmasin.">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary-container">Agenda Akademik</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Agenda Kampus</h1>
            <p class="mt-3 max-w-3xl leading-7 text-on-primary-container">Kegiatan akademik yang akan datang, diurutkan dari yang terdekat.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl space-y-4">
            @forelse ($events as $event)
                <x-event-card :event="$event" />
            @empty
                <p class="rounded-md border border-outline-variant bg-surface-container-lowest p-6 text-sm text-on-surface-variant">Belum ada agenda yang akan datang.</p>
            @endforelse
        </div>
    </section>
</x-layouts.public>
