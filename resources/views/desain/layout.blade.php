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
        .gambar-kecil { width: 56px; height: 56px; object-fit: cover;