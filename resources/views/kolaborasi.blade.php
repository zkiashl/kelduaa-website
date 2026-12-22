@include('partials.header', ['judul_halaman' => 'Kolaborasi', 'menu_aktif' => 'dashboard'])

<div class="container-fluid px-4">
    <h1 class="mt-4">Kolaborasi Kegiatan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/detail?tanggal=' . $todo->tanggal) }}">{{ $tglIndo }}</a></li>
        <li class="breadcrumb-item active">Kolaborasi</li>
    </ol>

    @if (request('msg'))<div class="alert alert-success">{{ request('msg') }}</div>@endif
    @if (request('err'))<div class="alert alert-danger">{{ request('err') }}</div>@endif

    <div class="card mb-4">
        <div class="card-body">
            <div class="small text-muted">Kegiatan yang diajak berkolaborasi</div>
            <h5 class="mb-1">{{ $todo->kegiatan }}</h5>
            <div class="small">{{ $todo->hari }}, {{$tglIndo }} &middot; {{ $formatJam }} &middot; {{$todo->lokasi }}</div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-magnifying-glass me-1"></i> Cari User</div>
        <div class="card-body">
            <form method="get" action="{{ url('/kolaborasi') }}" class="row g-2 mb-3">
                <input type="hidden" name="todo_id" value="{{ $todoId }}">
                <div class="col-sm-9">
                    <input type="text" name="q" class="form-control" placeholder="Ketik username atau nama..." value="{{ $q }}" required>
                </div>
                <div class="col-sm-3 d-grid">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </form>

            @if ($q !== '')
                @if (count($hasil) === 0)
                    <p class="text-muted mb-0">Tidak ada pengguna yang cocok dengan "{{ $q }}" (atau sudah diundang).</p>
                @else
                    <table class="table table-bordered align-middle mb-0">
                        <thead><tr><th>Nama</th><th>Username</th><th style="width:180px">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($hasil as $h)
                                <tr>
                                    <td>{{ $h->nama }}</td>
                                    <td>{{ $h->username }}</td>
                                    <td>
                                        <form action="{{ url('/kolab-aksi') }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="aksi" value="undang">
                                            <input type="hidden" name="todo_id" value="{{ $todoId }}">
                                            <input type="hidden" name="target_id" value="{{ (int) $h->id }}">
                                            <button class="btn btn-sm btn-info text-white"><i class="fas fa-paper-plane"></i> Kirim Undangan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-users me-1"></i> Kolaborator</div>
        <div class="card-body">
            @if (count($anggota) === 0)
                <p class="text-muted mb-0">Belum ada kolaborator. Cari user di atas untuk mengundang.</p>
            @else
                <table class="table table-bordered align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Username</th><th>Status</th><th style="width:120px">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($anggota as $a)
                            <tr>
                                <td>{{ $a->nama }}</td>
                                <td>{{ $a->username }}</td>
                                <td><span class="badge {{ $label[$a->status][1] }}">{{ $label[$a->status][0] }}</span></td>
                                <td>
                                    <form action="{{ url('/kolab-aksi') }}" method="post" class="d-inline" onsubmit="return confirm('Hapus kolaborator ini?');">
                                        @csrf
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="todo_id" value="{{ $todoId }}">
                                        <input type="hidden" name="kolab_id" value="{{ (int) $a->id }}">
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <a href="{{ url('/detail?tanggal=' . $todo->tanggal) }}" class="btn btn-secondary mb-4">Kembali</a>
</div>

@include('partials.footer')