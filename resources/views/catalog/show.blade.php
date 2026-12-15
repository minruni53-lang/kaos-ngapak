<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }}</title>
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
            --paper-warm: #FBF4F3;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--ink); background: var(--paper-warm); padding-bottom: 40px; }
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
            border-radius: 12px; padding: 8px; box-shadow: 0 6px 24px rgba(0,0,0,.14); min-width: 180px;
        }
        .menu-list.open { display: block; }
        .menu-list a { display: block; padding: 10px 14px; border-radius: 8px; font-size: 15px; }
        .menu-list a:hover { background: var(--field); }

        /* Judul */
        .back { display: inline-block; font-size: 14px; margin: 6px 0 14px; }
        .section-title { font-family: 'Libre Baskerville', Georgia, serif; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
        .section-title::before { content: ""; width: 14px; height: 2px; background: var(--ink); }

        /* Detail */
        .detail { display: grid; gap: 20px; }
        @media (min-width: 768px) { .detail { grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; } }
        .photo { aspect-ratio: 1 / 1; background: var(--card); border-radius: 14px; overflow: hidden; }
        .photo img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .pname { font-family: 'Libre Baskerville', Georgia, serif; font-size: 18px; font-weight: 700; }
        .pprice { color: var(--red); font-family: 'Libre Baskerville', Georgia, serif; font-size: 18px; font-weight: 700; margin: 4px 0 14px; }
        .desc { font-size: 14px; line-height: 1.6; color: var(--muted); margin-bottom: 18px; max-width: 60ch; }
        .label { font-family: 'Libre Baskerville', Georgia, serif; font-size: 14px; font-weight: 700; margin: 16px 0 10px; }

        .colors { display: flex; gap: 14px; flex-wrap: wrap; }
        .color { width: 40px; height: 40px; border-radius: 50%; border: 1px solid #cfc9c6; cursor: pointer; padding: 0; }
        .color[aria-pressed="true"] { outline: 3px solid var(--ink); outline-offset: 3px; }

        .sizes { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .size {
            padding: 10px 0; border-radius: 10px; border: 0; background: #fff; cursor: pointer;
            font-family: 'Libre Baskerville', Georgia, serif; font-size: 15px; box-shadow: 0 2px 6px rgba(0,0,0,.18);
        }
        .size[aria-pressed="true"] { background: var(--ink); color: #fff; }

        .qty { display: flex; align-items: center; justify-content: space-between; background: #fff; border: 1px solid #e3dcd9; border-radius: 14px; padding: 12px 16px; margin: 22px 0 14px; }
        .qty span { font-family: 'Libre Baskerville', Georgia, serif; font-size: 15px; }
        .qty select { font: inherit; font-size: 15px; padding: 6px 10px; border-radius: 8px; border: 1px solid #cfc9c6; background: #fff; }

        .cta { display: block; width: 100%; padding: 13px; border: 0; border-radius: 999px; cursor: pointer; background: var(--red); color: #fff; font: inherit; font-weight: 600; font-size: 15px; text-align: center; }
        .cta:disabled { background: #b9b2af; cursor: not-allowed; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 8px; text-align: center; }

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
                <a href="{{ route('catalog.index') }}">Katalog</a>
                {{-- Ganti '#' dengan route pesanan milik Aru --}}
                <a href="#">Pesanan saya</a>
                <a href="{{ route('admin.products.index') }}">Kelola produk</a>
            </nav>
        </header>

        <a href="{{ route('catalog.index') }}" class="back">&larr; Kembali ke katalog</a>
        <h1 class="section-title">{{ $product->category_label }}</h1>

        @php
            $colors = ['Hitam' => '#0B0B0B', 'Putih' => '#FFFFFF', 'Abu-abu' => '#8E8A89', 'Biru' => '#1F3F8F', 'Merah' => '#D7121F'];
            $sizes  = ['S', 'M', 'L', 'XL'];
            $maxQty = max(1, min(10, $product->stock));
        @endphp

        {{-- Form ini disiapkan untuk halaman pemesanan milik Aru: ganti action dan method sesuai route-nya --}}
        <form class="detail" action="{{ route('checkout.tambah', $product->id) }}" method="POST">
            @csrf
            <div class="photo">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.style.visibility='hidden'">
            </div>

            <div>
                <div class="pname">{{ $product->name }}</div>
                <div class="pprice">{{ $product->formatted_price }}</div>
                @if ($product->description)
                    <p class="desc">{{ $product->description }}</p>
                @endif

                @if ($product->has_variants)
                <div class="label">Pilih Warna</div>
                <div class="colors" role="group" aria-label="Pilih warna">
                    @foreach ($colors as $name => $hex)
                        <button type="button" class="color" data-target="color" data-value="{{ $name }}"
                                style="background: {{ $hex }}" aria-label="{{ $name }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
                    @endforeach
                </div>
                <input type="hidden" name="color" id="color" value="Hitam">

                <div class="label">Pilih Ukuran</div>
                <div class="sizes" role="group" aria-label="Pilih ukuran">
                    @foreach ($sizes as $s)
                        <button type="button" class="size" data-target="size" data-value="{{ $s }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $s }}</button>
                    @endforeach
                </div>
                <input type="hidden" name="size" id="size" value="S">
                @endif

                <div class="qty">
                    <span>Jumlah</span>
                    <select name="qty" aria-label="Jumlah">
                        @for ($i = 1; $i <= $maxQty; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <button type="submit" class="cta" @disabled($product->stock <= 0)>
                    {{ $product->stock > 0 ? 'Lanjut' : 'Stok habis' }}
                </button>
                @if ($product->stock > 0)
                    <p class="hint">Stok tersedia: {{ $product->stock }}</p>
                @endif
            </div>
        </form>
    </div>

    <script>
        // Menu hamburger
        const btn = document.getElementById('menuBtn');
        const list = document.getElementById('menuList');
        btn.addEventListener('click', () => {
            const open = list.classList.toggle('open');
            btn.setAttribute('aria-expanded', open);
        });

        // Pilihan warna dan ukuran
        document.querySelectorAll('[data-target]').forEach(b => {
            b.addEventListener('click', () => {
                b.parentElement.querySelectorAll('[data-target]').forEach(x => x.setAttribute('aria-pressed', 'false'));
                b.setAttribute('aria-pressed', 'true');
                document.getElementById(b.dataset.target).value = b.dataset.value;
            });
        });
    </script>
</body>
</html>