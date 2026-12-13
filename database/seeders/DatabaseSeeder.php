<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->seedAdmin();
        $this->seedPages();
        $this->seedPosts($admin);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedHeroSlides();
        $this->seedTestimonials();
        $this->seedSiteLinks();
        $this->seedEvents();
    }

    private function seedAdmin(): ?User
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (empty($email) || empty($password)) {
            return null;
        }

        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name', 'Administrator'),
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }

    private function seedPages(): void
    {
        Page::updateOrCreate(
            ['key' => Page::KEY_WELCOME],
            [
                'title' => 'Sambutan Pimpinan',
                'content' => 'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai institusi pendidikan tinggi vokasi negeri pertama di Kalimantan Selatan, kami terus memperkuat sinergi antara kurikulum terapan, riset inovatif, dan kebutuhan nyata industri agar setiap lulusan siap berkarya sejak hari pertama.',
            ]
        );

        Page::updateOrCreate(
            ['key' => Page::KEY_VISION_MISSION],
            [
                'title' => 'Visi & Misi',
                'content' => "Visi: Menjadi Perguruan Tinggi Vokasi yang Unggul, Inovatif, dan Berdaya Saing Global pada Tahun 2030.\n\nMisi:\n1. Menyelenggarakan pendidikan tinggi vokasi yang relevan dengan kebutuhan dunia usaha, industri, dan sektor publik.\n2. Mengembangkan penelitian terapan dan inovasi teknologi tepat guna bagi masyarakat dan mitra industri.\n3. Mewujudkan tata kelola perguruan tinggi yang transparan, akuntabel, dan berorientasi pada mutu layanan.",
            ]
        );
    }

    private function seedPosts(?User $admin): void
    {
        $posts = [
            [
                'type' => Post::TYPE_NEWS, 'category' => 'Prestasi', 'slug' => 'kemdiktisaintek-apresiasi-kinerja-poliban-2026',
                'title' => 'Kemdiktisaintek Apresiasi Kinerja Poliban Melalui Raihan 5 Penghargaan 2026',
                'excerpt' => 'Poliban membuktikan kualitas tata kelola perguruan tinggi vokasi melalui lima penghargaan nasional pada Anugerah Diktisaintek.',
                'body' => "Kementerian Pendidikan Tinggi, Sains, dan Teknologi (Kemdiktisaintek) mengapresiasi kinerja Politeknik Negeri Banjarmasin melalui raihan lima penghargaan pada Anugerah Diktisaintek 2026.\n\nPenghargaan tersebut mencakup kategori tata kelola, kerja sama industri, dan inovasi pembelajaran vokasi. Capaian ini menjadi bukti komitmen Poliban dalam menghadirkan pendidikan terapan yang relevan dengan kebutuhan dunia usaha dan industri.",
                'published_at' => '2026-12-09 09:00:00',
            ],
            [
                'type' => Post::TYPE_NEWS, 'category' => 'Kerja Sama', 'slug' => 'poliban-jalin-mou-program-rpl-lima-mitra',
                'title' => 'Perkuat Sinergi Industri, Poliban Jalin MoU Program RPL dengan Lima Mitra',
                'excerpt' => 'Kolaborasi Rekognisi Pembelajaran Lampau membuka akses peningkatan kualifikasi akademik bagi tenaga kerja profesional.',
                'body' => "Politeknik Negeri Banjarmasin menjalin memorandum of understanding (MoU) program Rekognisi Pembelajaran Lampau (RPL) dengan lima mitra dunia usaha dan industri.\n\nMelalui kerja sama ini, pengalaman kerja calon mahasiswa dapat diakui sebagai bagian dari capaian pembelajaran, sehingga proses studi menjadi lebih efisien tanpa mengurangi mutu akademik.",
                'published_at' => '2026-12-04 09:00:00',
            ],
            [
                'type' => Post::TYPE_NEWS, 'category' => 'Akademik', 'slug' => 'wisuda-xxxvii-poliban-kukuhkan-940-lulusan',
                'title' => 'Wisuda XXXVII Politeknik Negeri Banjarmasin Kukuhkan Lulusan Siap Kerja',
                'excerpt' => 'Sebanyak 940 wisudawan ahli madya dan sarjana terapan resmi dikukuhkan dengan sertifikasi kompetensi industri.',
                'body' => "Politeknik Negeri Banjarmasin mengukuhkan 940 lulusan pada Wisuda XXXVII yang digelar di Aula Utama kampus Kayutangi, Banjarmasin.\n\nPara wisudawan berasal dari jenjang diploma serta sarjana terapan di lima jurusan. Sebagian besar lulusan telah memperoleh sertifikasi kompetensi industri sesuai bidang keahliannya.",
                'published_at' => '2026-11-22 09:00:00',
            ],
            [
                'type' => Post::TYPE_NEWS, 'category' => 'Kegiatan', 'slug' => 'innovation-career-expo-poliban-2026',
                'title' => 'Innovation & Career Expo POLIBAN 2026 Mempertemukan Mahasiswa dengan Mitra Industri',
                'excerpt' => 'Pameran karya teknologi terapan mahasiswa Poliban bersama puluhan mitra dunia usaha dan industri nasional.',
                'body' => "Innovation & Career Expo POLIBAN 2026 mempertemukan karya teknologi terapan mahasiswa dengan puluhan mitra dunia usaha dan industri nasional.\n\nSelain pameran produk inovasi, kegiatan ini juga menghadirkan sesi rekrutmen dan sharing karier bagi mahasiswa tingkat akhir dan alumni.",
                'published_at' => '2026-12-08 09:00:00',
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT, 'category' => 'Penerimaan', 'slug' => 'penetapan-keserumpunan-prodi-d4-teknik-bangunan-rawa',
                'title' => 'Penetapan Keserumpunan Program Studi D4 Teknik Bangunan Rawa',
                'excerpt' => 'Informasi resmi kategori ilmu rekayasa sipil untuk pendaftaran mahasiswa baru dan formasi ASN.',
                'body' => "Bersama ini disampaikan informasi resmi mengenai keserumpunan Program Studi D4 Teknik Bangunan Rawa untuk keperluan pendaftaran mahasiswa baru dan formasi aparatur sipil negara.\n\nCalon pendaftar dan pemangku kepentingan dapat merujuk pada pengumuman resmi yang diterbitkan melalui kanal informasi Poliban sebelum melakukan pendaftaran.",
                'published_at' => '2026-12-04 09:00:00',
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT, 'category' => 'Kepegawaian', 'slug' => 'seleksi-penerimaan-tenaga-non-asn-poliban',
                'title' => 'Seleksi Penerimaan Tenaga Non-ASN Politeknik Negeri Banjarmasin',
                'excerpt' => 'Pengumuman seleksi penerimaan tenaga non-ASN dengan ketentuan dan jadwal yang berlaku.',
                'body' => "Politeknik Negeri Banjarmasin membuka seleksi penerimaan tenaga non-ASN untuk mengisi kebutuhan pegawai pada unit-unit kerja di lingkungan kampus.\n\nPelamar wajib membaca ketentuan persyaratan, dokumen yang harus dilampirkan, serta jadwal tahapan seleksi sebagaimana tercantum dalam pengumuman resmi.",
                'published_at' => '2026-11-28 09:00:00',
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT, 'category' => 'Akademik', 'slug' => 'jadwal-sertifikasi-kompetensi-lsp-poliban-desember-2026',
                'title' => 'Jadwal Sertifikasi Kompetensi LSP Poliban Desember 2026',
                'excerpt' => 'Informasi jadwal uji kompetensi LSP Poliban bagi mahasiswa peserta sertifikasi.',
                'body' => "Lembaga Sertifikasi Profesi (LSP) Politeknik Negeri Banjarmasin mengumumkan jadwal uji kompetensi bulan Desember 2026.\n\nPeserta diharapkan hadir sesuai jadwal skema masing-masing, membawa dokumen persyaratan, dan mengikuti pengarahan teknis sebelum ujian berlangsung.",
                'published_at' => '2026-12-10 09:00:00',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, [
                    'user_id' => $admin?->id,
                    'status' => Post::STATUS_PUBLISHED,
                ])
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            ['Teknik Sipil & Kebumian', 'Teknik Rekayasa Konstruksi Jalan & Jembatan', 'D4'],
            ['Teknik Sipil & Kebumian', 'Teknik Bangunan Rawa', 'D4'],
            ['Teknik Sipil & Kebumian', 'Teknik Pertambangan', 'D3'],
            ['Teknik Mesin', 'Teknologi Rekayasa Otomotif', 'D4'],
            ['Teknik Mesin', 'Teknologi Rekayasa Alat Berat', 'D3'],
            ['Teknik Elektro', 'Sistem Informasi Kota Cerdas', 'D4'],
            ['Teknik Elektro', 'Teknik Informatika', 'D3'],
            ['Akuntansi', 'Akuntansi Lembaga Keuangan Syariah', 'D4'],
            ['Administrasi Bisnis', 'Bisnis Digital', 'D4'],
        ];

        foreach ($programs as $index => [$department, $name, $level]) {
            StudyProgram::updateOrCreate(
                ['name' => $name],
                ['department' => $department, 'level' => $level, 'accreditation' => 'Baik Sekali', 'sort_order' => $index]
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['Lab Kota Cerdas & Informatika', 'Kapasitas 40 workstation per ruang dengan akses server lokal.', 'Gedung Laboratorium Terpadu'],
            ['Bengkel Mesin & Alat Berat', 'Area praktik alat berat industri pertambangan dan manufaktur.', 'Workshop Teknik Mesin'],
            ['Perpustakaan Pusat', 'Koleksi buku, jurnal, dan repository tugas akhir yang dapat diakses mahasiswa dan dosen.', 'Lantai 2 Gedung Utama'],
            ['Laboratorium Bahasa', 'Fasilitas pembelajaran bahasa Inggris dan bahasa Indonesia untuk kebutuhan akademik dan industri.', 'Gedung Kuliah Bersama'],
            ['Bengkel Sipil & Konstruksi', 'Arena praktik konstruksi, material, dan pengujian tanah untuk program studi teknik sipil.', 'Workshop Teknik Sipil'],
            ['Ruang LSP Poliban', 'Tempat uji kompetensi dan sertifikasi profesi bekerja sama dengan lembaga sertifikasi terkait.', 'Gedung Laboratorium Terpadu'],
        ];

        foreach ($facilities as $index => [$name, $description, $location]) {
            Facility::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'location' => $location, 'sort_order' => $index]
            );
        }
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'title' => 'Mencetak Tenaga Profesional Vokasi Unggul di Kalimantan Selatan',
                'description' => 'Berdiri sejak 1987, Politeknik Negeri Banjarmasin menghadirkan pendidikan terapan berbasis kebutuhan industri melalui 5 jurusan dan program studi terakreditasi.',
                'badge' => 'Perguruan Tinggi Vokasi Negeri', 'cta_label' => 'Jelajahi Program Studi', 'cta_url' => '/program-studi',
            ],
            [
                'title' => 'Innovation & Career Expo POLIBAN 2026',
                'description' => 'Mempertemukan karya teknologi terapan mahasiswa Poliban dengan puluhan mitra dunia usaha dan industri nasional.',
                'badge' => 'Prestasi & Inovasi 2026', 'cta_label' => 'Baca Liputan Lengkap', 'cta_url' => '/berita',
            ],
            [
                'title' => 'Membangun SDM Vokasi yang Adaptif, Inovatif, dan Berdaya Saing Global',
                'description' => 'Kurikulum terapan, riset inovatif, dan sinergi nyata dengan industri agar lulusan siap berkarya sejak hari pertama.',
                'badge' => 'Profil Institusi', 'cta_label' => 'Profil Kampus', 'cta_url' => '/profil',
            ],
        ];

        foreach ($slides as $index => $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                array_merge($slide, ['sort_order' => $index, 'is_active' => true])
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            ['Pembelajaran berbasis proyek di Poliban membuat saya siap menghadapi pekerjaan nyata sejak magang pertama.', 'Alumni Program Studi Teknik Informatika', 'Software Developer, Mitra Industri'],
            ['Dosen dan fasilitas praktiknya sangat mendukung pengembangan kompetensi vokasi yang diakui industri.', 'Mahasiswa Sarjana Terapan', 'Program Studi Bisnis Digital'],
            ['Kerja sama Poliban dengan dunia usaha membuka banyak peluang riset terapan dan penyerapan lulusan.', 'Mitra Dunia Usaha & Industri', 'Perusahaan Manufaktur, Kalimantan Selatan'],
        ];

        foreach ($testimonials as $index => [$quote, $name, $role]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                ['quote' => $quote, 'role' => $role, 'sort_order' => $index, 'is_active' => true]
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            'Sistem Informasi Akademik (SIAKAD)',
            'Portal PMB Mahasiswa Baru',
            'E-Learning Poliban',
            'SIPMA — Penelitian & Pengabdian',
            'E-Jurnal Ilmiah Poliban',
            'Repository Tugas Akhir',
        ];

        foreach ($links as $index => $label) {
            SiteLink::updateOrCreate(
                ['label' => $label],
                ['url' => '#', 'sort_order' => $index, 'is_active' => true]
            );
        }
    }

    private function seedEvents(): void
    {
        $events = [
            ['title' => 'Kuliah Umum Prodi Sistem Informasi', 'slug' => 'kuliah-umum-sistem-informasi', 'daysFromNow' => 3, 'time' => '09:00', 'location' => 'Aula Utama Poliban', 'description' => 'Kuliah umum bertema kota cerdas bersama narasumber dari mitra industri teknologi.'],
            ['title' => 'Innovation & Career Expo POLIBAN 2026', 'slug' => 'innovation-career-expo-poliban-2026', 'daysFromNow' => 5, 'time' => '09:00', 'location' => 'Kampus Poliban, Kayutangi', 'description' => 'Pameran karya inovasi mahasiswa dan bursa kerja bersama puluhan mitra industri.'],
            ['title' => 'Sertifikasi Kompetensi LSP Poliban', 'slug' => 'sertifikasi-kompetensi-lsp-poliban', 'daysFromNow' => 7, 'time' => '08:00', 'location' => 'Gedung Laboratorium Terpadu', 'description' => 'Uji kompetensi bagi mahasiswa pada skema sertifikasi yang tersedia di LSP Poliban.'],
            ['title' => 'Pembukaan Jalur SNBP 2027', 'slug' => 'pembukaan-jalur-snbp-2027', 'daysFromNow' => 23, 'time' => '09:00', 'location' => 'Portal PMB Poliban', 'description' => 'Pembukaan pendaftaran jalur SNBP tahun akademik 2027/2028 melalui portal resmi.'],
        ];

        foreach ($events as $event) {
            $start = now()->addDays($event['daysFromNow'])->setTimeFromTimeString($event['time']);

            Event::updateOrCreate(
                ['slug' => $event['slug']],
                [
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'start_date' => $start,
                    'end_date' => (clone $start)->addDay(),
                    'location' => $event['location'],
                ]
            );
        }
    }
}
