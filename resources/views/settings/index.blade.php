@extends('layouts.app')

@section('content')
	<style>
		.settings-page {
			width: 100%;
			max-width: 920px;
			margin: 0 auto;
			padding: 28px 0 42px;
		}

		.settings-header {
			margin-bottom: 22px;
		}

		.settings-header h1 {
			margin: 0 0 8px;
			color: var(--game-text);
			font-size: clamp(2rem, 3vw, 2.8rem);
			line-height: 1.1;
		}

		.settings-header p {
			margin: 0;
			color: var(--game-muted);
			font-size: 1rem;
			line-height: 1.7;
		}

		.settings-stack {
			display: flex;
			flex-direction: column;
			gap: 18px;
		}

		.settings-card {
			min-width: 0;
			padding: 24px;
			background: var(--game-surface);
			border: 1px solid var(--game-border);
			border-radius: 20px;
			box-shadow: var(--game-shadow-soft);
		}

		.settings-card__header {
			margin-bottom: 20px;
		}

		.settings-card__header h2 {
			margin: 0;
			color: var(--game-text);
			font-size: 1.2rem;
		}

		.settings-fields {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 18px;
		}

		.settings-field {
			display: flex;
			flex-direction: column;
			gap: 8px;
			min-width: 0;
		}

		.settings-field label,
		.settings-preference__label {
			color: var(--game-text-soft);
			font-size: 0.88rem;
			font-weight: 700;
		}

		.settings-field input,
		.settings-field select {
			width: 100%;
			min-height: 46px;
			padding: 10px 12px;
			color: var(--game-text);
			background: var(--game-surface-soft);
			border: 1px solid var(--game-border);
			border-radius: 12px;
			font: inherit;
		}

		.settings-field input:focus,
		.settings-field select:focus {
			outline: none;
			border-color: var(--game-accent);
			box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
		}

		.settings-field input::placeholder {
			color: var(--game-muted-light);
		}

		.settings-preference {
			display: flex;
			flex-direction: column;
			gap: 10px;
			grid-column: 1 / -1;
		}

		.settings-toggle-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			padding: 14px 16px;
			background: var(--game-surface-soft);
			border: 1px solid var(--game-border);
			border-radius: 14px;
		}

		.settings-toggle-copy strong,
		.settings-toggle-copy small {
			display: block;
		}

		.settings-toggle-copy strong {
			color: var(--game-text);
			font-size: 0.92rem;
		}

		.settings-toggle-copy small {
			margin-top: 3px;
			color: var(--game-muted);
			font-size: 0.8rem;
		}

		.settings-switch {
			position: relative;
			flex: 0 0 auto;
			width: 46px;
			height: 26px;
		}

		.settings-switch input {
			position: absolute;
			width: 1px;
			height: 1px;
			opacity: 0;
		}

		.settings-switch__track {
			position: absolute;
			inset: 0;
			background: #3a3a3a;
			border: 1px solid var(--game-border);
			border-radius: 999px;
			cursor: pointer;
			transition: background 0.18s ease, border-color 0.18s ease;
		}

		.settings-switch__track::before {
			position: absolute;
			top: 3px;
			left: 3px;
			width: 18px;
			height: 18px;
			content: '';
			background: #ffffff;
			border-radius: 50%;
			transition: transform 0.18s ease;
		}

		.settings-switch input:checked + .settings-switch__track {
			background: var(--game-accent);
			border-color: var(--game-accent);
		}

		.settings-switch input:checked + .settings-switch__track::before {
			background: var(--game-bg);
			transform: translateX(20px);
		}

		.settings-switch input:focus-visible + .settings-switch__track {
			outline: 2px solid var(--game-accent);
			outline-offset: 3px;
		}

		.settings-security {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
		}

		.settings-security__info h3 {
			margin: 0 0 6px;
			color: var(--game-text);
			font-size: 1rem;
		}

		.settings-security__info p {
			margin: 0;
			color: var(--game-muted);
			font-size: 0.88rem;
			line-height: 1.6;
		}

		.settings-security__status {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-top: 12px;
			color: var(--game-success);
			font-size: 0.8rem;
			font-weight: 700;
		}

		.settings-security__status::before {
			width: 8px;
			height: 8px;
			content: '';
			background: var(--game-success);
			border-radius: 50%;
		}

		button.settings-button {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-height: 42px;
			padding: 10px 16px;
			border: 1px solid transparent;
			border-radius: 11px;
			font: inherit;
			font-size: 0.88rem;
			font-weight: 800;
			text-decoration: none;
			cursor: pointer;
			transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
		}

		button.settings-button:hover {
			transform: translateY(-1px);
		}

		button.settings-button--primary {
			color: var(--game-bg);
			background: var(--game-accent);
		}

		button.settings-button--primary:hover {
			background: #ffe45c;
		}

		.settings-password-notice,
		.settings-delete-notice {
			display: none;
			margin: 14px 0 0;
			padding: 12px 14px;
			border-radius: 11px;
			font-size: 0.86rem;
			line-height: 1.5;
		}

		.settings-password-notice.is-visible {
			display: block;
			color: var(--game-text-soft);
			background: var(--game-surface-soft);
			border: 1px solid var(--game-border);
		}

		.settings-danger {
			border-color: rgba(255, 77, 77, 0.45);
		}

		.settings-danger .settings-card__header h2 {
			color: var(--game-red);
		}

		.settings-danger__body {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
		}

		.settings-danger__body p {
			max-width: 560px;
			margin: 0;
			color: var(--game-muted);
			font-size: 0.9rem;
			line-height: 1.65;
		}

		button.settings-button--danger {
			flex: 0 0 auto;
			color: #ffffff;
			background: var(--game-red);
		}

		button.settings-button--danger:hover {
			background: #ff6666;
		}

		.settings-delete-notice.is-visible {
			display: block;
			color: var(--game-success);
			background: rgba(53, 208, 127, 0.12);
			border: 1px solid rgba(53, 208, 127, 0.28);
		}

		.settings-modal[hidden] {
			display: none;
		}

		.settings-modal {
			position: fixed;
			inset: 0;
			z-index: 100;
			display: grid;
			place-items: center;
			padding: 20px;
		}

		button.settings-modal__backdrop {
			position: absolute;
			inset: 0;
			padding: 0;
			background: rgba(0, 0, 0, 0.76);
			border: 0;
			border-radius: 0;
			box-shadow: none;
			transform: none;
			transition: none;
			cursor: default;
		}

		button.settings-modal__backdrop:hover {
			background: rgba(0, 0, 0, 0.76);
			box-shadow: none;
			transform: none;
		}

		.settings-modal__panel {
			position: relative;
			z-index: 1;
			width: min(100%, 460px);
			padding: 24px;
			background: var(--game-surface);
			border: 1px solid var(--game-border);
			border-radius: 18px;
			box-shadow: 0 24px 70px rgba(0, 0, 0, 0.55);
		}

		.settings-modal__panel h2 {
			margin: 0 0 10px;
			color: var(--game-text);
			font-size: 1.3rem;
		}

		.settings-modal__panel p {
			margin: 0;
			color: var(--game-muted);
			font-size: 0.92rem;
			line-height: 1.7;
		}

		.settings-modal__actions {
			display: flex;
			justify-content: flex-end;
			gap: 10px;
			margin-top: 24px;
		}

		button.settings-button--secondary {
			color: var(--game-text);
			background: var(--game-surface-soft);
			border-color: var(--game-border);
		}

		button.settings-button--secondary:hover {
			background: #2a2a2a;
		}

		@media (max-width: 640px) {
			.settings-page {
				padding: 20px 0 30px;
			}

			.settings-card {
				padding: 18px 16px;
			}

			.settings-fields {
				grid-template-columns: 1fr;
			}

			.settings-preference {
				grid-column: auto;
			}

			.settings-security,
			.settings-danger__body {
				align-items: stretch;
				flex-direction: column;
			}

			.settings-security .settings-button,
			.settings-danger__body .settings-button {
				width: 100%;
			}

			.settings-modal__panel {
				padding: 20px 18px;
			}

			.settings-modal__actions {
				flex-direction: column-reverse;
			}

			.settings-modal__actions .settings-button {
				width: 100%;
			}
		}
	</style>

	<div class="settings-page">
		<header class="settings-header">
			<h1>Pengaturan</h1>
			<p>Kelola pengaturan akun dan preferensi GameLLab.</p>
		</header>

		<div class="settings-stack">
			<section class="settings-card" aria-labelledby="settings-account-title">
				<header class="settings-card__header">
					<h2 id="settings-account-title">Pengaturan Akun</h2>
				</header>

				<div class="settings-fields">
				<div class="settings-field">
    <label for="settingsUsername">Username</label>
    <input
        id="settingsUsername"
        type="text"
        value="{{ auth()->user()->username }}"
        readonly
    >
</div>

<div class="settings-field">
    <label for="settingsEmail">Email</label>
    <input
        id="settingsEmail"
        type="email"
        value="{{ auth()->user()->email }}"
        readonly
    >
</div>

					<div class="settings-preference">
						<span class="settings-preference__label">Notifikasi</span>
						<div class="settings-toggle-row">
							<div class="settings-toggle-copy">
								<strong>Notifikasi akun</strong>
								<small>Terima pembaruan aktivitas GameLLab.</small>
							</div>
							<label class="settings-switch" aria-label="Aktifkan notifikasi">
								<input type="checkbox" checked>
								<span class="settings-switch__track"></span>
							</label>
						</div>
					</div>

					<div class="settings-field">
						<label for="settingsPreference">Preferensi akun</label>
						<select id="settingsPreference">
							<option value="community">Interaksi komunitas</option>
							<option value="news">Berita dan pembaruan</option>
							<option value="private">Privasi akun</option>
						</select>
					</div>
				</div>
			</section>

			<section class="settings-card" aria-labelledby="settings-security-title">
				<header class="settings-card__header">
					<h2 id="settings-security-title">Keamanan</h2>
				</header>

				<div class="settings-security">
					<div class="settings-security__info">
						<h3>Password</h3>
						<p>Kelola keamanan akses ke akun GameLLab.</p>
						<span class="settings-security__status">Status keamanan akun: aktif</span>
					</div>
					<button
    type="button"
    class="settings-button settings-button--primary"
    id="changePasswordButton">
    Ubah Password
</button>
				</div>
				<div class="settings-modal" id="passwordModal" hidden>

    <button type="button"
        class="settings-modal__backdrop"
        id="closePasswordBackdrop"
        aria-label="Tutup">
    </button>

    <div class="settings-modal__panel">

        <h2>Ubah Password</h2>

        <form action="{{ route('settings.password.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="settings-field" style="margin-top: 18px;">
    <label>Password Lama</label>
    <input type="password"
           name="current_password"
           required>

    @error('current_password')
        <small style="color: #ff5c5c;">
            {{ $message }}
        </small>
    @enderror
</div>

            <div class="settings-field" style="margin-top: 15px;">
    <label>Password Baru</label>
    <input type="password"
           name="password"
           minlength="8"
           required>

    @error('password')
        <small style="color: #ff5c5c;">
            {{ $message }}
        </small>
    @enderror
</div>

            <div class="settings-field" style="margin-top: 15px;">
                <label>Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       minlength="8"
                       required>
            </div>

            <div class="settings-modal__actions">

                <button type="button"
                        class="settings-button settings-button--secondary"
                        id="cancelPasswordButton">
                    Batal
                </button>

                <button type="submit"
                        class="settings-button settings-button--primary">
                    Simpan Password
                </button>

            </div>

        </form>
    </div>
</div>
			</section>

			<section class="settings-card settings-danger" aria-labelledby="settings-danger-title">
				<header class="settings-card__header">
					<h2 id="settings-danger-title">Zona Bahaya</h2>
				</header>

				<div class="settings-danger__body">
					<p>Hapus akun GameLLab secara permanen beserta data akun yang terkait.</p>
					<button type="button" class="settings-button settings-button--danger" id="openDeleteModal">Hapus Akun</button>
				</div>
				<p class="settings-delete-notice" id="deleteNotice" role="status" aria-live="polite">Akun berhasil dihapus.</p>
			</section>
		</div>
	</div>

	<div class="settings-modal" id="deleteAccountModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle" aria-describedby="deleteModalMessage" hidden>
		<button type="button" class="settings-modal__backdrop" id="cancelDeleteBackdrop" aria-label="Tutup dialog"></button>
		<div class="settings-modal__panel">
			<h2 id="deleteModalTitle">Apakah kamu yakin?</h2>
			<p id="deleteModalMessage">Penghapusan akun bersifat permanen. Data akun tidak dapat dipulihkan setelah dihapus.</p>
			<div class="settings-modal__actions">
				<button type="button" class="settings-button settings-button--secondary" id="cancelDeleteButton">Batal</button>
				<button type="button" class="settings-button settings-button--danger" id="confirmDeleteButton">Hapus Akun</button>
			</div>
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
		
			if (storedUsername && usernameInput) {
				usernameInput.value = storedUsername;
			}

			const passwordModal = document.getElementById('passwordModal');
			const changePasswordButton = document.getElementById('changePasswordButton');
			const cancelPasswordButton = document.getElementById('cancelPasswordButton');
			const closePasswordBackdrop = document.getElementById('closePasswordBackdrop');
			const hasPasswordErrors = @json(
    $errors->has('current_password') || $errors->has('password')
);

if (hasPasswordErrors) {
    passwordModal.hidden = false;
}

changePasswordButton.addEventListener('click', function () {
    passwordModal.hidden = false;
});

cancelPasswordButton.addEventListener('click', function () {
    passwordModal.hidden = true;
});

closePasswordBackdrop.addEventListener('click', function () {
    passwordModal.hidden = true;
});


			const modal = document.getElementById('deleteAccountModal');
			const openDeleteButton = document.getElementById('openDeleteModal');
			const cancelDeleteButton = document.getElementById('cancelDeleteButton');
			const cancelDeleteBackdrop = document.getElementById('cancelDeleteBackdrop');
			const confirmDeleteButton = document.getElementById('confirmDeleteButton');
			const deleteNotice = document.getElementById('deleteNotice');

			function closeDeleteModal() {
				modal.hidden = true;
				openDeleteButton.focus();
			}

			openDeleteButton.addEventListener('click', function () {
				modal.hidden = false;
				confirmDeleteButton.focus();
			});

			cancelDeleteButton.addEventListener('click', closeDeleteModal);
			cancelDeleteBackdrop.addEventListener('click', closeDeleteModal);

			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && !modal.hidden) {
					closeDeleteModal();
				}
			});

			confirmDeleteButton.addEventListener('click', function () {
				localStorage.removeItem('gamellab_logged_in');
				localStorage.removeItem('gamellab_username');
				localStorage.removeItem('gamellab_role');
				closeDeleteModal();
				deleteNotice.classList.add('is-visible');

				setTimeout(function () {
					window.location.href = '/login';
				}, 900);
			});
		});
	</script>
@endsection
