@extends('layouts.app')

@section('content')
    <div class="login-shell">
        <div class="login-card" aria-live="polite">
            <div class="login-brand" aria-label="Logo GameLLab">
                <div class="login-brand__badge">G</div>
                <span>GameLLab</span>
            </div>

            <div class="login-header">
                <h1>Selamat Datang Kembali</h1>
                <p>Masuk ke GameLLab dan lanjutkan aktivitas komunitasmu.</p>
            </div>

            <div id="alreadyLoggedInNotice" class="login-alert login-alert--info" style="display: none;">
                Kamu sudah login. Anda dapat melanjutkan aktivitas di GameLLab.
            </div>

           
<form
    id="loginForm"
    class="login-form"
    action="{{ route('login.authenticate') }}"
    method="POST"
>
    @csrf

    <div class="form-group">
        <label for="loginIdentifier">Email atau Username</label>
        <input
            id="loginIdentifier"
            name="identifier"
            type="text"
            placeholder="Masukkan email atau username"
            autocomplete="username"
            value="{{ old('identifier') }}"
            required
        >

        @error('identifier')
            <small class="login-alert login-alert--error" style="display: block;">
                {{ $message }}
            </small>
        @enderror
    </div>

    <div class="form-group">
        <label for="loginPassword">Password</label>
        <input
            id="loginPassword"
            name="password"
            type="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >

        @error('password')
            <small class="login-alert login-alert--error" style="display: block;">
                {{ $message }}
            </small>
        @enderror
    </div>

    @if (session('success'))
        <div class="login-alert login-alert--success" style="display: block;">
            {{ session('success') }}
        </div>
    @endif

    <button type="submit" class="login-button">
        Masuk
    </button>

    <div class="login-meta">
        <p>
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar</a>
        </p>

        <a href="{{ route('password.request') }}" class="login-link">
    Lupa Password?
</a>
    </div>
</form>

        </div>
    </div>

   

    <style>
        .login-shell {
            min-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 24px;
            box-shadow: var(--game-shadow-soft);
            padding: 28px 24px 26px;
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--game-text);
        }

        .login-brand__badge {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 900;
            box-shadow: 0 10px 18px rgba(255, 210, 31, 0.16);
        }

        .login-header {
            margin-bottom: 22px;
        }

        .login-header h1 {
            margin: 0 0 8px;
            font-size: clamp(1.8rem, 2vw, 2.4rem);
            letter-spacing: -0.04em;
            line-height: 1.15;
            color: var(--game-text);
        }

        .login-header p {
            margin: 0;
            color: var(--game-muted);
            line-height: 1.6;
            font-size: 0.98rem;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--game-text-soft);
        }

        .form-group input {
            width: 100%;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            padding: 14px 15px;
            background: var(--game-surface);
            color: var(--game-text);
            font-size: 0.98rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group input:focus {
            background: var(--game-surface);
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .login-button {
            border: none;
            border-radius: 14px;
            padding: 14px 18px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 10px 22px rgba(255, 210, 31, 0.14);
        }

        .login-button:hover {
            background: #ffe45c;
            transform: translateY(-1px);
        }

        .login-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
            text-align: center;
            margin-top: 4px;
        }

        .login-meta p {
            margin: 0;
            color: var(--game-text-soft);
            font-size: 0.96rem;
        }

        .login-meta a {
            color: var(--game-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .login-meta a:hover {
            text-decoration: underline;
        }

        .login-link {
            color: var(--game-muted);
            font-size: 0.9rem;
        }

        .login-alert {
            display: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.92rem;
            line-height: 1.5;
            font-weight: 600;
        }

        .login-alert--error {
            background: rgba(255, 77, 77, 0.12);
            border: 1px solid rgba(255, 77, 77, 0.28);
            color: var(--game-red);
        }

        .login-alert--success {
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.28);
            color: var(--game-success);
        }

        .login-alert--info {
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            color: var(--game-text-soft);
        }

        @media (max-width: 640px) {
            .login-shell {
                padding: 24px 16px;
            }

            .login-card {
                padding: 22px 18px 20px;
                border-radius: 20px;
            }

            .login-header h1 {
                font-size: 1.8rem;
            }

            .login-button,
            .form-group input {
                width: 100%;
            }
        }
    </style>
@endsection
