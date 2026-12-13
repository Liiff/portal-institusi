<x-layouts.public title="Login Administrator" description="Masuk ke akun pengelola Portal Poliban.">
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-md rounded-xl border border-outline-variant bg-surface-container-lowest p-8 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary">Portal Admin</p>
            <h1 class="mt-2 font-display text-2xl font-extrabold text-primary sm:text-3xl">Masuk ke Akun Pengelola</h1>
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">Login hanya untuk administrator dan editor konten. Tidak tersedia pendaftaran publik.</p>

            @if ($errors->any())
                <div class="mt-5 rounded border border-error/30 bg-error-container/40 px-4 py-3 text-sm text-error" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-primary">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20 @error('email') border-error @enderror">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-primary">Kata Sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-outline-variant accent-primary">
                    Ingat saya
                </label>

                <button type="submit" class="w-full rounded bg-primary px-5 py-3 text-sm font-bold text-on-primary transition hover:bg-primary-container">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </section>
</x-layouts.public>
