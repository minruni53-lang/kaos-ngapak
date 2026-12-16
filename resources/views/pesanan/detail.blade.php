
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Kaos Ngapak</title>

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
            max-width: 900px;
            margin: 35px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        h2 {
            margin-bottom: 25px;
        }

        h3 {
            margin-bottom: 20px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #777;
        }

        .produk {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }

        .produk:last-child {
            border-bottom: none;
        }

        .produk p {
            margin-top: 8px;
            color: #777;
        }

        .harga {
            color: #c62828;
            font-weight: bold;
            white-space: nowrap;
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

        .status {
            display: inline-block;
            background: #fff0f0;
            color: #c62828;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            background: #c62828;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 10px;
        }

        @media (max-width: 600px) {
            .info, .produk {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    KAOS NGAPAK
</header>

<div class="container">

    <h2>Detail Pesanan</h2>

    <div class="card">

        <h3>Informasi Pesanan</h3>

        <div class="info">
            <span class="label">ID Pesanan</span>
            <strong>#{{ $pesanan->id_pesanan }}</strong>
        </div>

        <div class="info">
            <span class="label">Tanggal Pesanan</span>
            <span>
                {{ $pesanan->tanggal_pesanan->format('d-m-Y H:i') }}
            </span>
        </div>

        <div class="info">
            <span class="label">Status</span>
            <span class="status">
                {{ ucfirst($pesanan->status_pesanan) }}
            </span>
        </div>

        <div class="info">
            <span class="label">Alamat Pengiriman</span>
            <span>{{ $pesanan->alamat }}</span>
        </div>

    </div>

    <div class="card">

        <h3>Produk Pesanan</h3>

        @foreach ($pesanan->detailPesanan as $detail)

            <div class="produk">

                <div>
                    <strong>
                        {{ $detail->produk->nama_produk }}
                    </strong>

                    <p>
                        Jumlah: {{ $detail->jumlah }}
                    </p>

                    <p>
                        Harga satuan:
                        Rp{{ number_format(
                            $detail->produk->harga,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>

                <div class="harga">
                    Rp{{ number_format(
                        $detail->subtotal,
                        0,
                        ',',
                        '.'
                    ) }}
                </div>

            </div>

        @endforeach

        <div class="total">
            <span>Total Pesanan</span>

            <span>
                Rp{{ number_format(
                    $pesanan->total_harga,
                    0,
                    ',',
                    '.'
                ) }}
            </span>
        </div>

    </div>

    <a href="{{ route('pesanan.index') }}" class="btn">
        Kembali ke Daftar Pesanan
    </a>

</div>

</body>
</html>
