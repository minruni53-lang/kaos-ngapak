
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Pilihan - Kaos Ngapak</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            color: #292929;
        }

        header {
            background: #c62828;
            color: white;
            padding: 20px 8%;
            font-size: 23px;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        h2 {
            margin-bottom: 25px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-info p {
            margin-top: 8px;
            color: #777;
        }

        .price {
            color: #c62828;
            font-weight: bold;
            white-space: nowrap;
        }

        input {
            width: 65px;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button, .btn {
            border: none;
            background: #c62828;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .delete {
            background: #555;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 21px;
            font-weight: bold;
            margin-top: 25px;
        }

        .total span:last-child {
            color: #c62828;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .empty {
            text-align: center;
            padding: 40px 10px;
        }

        .message {
            background: #fff0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #c62828;
        }

        @media(max-width:650px) {
            .item {
                flex-direction: column;
                align-items: stretch;
            }

            .actions {
                flex-wrap: wrap;
            }

            .bottom {
                flex-direction: column;
            }

            .bottom a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>KAOS NGAPAK</header>

<div class="container">

    <h2>Produk Pilihan</h2>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message">{{ session('error') }}</div>
    @endif

    @php
        $total = 0;
    @endphp

    @forelse($checkoutProduk as $item)

        @php
            $subtotal = $item['produk']->harga * $item['jumlah'];
            $total += $subtotal;
        @endphp

        <div class="card">

            <div class="item">

                <div class="item-info">
                    <h3>{{ $item['produk']->nama_produk }}</h3>

                    <p>
                        Harga:
                        Rp{{ number_format($item['produk']->harga, 0, ',', '.') }}
                    </p>

                    <p>
                        Stok tersedia: {{ $item['produk']->stok }}
                    </p>

                    <p>
                        Subtotal:
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </p>
                </div>

                <div class="actions">

                    <form action="{{ route('checkout.jumlah', $item['produk']->id_produk) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="number"
                               name="jumlah"
                               min="1"
                               max="{{ $item['produk']->stok }}"
                               value="{{ $item['jumlah'] }}"
                               required>

                        <button type="submit">Ubah</button>
                    </form>

                    <form action="{{ route('checkout.hapus', $item['produk']->id_produk) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="delete" type="submit">Hapus</button>
                    </form>

                </div>

            </div>

        </div>

    @empty

        <div class="card empty">
            <h3>Belum ada produk pilihan</h3>
            <p style="margin:15px 0">
                Silakan pilih produk dari katalog terlebih dahulu.
            </p>
        </div>

    @endforelse

    @if(count($checkoutProduk) > 0)

        <div class="card">

            <div class="total">
                <span>Total</span>
                <span>
                    Rp{{ number_format($total, 0, ',', '.') }}
                </span>
            </div>

            <div class="bottom">

                <a href="{{ route('produk.index') }}" class="btn"
                   style="background:#555">
                    Kembali ke Katalog
                </a>

                <a href="{{ route('checkout.index') }}" class="btn">
                    Lanjut Checkout
                </a>

            </div>

        </div>

    @endif

</div>

</body>
</html>
