
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Kaos Ngapak</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .success-card {
            background: white;
            max-width: 520px;
            width: 100%;
            padding: 45px 35px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        }

        .success-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #e8f5e9;
            color: #2e7d32;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #292929;
        }

        .description {
            color: #777;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .order-number {
            background: #fff5f5;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .order-number small {
            display: block;
            color: #777;
            margin-bottom: 8px;
        }

        .order-number strong {
            color: #c62828;
            font-size: 20px;
        }

        .buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background: #c62828;
            color: white;
        }

        .btn-secondary {
            background: #f1f1f1;
            color: #333;
        }
    </style>
</head>
<body>

<div class="success-card">

    <div class="success-icon">✓</div>

    <h1>Pesanan Berhasil!</h1>

    <p class="description">
        Terima kasih telah berbelanja di Kaos Ngapak.
        Pesanan kamu berhasil dibuat dan sedang menunggu proses selanjutnya.
    </p>

    <div class="order-number">
        <small>Nomor Pesanan</small>
        <strong>#{{ $pesanan->id_pesanan }}</strong>
    </div>

    <div class="buttons">
        <a href="{{ route('pesanan.detail', $pesanan->id_pesanan) }}"
           class="btn btn-primary">
            Lihat Detail Pesanan
        </a>

        <a href="{{ route('catalog.index') }}"
           class="btn btn-secondary">
            Kembali ke Katalog
        </a>
    </div>

</div>

</body>
</html>
