<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola produk - Ngapak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --red: #D7121F; --ink: #1B1B1B; --muted: #6B6664; --card: #E9E5E3; --line: #E3DCD9; --warm: #FBF4F3; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--ink); background: var(--warm); min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 0 18px 48px; }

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

        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; background: #E6F3E8; color: #1F5B2C; }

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

        .pager { margin-top: 16px; display: flex; gap: 12px; align-items: center; font-size: 14px; }
        .pager .off { color: var(--muted); }
        .pager a:hover { color: var(--red); }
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
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="head">
            <h1>Kelola produk</h1>
            <a href="{{ route('admin.products.create') }}" class="btn">Tambah produk</a>
        </div>

        <div class="panel">
            @if ($products->count())
                <div class="scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td><img class="thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.style.visibility='hidden'"></td>
                                    <td>{{ $product->name }}</td>
                                    <td class="price">{{ $product->formatted_price }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn ghost sm">Ubah</a>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                  onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn danger sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    <p>Belum ada produk. Tambahkan produk pertamamu agar muncul di katalog.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn">Tambah produk</a>
                </div>
            @endif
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
    </div>
</body>
</html>