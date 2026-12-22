@include('partials.header', ['judul_halaman' => $namaBulan . ' ' . $tahun, 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $namaBulan }} {{ $tahun }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item active">{{ $namaBulan }}</li>
    </ol>

    <div class="row">
        @foreach ($daftarMinggu as $item)
            <div class="col-xl-3 col-md-6">
                <div class="card mb-4" style="background-color: {{ $item['warna'] }}; color: {{ $item['teks'] }};">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span>Minggu {{ $item['minggu'] }}</span>
                        <span class="small">{{ $item['done'] }}/{{ $item['total'] }} selesai</span>
                    </div>
                    <div class="px-3 pb-2 small">{{ $item['rentang'] }}</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small stretched-link" style="color: {{ $item['teks'] }};" href="{{ url('/minggu?bulan=' . $bulan . '&minggu=' . $item['minggu']) }}">View Details</a>
                        <div class="small" style="color: {{ $item['teks'] }};"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary mb-4">Kembali</a>
</div>

@include('partials.footer')