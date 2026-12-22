<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

$bulanPanjang = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];

$bulanPendek = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];

$namaHari = [
    1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
    5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
];

$warnaBulan = [
    1 => ['#0d6efd', '#fff'], 2 => ['#6f42c1', '#fff'], 3 => ['#198754', '#fff'], 4 => ['#20c997', '#000'],
    5 => ['#ffc107', '#000'], 6 => ['#fd7e14', '#fff'], 7 => ['#dc3545', '#fff'], 8 => ['#d63384', '#fff'],
    9 => ['#0dcaf0', '#000'], 10 => ['#6610f2', '#fff'], 11 => ['#6c757d', '#fff'], 12 => ['#212529', '#fff'],
];

$warnaMinggu = [
    ['#0d6efd', '#fff'],
    ['#198754', '#fff'],
    ['#ffc107', '#212529'],
    ['#dc3545', '#fff'],
    ['#6f42c1', '#fff'],
    ['#0dcaf0', '#212529'],
];

$hariWarna = [
    'Senin'  => '#0d6efd',
    'Selasa' => '#ffc107',
    'Rabu'   => '#198754',
    'Kamis'  => '#dc3545',
    'Jumat'  => '#fd7e14',
    'Sabtu'  => '#6f42c1',
    'Minggu' => '#0dcaf0',
];

$kategoriKelas = [
    'Kuliah'     => 'bg-primary',
    'Organisasi' => 'bg-success',
    'Pribadi'    => 'bg-warning text-dark',
    'Lainnya'    => 'bg-secondary',
];

$tanggalValid = function (string $t): bool {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
};

$seninAwalBulan = function (int $bulan, int $tahun): int {
    $tgl1 = strtotime(sprintf('%04d-%02d-01', $tahun, $bulan));
    $offset = (int) date('N', $tgl1) - 1;
    return strtotime("-{$offset} days", $tgl1);
};

$jumlahMinggu = function (int $bulan, int $tahun): int {
    $tgl1 = strtotime(sprintf('%04d-%02d-01', $tahun, $bulan));
    $offset = (int) date('N', $tgl1) - 1;
    $jmlHari = (int) date('t', $tgl1);
    return (int) ceil(($offset + $jmlHari) / 7);
};

$mingguKe = function (string $tanggal) use ($seninAwalBulan): int {
    $ts = strtotime($tanggal);
    $bulan = (int) date('n', $ts);
    $tahun = (int) date('Y', $ts);
    $senin = $seninAwalBulan($bulan, $tahun);
    return (int) floor(($ts - $senin) / (7 * 86400)) + 1;
};

$tanggalMinggu = function (int $bulan, int $tahun, int $minggu) use ($seninAwalBulan, $hariWarna): array {
    $senin = $seninAwalBulan($bulan, $tahun);
    $mulai = strtotime('+' . (($minggu - 1) * 7) . ' days', $senin);
    $hasil = [];
    $i = 0;
    foreach (array_keys($hariWarna) as $h) {
        $hasil[$h] = date('Y-m-d', strtotime("+{$i} days", $mulai));
        $i++;
    }
    return $hasil;
};

$tglPendek = function (string $tanggal) use ($bulanPendek): string {
    $ts = strtotime($tanggal);
    return (int) date('j', $ts) . ' ' . $bulanPendek[(int) date('n', $ts)];
};

$tglIndo = function (string $tanggal) use ($bulanPanjang): string {
    $ts = strtotime($tanggal);
    return (int) date('j', $ts) . ' ' . $bulanPanjang[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};

$formatJam = function (?string $mulai, ?string $selesai): string {
    $m = $mulai ? substr($mulai, 0, 5) : '';
    $s = $selesai ? substr($selesai, 0, 5) : 'selesai';
    return $m . ' - ' . $s;
};

$ringkasanTanggal = function (string $awal, string $akhir): array {
    $u = (int) session('user_id', 0);
    $rows = DB::table('todos as t')
        ->selectRaw('t.tanggal, COUNT(*) AS total, SUM(t.selesai) AS done')
        ->whereBetween('t.tanggal', [$awal, $akhir])
        ->where(function ($q) use ($u) {
            $q->where('t.user_id', $u)
              ->orWhereExists(function ($sub) use ($u) {
                  $sub->select(DB::raw(1))
                      ->from('kolaborasi as k')
                      ->whereColumn('k.todo_id', 't.id')
                      ->where('k.user_id', $u)
                      ->where('k.status', 'diterima');
              });
        })
        ->groupBy('t.tanggal')
        ->get();

    $hasil = [];
    foreach ($rows as $r) {
        $hasil[$r->tanggal] = [
            'total' => (int) $r->total,
            'done'  => (int) $r->done,
        ];
    }
    return $hasil;
};

// Otomatis kirim jumlah undangan ke header di semua halaman
View::composer('partials.header', function ($view) {
    $u = (int) session('user_id', 0);
    $jumlahUndangan = $u > 0
        ? DB::table('kolaborasi')->where('user_id', $u)->where('status', 'pending')->count()
        : 0;
    $view->with('jumlahUndangan', $jumlahUndangan);
});

Route::view('/', 'index');

Route::post('/', function (Request $request) {
    $username = trim($request->input('username', ''));
    $password = $request->input('password', '');

    $user = DB::table('users')->where('username', $username)->first();

    if ($user && password_verify($password, $user->password)) {
        $request->session()->regenerate();
        session([
            'user_id'  => (int) $user->id,
            'username' => $username,
            'nama'     => $user->nama,
        ]);
        return redirect('/dashboard');
    }

    return back()
        ->with('error', 'Username atau password salah.')
        ->withInput($request->only('username'));
});

Route::get('/register', function () {
    if (session('user_id')) return redirect('/dashboard');
    return view('register');
});

Route::post('/register', function (Request $request) {
    $nama      = trim($request->input('nama', ''));
    $username  = trim($request->input('username', ''));
    $email     = trim($request->input('email', ''));
    $gender    = trim($request->input('gender', ''));
    $tglLahir  = trim($request->input('tgl_lahir', ''));
    $password  = $request->input('password', '');
    $konfirm   = $request->input('konfirmasi', '');
    $tglOk     = DateTime::createFromFormat('Y-m-d', $tglLahir);

    if ($nama === '' || $username === '' || $email === '' || $tglLahir === '') {
        return back()->with('error', 'Semua kolom wajib diisi.')->withInput();
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        return back()->with('error', 'Username 3-30 karakter, hanya huruf, angka, dan underscore (_).')->withInput();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return back()->with('error', 'Format email tidak valid.')->withInput();
    }
    if (!in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
        return back()->with('error', 'Pilih jenis kelamin.')->withInput();
    }
    if (!$tglOk || $tglOk->format('Y-m-d') !== $tglLahir) {
        return back()->with('error', 'Tanggal lahir tidak valid.')->withInput();
    }
    if (strlen($password) < 6) {
        return back()->with('error', 'Password minimal 6 karakter.')->withInput();
    }
    if ($password !== $konfirm) {
        return back()->with('error', 'Konfirmasi password tidak sama.')->withInput();
    }
    if (DB::table('users')->where('username', $username)->exists()) {
        return back()->with('error', 'Username sudah dipakai, pilih yang lain.')->withInput();
    }

    DB::table('users')->insert([
        'nama'      => $nama,
        'username'  => $username,
        'email'     => $email,
        'gender'    => $gender,
        'tgl_lahir' => $tglLahir,
        'password'  => password_hash($password, PASSWORD_DEFAULT),
    ]);

    return redirect('/?daftar=1');
});

Route::get('/dashboard', function () use ($bulanPanjang, $warnaBulan) {
    if (!session('user_id')) return redirect('/');

    $tahun = (int) date('Y');
    $u = (int) session('user_id');

    $ringkasan = DB::table('todos as t')
        ->selectRaw('MONTH(t.tanggal) AS b, COUNT(*) AS total, SUM(t.selesai) AS done')
        ->whereYear('t.tanggal', $tahun)
        ->where(function ($q) use ($u) {
            $q->where('t.user_id', $u)
              ->orWhereExists(function ($sub) use ($u) {
                  $sub->select(DB::raw(1))
                      ->from('kolaborasi as k')
                      ->whereColumn('k.todo_id', 't.id')
                      ->where('k.user_id', $u)
                      ->where('k.status', 'diterima');
              });
        })
        ->groupByRaw('MONTH(t.tanggal)')
        ->get()
        ->keyBy('b');

    return view('dashboard', compact('tahun', 'bulanPanjang', 'warnaBulan', 'ringkasan'));
});

Route::get('/bulan', function (Request $request) use ($bulanPanjang, $warnaMinggu, $seninAwalBulan, $jumlahMinggu, $tanggalMinggu, $tglPendek, $ringkasanTanggal) {
    if (!session('user_id')) return redirect('/');

    $tahun = (int) date('Y');
    $bulan = (int) $request->query('bulan', 0);
    if ($bulan < 1 || $bulan > 12) return redirect('/dashboard');

    $namaBulan = $bulanPanjang[$bulan];
    $nMinggu = $jumlahMinggu($bulan, $tahun);
    $awal = date('Y-m-d', $seninAwalBulan($bulan, $tahun));
    $akhir = date('Y-m-d', strtotime('+' . ($nMinggu * 7 - 1) . ' days', strtotime($awal)));
    $perTanggal = $ringkasanTanggal($awal, $akhir);

    $daftarMinggu = [];
    for ($m = 1; $m <= $nMinggu; $m++) {
        $tgl = $tanggalMinggu($bulan, $tahun, $m);
        $total = 0; $done = 0; $dalam = [];

        foreach ($tgl as $d) {
            if ((int) date('n', strtotime($d)) !== $bulan) continue;
            $dalam[] = $d;
            $total += $perTanggal[$d]['total'] ?? 0;
            $done  += $perTanggal[$d]['done'] ?? 0;
        }

        [$warna, $teks] = $warnaMinggu[($m - 1) % count($warnaMinggu)];
        $daftarMinggu[] = [
            'minggu'  => $m,
            'total'   => $total,
            'done'    => $done,
            'warna'   => $warna,
            'teks'    => $teks,
            'rentang' => $tglPendek($dalam[0]) . ' - ' . $tglPendek(end($dalam)),
        ];
    }

    return view('bulan', compact('bulan', 'tahun', 'namaBulan', 'daftarMinggu'));
});

Route::get('/minggu', function (Request $request) use ($bulanPanjang, $hariWarna, $jumlahMinggu, $tanggalMinggu, $tglPendek, $ringkasanTanggal) {
    if (!session('user_id')) return redirect('/');

    $tahun = (int) date('Y');
    $bulan = (int) $request->query('bulan', 0);
    $minggu = (int) $request->query('minggu', 0);

    if ($bulan < 1 || $bulan > 12 || $minggu < 1 || $minggu > $jumlahMinggu($bulan, $tahun)) {
        return redirect('/dashboard');
    }

    $namaBulan = $bulanPanjang[$bulan];
    $tgl = $tanggalMinggu($bulan, $tahun, $minggu);
    $perTanggal = $ringkasanTanggal(reset($tgl), end($tgl));

    $daftarHari = [];
    foreach ($hariWarna as $nama => $warna) {
        $d = $tgl[$nama];
        $aktif = ((int) date('n', strtotime($d)) === $bulan);
        $teks = $nama === 'Selasa' ? '#212529' : '#fff';

        $daftarHari[] = [
            'nama'       => $nama,
            'tanggal'    => $d,
            'tgl_pendek' => $tglPendek($d),
            'aktif'      => $aktif,
            'total'      => $perTanggal[$d]['total'] ?? 0,
            'done'       => $perTanggal[$d]['done'] ?? 0,
            'warna'      => $aktif ? $warna : '#adb5bd',
            'teks'       => $aktif ? $teks : '#fff',
        ];
    }

    return view('minggu', compact('bulan', 'minggu', 'tahun', 'namaBulan', 'daftarHari'));
});

Route::get('/detail', function (Request $request) use ($bulanPanjang, $namaHari, $hariWarna, $kategoriKelas, $tanggalValid, $mingguKe, $tanggalMinggu, $tglIndo, $tglPendek, $formatJam) {
    if (!session('user_id')) return redirect('/');

    $tanggal = (string) $request->query('tanggal', '');
    if (!$tanggalValid($tanggal)) return redirect('/dashboard');

    $tahun = (int) date('Y');
    $hari = $namaHari[(int) date('N', strtotime($tanggal))];
    $bulan = (int) date('n', strtotime($tanggal));
    $namaBulan = $bulanPanjang[$bulan];
    $minggu = $mingguKe($tanggal);
    $u = (int) session('user_id');

    $semua = DB::table('todos as t')
        ->join('users as pm', 'pm.id', '=', 't.user_id')
        ->selectRaw("t.*, pm.nama AS pemilik,
            (SELECT COUNT(*) FROM kolaborasi k WHERE k.todo_id = t.id AND k.status = 'diterima') AS jml_kolab,
            (SELECT k2.id FROM kolaborasi k2 WHERE k2.todo_id = t.id AND k2.user_id = ? AND k2.status = 'diterima' LIMIT 1) AS kolab_id", [$u])
        ->where('t.tanggal', $tanggal)
        ->where(function ($q) use ($u) {
            $q->where('t.user_id', $u)
              ->orWhereExists(function ($sub) use ($u) {
                  $sub->select(DB::raw(1))
                      ->from('kolaborasi as k')
                      ->whereColumn('k.todo_id', 't.id')
                      ->where('k.user_id', $u)
                      ->where('k.status', 'diterima');
              });
        })
        ->orderBy('t.tanggal')
        ->orderBy('t.jam_mulai')
        ->get()
        ->map(function ($r) use ($tglIndo, $formatJam) {
            $r->tgl_indo = $tglIndo($r->tanggal);
            $r->format_jam = $formatJam($r->jam_mulai, $r->jam_selesai);
            return $r;
        });

    $total = $semua->count();
    $done = $semua->where('selesai', 1)->count();
    $belum = $total - $done;

    $filter = (string) $request->query('status', 'semua');
    if (!in_array($filter, ['semua', 'belum', 'selesai'], true)) $filter = 'semua';

    $rows = $semua->filter(function ($r) use ($filter) {
        if ($filter === 'belum') return !$r->selesai;
        if ($filter === 'selesai') return (bool) $r->selesai;
        return true;
    })->values();

    $navHari = [];
    foreach ($tanggalMinggu($bulan, $tahun, $minggu) as $nama => $tg) {
        $navHari[] = [
            'nama'      => $nama,
            'tanggal'   => $tg,
            'tgl_angka' => date('j', strtotime($tg)),
            'aktif'     => ((int) date('n', strtotime($tg)) === $bulan),
        ];
    }

    return view('detail', [
        'tanggal'       => $tanggal,
        'hari'          => $hari,
        'bulan'         => $bulan,
        'namaBulan'     => $namaBulan,
        'minggu'        => $minggu,
        'tglIndo'       => $tglIndo($tanggal),
        'tglPendek'     => $tglPendek($tanggal),
        'u'             => $u,
        'rows'          => $rows,
        'total'         => $total,
        'done'          => $done,
        'belum'         => $belum,
        'filter'        => $filter,
        'warna'         => $hariWarna[$hari],
        'kategoriKelas' => $kategoriKelas,
        'navHari'       => $navHari,
    ]);
});

Route::get('/form', function (Request $request) use ($namaHari, $kategoriKelas, $tanggalValid) {
    if (!session('user_id')) return redirect('/');

    $tahun = (int) date('Y');
    $u = (int) session('user_id');
    $id = (int) $request->query('id', 0);

    $data = ['tanggal' => '', 'jam_mulai' => '', 'jam_selesai' => '', 'kegiatan' => '', 'lokasi' => '', 'kategori' => 'Lainnya', 'hari' => ''];

    if ($id > 0) {
        $row = DB::table('todos')->where('id', $id)->where('user_id', $u)->first();
        if (!$row) return redirect('/dashboard');
        $data = (array) $row;
    } else {
        $tg = (string) $request->query('tanggal', '');
        if (!$tanggalValid($tg)) {
            $tg = (int) date('Y') === $tahun ? date('Y-m-d') : $tahun . '-01-01';
        }
        $data['tanggal'] = $tg;
        $data['hari'] = $namaHari[(int) date('N', strtotime($tg))];
    }

    $kembali = $tanggalValid($data['tanggal']) ? url('/detail?tanggal=' . $data['tanggal']) : url('/dashboard');
    $kat = $data['kategori'] ?? 'Lainnya';
    $katLain = '';
    if (!isset($kategoriKelas[$kat])) {
        $katLain = $kat;
        $kat = 'Lainnya';
    }

    return view('form', compact('id', 'tahun', 'data', 'kategoriKelas', 'kat', 'katLain', 'kembali'));
});

Route::post('/simpan', function (Request $request) use ($namaHari, $kategoriKelas, $tanggalValid) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $id = (int) $request->input('id', 0);
    $tanggal = trim((string) $request->input('tanggal', ''));
    $jamMulai = trim((string) $request->input('jam_mulai', ''));
    $jamSelesai = trim((string) $request->input('jam_selesai', '')) ?: null;
    $kegiatan = trim((string) $request->input('kegiatan', ''));
    $lokasi = trim((string) $request->input('lokasi', ''));
    $kategori = trim((string) $request->input('kategori', 'Lainnya'));
    $katLain = trim((string) $request->input('kategori_lain', ''));

    if ($kategori === 'Lainnya' && $katLain !== '') {
        $kategori = mb_substr($katLain, 0, 20);
    }

    if (!$tanggalValid($tanggal) || $jamMulai === '' || $kegiatan === '' || $lokasi === '') {
        return redirect(($id ? '/form?id=' . $id : '/form?tanggal=' . $tanggal) . '&err=' . urlencode('Semua kolom wajib diisi dengan benar.'));
    }

    $hari = $namaHari[(int) date('N', strtotime($tanggal))];

    $payload = [
        'tanggal'     => $tanggal,
        'hari'        => $hari,
        'jam_mulai'   => $jamMulai,
        'jam_selesai' => $jamSelesai,
        'kegiatan'    => $kegiatan,
        'lokasi'      => $lokasi,
        'kategori'    => $kategori,
    ];

    if ($id > 0) {
        DB::table('todos')->where('id', $id)->where('user_id', $u)->update($payload);
        $msg = 'Kegiatan berhasil diperbarui.';
    } else {
        $payload['user_id'] = $u;
        $payload['selesai'] = 0;
        DB::table('todos')->insert($payload);
        $msg = 'Kegiatan berhasil ditambahkan.';
    }

    return redirect('/detail?tanggal=' . $tanggal . '&msg=' . urlencode($msg));
});

Route::post('/hapus', function (Request $request) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $id = (int) $request->input('id', 0);
    $todo = DB::table('todos')->where('id', $id)->where('user_id', $u)->first();

    if (!$todo) return redirect('/dashboard');

    DB::table('kolaborasi')->where('todo_id', $id)->delete();
    DB::table('todos')->where('id', $id)->where('user_id', $u)->delete();

    return redirect('/detail?tanggal=' . $todo->tanggal . '&msg=' . urlencode('Kegiatan berhasil dihapus.'));
});

Route::post('/toggle', function (Request $request) {
    $u = (int) session('user_id', 0);
    if ($u <= 0) return response()->json(['ok' => false], 401);

    $id = (int) $request->input('id', 0);
    $selesai = (int) $request->input('selesai', 0) ? 1 : 0;

    $boleh = DB::table('todos as t')
        ->where('t.id', $id)
        ->where(function ($q) use ($u) {
            $q->where('t.user_id', $u)
              ->orWhereExists(function ($sub) use ($u) {
                  $sub->select(DB::raw(1))
                      ->from('kolaborasi as k')
                      ->whereColumn('k.todo_id', 't.id')
                      ->where('k.user_id', $u)
                      ->where('k.status', 'diterima');
              });
        })
        ->exists();

    if (!$boleh) return response()->json(['ok' => false], 403);

    DB::table('todos')->where('id', $id)->update(['selesai' => $selesai]);
    return response()->json(['ok' => true]);
});

Route::get('/kolaborasi', function (Request $request) use ($tglIndo, $formatJam) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $todoId = (int) $request->query('todo_id', 0);
    $todo = DB::table('todos')->where('id', $todoId)->where('user_id', $u)->first();
    if (!$todo) return redirect('/dashboard');

    $q = trim((string) $request->query('q', ''));
    $hasil = [];
    if ($q !== '') {
        $like = '%' . $q . '%';
        $hasil = DB::table('users')
            ->select('id', 'nama', 'username')
            ->where(function ($w) use ($like) {
                $w->where('username', 'like', $like)->orWhere('nama', 'like', $like);
            })
            ->where('id', '<>', $u)
            ->whereNotIn('id', function ($sub) use ($todoId) {
                $sub->select('user_id')
                    ->from('kolaborasi')
                    ->where('todo_id', $todoId)
                    ->whereIn('status', ['pending', 'diterima']);
            })
            ->orderBy('nama')
            ->limit(10)
            ->get();
    }

    $anggota = DB::table('kolaborasi as k')
        ->join('users as us', 'us.id', '=', 'k.user_id')
        ->select('k.id', 'k.status', 'us.nama', 'us.username')
        ->where('k.todo_id', $todoId)
        ->orderByDesc('k.created_at')
        ->get();

    $label = [
        'pending'  => ['Menunggu', 'bg-warning text-dark'],
        'diterima' => ['Diterima', 'bg-success'],
        'ditolak'  => ['Ditolak', 'bg-secondary'],
    ];

    return view('kolaborasi', [
        'todo'      => $todo,
        'todoId'    => $todoId,
        'tglIndo'   => $tglIndo($todo->tanggal),
        'formatJam' => $formatJam($todo->jam_mulai, $todo->jam_selesai),
        'q'         => $q,
        'hasil'     => $hasil,
        'anggota'   => $anggota,
        'label'     => $label,
    ]);
});

Route::post('/kolab-aksi', function (Request $request) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $aksi = (string) $request->input('aksi', '');

    if ($aksi === 'undang') {
        $todoId = (int) $request->input('todo_id', 0);
        $targetId = (int) $request->input('target_id', 0);
        $milik = DB::table('todos')->where('id', $todoId)->where('user_id', $u)->exists();
        if (!$milik) return redirect('/dashboard');

        $sudah = DB::table('kolaborasi')
            ->where('todo_id', $todoId)
            ->where('user_id', $targetId)
            ->whereIn('status', ['pending', 'diterima'])
            ->exists();

        if (!$sudah) {
            DB::table('kolaborasi')->insert([
                'todo_id'       => $todoId,
                'user_id'       => $targetId,
                'pengundang_id' => $u,
                'status'        => 'pending',
            ]);
        }

        return redirect('/kolaborasi?todo_id=' . $todoId . '&msg=' . urlencode('Undangan berhasil dikirim.'));
    }

    if ($aksi === 'hapus') {
        $todoId = (int) $request->input('todo_id', 0);
        $kolabId = (int) $request->input('kolab_id', 0);
        $milik = DB::table('todos')->where('id', $todoId)->where('user_id', $u)->exists();
        if (!$milik) return redirect('/dashboard');

        DB::table('kolaborasi')->where('id', $kolabId)->where('todo_id', $todoId)->delete();
        return redirect('/kolaborasi?todo_id=' . $todoId . '&msg=' . urlencode('Kolaborator dihapus.'));
    }

    if ($aksi === 'terima' || $aksi === 'tolak') {
        $kolabId = (int) $request->input('kolab_id', 0);
        $status = $aksi === 'terima' ? 'diterima' : 'ditolak';
        DB::table('kolaborasi')->where('id', $kolabId)->where('user_id', $u)->update(['status' => $status]);
        return redirect('/undangan?msg=' . urlencode('Undangan ' . $status . '.'));
    }

    if ($aksi === 'keluar') {
        $kolabId = (int) $request->input('kolab_id', 0);
        $tanggal = (string) $request->input('tanggal', '');
        DB::table('kolaborasi')->where('id', $kolabId)->where('user_id', $u)->delete();
        return redirect('/detail?tanggal=' . $tanggal . '&msg=' . urlencode('Kamu sudah keluar dari kolaborasi.'));
    }

    return redirect('/dashboard');
});

Route::get('/undangan', function () use ($tglIndo, $formatJam) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $rows = DB::table('kolaborasi as k')
        ->join('todos as t', 't.id', '=', 'k.todo_id')
        ->join('users as pg', 'pg.id', '=', 'k.pengundang_id')
        ->select('k.id', 't.kegiatan', 't.hari', 't.tanggal', 't.jam_mulai', 't.jam_selesai', 't.lokasi', 'pg.nama AS pengundang')
        ->where('k.user_id', $u)
        ->where('k.status', 'pending')
        ->orderByDesc('k.created_at')
        ->get()
        ->map(function ($r) use ($tglIndo, $formatJam) {
            $r->tgl_indo = $tglIndo($r->tanggal);
            $r->format_jam = $formatJam($r->jam_mulai, $r->jam_selesai);
            return $r;
        });

    return view('undangan', compact('rows'));
});

Route::get('/about', function () {
    if (!session('user_id')) return redirect('/');
    $p = DB::table('users')->select('nama', 'username', 'email', 'gender', 'tgl_lahir')->where('id', (int) session('user_id'))->first();
    return view('about', compact('p'));
});

Route::post('/about', function (Request $request) {
    if (!session('user_id')) return redirect('/');

    $u = (int) session('user_id');
    $nama = trim((string) $request->input('nama', ''));
    $username = trim((string) $request->input('username', ''));
    $password = (string) $request->input('password', '');
    $gender = (string) $request->input('gender', '');
    $email = trim((string) $request->input('email', ''));
    $tgl = trim((string) $request->input('tgl_lahir', ''));
    $tglOk = DateTime::createFromFormat('Y-m-d', $tgl);

    if ($nama === '' || $username === '' || $email === '' || !in_array($gender, ['Laki-laki', 'Perempuan'], true) || !$tglOk || $tglOk->format('Y-m-d') !== $tgl) {
        return back()->with('error', 'Semua kolom wajib diisi dengan benar.')->withInput();
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        return back()->with('error', 'Username 3-30 karakter, hanya huruf, angka, dan underscore (_).')->withInput();
    }
    if ($password !== '' && strlen($password) < 6) {
        return back()->with('error', 'Password baru minimal 6 karakter.')->withInput();
    }

    $dipakai = DB::table('users')->where('username', $username)->where('id', '<>', $u)->exists();
    if ($dipakai) {
        return back()->with('error', 'Username sudah dipakai atau gagal disimpan.')->withInput();
    }

    $data = [
        'nama'      => $nama,
        'username'  => $username,
        'email'     => $email,
        'gender'    => $gender,
        'tgl_lahir' => $tgl,
    ];
    if ($password !== '') {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    DB::table('users')->where('id', $u)->update($data);
    session(['username' => $username, 'nama' => $nama]);

    return back()->with('pesan', 'Profil berhasil disimpan.');
});

Route::get('/tentang', function () {
    if (!session('user_id')) return redirect('/');
    return view('tentang');
});

Route::get('/logout', function () {
    session()->flush();
    return redirect('/');
});