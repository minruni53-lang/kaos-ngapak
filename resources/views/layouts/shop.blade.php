<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ngapak')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --red: #D7121F;
            --ink: #1B1B1B;
            --muted: #6B6664;
            --card: #E9E5E3;
            --field: #ECE8E6;
            --paper: #FFFFFF;
            --paper-warm: #FBF4F3;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
            background: var(--paper);
            padding-bottom: 96px;
        }
        body.warm { background: var(--paper-warm); }
        .serif { font-family: 'Libre Baskerville', Georgia, serif; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1000px; margin: 0 auto; padding: 0 18px; }

        /* Header */
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 16px 0 12px; position: relative; }
        .logo {
            width: 46px; height: 46px; background: var(--red); color: #fff;
            display: grid; place-items: center; border: 2px solid #fff; outline: 2px solid var(--red);
            font-weight: 600; font-size: 11px; line-height: 1.05; letter-spacing: .5px; text-align: center;
        }
        .menu-btn { background: none; border: 0; cursor: pointer; padding: 6px; }
        .menu-btn svg { width: 26px; height: 26px; stroke: var(--ink); }
        .menu-list {
            display: none; position: absolute; right: 0; top: 66px; z-index: 20;
            background: var(--paper); border-radius: 12px; padding: 8px;
            box-shadow: 0 6px 24px rgba(0,0,0,.14); min-width: 190px;
        }
        .menu-list.open { display: block; }
        .menu-list a, .menu-list button {
            display: block; width: 100%; text-align: left; background: none; border: 0;
            font: inherit; color: inherit; cursor: pointer;
            padding: 10px 14px; border-radius: 8px; font-size: 15px;
        }
        .menu-list a:hover, .menu-list button:hover { background: var(--field); }
        .menu-user { padding: 8px 14px; font-size: 12px; color: var(--muted); border-bottom: 1px solid var(--field); margin-bottom: 4px; }
        .menu-logout { color: var(--red) !important; font-weight: 600; }

        /* Search */
        .search {
            display: flex; align-items: center; gap: 10px; background: var(--field);
            border-radius: 12px; padding: 11px 14px; margin-bottom: 18px;
        }
        .search svg { width: 18px; height: 18px; stroke: var(--ink); flex: none; }
        .search input { flex: 1; border: 0; background: none; font: inherit; font-size: 14px; outline: none; }

        /* Bottom nav */
        .dock {
            position: fixed; left: 50%; bottom: 14px; transform: translateX(-50%);
            display: flex; gap: 6px; background: var(--red); padding: 8px 14px; border-radius: 999px;
            box-shadow: 0 6px 18px rgba(215,18,31,.35);
        }
        .dock a { width: 48px; height: 40px; display: grid; place-items: center; border-radius: 999px; }
        .dock svg { width: 24px; height: 24px; stroke: #fff; fill: none; stroke-width: 1.8; }
        .dock a.on { border-bottom: 3px solid #fff; border-radius: 0; }

        :focus-visible { outline: 3px solid var(--red); outline-offset: 2px; }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">
    <div class="wrap">
        <header class="topbar">
            <a href="{{ route('catalog.index') }}" class="logo" aria-label="Ngapak">NGA<br>PAK</a>
            <button class="menu-btn" type="button" aria-label="Menu" aria-expanded="false" id="menuBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <nav class="menu-list" id="menuList">
                @auth
                    <div class="menu-user">
                        {{ auth()->user()->name }} ({{ auth()->user()->role === 'admin' ? 'Admin' : 'Pelanggan' }})
                    </div>
                @endauth

                <a href="{{ route('catalog.index') }}">Katalog</a>
                @auth
                    <a href="{{ route('designs.create') }}">Upload Desain</a>
                @endauth
                {{-- Ganti '#' dengan route pesanan milik Aru --}}
                <a href="#">Pesanan saya</a>

                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products.index') }}">Kelola produk</a>
                    <a href="{{ route('admin.designs.index') }}">Semua desain</a>
                @endif

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="menu-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </nav>
        </header>

        @yield('content')
    </div>

    @unless (View::hasSection('hide_dock'))
        <nav class="dock" aria-label="Navigasi utama">
            <a href="{{ route('catalog.index') }}" aria-label="Beranda">
                <svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            </a>
            <a href="{{ route('catalog.index') }}" class="on" aria-label="Katalog">
                <svg viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7"/><rect x="13" y="4" width="7" height="7"/><rect x="4" y="13" width="7" height="7"/><rect x="13" y="13" width="7" height="7"/></svg>
            </a>
            @auth
                <a href="{{ route('designs.create') }}" aria-label="Upload Desain">
                    <svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/></svg>
                </a>
            @else
                <a href="{{ route('login') }}" aria-label="Login untuk Pesanan">
                    <svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/></svg>
                </a>
            @endauth
        </nav>
    @endunless

    <script>
        const btn = document.getElementById('menuBtn');
        const list = document.getElementById('menuList');
        btn.addEventListener('click', () => {
            const open = list.classList.toggle('open');
            btn.setAttribute('aria-expanded', open);
        });
    </script>
    @stack('scripts')
</body>
</html>