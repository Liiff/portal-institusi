@php
    $systemLinks = \App\Models\SiteLink::active()->get();
    if ($systemLinks->isEmpty()) {
        $systemLinks = collect([
            (object) ['label' => 'Sistem Informasi Akademik (SIAKAD)', 'url' => '#'],
            (object) ['label' => 'Portal PMB Mahasiswa Baru', 'url' => '#'],
            (object) ['label' => 'E-Learning Poliban', 'url' => '#'],
            (object) ['label' => 'SIPMA — Penelitian & Pengabdian', 'url' => '#'],
            (object) ['label' => 'E-Jurnal Ilmiah Poliban', 'url' => '#'],
            (object) ['label' => 'Repository Tugas Akhir', 'url' => '#'],
        ]);
    }
@endphp

<footer class="bg-primary text-on-primary">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-secondary-container font-display text-sm font-extrabold text-on-secondary-container">P</span>
                <div>
                    <p class="font-display text-lg font-extrabold leading-tight">POLIBAN</p>
                    <p class="text-xs text-on-primary-container">Politeknik Negeri Banjarmasin</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-6 text-on-primary-container">
                Jl. Brigjen H. Hasan Basry, Kayutangi,<br>
                Banjarmasin, Kalimantan Selatan 70123
            </p>
        </div>

        <nav aria-label="Tautan cepat">
            <h2 class="font-display text-base font-bold">Tautan Cepat</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ route('home') }}">Beranda Portal</a></li>
                <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ route('profile') }}">Profil &amp; Visi Misi</a></li>
                <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ route('news.index') }}">Berita &amp; Pengumuman</a></li>
                @auth
                    <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                @else
                    <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ route('login') }}">Login Administrator</a></li>
                @endauth
            </ul>
        </nav>

        <nav aria-label="Sistem informasi">
            <h2 class="font-display text-base font-bold">Sistem Informasi</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($systemLinks as $link)
                    <li><a class="text-on-primary-container transition hover:text-secondary-container" href="{{ $link->url }}">{{ $link->label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div class="border-t border-white/10">
        <p class="mx-auto max-w-7xl px-4 py-4 text-xs text-on-primary-container sm:px-6 lg:px-8">
            © {{ date('Y') }} Politeknik Negeri Banjarmasin. Seluruh hak cipta dilindungi.
        </p>
    </div>
</footer>
