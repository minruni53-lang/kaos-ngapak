
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kaos Ngapak</title>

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

        h2 {
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .produk {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }

        .produk:last-child {
            border-bottom: none;
        }

        .produk h3 {
            margin-bottom: 8px;
        }

        .produk p {
            color: #666;
            margin-top: 5px;
        }

        .harga {
            font-weight: bold;
            color: #c62828;
            white-space: nowrap;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            resize: vertical;
        }

        textarea:focus {
            outline: 1px solid #c62828;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .total span:last-child {
            color: #c62828;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
        }

        .btn-primary {
            background: #c62828;
            color: white;
        }

        .btn-secondary {
            background: #eee;
            color: #333;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .error {
            color: #c62828;
            margin-top: 8px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .produk {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                flex-direction: column;
            }

            .actions .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    KAOS NGAPAK
</header>

<div class="container">

    <h2>Checkout Pesanan</h2>

    {{-- Ringkasan Produk --}}
    <div class="card">

        <h3>Ringkasan Produk</h3>

        @php
            $total = 0;
        @endphp

        @foreach ($checkoutProduk as $item)

            @php
                $subtotal = $item['produk']->harga * $item['jumlah'];
                $total += $subtotal;
            @endphp

            <div class="produk">

                <div>
                    <h3>{{ $item['produk']->nama_produk }}</h3>

                    <p>
                        Harga:
                        Rp{{ number_format($item['produk']->harga, 0, ',', '.') }}
                    </p>

                    <p>
                        Jumlah: {{ $item['jumlah'] }}
                    </p>
                </div>

                <div class="harga">
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </div>

            </div>

        @endforeach

        <div class="total">
            <span>Total Pesanan</span>
            <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
        </div>

    </div>

    {{-- Form Pemesanan --}}
    <form action="{{ route('checkout.store') }}" method="POST">

        @csrf

        <div class="card">

            <h3>Alamat Pengiriman</h3>

            <br>

            <label for="alamat">
                Alamat lengkap penerima
            </label>

            <textarea
                name="alamat"
                id="alamat"
                placeholder="Masukkan nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos..."
                required>{{ old('alamat') }}</textarea>

            @error('alamat')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <div class="actions">

            <a href="{{ route('pesanan.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Buat Pesanan
            </button>

        </div>

    </form>

</div>

</body>
</html>
