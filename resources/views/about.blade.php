@include('partials.header', ['judul_halaman' => 'Profil Pengguna', 'menu_aktif' => 'about'])

@php
    $inisial = strtoupper(mb_substr($p->nama ?? 'U', 0, 1));
@endphp

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
        <div>
            <h1 class="mb-0">Profil Pengguna</h1>
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}" class="text-decoration-none">To Do List</a></li>
                <li class="breadcrumb-item active">Profil</li>
            </ol>
        </div>
    </div>

    @if (session('pesan'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('pesan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4 mb-4">
        {{-- Kartu Ringkasan Profil (Kiri) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm"
                         style="width: 96px; height: 96px; font-size: 2.2rem; background: linear-gradient(135deg, #0d6efd, #6610f2);">
                        {{ $inisial }}
                    </div>
                    <h4 class="fw-bold mb-1">{{ $p->nama }}</h4>
                    <p class="text-muted mb-2">&#64;{{ $p->username }}</p>
                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">
                        <i class="fas fa-user-check me-1"></i> Pengguna Aktif
                    </span>

                    <hr class="my-3">

                    <div class="text-start small">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope text-muted me-3" style="width: 16px;"></i>
                            <span class="text-truncate">{{ $p->email }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-venus-mars text-muted me-3" style="width: 16px;"></i>
                            <span>{{ $p->gender }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-cake-candles text-muted me-3" style="width: 16px;"></i>
                            <span>{{ \Carbon\Carbon::parse($p->tgl_lahir)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Edit Akun (Kanan) --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-user-edit text-primary me-2"></i>Pengaturan Akun
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ url('/about') }}" method="post">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="nama">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                    <input class="form-control" id="nama" name="nama" type="text" value="{{ old('nama', $p->nama) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="username">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-at text-muted"></i></span>
                                    <input class="form-control" id="username" name="username" type="text" value="{{ old('username', $p->username) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="email">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $p->email) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="tgl_lahir">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-calendar text-muted"></i></span>
                                    <input class="form-control" id="tgl_lahir" name="tgl_lahir" type="date" value="{{ old('tgl_lahir', $p->tgl_lahir) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="gender">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-venus-mars text-muted"></i></span>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="Laki-laki" {{ old('gender', $p->gender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('gender', $p->gender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted" for="password">Password Baru <span class="fw-normal">(Opsional)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                    <input class="form-control" id="password" name="password" type="password"
                                           autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" />
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/dashboard') }}" class="btn btn-light border px-4">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')