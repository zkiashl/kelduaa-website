@include('partials.header', ['judul_halaman' => 'Undangan', 'menu_aktif' => 'undangan'])

<div class="container-fluid px-4">
    <h1 class="mt-4">Undangan Kolaborasi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">To Do List</a></li>
        <li class="breadcrumb-item active">Undangan</li>
    </ol>

    @if (request('msg'))
        <div class="alert alert-success">{{ request('msg') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-envelope me-1"></i> Undangan yang belum dijawab</div>
        <div class="card-body">
            @if (count($rows) === 0)
                <p class="text-muted mb-0">Belum ada undangan masuk.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr><th>Dari</th><th>Kegiatan</th><th>Waktu</th><th>Tempat</th><th style="width:190px">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $r)
                                <tr>
                                    <td>{{ $r->pengundang }}</td>
                                    <td>{{ $r->kegiatan }}</td>
                                    <td>
                                        {{ $r->hari }}, {{ $r->tgl_indo }}<br>
                                        <span class="small text-muted">{{ $r->format_jam }}</span>
                                    </td>
                                    <td>{{ $r->lokasi }}</td>
                                    <td>
                                        <form action="{{ url('/kolab-aksi') }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="aksi" value="terima">
                                            <input type="hidden" name="kolab_id" value="{{ (int) $r->id }}">
                                            <button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Terima</button>
                                        </form>
                                        <form action="{{ url('/kolab-aksi') }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="kolab_id" value="{{ (int) $r->id }}">
                                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-xmark"></i> Tolak</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@include('partials.footer')