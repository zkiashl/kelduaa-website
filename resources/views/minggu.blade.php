@include('partials.header', ['judul_halaman' => 'Minggu ' . $minggu . ' ' . $namaBulan, 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">Minggu {{ $minggu }} - {{ $namaBulan }} {{ $tahun }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/bulan?bulan=' . $bulan) }}">{{ $namaBulan }}</a></li>
        <li class="breadcrumb-item active">Minggu {{ $minggu }}</li>
    </ol>

    <div class="row">
        @foreach ($daftarHari as $item)
            <div class="col-xl-3 col-md-6">
                <div class="card mb-4" style="background-color: {{ $item['warna'] }}; color: {{ $item['teks'] }}; {{ $item['aktif'] ? '' : 'opacity:.6;' }}">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span>{{ $item['nama'] }}, {{ $item['tgl_pendek'] }}</span>
                        <span class="small">{{ $item['aktif'] ? $item['done'] . '/' . $item['total'] . ' selesai' : '-' }}</span>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        @if ($item['aktif'])
                            <a class="small stretched-link" style="color: {{ $item['teks'] }};" href="{{ url('/detail?tanggal=' . $item['tanggal']) }}">View Details</a>
                            <div class="small" style="color: {{ $item['teks'] }};"><i class="fas fa-angle-right"></i></div>
                        @else
                            <span class="small">Bukan bulan {{ $namaBulan }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <a href="{{ url('/bulan?bulan=' . $bulan) }}" class="btn btn-secondary mb-4">Kembali</a>
</div>

@include('partials.footer')