<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $posts = $this->postsData();

        return view('public.home', [
            'heroSlides' => $this->heroSlides(),
            'welcome' => $this->welcomeSpeech(),
            'latestNews' => collect($posts)->where('type', 'news')->take(3)->values(),
            'announcements' => collect($posts)->where('type', 'announcement')->take(3)->values(),
            'studyPrograms' => collect($this->studyProgramsData())->take(6)->values(),
            'facilities' => collect($this->facilitiesData())->take(3)->values(),
            'testimonials' => $this->testimonials(),
            'upcomingEvents' => $this->upcomingEvents(3),
            'stats' => $this->stats(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile', [
            'vision' => $this->vision(),
            'missions' => $this->missions(),
            'welcome' => $this->welcomeSpeech(),
            'stats' => $this->stats(),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', [
            'studyPrograms' => $this->studyProgramsData(),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => $this->facilitiesData(),
        ]);
    }

    public function events(): View
    {
        return view('public.events', [
            'events' => $this->upcomingEvents(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $type = $request->query('type');
        $query = trim((string) $request->query('q', ''));

        $posts = collect($this->postsData())
            ->when($type === 'berita', fn ($items) => $items->where('type', 'news'))
            ->when($type === 'pengumuman', fn ($items) => $items->where('type', 'announcement'))
            ->when($query !== '', function ($items) use ($query) {
                return $items->filter(fn ($post) => str_contains(strtolower($post['title'].' '.$post['excerpt'].' '.$post['category']), strtolower($query)));
            })
            ->values();

        return view('public.news.index', [
            'posts' => $posts,
            'activeType' => in_array($type, ['berita', 'pengumuman'], true) ? $type : '',
            'query' => $query,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = collect($this->postsData())->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $related = collect($this->postsData())
            ->where('type', $post['type'])
            ->reject(fn ($item) => $item['slug'] === $slug)
            ->take(3)
            ->values();

        return view('public.news.show', [
            'post' => $post,
            'relatedPosts' => $related,
        ]);
    }

    private function upcomingEvents(?int $limit = null): array
    {
        $events = collect($this->eventsData())
            ->filter(fn ($event) => Carbon::parse($event['startDate'])->startOfDay()->gte(now()->startOfDay()))
            ->sortBy('startDate')
            ->values();

        return $limit === null ? $events->all() : $events->take($limit)->values()->all();
    }

    private function heroSlides(): array
    {
        return [
            [
                'title' => 'Mencetak Tenaga Profesional Vokasi Unggul di Kalimantan Selatan',
                'description' => 'Berdiri sejak 1987, Politeknik Negeri Banjarmasin menghadirkan pendidikan terapan berbasis kebutuhan industri melalui 5 jurusan dan program studi terakreditasi.',
                'ctaLabel' => 'Jelajahi Program Studi',
                'ctaRoute' => 'study-programs',
                'badge' => 'Perguruan Tinggi Vokasi Negeri',
                'gradient' => 'from-primary to-primary-container',
            ],
            [
                'title' => 'Innovation & Career Expo POLIBAN 2026',
                'description' => 'Mempertemukan karya teknologi terapan mahasiswa Poliban dengan puluhan mitra dunia usaha dan industri nasional.',
                'ctaLabel' => 'Baca Liputan Lengkap',
                'ctaRoute' => 'news.index',
                'badge' => 'Prestasi & Inovasi 2026',
                'gradient' => 'from-primary-container to-accent',
            ],
            [
                'title' => 'Membangun SDM Vokasi yang Adaptif, Inovatif, dan Berdaya Saing Global',
                'description' => 'Kurikulum terapan, riset inovatif, dan sinergi nyata dengan industri agar lulusan siap berkarya sejak hari pertama.',
                'ctaLabel' => 'Profil Kampus',
                'ctaRoute' => 'profile',
                'badge' => 'Profil Institusi',
                'gradient' => 'from-[#501F00] to-primary',
            ],
        ];
    }

    private function welcomeSpeech(): array
    {
        return [
            'quote' => 'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai institusi pendidikan tinggi vokasi negeri pertama di Kalimantan Selatan, kami terus memperkuat sinergi antara kurikulum terapan, riset inovatif, dan kebutuhan nyata industri agar setiap lulusan siap berkarya sejak hari pertama.',
            'name' => 'Direktur Politeknik Negeri Banjarmasin',
            'role' => 'Pimpinan Institusi — Periode 2024–2028',
        ];
    }

    private function vision(): string
    {
        return 'Menjadi Perguruan Tinggi Vokasi yang Unggul, Inovatif, dan Berdaya Saing Global pada Tahun 2030.';
    }

    private function missions(): array
    {
        return [
            'Menyelenggarakan pendidikan tinggi vokasi yang relevan dengan kebutuhan dunia usaha, industri, dan sektor publik.',
            'Mengembangkan penelitian terapan dan inovasi teknologi tepat guna bagi masyarakat dan mitra industri.',
            'Mewujudkan tata kelola perguruan tinggi yang transparan, akuntabel, dan berorientasi pada mutu layanan.',
        ];
    }

    private function stats(): array
    {
        return [
            ['value' => '5', 'label' => 'Jurusan'],
            ['value' => '20', 'label' => 'Program Studi'],
            ['value' => '5', 'label' => 'Penghargaan Anugerah Diktisaintek 2026'],
            ['value' => '85+', 'label' => 'Mitra Kerja Sama'],
        ];
    }

    private function studyProgramsData(): array
    {
        return [
            ['department' => 'Teknik Sipil & Kebumian', 'name' => 'Teknik Rekayasa Konstruksi Jalan & Jembatan', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Sipil & Kebumian', 'name' => 'Teknik Bangunan Rawa', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Sipil & Kebumian', 'name' => 'Teknik Pertambangan', 'level' => 'D3', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Mesin', 'name' => 'Teknologi Rekayasa Otomotif', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Mesin', 'name' => 'Teknologi Rekayasa Alat Berat', 'level' => 'D3', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Elektro', 'name' => 'Sistem Informasi Kota Cerdas', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Teknik Elektro', 'name' => 'Teknik Informatika', 'level' => 'D3', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Akuntansi', 'name' => 'Akuntansi Lembaga Keuangan Syariah', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
            ['department' => 'Administrasi Bisnis', 'name' => 'Bisnis Digital', 'level' => 'D4', 'accreditation' => 'Baik Sekali'],
        ];
    }

    private function facilitiesData(): array
    {
        return [
            ['name' => 'Lab Kota Cerdas & Informatika', 'description' => 'Kapasitas 40 workstation per ruang dengan akses server lokal.', 'detail' => 'Gedung Laboratorium Terpadu'],
            ['name' => 'Bengkel Mesin & Alat Berat', 'description' => 'Area praktik alat berat industri pertambangan dan manufaktur.', 'detail' => 'Workshop Teknik Mesin'],
            ['name' => 'Perpustakaan Pusat', 'description' => 'Koleksi buku, jurnal, dan repository tugas akhir yang dapat diakses mahasiswa dan dosen.', 'detail' => 'Lantai 2 Gedung Utama'],
            ['name' => 'Laboratorium Bahasa', 'description' => 'Fasilitas pembelajaran bahasa Inggris dan bahasa Indonesia untuk kebutuhan akademik dan industri.', 'detail' => 'Gedung Kuliah Bersama'],
            ['name' => 'Bengkel Sipil & Konstruksi', 'description' => 'Arena praktik konstruksi, material, dan pengujian tanah untuk program studi teknik sipil.', 'detail' => 'Workshop Teknik Sipil'],
            ['name' => 'Ruang LSP Poliban', 'description' => 'Tempat uji kompetensi dan sertifikasi profesi bekerja sama dengan lembaga sertifikasi terkait.', 'detail' => 'Gedung Laboratorium Terpadu'],
        ];
    }

    private function testimonials(): array
    {
        return [
            ['quote' => 'Pembelajaran berbasis proyek di Poliban membuat saya siap menghadapi pekerjaan nyata sejak magang pertama.', 'name' => 'Alumni Program Studi Teknik Informatika', 'role' => 'Software Developer, Mitra Industri'],
            ['quote' => 'Dosen dan fasilitas praktiknya sangat mendukung pengembangan kompetensi vokasi yang diakui industri.', 'name' => 'Mahasiswa Sarjana Terapan', 'role' => 'Program Studi Bisnis Digital'],
            ['quote' => 'Kerja sama Poliban dengan dunia usaha membuka banyak peluang riset terapan dan penyerapan lulusan.', 'name' => 'Mitra Dunia Usaha & Industri', 'role' => 'Perusahaan Manufaktur, Kalimantan Selatan'],
        ];
    }

    private function eventsData(): array
    {
        return [
            ['title' => 'Wisuda XXXVII Politeknik Negeri Banjarmasin', 'slug' => 'wisuda-xxxvii-poliban', 'startDate' => '2026-11-22', 'endDate' => '2026-11-22', 'time' => '08.00 WITA', 'location' => 'Aula Utama Poliban', 'description' => 'Pengukuhan lulusan ahli madya dan sarjana terapan.'],
            ['title' => 'Kuliah Umum Prodi Sistem Informasi', 'slug' => 'kuliah-umum-sistem-informasi', 'startDate' => '2026-12-16', 'endDate' => '2026-12-16', 'time' => '09.00 WITA', 'location' => 'Aula Utama Poliban', 'description' => 'Kuliah umum bertema kota cerdas bersama narasumber dari mitra industri teknologi.'],
            ['title' => 'Sertifikasi Kompetensi LSP Poliban', 'slug' => 'sertifikasi-kompetensi-lsp-poliban', 'startDate' => '2026-12-20', 'endDate' => '2026-12-21', 'time' => '08.00 WITA', 'location' => 'Gedung Laboratorium Terpadu', 'description' => 'Uji kompetensi bagi mahasiswa pada skema sertifikasi yang tersedia di LSP Poliban.'],
            ['title' => 'Pembukaan Jalur SNBP 2027', 'slug' => 'pembukaan-jalur-snbp-2027', 'startDate' => '2027-01-05', 'endDate' => '2027-01-05', 'time' => 'Daring', 'location' => 'Portal PMB Poliban', 'description' => 'Pembukaan pendaftaran jalur SNBP tahun akademik 2027/2028 melalui portal resmi.'],
            ['title' => 'Innovation & Career Expo POLIBAN 2026', 'slug' => 'innovation-career-expo-poliban-2026', 'startDate' => '2026-12-18', 'endDate' => '2026-12-19', 'time' => '09.00 WITA', 'location' => 'Kampus Poliban, Kayutangi', 'description' => 'Pameran karya inovasi mahasiswa dan bursa kerja bersama puluhan mitra industri.'],
        ];
    }

    private function postsData(): array
    {
        return [
            [
                'type' => 'news', 'category' => 'Prestasi', 'slug' => 'kemdiktisaintek-apresiasi-kinerja-poliban-2026',
                'title' => 'Kemdiktisaintek Apresiasi Kinerja Poliban Melalui Raihan 5 Penghargaan 2026',
                'excerpt' => 'Poliban membuktikan kualitas tata kelola perguruan tinggi vokasi melalui lima penghargaan nasional pada Anugerah Diktisaintek.',
                'date' => '2026-12-09', 'author' => 'Humas Poliban',
                'body' => [
                    'Kementerian Pendidikan Tinggi, Sains, dan Teknologi (Kemdiktisaintek) mengapresiasi kinerja Politeknik Negeri Banjarmasin melalui raihan lima penghargaan pada Anugerah Diktisaintek 2026.',
                    'Penghargaan tersebut mencakup kategori tata kelola, kerja sama industri, dan inovasi pembelajaran vokasi. Capaian ini menjadi bukti komitmen Poliban dalam menghadirkan pendidikan terapan yang relevan dengan kebutuhan dunia usaha dan industri.',
                    'Direktur Poliban menyampaikan apresiasi kepada seluruh sivitas akademika dan mitra. Penghargaan ini diharapkan menjadi motivasi untuk terus meningkatkan mutu layanan pendidikan, penelitian terapan, dan pengabdian kepada masyarakat.',
                ],
                'gradient' => 'from-primary to-primary-container',
            ],
            [
                'type' => 'news', 'category' => 'Kerja Sama', 'slug' => 'poliban-jalin-mou-program-rpl-lima-mitra',
                'title' => 'Perkuat Sinergi Industri, Poliban Jalin MoU Program RPL dengan Lima Mitra',
                'excerpt' => 'Kolaborasi Rekognisi Pembelajaran Lampau membuka akses peningkatan kualifikasi akademik bagi tenaga kerja profesional.',
                'date' => '2026-12-04', 'author' => 'Humas Poliban',
                'body' => [
                    'Politeknik Negeri Banjarmasin menjalin memorandum of understanding (MoU) program Rekognisi Pembelajaran Lampau (RPL) dengan lima mitra dunia usaha dan industri.',
                    'Melalui kerja sama ini, pengalaman kerja calon mahasiswa dapat diakui sebagai bagian dari capaian pembelajaran, sehingga proses studi menjadi lebih efisien tanpa mengurangi mutu akademik.',
                    'Program RPL ditujukan bagi tenaga kerja profesional yang ingin meningkatkan kualifikasi akademik ke jenjang diploma tiga maupun sarjana terapan di Poliban.',
                ],
                'gradient' => 'from-primary-container to-accent',
            ],
            [
                'type' => 'news', 'category' => 'Akademik', 'slug' => 'wisuda-xxxvii-poliban-kukuhkan-940-lulusan',
                'title' => 'Wisuda XXXVII Politeknik Negeri Banjarmasin Kukuhkan Lulusan Siap Kerja',
                'excerpt' => 'Sebanyak 940 wisudawan ahli madya dan sarjana terapan resmi dikukuhkan dengan sertifikasi kompetensi industri.',
                'date' => '2026-11-22', 'author' => 'Humas Poliban',
                'body' => [
                    'Politeknik Negeri Banjarmasin mengukuhkan 940 lulusan pada Wisuda XXXVII yang digelar di Aula Utama kampus Kayutangi, Banjarmasin.',
                    'Para wisudawan berasal dari jenjang diploma serta sarjana terapan di lima jurusan. Sebagian besar lulusan telah memperoleh sertifikasi kompetensi industri sesuai bidang keahliannya.',
                    'Dalam sambutannya, pimpinan Poliban berpesan agar lulusan terus mengembangkan diri dan menjaga nama baik almamater di dunia kerja maupun masyarakat.',
                ],
                'gradient' => 'from-[#0B2C5F] to-[#795900]',
            ],
            [
                'type' => 'news', 'category' => 'Kegiatan', 'slug' => 'innovation-career-expo-poliban-2026',
                'title' => 'Innovation & Career Expo POLIBAN 2026 Mempertemukan Mahasiswa dengan Mitra Industri',
                'excerpt' => 'Pameran karya teknologi terapan mahasiswa Poliban bersama puluhan mitra dunia usaha dan industri nasional.',
                'date' => '2026-12-08', 'author' => 'Humas Poliban',
                'body' => [
                    'Innovation & Career Expo POLIBAN 2026 mempertemukan karya teknologi terapan mahasiswa dengan puluhan mitra dunia usaha dan industri nasional.',
                    'Selain pameran produk inovasi, kegiatan ini juga menghadirkan sesi rekrutmen dan sharing karier bagi mahasiswa tingkat akhir dan alumni.',
                    'Melalui expo ini, Poliban memperkuat jejaring kemitraan sekaligus membuka peluang penyerapan lulusan oleh industri di Kalimantan Selatan dan nasional.',
                ],
                'gradient' => 'from-primary to-accent',
            ],
            [
                'type' => 'announcement', 'category' => 'Penerimaan', 'slug' => 'penetapan-keserumpunan-prodi-d4-teknik-bangunan-rawa',
                'title' => 'Penetapan Keserumpunan Program Studi D4 Teknik Bangunan Rawa',
                'excerpt' => 'Informasi resmi kategori ilmu rekayasa sipil untuk pendaftaran mahasiswa baru dan formasi ASN.',
                'date' => '2026-12-04', 'author' => 'Bagian Akademik',
                'body' => [
                    'Bersama ini disampaikan informasi resmi mengenai keserumpunan Program Studi D4 Teknik Bangunan Rawa untuk keperluan pendaftaran mahasiswa baru dan formasi aparatur sipil negara.',
                    'Calon pendaftar dan pemangku kepentingan dapat merujuk pada pengumuman resmi yang diterbitkan melalui kanal informasi Poliban sebelum melakukan pendaftaran.',
                    'Apabila terdapat perubahan, informasi terbaru akan diumumkan melalui halaman pengumuman pada portal resmi Politeknik Negeri Banjarmasin.',
                ],
                'gradient' => 'from-secondary to-primary-container',
            ],
            [
                'type' => 'announcement', 'category' => 'Kepegawaian', 'slug' => 'seleksi-penerimaan-tenaga-non-asn-poliban',
                'title' => 'Seleksi Penerimaan Tenaga Non-ASN Politeknik Negeri Banjarmasin',
                'excerpt' => 'Pengumuman seleksi penerimaan tenaga non-ASN dengan ketentuan dan jadwal yang berlaku.',
                'date' => '2026-11-28', 'author' => 'Bagian Kepegawaian',
                'body' => [
                    'Politeknik Negeri Banjarmasin membuka seleksi penerimaan tenaga non-ASN untuk mengisi kebutuhan pegawai pada unit-unit kerja di lingkungan kampus.',
                    'Pelamar wajib membaca ketentuan persyaratan, dokumen yang harus dilampirkan, serta jadwal tahapan seleksi sebagaimana tercantum dalam pengumuman resmi.',
                    'Seluruh proses seleksi tidak dipungut biaya. Informasi resmi hanya disampaikan melalui portal Politeknik Negeri Banjarmasin.',
                ],
                'gradient' => 'from-warning to-primary',
            ],
            [
                'type' => 'announcement', 'category' => 'Akademik', 'slug' => 'jadwal-sertifikasi-kompetensi-lsp-poliban-desember-2026',
                'title' => 'Jadwal Sertifikasi Kompetensi LSP Poliban Desember 2026',
                'excerpt' => 'Informasi jadwal uji kompetensi LSP Poliban bagi mahasiswa peserta sertifikasi.',
                'date' => '2026-12-10', 'author' => 'LSP Poliban',
                'body' => [
                    'Lembaga Sertifikasi Profesi (LSP) Politeknik Negeri Banjarmasin mengumumkan jadwal uji kompetensi bulan Desember 2026.',
                    'Peserta diharapkan hadir sesuai jadwal skema masing-masing, membawa dokumen persyaratan, dan mengikuti pengarahan teknis sebelum ujian berlangsung.',
                    'Informasi perubahan jadwal akan disampaikan melalui pengumuman resmi pada portal Poliban.',
                ],
                'gradient' => 'from-primary-container to-warning',
            ],
        ];
    }
}
