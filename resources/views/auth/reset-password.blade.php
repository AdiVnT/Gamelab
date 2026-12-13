
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - GameLLab</title>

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
            color: white;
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
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 20px 0 8px;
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
            margin-top: 22px;
            background: #ffd52a;
            color: #111;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            background: #421e1e;
            color: #ffaaaa;
            font-size: 13px;
            margin-top: 15px;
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

    <h1>Buat Password Baru</h1>

    <p>
        Buat password baru untuk mengamankan akun GameLLab kamu.
    </p>

    @if ($errors->any())
        <div class="message">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $email) }}"
            required
        >

        <label for="password">Password Baru</label>

        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            required
        >

        <label for="password_confirmation">
            Konfirmasi Password Baru
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            minlength="8"
            required
        >

        <button type="submit">
            Simpan Password Baru
        </button>
    </form>

    <a href="{{ route('login') }}">Kembali ke Login</a>

</div>

</body>
</html>
