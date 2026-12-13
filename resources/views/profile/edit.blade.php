@extends('layouts.app')

@section('content')
    <style>
        .profile-edit-page {
            width: 100%;
            max-width: 920px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .profile-edit-card {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 24px;
            box-shadow: var(--game-shadow-soft);
            padding: 24px;
        }

        .profile-edit-header {
            margin-bottom: 22px;
        }

        .profile-edit-header h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 3vw, 2.8rem);
            line-height: 1.1;
            letter-spacing: -0.06em;
            color: var(--game-text);
        }

        .profile-edit-header p {
            margin: 0;
            color: var(--game-muted);
            font-size: 1rem;
            line-height: 1.7;
        }

        .profile-edit-layout {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 24px;
        }

        .profile-avatar-panel {
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: center;
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 18px;
            padding: 20px 16px;
        }

        .profile-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 120px;
            height: 120px;
            border-radius: 28px;
            background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
            color: var(--game-bg);
            font-size: 2.6rem;
            font-weight: 900;
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.16);
        }

        .profile-avatar-preview {
            display: none;
            width: 120px;
            height: 120px;
            border-radius: 28px;
            overflow: hidden;
            border: 2px solid var(--game-border);
            box-shadow: var(--game-shadow-soft);
        }

        .profile-avatar-preview.is-visible {
            display: block;
        }

        .profile-avatar-preview img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            border: 1px solid var(--game-accent);
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            padding: 10px 12px;
            cursor: pointer;
        }

        .profile-account-info {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            border-top: 1px solid var(--game-border);
            padding-top: 16px;
        }

        .account-info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: var(--game-muted);
            font-size: 0.86rem;
            font-weight: 700;
        }

        .account-info-row strong {
            color: var(--game-text);
            font-size: 0.82rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .user-role-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field-label {
            color: var(--game-text);
            font-size: 0.92rem;
            font-weight: 800;
        }

        .text-input,
        .email-input,
        .text-area-input {
            width: 100%;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 12px 14px;
            font: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .text-input:focus,
        .email-input:focus,
        .text-area-input:focus {
            outline: none;
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .text-area-input {
            min-height: 120px;
            resize: vertical;
        }

        .field-error {
            display: none;
            color: var(--game-red);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .field-error.is-visible {
            display: block;
        }

        .profile-form__actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 6px;
        }

        .btn {
            border: 0;
            border-radius: 12px;
            font-weight: 800;
            padding: 12px 18px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn--secondary {
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            color: var(--game-text);
        }

        .btn--primary {
            background: var(--game-accent);
            color: var(--game-bg);
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.14);
        }

        .form-success {
            display: none;
            margin-top: 10px;
            border-radius: 12px;
            padding: 12px 14px;
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.28);
            color: var(--game-success);
            font-weight: 700;
        }

        .form-success.is-visible {
            display: block;
        }

        @media (max-width: 760px) {
            .profile-edit-layout {
                grid-template-columns: 1fr;
            }

            .profile-avatar-panel {
                align-items: stretch;
            }

            .profile-avatar,
            .profile-avatar-preview {
                margin: 0 auto;
            }

            .profile-form__actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
       </style>
<div class="profile-edit-page">
    <header class="profile-edit-header">
        <h1>Edit Profil</h1>
        <p>Kelola informasi profil yang ditampilkan kepada komunitas.</p>
    </header>

    <div class="profile-edit-card">
        <div class="profile-edit-layout">

            {{-- Panel foto dan informasi akun --}}
            <aside class="profile-avatar-panel">

                @if ($user->avatar)
                    <div class="profile-avatar-preview is-visible" id="avatarPreviewWrap">
                        <img
                            id="avatarPreview"
                            src="{{ asset('storage/' . $user->avatar) }}"
                            alt="Foto profil {{ $user->username }}"
                        >
                    </div>
                    <div class="profile-avatar" id="profileAvatarInitial" style="display: none;">
                        {{ strtoupper(substr($user->username, 0, 1)) }}
                    </div>
                @else
                    <div class="profile-avatar" id="profileAvatarInitial">
                        {{ strtoupper(substr($user->username, 0, 1)) }}
                    </div>
                    <div class="profile-avatar-preview" id="avatarPreviewWrap">
                        <img id="avatarPreview" alt="Preview avatar profil">
                    </div>
                @endif

                <label for="avatarInput" class="profile-avatar-button">
                    Ganti Foto
                </label>

                <div style="width: 100%;">
                    <input
                        id="avatarInput"
                        type="file"
                        name="avatar"
                        accept="image/png,image/jpeg,image/webp"
                        form="profileForm"
                        style="display: none;"
                    >

                    @error('avatar')
                        <small class="field-error is-visible">{{ $message }}</small>
                    @enderror
                </div>

                <div class="profile-account-info">
                    <div class="account-info-row">
                        <strong>Role Akun</strong>
                        <span class="user-role-badge">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <div class="account-info-row">
                        <strong>Bergabung sejak</strong>
                        <span>
                            {{ $user->created_at?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                </div>
            </aside>

            {{-- Form edit profil --}}
            <form
                id="profileForm"
                class="profile-form"
                action="{{ route('profile.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label for="username" class="field-label">Username</label>

                    <input
                        id="username"
                        name="username"
                        type="text"
                        class="text-input"
                        value="{{ old('username', $user->username) }}"
                        required
                    >

                    @error('username')
                        <small class="field-error is-visible">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="email" class="field-label">Email</label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="email-input"
                        value="{{ old('email', $user->email) }}"
                        required
                    >

                    @error('email')
                        <small class="field-error is-visible">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="bio" class="field-label">Bio</label>

                    <textarea
                        id="bio"
                        name="bio"
                        class="text-area-input"
                        maxlength="500"
                    >{{ old('bio', $user->bio) }}</textarea>

                    @error('bio')
                        <small class="field-error is-visible">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Role</label>

                    <div class="user-role-badge" style="width: fit-content;">
                        {{ ucfirst($user->role) }}
                    </div>
                </div>

                <div class="profile-form__actions">
                    <a href="/" class="btn btn--secondary">Batal</a>

                    <button type="submit" class="btn btn--primary">
                        Simpan Perubahan
                    </button>
                </div>

                @if (session('success'))
                    <div class="form-success is-visible">
                        {{ session('success') }}
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarPreviewWrap = document.getElementById('avatarPreviewWrap');
        const avatarInitial = document.getElementById('profileAvatarInitial');

        avatarInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                avatarPreview.src = event.target.result;
                avatarPreviewWrap.classList.add('is-visible');
                avatarInitial.style.display = 'none';
            };

            reader.readAsDataURL(file);
        });
    });
</script>
@endsection

