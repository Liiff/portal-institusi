<x-layouts.public title="Beranda" description="Portal resmi Politeknik Negeri Banjarmasin.">
    {{-- Hero slider --}}
    <section class="bg-primary"
             x-data="{ active: 0, total: {{ count($heroSlides) }}, timer: null,
                       next() { this.active = (this.active + 1) % this.total },
                       prev() { this.active = (this.active - 1 + this.total) % this.total } }"
             x-init="timer = setInterval(() => next(), 6000)"
             @mouseenter="clearInterval(timer)" @mouseleave="timer = setInterval(() => next(), 6000)">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @foreach ($heroSlides as $slide)
                @php
                    $ctaUrl = $slide->cta_url ? (str_starts_with($slide->cta_url, 'http') ? $slide->cta_url : url($slide->cta_url)) : route('study-programs');
                    $slideImage = $slide->image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($slide->image) : null;
                @endphp
                <div x-show="active === {{ $loop->index }}" x-transition:enter="transition duration-300"
                     class="relative -mx-4 overflow-hidden px-4 py-14 sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8 lg:py-20 @unless($slideImage) bg-gradient-to-br from-primary to-primary-container @endunless">
                    @if ($slideImage)
                        <img src="{{ $slideImage }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-primary/70"></div>
                    @endif
                    <div class="relative max-w-3xl">
                        @if ($slide->badge)
                            <span class="inline-block rounded-full bg-secondary-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container">{{ $slide->badge }}</span>
                        @endif
                        <h1 class="mt-4 font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-[44px]">{{ $slide->title }}</h1>
                        <p class="mt-4 max-w-2xl text-base leading-7 text-on-primary-container">{{ $slide->description }}</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ $ctaUrl }}" class="rounded bg-secondary-container px-5 py-3 text-sm font-bold text-on-secondary-container transition hover:bg-accent">{{ $slide->cta_label ?? 'Selengkapnya' }}</a>
                            <a href="{{ route('profile') }}" class="rounded border border-white/40 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Profil Kampus</a>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute bottom-5 right-4 flex items-center gap-2 sm:right-6 lg:right-8">
                <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-secondary-container hover:text-on-secondary-container">‹</button>
                @foreach ($heroSlides as $slide)
                    <button type="button" @click="active = {{ $loop->index }}" :aria-current="active === {{ $loop->index }}"
                            aria-label="Ke slide {{ $loop->iteration }}"
                            class="h-2.5 rounded-full transition-all" :class="active === {{ $loop->index }} ? 'w-7 bg-secondary-container' : 'w-2.5 bg-white/50'"></button>
                @endforeach
                <button type="button" @click="next()" aria-label="Slide berikutnya" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-secondary-container hover:text-on-secondary-container">›</button>
            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="border-b border-outline-variant bg-surface-container-lowest" aria-label="Sekilas Poliban">
        <dl class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ($stats as $stat)
                <div class="text-center sm:text-left">
                    <dt class="order-2 mt-1 block text-sm text-on-surface-variant">{{ $stat['label'] }}</dt>
                    <dd class="order-1 font-mono text-3xl font-medium tabular-nums text-primary">{{ $stat['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Sambutan pimpinan --}}
    @if ($welcome)
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" aria-labelledby="sambutan-judul">
            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    @if ($welcome->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($welcome->image) }}" alt="{{ $welcome->title ?? 'Sambutan Pimpinan' }}" class="h-64 w-full rounded-xl object-cover">
                    @else
                        <div class="flex h-64 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-primary-container" role="img" aria-label="Foto Direktur Politeknik Negeri Banjarmasin">
                            <span class="font-display text-6xl font-extrabold text-secondary-container">D</span>
                        </div>
                    @endif
                </div>
                <div class="lg:col-span-8">
                    <x-section-heading :title="$welcome->title ?? 'Sambutan Pimpinan'" />
                    <blockquote class="-mt-4">
                        <p class="font-display text-xl font-bold leading-9 text-primary sm:text-2xl">“{{ $welcome->content }}”</p>
                        <footer class="mt-4">
                            <p class="text-base font-semibold text-on-surface">Direktur Politeknik Negeri Banjarmasin</p>
                            <p class="text-sm text-on-surface-variant">Pimpinan Institusi</p>
                        </footer>
                    </blockquote>
                    <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-secondary transition hover:text-primary">
                        Lihat Profil &amp; Visi Misi <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Berita terbaru --}}
    <section class="bg-surface-container-low" aria-labelledby="berita-judul">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <x-section-heading title="Berita Terbaru" description="Kabar prestasi, kerja sama, dan kegiatan kampus terbaru." :href="route('news.index', ['type' => 'berita'])" linkLabel="Lihat Semua Berita" />
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($latestNews as $post)
                    <x-news-card :post="$post" />
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Pengumuman + Agenda --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                <x-section-heading title="Pengumuman Resmi" :href="route('news.index', ['type' => 'pengumuman'])" linkLabel="Semua Pengumuman" />
                <ul class="divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface-container-lowest">
                    @forelse ($announcements as $post)
                        <li>
                            <a href="{{ route('news.show', $post->slug) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-surface-container-low">
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-secondary">{{ $post->category }} @if($post->published_at) · <span class="font-mono">{{ $post->published_at->translatedFormat('d M Y') }}</span> @endif</span>
                                    <span class="mt-1 block font-display text-base font-bold leading-snug text-primary">{{ $post->title }}</span>
                                </span>
                                <span aria-hidden="true" class="shrink-0 text-secondary">→</span>
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-4 text-sm text-on-surface-variant">Belum ada pengumuman.</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <x-section-heading title="Agenda Terdekat" :href="route('events')" linkLabel="Lihat Semua Agenda" />
                <div class="space-y-4">
                    @forelse ($upcomingEvents as $event)
                        <x-event-card :event="$event" />
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada agenda terdekat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Program studi & fasilitas --}}
    <section class="bg-surface-container-low" aria-labelledby="prodi-judul">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <x-section-heading title="Program Studi" description="Program studi jenjang diploma dan sarjana terapan berdasarkan jurusan." :href="route('study-programs')" linkLabel="Lihat Semua Program Studi" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($studyPrograms as $program)
                    <article class="rounded-md border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-secondary">{{ $program->department }}</p>
                        <h3 class="mt-1.5 font-display text-base font-bold leading-snug text-primary">{{ $program->name }}</h3>
                        <p class="mt-2 font-mono text-xs tabular-nums text-on-surface-variant">{{ $program->level }} · Akreditasi {{ $program->accreditation }}</p>
                    </article>
                @endforeach
            </div>

            <x-section-heading title="Fasilitas" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest shadow-sm">
                        @if ($facility->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image) }}" alt="{{ $facility->name }}" class="h-28 w-full object-cover">
                        @else
                            <div class="flex h-28 items-end bg-gradient-to-br from-primary-container to-primary p-4">
                                <span class="rounded-full bg-secondary-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container">{{ $facility->location }}</span>
                            </div>
                        @endif
                        <div class="p-5">
                            <h3 class="font-display text-base font-bold text-primary">{{ $facility->name }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="mt-6">
                <a href="{{ route('facilities') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary transition hover:text-primary">Lihat Semua Fasilitas <span aria-hidden="true">→</span></a>
            </p>
        </div>
    </section>

    {{-- Testimoni --}}
    @if ($testimonials->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" aria-labelledby="testimoni-judul">
            <x-section-heading title="Testimoni" description="Cerita dari mahasiswa, alumni, dan mitra industri Poliban." />
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <figure class="rounded-md border border-outline-variant bg-surface-container-lowest p-6 shadow-sm">
                        <blockquote class="text-sm leading-7 text-on-surface">“{{ $testimonial->quote }}”</blockquote>
                        <figcaption class="mt-4 border-t border-outline-variant pt-3">
                            <p class="text-sm font-semibold text-primary">{{ $testimonial->name }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $testimonial->role }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
