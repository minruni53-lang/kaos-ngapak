
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kaos Ngapak</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #222;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
        }

        .login-left {
            background: #d71920;
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .logo {
            width: 62px;
            height: 62px;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 800;
            font-size: 14px;
            line-height: 1.1;
            letter-spacing: 1px;
        }

        .left-content {
            position: relative;
            z-index: 2;
        }

        .left-content h1 {
            font-size: 43px;
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .left-content p {
            font-size: 15px;
            line-height: 1.8;
            color: rgba(255,255,255,0.9);
            max-width: 340px;
        }

        .left-footer {
            font-size: 12px;
            color: rgba(255,255,255,0.75);
            margin-top: 35px;
        }

        .decoration {
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 50%;
            right: -120px;
            bottom: -120px;
        }

        .decoration-inner {
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 50%;
            right: -70px;
            bottom: -70px;
        }

        .login-right {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .heading {
            margin-bottom: 35px;
        }

        .heading .eyebrow {
            color: #d71920;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .heading h2 {
            font-size: 32px;
            margin: 12px 0;
        }

        .heading p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .error-message {
            background: #fff0f0;
            color: #c1121f;
            border: 1px solid #ffd1d1;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #dedede;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #d71920;
            box-shadow: 0 0 0 3px rgba(215,25,32,0.08);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #d71920;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #b9151b;
            box-shadow: 0 5px 18px rgba(215,25,32,0.2);
            transform: translateY(-1px);
        }

        .back-link {
            text-align: center;
            text-decoration: none;
            color: #777;
            font-size: 13px;
            margin-top: 25px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #d71920;
        }

        @media (max-width: 750px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 460px;
            }

            .login-left {
                padding: 30px;
                min-height: 250px;
            }

            .left-content h1 {
                font-size: 30px;
                margin-top: 30px;
            }

            .left-footer {
                margin-top: 25px;
            }

            .login-right {
                padding: 38px 28px;
            }

            .heading h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="login-left">
        <div class="logo">
            NGA<br>PAK
        </div>

        <div class="left-content">
            <h1>Bangga<br>Budaya Lokal.</h1>
            <p>
                Temukan produk khas Ngapak dan bawa cerita
                budaya lokal ke mana pun kamu pergi.
            </p>
        </div>

        <div class="left-footer">
            Kaos Ngapak · Oleh-oleh khas Banyumasan
        </div>

        <div class="decoration"></div>
        <div class="decoration-inner"></div>
    </section>

    <section class="login-right">

        <div class="heading">
            <span class="eyebrow">Welcome Back</span>
            <h2>Masuk Akun</h2>
            <p>Login untuk melanjutkan belanja dan melakukan pemesanan.</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email kamu"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Masuk Sekarang
            </button>
        </form>

        <a href="{{ route('catalog.index') }}" class="back-link">
            ← Kembali ke katalog
        </a>

    </section>

</div>

</body>
</html>
