
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - GameLLab</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0b0b0b;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            padding: 35px;
            background: #171717;
            border: 1px solid #303030;
            border-radius: 18px;
        }

        .brand {
            color: #ffd52a;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        p {
            color: #aaa;
            line-height: 1.6;
            font-size: 14px;
        }

        label {
            display: block;
            margin: 22px 0 8px;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 13px;
            border-radius: 9px;
            border: 1px solid #383838;
            background: #222;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #ffd52a;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #ffd52a;
            color: #111;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #eac21e;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 15px;
        }

        .success {
            background: #173b27;
            color: #8df0ad;
        }

        .error {
            background: #421e1e;
            color: #ffaaaa;
        }

        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #ffd52a;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="auth-card">

    <div class="brand">G GameLLab</div>

    <h1>Lupa Password?</h1>

    <p>
        Masukkan email yang kamu gunakan saat mendaftar.
        Kami akan mengirimkan tautan untuk membuat password baru.
    </p>

    @if (session('status'))
        <div class="message success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label for="email">Email Terdaftar</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email kamu"
            required
        >

        <button type="submit">
            Kirim Tautan Reset
        </button>
    </form>

    <a href="{{ route('login') }}">Kembali ke Login</a>

</div>

</body>
</html>
