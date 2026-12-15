<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Ngapak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --red: #D7121F; --ink: #1B1B1B; --muted: #6B6664; --card: #E9E5E3; --field: #ECE8E6; --line: #E3DCD9; --warm: #FBF4F3; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--ink); background: var(--warm); min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 0 18px 48px; }
        .serif { font-family: 'Libre Baskerville', Georgia, serif; }

        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 16px 0; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .logo { width: 42px; height: 42px; background: var(--red); color: #fff; display: grid; place-items: center; border: 2px solid #fff; outline: 2px solid var(--red); font-weight: 600; font-size: 10px; line-height: 1.05; text-align: center; }
        .brand span { font-family: 'Libre Baskerville', Georgia, serif; font-weight: 700; }
        .toplinks { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .toplinks a:hover { color: var(--red); }
        .logout-btn { background: none; border: 0; padding: 0; font: inherit; color: var(--red); font-weight: 600; cursor: pointer; }
        .logout-btn:hover { text-decoration: underline; }

        h1 { font-family: 'Libre Baskerville', Georgia, serif; font-size: 22px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 8px 0 18px; flex-wrap: wrap; }

        .btn { display: inline-block; padding: 10px 18px; border-radius: 999px; border: 0; cursor: pointer; font: inherit; font-size: 14px; font-weight: 600; background: var(--red); color: #fff; }
        .btn.ghost { background: #fff; color: var(--ink); border: 1px solid var(--line); }
        .btn.sm { padding: 6px 14px; font-size: 13px; }
        .btn.danger { background: #fff; color: var(--red); border: 1px solid var(--red); }

        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; }
        .alert.ok { background: #E6F3E8; color: #1F5B2C; }
        .alert.err { background: #FCE8E9; color: #8F0E17; }
        .alert ul { margin-left: 18px; }

        .panel { background: #fff; border-radius: 14px; border: 1px solid var(--line); }
        .scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th { font-weight: 600; color: var(--muted); font-size: 13px; }
        tr:last-child td { border-bottom: 0; }
        .thumb { width: 56px; height: 56px; border-radius: 10px; background: var(--card); object-fit: cover; display: block; }
        .price { color: var(--red); font-weight: 600; white-space: nowrap; }
        .actions { display: flex; gap: 8px; }
        .empty { text-align: center; padding: 48px 18px; color: var(--muted); }
        .empty .btn { margin-top: 14px; }

        .form { padding: 22px; display: grid; gap: 18px; max-width: 640px; }
        .field label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        .field input[type=text], .field input[type=number], .field textarea { width: 100%; padding: 11px 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--field); font: inherit; font-size: 14px; }
        .field textarea { min-height: 110px; resize: vertical; }
        .field input[type=file] { font-size: 14px; }
        .field .help { font-size: 12px; color: var(--muted); margin-top: 6px; }
        .field .bad { color: #8F0E17; font-size: 13px; margin-top: 6px; }
        .field .invalid { border-color: var(--red); }
        .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .preview { width: 140px; height: 140px; border-radius: 14px; background: var(--card); object-fit: cover; display: block; margin-bottom: 10px; }
        .buttons { display: flex; gap: 10px; }
        :focus-visible { outline: 3px solid var(--red); outline-offset: 2px; }
    </style>
</head>
<body>
    <div class="wrap">
        <header class="topbar">
            <div class="brand">
                <div class="logo">NGA<br>PAK</div>
                <span>Admin</span>
            </div>
            <nav class="toplinks">
                <a href="{{ route('admin.products.index') }}">Kelola produk</a>
                <a href="{{ route('catalog.index') }}">Lihat katalog</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </nav>
        </header>

        @if (session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>