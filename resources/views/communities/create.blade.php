@extends('layouts.app')

@section('content')
    <style>
        .community-create {
            width: 100%;
            max-width: 820px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .community-create__header {
            margin-bottom: 20px;
        }

        .community-create__back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--game-accent);
            font-weight: 800;
            text-decoration: none;
        }

        .community-create__title {
            margin: 0 0 8px;
            font-size: clamp(2rem, 3vw, 2.7rem);
            line-height: 1.1;
            letter-spacing: -0.06em;
            color: var(--game-text);
        }

        .community-create__subtitle {
            margin: 0;
            color: var(--game-muted);
            font-size: 1rem;
            line-height: 1.7;
        }

        .community-create__card {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 24px;
            box-shadow: var(--game-shadow-soft);
            padding: 24px;
        }

        .community-form {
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
            font-size: 0.92rem;
            font-weight: 800;
            color: var(--game-text);
            letter-spacing: -0.02em;
        }

        .text-input,
        .select-input,
        .textarea-input {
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
        .select-input:focus,
        .textarea-input:focus {
            outline: none;
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .textarea-input {
            min-height: 140px;
            resize: vertical;
        }

        .field-error {
            display: none;
            margin-top: 2px;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--game-red);
        }

        .field-error.is-visible {
            display: block;
        }

        .privacy-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .privacy-option {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            border: 1px solid var(--game-border);
            border-radius: 16px;
            background: var(--game-surface-soft);
            padding: 14px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .privacy-option input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .privacy-option__dot {
            width: 18px;
            height: 18px;
            border: 2px solid var(--game-border);
            border-radius: 50%;
            background: var(--game-surface);
            flex-shrink: 0;
            margin-top: 2px;
            position: relative;
        }

        .privacy-option input:checked + .privacy-option__dot {
            border-color: var(--game-accent);
            background: var(--game-accent);
            box-shadow: inset 0 0 0 4px var(--game-bg);
        }

        .privacy-option input:checked ~ .privacy-option__content {
            color: var(--game-text);
        }

        .privacy-option__content {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
            color: var(--game-muted);
        }

        .privacy-option__content strong {
            font-size: 0.9rem;
            letter-spacing: 0.04em;
        }

        .privacy-option__content small {
            font-size: 0.76rem;
            line-height: 1.5;
            color: var(--game-muted);
        }

        .privacy-option:has(input:checked) {
            border-color: var(--game-accent);
            background: rgba(255, 210, 31, 0.08);
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.08);
        }

        .upload-box {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 12px;
            border: 1px dashed rgba(255, 210, 31, 0.45);
            border-radius: 18px;
            background: var(--game-surface-soft);
            padding: 18px;
        }

        .upload-box input[type='file'] {
            display: none;
        }

        .upload-box__label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            border-radius: 12px;
            border: 1px solid var(--game-border);
            background: var(--game-surface);
            color: var(--game-accent);
            font-weight: 800;
            cursor: pointer;
        }

        .upload-preview {
            display: none;
            border-radius: 16px;
            overflow: hidden;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
        }

        .upload-preview.is-visible {
            display: block;
        }

        .upload-preview img {
            display: block;
            width: 100%;
            max-height: 260px;
            object-fit: cover;
        }

        .upload-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 700;
        }

        .upload-meta__button {
            border: 0;
            background: transparent;
            color: var(--game-accent);
            font-weight: 800;
            cursor: pointer;
        }

        .form-actions {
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
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn--secondary {
            background: var(--game-surface-soft);
            color: var(--game-text);
            border: 1px solid var(--game-border);
        }

        .btn--primary {
            background: var(--game-accent);
            color: var(--game-bg);
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .form-success {
            display: none;
            margin-top: 10px;
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.25);
            color: var(--game-success);
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 700;
        }

        .form-success.is-visible {
            display: block;
        }

        @media (max-width: 640px) {
            .community-create {
                padding-top: 18px;
            }

            .community-create__card {
                padding: 18px 16px;
            }

            .privacy-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="community-create">
        <header class="community-create__header">
            <a href="/komunitas" class="community-create__back">← Kembali ke Komunitas</a>
            <h1 class="community-create__title">Buat Komunitas</h1>
            <p class="community-create__subtitle">Buat ruang baru untuk berkumpul, berdiskusi, dan bermain bersama.</p>
        </header>

        <div class="community-create__card">
          
<form
    id="communityForm"
    class="community-form"
    action="{{ route('groups.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    <div class="field-group">
        <label for="communityName" class="field-label">Nama Komunitas</label>
        <input
            id="communityName"
            name="name"
            class="text-input"
            type="text"
            placeholder="Contoh: Genshin Bali"
            value="{{ old('name') }}"
            required
        >
        @error('name')
            <small class="field-error is-visible">{{ $message }}</small>
        @enderror
    </div>

    <div class="field-group">
        <label for="communityGame" class="field-label">Game / Kategori</label>
        <select id="communityGame" name="id_games" class="select-input" required>
            <option value="">Pilih game</option>
            @foreach ($games as $game)
                <option
                    value="{{ $game->id_games }}"
                    @selected(old('id_games') == $game->id_games)
                >
                    {{ $game->name }}
                </option>
            @endforeach
        </select>
        @error('id_games')
            <small class="field-error is-visible">{{ $message }}</small>
        @enderror
    </div>

    <div class="field-group">
        <label for="communityDescription" class="field-label">Deskripsi Komunitas</label>
        <textarea
            id="communityDescription"
            name="description"
            class="textarea-input"
            placeholder="Ceritakan tentang komunitas ini..."
            required
        >{{ old('description') }}</textarea>
        @error('description')
            <small class="field-error is-visible">{{ $message }}</small>
        @enderror
    </div>

    <div class="field-group">
        <label class="field-label">Privasi Komunitas</label>

        <div class="privacy-grid">
            <label class="privacy-option">
                <input
                    type="radio"
                    name="privacy"
                    value="public"
                    @checked(old('privacy', 'public') === 'public')
                >
                <span class="privacy-option__dot"></span>
                <span class="privacy-option__content">
                    <strong>PUBLIC</strong>
                    <small>Siapa pun dapat melihat dan bergabung.</small>
                </span>
            </label>

            <label class="privacy-option">
                <input
                    type="radio"
                    name="privacy"
                    value="private"
                    @checked(old('privacy') === 'private')
                >
                <span class="privacy-option__dot"></span>
                <span class="privacy-option__content">
                    <strong>PRIVATE</strong>
                    <small>Hanya anggota yang disetujui yang dapat bergabung.</small>
                </span>
            </label>
        </div>

        @error('privacy')
            <small class="field-error is-visible">{{ $message }}</small>
        @enderror
    </div>

    <div class="field-group">
        <label class="field-label" for="coverUpload">Cover Komunitas</label>

        <div class="upload-box">
            <input
                id="coverUpload"
                name="cover_images"
                type="file"
                accept="image/png,image/jpeg,image/webp"
            >

            <label for="coverUpload" class="upload-box__label">
                Klik untuk memilih gambar
            </label>

            <div class="upload-preview" id="uploadPreviewWrap">
                <img id="uploadPreview" alt="Preview cover komunitas">
            </div>

            <div class="upload-meta">
                <span id="uploadFileName">Belum ada gambar dipilih</span>
                <button type="button" id="changeCoverButton" class="upload-meta__button">
                    Ganti gambar
                </button>
            </div>
        </div>

        @error('cover_images')
            <small class="field-error is-visible">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-actions">
        <a href="/komunitas" class="btn btn--secondary"
           style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
            Batal
        </a>

        <button type="submit" class="btn btn--primary">
            Buat Komunitas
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

    <script>
      
document.addEventListener('DOMContentLoaded', function () {
    const coverInput = document.getElementById('coverUpload');
    const previewWrap = document.getElementById('uploadPreviewWrap');
    const previewImg = document.getElementById('uploadPreview');
    const fileName = document.getElementById('uploadFileName');
    const changeCoverButton = document.getElementById('changeCoverButton');

    coverInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            previewWrap.classList.remove('is-visible');
            previewImg.src = '';
            fileName.textContent = 'Belum ada gambar dipilih';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewImg.src = event.target.result;
            previewWrap.classList.add('is-visible');
            fileName.textContent = file.name;
        };

        reader.readAsDataURL(file);
    });

    changeCoverButton.addEventListener('click', function () {
        coverInput.click();
    });
});

    </script>
@endsection
