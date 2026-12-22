@php
    $script_tambahan = '<script>
    var progres = document.getElementById("progress");
    var jumlahSelesai = parseInt(progres.dataset.done, 10);
    var jumlahTotal = parseInt(progres.dataset.total, 10);
    var csrfToken = ' . json_encode(csrf_token()) . ';
    document.querySelectorAll(".cek").forEach(function (cb) {
        cb.addEventListener("change", function () {
            var baris = cb.closest("tr");
            var data = new URLSearchParams({
                _token: csrfToken,
                id: cb.dataset.id,
                selesai: cb.checked ? 1 : 0
            });
            fetch("' . url('/toggle') . '", { method: "POST", body: data })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res.ok) throw new Error();
                    baris.classList.toggle("text-decoration-line-through", cb.checked);
                    baris.classList.toggle("text-muted", cb.checked);
                    jumlahSelesai += cb.checked ? 1 : -1;
                    progres.textContent = jumlahSelesai + "/" + jumlahTotal + " selesai";
                })
                .catch(function () {
                    cb.checked = !cb.checked;
                    alert("Gagal menyimpan, coba lagi.");
                });
        });
    });
    </script>';
@endphp

@include('partials.header', ['judul_halaman' => 'Detail ' . $hari . ', ' .$tglIndo, 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">Kegiatan Hari {{ $hari }}, {{$tglIndo }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/bulan?bulan=' . $bulan) }}">{{ $namaBulan }}</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/minggu?bulan=' . $bulan . '&minggu=' . $minggu) }}">Minggu {{ $minggu }}</a></li>
        <li class="breadcrumb-item active">{{ $hari }}, {{$tglPendek }}</li>
    </ol>

    @if (request('msg'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ request('msg') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (request('err'))
        <div class="alert alert-danger">{{ request('err') }}</div>
    @endif

    <div class="mb-3 d-flex flex-wrap gap-2">
        @foreach ($navHari as $nh)
            @if ($nh['aktif'])
                <a href="{{ url('/detail?tanggal=' . $nh['tanggal']) }}" class="btn btn-sm {{ $nh['tanggal'] ===$tanggal ? 'btn-dark' : 'btn-outline-dark' }}">
                    {{ $nh['nama'] }} {{$nh['tgl_angka'] }}
                </a>
            @else
                <span class="btn btn-sm btn-outline-secondary disabled">{{ $nh['nama'] }} {{$nh['tgl_angka'] }}</span>
            @endif
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center" style="border-left: 6px solid {{ $warna }};">
            <span>
                <i class="fas fa-list-check me-1"></i> Daftar Kegiatan {{ $hari }}, {{$tglPendek }}
                <span class="badge bg-secondary ms-2" id="progress" data-done="{{ $done }}" data-total="{{ $total }}">{{ $done }}/{{$total }} selesai</span>
            </span>
            <a href="{{ url('/form?tanggal=' . $tanggal) }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Kegiatan</a>
        </div>
        <div class="card-body">
            <div class="btn-group btn-group-sm mb-3" role="group" aria-label="Filter status">
                <a href="{{ url('/detail?tanggal=' . $tanggal . '&status=semua') }}" class="btn {{ $filter === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">Semua ({{ $total }})</a>
                <a href="{{ url('/detail?tanggal=' . $tanggal . '&status=belum') }}" class="btn {{ $filter === 'belum' ? 'btn-primary' : 'btn-outline-primary' }}">Belum selesai ({{ $belum }})</a>
                <a href="{{ url('/detail?tanggal=' . $tanggal . '&status=selesai') }}" class="btn {{ $filter === 'selesai' ? 'btn-primary' : 'btn-outline-primary' }}">Selesai ({{ $done }})</a>
            </div>

            @if (count($rows) === 0)
                <p class="text-muted mb-0">
                    {{ $total === 0 ? 'Belum ada kegiatan pada ' . $hari . ', ' .$tglIndo . '.' : 'Tidak ada kegiatan dengan filter ini.' }}
                </p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width:70px">Selesai</th>
                                <th>Hari</th>
                                <th>Tanggal</th>
                                <th>Pukul</th>
                                <th>Kegiatan</th>
                                <th>Tempat</th>
                                <th style="width:250px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $r)
                                @php $milikku = ((int) $r->user_id ===$u); @endphp
                                <tr class="{{ $r->selesai ? 'text-decoration-line-through text-muted' : '' }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input cek" data-id="{{ $r->id }}" {{ $r->selesai ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $r->hari }}</td>
                                    <td>{{ $r->tgl_indo }}</td>
                                    <td>{{ $r->format_jam }}</td>
                                    <td>
                                        {{ $r->kegiatan }}
                                        <span class="badge {{ $kategoriKelas[$r->kategori] ?? 'bg-secondary' }} ms-1">{{ $r->kategori }}</span>
                                        @if (!$milikku)
                                            <div class="small text-muted"><i class="fas fa-user-group"></i> Kolaborasi dari {{ $r->pemilik }}</div>
                                        @elseif ((int) $r->jml_kolab > 0)
                                            <div class="small text-muted"><i class="fas fa-users"></i> {{ (int) $r->jml_kolab }} kolaborator</div>
                                        @endif
                                    </td>
                                    <td>{{ $r->lokasi }}</td>
                                    <td>
                                        @if ($milikku)
                                            <a href="{{ url('/kolaborasi?todo_id=' . $r->id) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-paper-plane"></i> Send</a>
                                            <a href="{{ url('/form?id=' . $r->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-pen"></i> Edit</a>
                                            <form action="{{ url('/hapus') }}" method="post" class="d-inline" onsubmit="return confirm('Hapus kegiatan ini?');">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $r->id }}">
                                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        @else
                                            <form action="{{ url('/kolab-aksi') }}" method="post" class="d-inline" onsubmit="return confirm('Keluar dari kolaborasi kegiatan ini?');">
                                                @csrf
                                                <input type="hidden" name="aksi" value="keluar">
                                                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                                <input type="hidden" name="kolab_id" value="{{ (int) $r->kolab_id }}">
                                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-right-from-bracket"></i> Keluar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    <a href="{{ url('/minggu?bulan=' . $bulan . '&minggu=' . $minggu) }}" class="btn btn-secondary mb-4">Kembali</a>
</div>

@include('partials.footer', ['script_tambahan' => $script_tambahan])