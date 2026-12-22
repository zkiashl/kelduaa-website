@include('partials.header', ['judul_halaman' => 'Tentang Aplikasi', 'menu_aktif' => 'tentang'])

@php
    $tim = [
        ['nama' => 'Adzkia Zafira Sahlah', 'nim' => '125103049', 'warna' => '#0d6efd'],
        ['nama' => 'Arkan Abdurrahman', 'nim' => '125103038', 'warna' => '#6f42c1'],
        ['nama' => 'Luthfi Muhammad Mardiana', 'nim' => '125103001', 'warna' => '#198754'],
        ['nama' => 'Farel Alvaro', 'nim' => '125103011', 'warna' => '#fd7e14'],
        ['nama' => 'Very Hendrawan', 'nim' => '125103002', 'warna' => '#dc3545'],
    ];

    $fitur = [
        ['ikon' => 'fa-shield-halved text-primary', 'teks' => 'Daftar akun, login, dan logout memakai session Laravel'],
        ['ikon' => 'fa-calendar-days text-success', 'teks' => 'Kegiatan per bulan, minggu, dan hari dengan progres selesai'],
        ['ikon' => 'fa-pen-to-square text-warning', 'teks' => 'Tambah, lihat, ubah, dan hapus kegiatan (CRUD)'],
        ['ikon' => 'fa-check-double text-info', 'teks' => 'Centang kegiatan selesai tanpa memuat ulang halaman'],
        ['ikon' => 'fa-tags text-danger', 'teks' => 'Kategori kegiatan (Kuliah, Organisasi, Pribadi, Lainnya)'],
        ['ikon' => 'fa-filter text-secondary', 'teks' => 'Filter kegiatan: semua, belum selesai, atau selesai'],
        ['ikon' => 'fa-user-group text-primary', 'teks' => 'Kolaborasi: cari pengguna lain lalu kirim undangan lewat tombol Send'],
        ['ikon' => 'fa-user-gear text-success', 'teks' => 'Profil pengguna yang dapat diubah'],
    ];

    $langkah = [
        'Daftar akun, lalu login.',
        'Pilih bulan, minggu, lalu hari, kemudian klik Tambah Kegiatan.',
        'Centang kegiatan yang sudah selesai.',
        'Klik Send untuk mengajak pengguna lain berkolaborasi.',
        'Buka menu Undangan untuk menerima atau menolak ajakan.',
    ];

    $teknologi = [
        ['nama' => 'HTML', 'ikon' => 'fa-brands fa-html5', 'warna' => 'bg-danger bg-opacity-10 text-danger'],
        ['nama' => 'CSS', 'ikon' => 'fa-brands fa-css3-alt', 'warna' => 'bg-primary bg-opacity-10 text-primary'],
        ['nama' => 'JavaScript', 'ikon' => 'fa-brands fa-js', 'warna' => 'bg-warning bg-opacity-10 text-dark'],
        ['nama' => 'Bootstrap 5 (SB Admin)', 'ikon' => 'fa-brands fa-bootstrap', 'warna' => 'bg-primary bg-opacity-10 text-primary'],
        ['nama' => 'PHP (Laravel)', 'ikon' => 'fa-brands fa-laravel', 'warna' => 'bg-danger bg-opacity-10 text-danger'],
        ['nama' => 'MySQL', 'ikon' => 'fa-solid fa-database', 'warna' => 'bg-info bg-opacity-10 text-dark'],
    ];
@endphp

<div class="container-fluid px-4">
    <h1 class="mt-4 mb-0">Tentang Aplikasi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}" class="text-decoration-none">To Do List</a></li>
        <li class="breadcrumb-item active">Tentang Aplikasi</li>
    </ol>

    {{-- Hero Banner --}}
    <div class="card border-0 shadow-sm text-white mb-4 overflow-hidden"
         style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md-9">
                    <span class="badge bg-white text-primary fw-semibold px-3 py-2 mb-3">
                        <i class="fas fa-graduation-cap me-1"></i> Tugas UTS Pemrograman Web
                    </span>
                    <h2 class="fw-bold mb-2">Apa itu To-Do List?</h2>
                    <p class="mb-2 opacity-75">
                        To-Do List adalah aplikasi web untuk mencatat dan mengatur kegiatan mingguan. Kegiatan dikelompokkan per bulan, minggu, dan hari, sehingga jadwal lebih teratur dan tidak mudah terlewat. Setiap pengguna memiliki akun sendiri, jadi catatan kegiatan bersifat pribadi, dan kegiatan dapat dibagikan ke pengguna lain lewat fitur kolaborasi.
                    </p>
                    <p class="small mb-0 opacity-75">
                        Program Studi Teknik Informatika &middot; Universitas Paramadina
                    </p>
                </div>
                <div class="col-md-3 text-center d-none d-md-block">
                    <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                         style="width: 110px; height: 110px;">
                        <i class="fas fa-list-check fa-3x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 1: Fitur Utama & Cara Menggunakan --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-star text-warning me-2"></i>Fitur Utama
                    </h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        @foreach ($fitur as $item)
                            <li class="d-flex align-items-start mb-3">
                                <i class="fas {{ $item['ikon'] }} mt-1 me-3" style="width: 18px;"></i>
                                <span>{{ $item['teks'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-circle-question text-primary me-2"></i>Cara Menggunakan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        @foreach ($langkah as $index => $teks)
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0 me-3"
                                     style="width: 28px; height: 28px; font-size: 0.85rem;">
                                    {{ $index + 1 }}
                                </div>
                                <div class="pt-1">{{ $teks }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Teknologi & Tim Pembuat --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-code text-success me-2"></i>Teknologi
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($teknologi as $tech)
                            <span class="badge {{ $tech['warna'] }} px-3 py-2 fw-semibold rounded-pill">
                                <i class="{{ $tech['ikon'] }} me-1"></i>{{ $tech['nama'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-users text-primary me-2"></i>Tim Pembuat
                    </h5>
                    <span class="badge bg-light text-muted border">{{ count($tim) }} Anggota</span>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        @foreach ($tim as $anggota)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-2 rounded border bg-light bg-opacity-50">
                                    <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0 me-3"
                                         style="width: 40px; height: 40px; background-color: {{ $anggota['warna'] }};">
                                        {{ strtoupper(mb_substr($anggota['nama'], 0, 1)) }}
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-truncate small">{{ $anggota['nama'] }}</div>
                                        <div class="text-muted small">NIM: {{ $anggota['nim'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')