 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Produk</title>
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
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--ink); background: #fff; padding-bottom: 96px; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1000px; margin: 0 auto; padding: 0 18px; }

        /* Header */
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 16px 0 12px; position: relative; }
        .logo {
            width: 46px; height: 46px; background: var(--red); color: #fff; display: grid; place-items: center;
            border: 2px solid #fff; outline: 2px solid var(--red);
            font-weight: 600; font-size: 11px; line-height: 1.05; letter-spacing: .5px; text-align: center;
        }
        .menu-btn { background: none; border: 0; cursor: pointer; padding: 6px; }
        .menu-btn svg { width: 26px; height: 26px; stroke: var(--ink); }
        .menu-list {
            display: none; position: absolute; right: 0; top: 66px; z-index: 20; background: #fff;
            border-radius: 12px; padding: 8px; box-shadow: 0 6px 24px rgba(0,0,0,.14); min-width: 190px;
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

        /* Pencarian */
        .search { display: flex; align-items: center; gap: 10px; background: var(--field); border-radius: 12px; padding: 11px 14px; margin-bottom: 18px; }
        .search svg { width: 18px; height: 18px; stroke: var(--ink); flex: none; }
        .search input { flex: 1; border: 0; background: none; font: inherit; font-size: 14px; outline: none; }

        /* Judul */
        .section-title { font-family: 'Libre Baskerville', Georgia, serif; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .section-title::before { content: ""; width: 14px; height: 2px; background: var(--ink); }
        .section-sub { font-size: 13px; font-weight: 600; margin: 4px 0 22px; }

        /* Grid produk */
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px 14px; }
        @media (min-width: 768px) { .grid { grid-template-columns: repeat(4, 1fr); gap: 28px 20px; } }
        .item { display: block; text-align: center; }
        .item .pic { aspect-ratio: 1 / 1; background: var(--card); border-radius: 14px; overflow: hidden; margin-bottom: 8px; }
        .item .pic img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .item .name { font-family: 'Libre Baskerville', Georgia, serif; font-size: 15px; font-weight: 700; }
        .item .price { color: var(--red); font-family: 'Libre Baskerville', Georgia, serif; font-size: 13px; font-weight: 700; margin-top: 2px; }
        .empty { text-align: center; color: var(--muted); padding: 48px 0; }

        /* Tab kategori */
        .tabs { display: flex; gap: 8px; margin-bottom: 22px; flex-wrap: wrap; }
        .tabs a { padding: 8px 16px; border-radius: 999px; background: var(--field); font-size: 14px; font-weight: 500; }
        .tabs a.on { background: var(--red); color: #fff; }

        /* Navigasi halaman */
        .pager { margin-top: 26px; display: flex; gap: 12px; align-items: center; justify-content: center; font-size: 14px; }
        .pager .off { color: var(--muted); }
        .pager a:hover { color: var(--red); }

        /* Navigasi bawah */
        .dock {
            position: fixed; left: 50%; bottom: 14px; transform: translateX(-50%); display: flex; gap: 6px;
            background: var(--red); padding: 8px 14px; border-radius: 999px; box-shadow: 0 6px 18px rgba(215,18,31,.35);
        }
        .dock a { width: 48px; height: 40px; display: grid; place-items: center; }
        .dock svg { width: 24px; height: 24px; stroke: #fff; fill: none; stroke-width: 1.8; }
        .dock a.on { border-bottom: 3px solid #fff; }

        :focus-visible { outline: 3px solid var(--red); outline-offset: 2px; }
    </style>
</head>
<body>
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

        <form class="search" action="{{ route('catalog.index') }}" method="GET" role="search">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            @if ($kategori)
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk, kategori, atau kata kunci....">
        </form>

        <nav class="tabs" aria-label="Kategori produk">
            <a href="{{ route('catalog.index', array_filter(['q' => request('q')])) }}" class="{{ $kategori ? '' : 'on' }}">Semua</a>
            @foreach (\App\Models\Product::CATEGORIES as $key => $label)
                <a href="{{ route('catalog.index', array_filter(['kategori' => $key, 'q' => request('q')])) }}"
                   class="{{ $kategori === $key ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        @php
            $judul = $kategori ? \App\Models\Product::CATEGORIES[$kategori] : 'Semua produk';
            $sub = [
                'konveksi'  => 'Kaos custom, sablon hoodie, polo, dll.',
                'oleh-oleh' => 'Makanan dan buah tangan khas Ngapak.',
            ][$kategori] ?? 'Konveksi dan oleh-oleh dalam satu tempat.';
        @endphp
        <h1 class="section-title">{{ $judul }}</h1>
        <p class="section-sub">{{ $sub }}</p>

        @if ($products->count())
            <div class="grid">
                @foreach ($products as $product)
                    <a href="{{ route('catalog.show', $product) }}" class="item">
                        <div class="pic">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.style.visibility='hidden'">
                        </div>
                        <div class="name">{{ $product->name }}</div>
                        <div class="price">{{ $product->formatted_price }}</div>
                    </a>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="pager">
                    @if ($products->onFirstPage())
                        <span class="off">&larr; Sebelumnya</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">&larr; Sebelumnya</a>
                    @endif

                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}">Berikutnya &rarr;</a>
                    @else
                        <span class="off">Berikutnya &rarr;</span>
                    @endif
                </div>
            @endif
        @else
            <p class="empty">
                @if (request('q'))
                    Tidak ada produk untuk "{{ request('q') }}". Coba kata kunci lain.
                @else
                    Belum ada produk.
                @endif
            </p>
        @endif
    </div>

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

    <script>
        const btn = document.getElementById('menuBtn');
        const list = document.getElementById('menuList');
        btn.addEventListener('click', () => {
            const open = list.classList.toggle('open');
            btn.setAttribute('aria-expanded', open);
        });
    </script>
</body>
</html>