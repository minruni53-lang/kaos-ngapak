<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul') - Kaos Ngapak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: #fdf5f3; color: #222; }
        .wadah { max-width: 930px; margin: 0 auto; padding: 16px 20px 60px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .logo { width: 46px; height: 46px; background: #e3060f; color: #fff; font-weight: 700; font-size: 11px; display: flex; align-items: center; justify-content: center; text-align: center; line-height: 1.1; text-decoration: none; outline: 2px solid #e3060f; outline-offset: 2px; }
        .menu a { color: #222; text-decoration: none; margin-left: 16px; }
        .judul-halaman { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .judul-halaman a { color: #222; text-decoration: none; font-size: 22px; }
        h1 { font-family: 'Libre Baskerville', serif; font-size: 22px; margin: 0; }
        .baris { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .kartu { background: #fff; border: 1px solid #eadfdc; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 14px; color: #555; padding: 12px; border-bottom: 1px solid #eee; }
        td { padding: 12px; border-bottom: 1px solid #f2f2f2; vertical-align: middle; }
        .gambar-kecil { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
        .tombol { display: inline-block; padding: 8px 18px; border-radius: 999px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: 1px solid #ddd; background: #fff; color: #222; font-family: inherit; }
        .tombol-merah { background: #e3060f; border-color: #e3060f; color: #fff; }
        .tombol-hapus { border-color: #e3060f; color: #e3060f; }
        .tombol-penuh { display: block; width: 100%; padding: 14px; border: none; border-radius: 12px; background: #e3060f; color: #fff; font-family: 'Libre Baskerville', serif; font-size: 15px; text-align: center; text-decoration: none; cursor: pointer; margin-top: 24px; }
        .aksi { display: flex; gap: 6px; }
        .aksi form { margin: 0; }
        .status { padding: 4px 12px; border-radius: 999px; font-size: 13px; font-weight: 600; }
        .status-menunggu { background: #fff4d6; color: #8a6500; }
        .status-diterima { background: #ddf5e3; color: #1d7a3a; }
        .status-ditolak { background: #fde0e0; color: #b3141a; }
        .kotak-unggah { border: 1px solid #eadfdc; border-radius: 16px; background: #fff; padding: 32px 20px; text-align: center; font-family: 'Libre Baskerville', serif; }
        .kotak-unggah p { margin: 8px 0; font-size: 14px; }
        .kotak-unggah .pilih-file { display: inline-block; background: #e3060f; color: #fff; padding: 6px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
        .kotak-unggah input[type=file] { display: none; }
        .kotak-unggah .format { color: #999; font-size: 12px; margin-top: 14px; }
        .kotak-unggah .nama-file { color: #e3060f; font-size: 13px; }
        label { display: block; font-family: 'Libre Baskerville', serif; font-weight: 700; margin: 18px 0 6px; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #eadfdc; border-radius: 10px; font-size: 15px; font-family: inherit; background: #fff; }
        .error { color: #e3060f; font-size: 13px; margin-top: 4px; }
        .sukses { background: #ddf5e3; color: #1d7a3a; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="wadah">
    <div class="header">
        <a href="{{ route('desain.index') }}" class="logo">NGA<br>PAK</a>
        <div class="menu">
            @if (Auth::user()->role == 'admin')
                <a href="{{ route('admin.desain.index') }}">Kelola pengajuan</a>
            @else
                <a href="{{ route('desain.index') }}">Pengajuan saya</a>
                <a href="{{ route('desain.create') }}">Unggah desain</a>
            @endif
        </div>
    </div>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    @yield('isi')
</div>
</body>
</html>