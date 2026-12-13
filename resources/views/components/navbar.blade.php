@props([])

@php
    $menus = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'profile', 'label' => 'Profil'],
        ['route' => 'study-programs', 'label' => 'Program Studi'],
        ['route' => 'facilities', 'label' => 'Fasilitas'],
        ['route' => 'news.index', 'label' => 'Berita'],
        ['route' => 'events', 'label' => 'Agenda'],
    ];
@endphp

<header class="sticky top-0 z-40 bg-primary text-on-primary shadow-md" x-data="{ open: false }">
    <div class="bg-primary-container text-xs">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-end gap-x-5 gap-y-1 px-4 py-2 sm:px-6 lg:px-8">
            <a href="#" class="font-semibold tracking-wide text-secondary-container transition hover:text-white">SIAKAD</a>
            <a href="#" class="font-semibold tracking-wide text-secondary-container transition hover:text-white">PMB 2026</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="font-semibold tracking-wide text-secondary-container transition hover:text-white">Portal Admin</a>
            @else
                <a href="{{ route('login') }}" class="font-semibold tracking-wide text-secondary-container transition hover:text-white">Portal Admin</a>
            @endauth
        </div>
    </div>

    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-secondary-container font-display text-sm font-extrabold text-on-secondary-container">P</span>
            <span class="min-w-0">
                <span class="block truncate font-display text-base font-extrabold leading-tight sm:text-lg">POLIBAN</span>
                <span class="block truncate text-xs text-on-primary-container">Politeknik Negeri Banjarmasin</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($menus as $menu)
                @php $active = request()->routeIs($menu['route']) || ($menu['route'] === 'news.index' && request()->routeIs('news.show')); @endphp
                <a href="{{ route($menu['route']) }}"
                   class="rounded px-3 py-2 text-sm font-semibold transition {{ $active ? 'bg-secondary-container text-on-secondary-container' : 'text-on-primary hover:bg-primary-container hover:text-white' }}"
                   @if($active) aria-current="page" @endif>{{ $menu['label'] }}</a>
            @endforeach
            <a href="#" class="ml-2 rounded bg-secondary-container px-4 py-2 text-sm font-bold text-on-secondary-container transition hover:bg-accent">Pendaftaran PMB</a>
        </nav>

        <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded transition hover:bg-primary-container lg:hidden"
                @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu">
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <nav x-show="open" x-cloak x-transition class="border-t border-white/10 px-4 pb-4 pt-2 lg:hidden" aria-label="Navigasi seluler">
        @foreach ($menus as $menu)
            @php $active = request()->routeIs($menu['route']) || ($menu['route'] === 'news.index' && request()->routeIs('news.show')); @endphp
            <a href="{{ route($menu['route']) }}"
               class="block rounded px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-primary-container' }}"
               @click="open = false" @if($active) aria-current="page" @endif>{{ $menu['label'] }}</a>
        @endforeach
        <a href="#" class="mt-2 block rounded bg-secondary-container px-3 py-2.5 text-sm font-bold text-on-secondary-container">Pendaftaran PMB</a>
    </nav>
</header>
