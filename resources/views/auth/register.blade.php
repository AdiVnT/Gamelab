@extends('layouts.app')

@section('content')
    <div class="register-shell">
        <div class="register-card" aria-live="polite">
            <div class="register-brand" aria-label="Logo GameLLab">
                <div class="register-brand__badge">G</div>
                <span>GameLab</span>
            </div>

            <div class="register-header">
                <h1>Gabung ke GameLab</h1>
                <p>Buat akun dan mulai bergabung dengan komunitas gaming.</p>
            </div>

            
<form
    id="registerForm"
    class="register-form"
    action="{{ route('register.store') }}"
    method="POST"
>
    @csrf

    <div class="form-group">
        <label for="registerUsername">Username</label>
        <input
            id="registerUsername"
            name="username"
            type="text"
            placeholder="Masukkan username"
            autocomplete="username"
            value="{{ old('username') }}"
            required
        >
        @error('username')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="registerEmail">Email</label>
        <input
            id="registerEmail"
            name="email"
            type="email"
            placeholder="Masukkan email"
            autocomplete="email"
            value="{{ old('email') }}"
            required
        >
        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="registerPassword">Password</label>
        <input
            id="registerPassword"
            name="password"
            type="password"
            placeholder="Masukkan password"
            autocomplete="new-password"
            required
        >
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="registerConfirmPassword">Konfirmasi Password</label>
        <input
            id="registerConfirmPassword"
            name="password_confirmation"
            type="password"
            placeholder="Ulangi password"
            autocomplete="new-password"
            required
        >
    </div>

    <label class="checkbox-row" for="registerTerms">
        <input
            id="registerTerms"
            type="checkbox"
            name="terms"
            value="1"
            @checked(old('terms'))
        >
        <span>Ya, saya menyetujui ketentuan penggunaan GameLLab.</span>
    </label>

    @error('terms')
        <small class="field-error">{{ $message }}</small>
    @enderror

    @if (session('success'))
        <div class="register-alert register-alert--success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <button type="submit" class="register-button">Daftar</button>

    <div class="register-meta">
        <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
</form>

        </div>
    </div>

   

    <style>
        .register-shell {
            min-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
        }

        .register-card {
            width: 100%;
            max-width: 520px;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 24px;
            box-shadow: var(--game-shadow-soft);
            padding: 28px 24px 26px;
        }

        .register-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--game-text);
        }

        .register-brand__badge {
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

        .register-header {
            margin-bottom: 22px;
        }

        .register-header h1 {
            margin: 0 0 8px;
            font-size: clamp(1.9rem, 2vw, 2.5rem);
            letter-spacing: -0.04em;
            line-height: 1.15;
            color: var(--game-text);
        }

        .register-header p {
            margin: 0;
            color: var(--game-muted);
            line-height: 1.6;
            font-size: 0.98rem;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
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

        .field-error {
            display: block;
            color: var(--game-red);
            font-size: 0.8rem;
            line-height: 1.4;
            font-weight: 600;
            margin-top: -2px;
        }

        .checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: var(--game-text-soft);
            font-size: 0.92rem;
            line-height: 1.5;
            cursor: pointer;
        }

        .checkbox-row input {
            margin-top: 2px;
            width: 18px;
            height: 18px;
            accent-color: var(--game-accent);
        }

        .register-button {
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

        .register-button:hover {
            background: #ffe45c;
            transform: translateY(-1px);
        }

        .register-alert {
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.92rem;
            font-weight: 600;
            line-height: 1.5;
        }

        .register-alert--success {
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.28);
            color: var(--game-success);
        }

        .register-meta {
            text-align: center;
            margin-top: 6px;
        }

        .register-meta p {
            margin: 0;
            color: var(--game-text-soft);
            font-size: 0.96rem;
        }

        .register-meta a {
            color: var(--game-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .register-meta a:hover {
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .register-shell {
                padding: 24px 16px;
            }

            .register-card {
                padding: 22px 18px 20px;
                border-radius: 20px;
            }

            .register-header h1 {
                font-size: 1.8rem;
            }

            .register-button,
            .form-group input {
                width: 100%;
            }
        }
    </style>
@endsection
