@include('partials.header', ['judul_halaman' => 'To Do List', 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">To Do List</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Time to get things done today! &middot; Kalender {{ $tahun }}</li>
    </ol>

    @if (request('msg'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ request('msg') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach ($bulanPanjang as $no => $nama)
            @php
                $total = (int) ($ringkasan[$no]->total ?? 0);
                $done  = (int) ($ringkasan[$no]->done ?? 0);
                [$warna, $teks] = $warnaBulan[$no];
            @endphp
            <div class="col-xl-3 col-md-6">
                <div class="card mb-4" style="background-color: {{ $warna }}; color: {{ $teks }};">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span>{{ $nama }}</span>
                        <span class="small">{{ $done }}/{{ $total }} selesai</span>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small stretched-link" style="color: {{ $teks }};" href="{{ url('/bulan?bulan=' . $no) }}">View Details</a>
                        <div class="small" style="color: {{ $teks }};"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@include('partials.footer')