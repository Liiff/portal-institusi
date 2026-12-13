@props(['title' => 'Dashboard Admin'])

@php
    $menus = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'adminOnly' => false],
        ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Berita & Pengumuman', 'adminOnly' => false],
        ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'label' => 'Hero Slider', 'adminOnly' => true],
        ['route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'label' => 'Halaman (Sambutan & Visi-Misi)', 'adminOnly' => true],
        ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'label' => 'Program Studi', 'adminOnly' => true],
        ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'label' => 'Fasilitas', 'adminOnly' => true],
        ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni', 'adminOnly' => true],
        ['route' => 'admin.site-links.index', 'pattern' => 'admin.site-links.*', 'label' => 'Tautan Sistem', 'adminOnly' => true],
        ['route' => 'admin.events.index', 'pattern' => 'admin.events.*', 'label' => 'Agenda', 'adminOnly' => true],
        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Pengguna', 'adminOnly' => true],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Portal Admin Poliban</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@600;700;800&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low">
    <div class="flex min-h-screen flex-col lg:flex-row" x-data="{ open: false }">
        <aside class="bg-primary text-on-primary lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-72 lg:shrink-0 lg:flex-col">
            <div class="flex items-center justify-between px-5 py-4 lg:border-b lg:border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-container font-display text-sm font-extrabold text-on-secondary-container">P</span>
                    <span>
                        <span class="block font-display text-base font-extrabold leading-tight">POLIBAN</span>
                        <span class="block text-xs text-on-primary-container">Portal Admin</span>
                    </span>
                </a>
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu admin"
                        class="flex h-10 w-10 items-center justify-center rounded transition hover:bg-primary-container lg:hidden">
                    <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <nav class="hidden px-3 pb-4 lg:block lg:flex-1 lg:overflow-y-auto" :class="open && 'block'" aria-label="Navigasi admin">
                <ul class="space-y-1">
                    @foreach ($menus as $menu)
                        @if ($menu['adminOnly'] && ! auth()->user()?->isAdmin())
                            @continue
                        @endif
                        @php $active = request()->routeIs($menu['pattern']); @endphp
                        <li>
                            <a href="{{ route($menu['route']) }}"
                               class="block rounded px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-primary-container' }}"
                               @if($active) aria-current="page" @endif>{{ $menu['label'] }}</a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('home') }}" class="block rounded px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-container">Lihat Situs Publik</a>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-outline-variant bg-surface-bright px-4 py-3 sm:px-6 lg:px-8">
                <p class="truncate text-sm text-on-surface-variant">{{ $title }}</p>
                <div class="flex shrink-0 items-center gap-3">
                    <span class="hidden text-right sm:block">
                        <span class="block text-sm font-semibold leading-tight text-primary">{{ auth()->user()->name }}</span>
                        <span class="block text-xs capitalize leading-tight text-on-surface-variant">{{ auth()->user()->role }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded border border-outline-variant px-3 py-2 text-sm font-semibold text-primary transition hover:bg-surface-container-low">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded border border-success/30 bg-success-container/50 px-4 py-3 text-sm font-medium text-success" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded border border-error/30 bg-error-container/40 px-4 py-3 text-sm text-error" role="alert">
                        <p class="font-semibold">Periksa kembali isian berikut:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
