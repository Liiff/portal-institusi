<x-layouts.public title="Profil" description="Profil, visi, dan misi Politeknik Negeri Banjarmasin.">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary-container">Profil Institusi &amp; Akademik</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Profil Politeknik Negeri Banjarmasin</h1>
            <p class="mt-3 max-w-3xl leading-7 text-on-primary-container">
                Mengenal visi, misi, dan sambutan pimpinan Politeknik Negeri Banjarmasin — perguruan tinggi vokasi negeri di Kalimantan Selatan yang berdiri sejak 1987.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-2">
            <article class="rounded-xl bg-primary p-8 text-on-primary">
                <h2 class="font-display text-xl font-bold text-secondary-container">Visi Institusi</h2>
                <p class="mt-3 font-display text-2xl font-bold leading-9">“{{ $vision }}”</p>
                <p class="mt-3 text-sm leading-6 text-on-primary-container">Berlandaskan nilai integritas, profesionalisme, dan kepedulian terhadap pembangunan berkelanjutan di Kalimantan Selatan.</p>
            </article>

            <article class="rounded-xl border border-outline-variant bg-surface-container-lowest p-8 shadow-sm">
                <h2 class="font-display text-xl font-bold text-primary">Misi Politeknik Negeri Banjarmasin</h2>
                <ol class="mt-4 space-y-3">
                    @foreach ($missions as $mission)
                        <li class="flex gap-3 text-sm leading-6 text-on-surface">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-secondary-container font-mono text-xs font-bold tabular-nums text-on-secondary-container">{{ $loop->iteration }}</span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </article>
        </div>

        <dl class="mt-10 grid grid-cols-2 gap-6 rounded-xl border border-outline-variant bg-surface-container-lowest px-6 py-8 shadow-sm lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="text-center sm:text-left">
                    <dd class="font-mono text-3xl font-medium tabular-nums text-primary">{{ $stat['value'] }}</dd>
                    <dt class="mt-1 text-sm text-on-surface-variant">{{ $stat['label'] }}</dt>
                </div>
            @endforeach
        </dl>

        <article class="mt-10 max-w-4xl">
            <x-section-heading title="Sambutan Pimpinan" />
            @if ($welcome)
                <blockquote class="-mt-4">
                    <p class="font-display text-xl font-bold leading-9 text-primary">“{{ $welcome->content }}”</p>
                    <footer class="mt-4">
                        <p class="font-semibold">Direktur Politeknik Negeri Banjarmasin</p>
                        <p class="text-sm text-on-surface-variant">Pimpinan Institusi</p>
                    </footer>
                </blockquote>
            @endif
        </article>
    </section>
</x-layouts.public>
