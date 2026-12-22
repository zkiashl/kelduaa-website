<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Daftar Akun - To Do List</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
</head>
<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                                <div class="card-header"><h3 class="text-center font-weight-light my-4">Daftar Akun</h3></div>
                                <div class="card-body">
                                    @if (session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif
                                    <form method="post" action="{{ url('/register') }}">
                                        @csrf
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="nama" name="nama" type="text" placeholder="Nama lengkap" value="{{ old('nama') }}" required />
                                            <label for="nama">Nama Lengkap</label>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="username" name="username" type="text" placeholder="Username" value="{{ old('username') }}" required />
                                                    <label for="username">Username</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" id="email" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required />
                                                    <label for="email">Email</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <select class="form-select" id="gender" name="gender" required>
                                                        <option value="Laki-laki" {{ old('gender', 'Perempuan') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                        <option value="Perempuan" {{ old('gender', 'Perempuan') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                    </select>
                                                    <label for="gender">Jenis Kelamin</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" id="tgl_lahir" name="tgl_lahir" type="date" value="{{ old('tgl_lahir') }}" required />
                                                    <label for="tgl_lahir">Tanggal Lahir</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="password" name="password" type="password" placeholder="Password" required />
                                                    <label for="password">Password (min. 6 karakter)</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" id="konfirmasi" name="konfirmasi" type="password" placeholder="Konfirmasi" required />
                                                    <label for="konfirmasi">Konfirmasi Password</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid mt-4 mb-0">
                                            <button class="btn btn-primary" type="submit">Buat Akun</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="{{ url('/') }}">Sudah punya akun? Login</a></div>
                                    <div class="small text-muted mt-2">Template: <a href="https://startbootstrap.com/template/sb-admin" target="_blank" rel="noopener">SB Admin</a> by Start Bootstrap (MIT License)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>