@php
    $script_tambahan = <<<'JS'
    <script>
    var namaHari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    var tgl = document.getElementById('tanggal'), hari = document.getElementById('hari');
    function updateHari() {
        if (!tgl.value) { hari.value = ''; return; }
        var p = tgl.value.split('-');
        hari.value = namaHari[new Date(p[0], p[1] - 1, p[2]).getDay()];
    }
    tgl.addEventListener('change', updateHari);
    updateHari();

    var selKat = document.getElementById('kategori'), kotakLain = document.getElementById('kategori_lain');
    function aturKotakLain() {
        var tampil = selKat.value === 'Lainnya';
        kotakLain.style.display = tampil ? '' : 'none';
        if (!tampil) { kotakLain.value = ''; }
    }
    selKat.addEventListener('change', aturKotakLain);
    aturKotakLain();
    </script>
    JS;
@endphp

@include('partials.header', ['judul_halaman' => $id ? 'Edit Kegiatan' : 'Tambah Kegiatan', 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $id ? 'Edit' : 'Tambah' }} Kegiatan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item active">{{ $id ? 'Edit' : 'Tambah' }}</li>
    </ol>

    @if (request('err'))
        <div class="alert alert-danger">{{ request('err') }}</div>
    @endif

    <div class="card mb-4" style="max-width: 700px;">
        <div class="card-body">
            <form action="{{ url('/simpan') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $data['tanggal'] }}" min="{{ $tahun }}-01-01" max="{{ $tahun }}-12-31" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="hari">Hari (otomatis)</label>
                        <input type="text" class="form-control" id="hari" value="{{ $data['hari'] }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="jam_mulai">Jam Mulai</label>
                        <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="{{ substr((string) $data['jam_mulai'], 0, 5) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="jam_selesai">Jam Selesai <span class="text-muted small">(kosongkan = "selesai")</span></label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="{{ substr((string) $data['jam_selesai'], 0, 5) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kegiatan">Kegiatan</label>
                    <input type="text" class="form-control" id="kegiatan" name="kegiatan" value="{{ $data['kegiatan'] }}" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="lokasi">Tempat</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ $data['lokasi'] }}" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kategori">Kategori</label>
                    <select class="form-select" id="kategori" name="kategori">
                        @foreach ($kategoriKelas as $k =>$kelas)
                            <option value="{{ $k }}" {{ $kat === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    <input type="text" class="form-control mt-2" id="kategori_lain" name="kategori_lain" maxlength="20"
                           placeholder="Ketik kategori sendiri (opsional, maks. 20 karakter)" value="{{ $katLain }}">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ $kembali }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

@include('partials.footer', ['script_tambahan' => $script_tambahan])