<x-layouts.public title="Program Studi" description="Daftar program studi Politeknik Negeri Banjarmasin berdasarkan jurusan.">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary-container">Direktori Akademik</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Program Studi Berdasarkan Jurusan</h1>
            <p class="mt-3 max-w-3xl leading-7 text-on-primary-container">Jajaran program studi vokasi Politeknik Negeri Banjarmasin untuk jenjang diploma dan sarjana terapan.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest shadow-sm">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low text-on-surface-variant">
                        <th scope="col" class="px-5 py-3 font-semibold">Jurusan</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Program Studi</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Jenjang</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Akreditasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($studyPrograms as $program)
                        <tr class="transition hover:bg-surface-container-low">
                            <td class="px-5 py-4 text-on-surface-variant">{{ $program['department'] }}</td>
                            <td class="px-5 py-4 font-display font-bold text-primary">{{ $program['name'] }}</td>
                            <td class="px-5 py-4 font-mono tabular-nums">{{ $program['level'] }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full bg-secondary-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-on-secondary-container">{{ $program['accreditation'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-on-surface-variant">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.public>
