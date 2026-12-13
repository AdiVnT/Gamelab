@extends('layouts.app')

@section('content')
    <div class="newstator-edit-page">
        <div class="newstator-edit-header">
            <div>
                <p class="newstator-edit-eyebrow">Newstator</p>
                <h1>Edit Berita</h1>
                <p>Perbarui informasi dan isi artikel berita.</p>
            </div>

            <a href="/newstator" class="back-link">← Kembali ke Kelola Berita</a>
        </div>

        <div class="newstator-editor-grid">
            <div class="editor-card">
               <form
    id="editNewsForm"
    action="{{ route('newstator.update', $news->id_news) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')
                    <div class="field-group">
                        <label for="newsTitle">Judul Berita</label>
                       <input
                     id="newsTitle"
                     name="title"
                    type="text"
                     value="{{ old('title', $news->title) }}"
>
                        <small class="field-error" id="titleError" style="display: none;"></small>
                    </div>

                    <div class="field-group">
                        <label for="newsCategory">Game / Kategori</label>
                        <select id="newsCategory" name="id_games" required>
    <option value="">Pilih game</option>

    @foreach ($games as $game)
        <option
            value="{{ $game->id_games }}"
            {{ old('id_games', $news->id_games) == $game->id_games ? 'selected' : '' }}
        >
            {{ $game->name }}
        </option>
    @endforeach
</select>
                        <small class="field-error" id="categoryError" style="display: none;"></small>
                    </div>

                    <div class="field-group">
                        <label>Thumbnail Berita</label>
                        <div id="existingThumbWrap" class="existing-thumb-wrap">
                           @if ($news->thumbnail)
                 <img
        src="{{ asset('storage/' . $news->thumbnail) }}"
        alt="Thumbnail berita lama"
    >
                @else
                     <p>Belum ada thumbnail</p>
                    @endif
                        </div>
                        <label class="upload-box" for="thumbnailInput">
                            <span>Ubah Thumbnail</span>
                            <input
    id="thumbnailInput"
    name="thumbnail"
    type="file"
    accept="image/*"
>
                        </label>
                        <div id="thumbnailPreviewWrap" class="thumbnail-preview" style="display: none;">
                            <img id="thumbnailPreview" alt="Preview thumbnail baru">
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="newsContent">Isi Berita</label>
                       <textarea id="newsContent" name="content" required>{{ old('content', $news->content) }}</textarea>
                        <small class="field-error" id="contentError" style="display: none;"></small>
                    </div>

                    <div class="field-group">
                        <label for="newsStatus">Status</label>
                        <select id="newsStatus" name="status">
    <option value="draft" {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>
        Draft
    </option>
    <option value="published" {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>
        Published
    </option>
</select>
                    </div>

                    <div class="form-actions">
                        <a href="/newstator" class="secondary-button">Batal</a>
                        <button type="submit" class="primary-button">Simpan Perubahan</button>
                    </div>

                    <div id="formAlert" class="form-alert" style="display: none;" role="status"></div>
                </form>
            </div>

            <aside class="preview-card" aria-live="polite">
                <div class="preview-header">
                    <h2>Preview</h2>
                </div>

                <div class="preview-article">
                    <div id="previewThumb" class="preview-thumb"></div>
                    <div class="preview-meta">
                        <span id="previewCategory" class="preview-category">Genshin Impact</span>
                    </div>
                    <h3 id="previewTitle">Update Terbaru Genshin Impact Membawa Event Baru</h3>
                    <p id="previewContent">Update terbaru Genshin Impact menghadirkan berbagai event menarik untuk para pemain. Event ini memberikan kesempatan bagi komunitas untuk mencoba tantangan baru dan mendapatkan berbagai hadiah.

Selain event utama, terdapat beberapa penyesuaian gameplay yang membuat pengalaman bermain menjadi lebih menarik.

Pemain dapat mengikuti informasi lengkap mengenai event melalui komunitas GameLLab.</p>
                    <div class="preview-status-wrap">
                        <span id="previewStatus" class="preview-status preview-status--published">Published</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('editNewsForm');
            const titleInput = document.getElementById('newsTitle');
            const categoryInput = document.getElementById('newsCategory');
            const contentInput = document.getElementById('newsContent');
            const statusInput = document.getElementById('newsStatus');
            const thumbnailInput = document.getElementById('thumbnailInput');
            const thumbnailPreviewWrap = document.getElementById('thumbnailPreviewWrap');
            const thumbnailPreview = document.getElementById('thumbnailPreview');
            const previewTitle = document.getElementById('previewTitle');
            const previewCategory = document.getElementById('previewCategory');
            const previewContent = document.getElementById('previewContent');
            const previewStatus = document.getElementById('previewStatus');
            const previewThumb = document.getElementById('previewThumb');
            const formAlert = document.getElementById('formAlert');

            const errorEls = {
                title: document.getElementById('titleError'),
                category: document.getElementById('categoryError'),
                content: document.getElementById('contentError')
            };

            function clearErrors() {
                Object.values(errorEls).forEach(function (el) {
                    el.textContent = '';
                    el.style.display = 'none';
                });
            }

            function showError(name, message) {
                const el = errorEls[name];
                if (el) {
                    el.textContent = message;
                    el.style.display = 'block';
                }
            }

            function setAlert(message, variant) {
                formAlert.textContent = message;
                formAlert.className = 'form-alert form-alert--' + variant;
                formAlert.style.display = 'block';
            }

            function updatePreview() {
    const title = (titleInput.value || '').trim();
    const category = categoryInput.options[categoryInput.selectedIndex]?.text || 'Pilih game';
    const content = (contentInput.value || '').trim();
    const status = statusInput.value || 'draft';

    previewTitle.textContent = title || 'Judul berita akan muncul di sini';
    previewCategory.textContent = category;
    previewContent.textContent = content || 'Isi berita akan muncul di sini...';

    previewStatus.textContent = status === 'published' ? 'Published' : 'Draft';

    previewStatus.className = 'preview-status ' +
        (status === 'published'
            ? 'preview-status--published'
            : 'preview-status--draft');
}

            titleInput.addEventListener('input', updatePreview);
            categoryInput.addEventListener('change', updatePreview);
            contentInput.addEventListener('input', updatePreview);
            statusInput.addEventListener('change', updatePreview);

            thumbnailInput.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];

                if (!file) {
                    thumbnailPreviewWrap.style.display = 'none';
                    thumbnailPreview.src = '';
                    previewThumb.style.backgroundImage = 'url("https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80")';
                    previewThumb.style.backgroundSize = 'cover';
                    previewThumb.style.backgroundPosition = 'center';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    const imageUrl = loadEvent.target.result;
                    thumbnailPreview.src = imageUrl;
                    thumbnailPreviewWrap.style.display = 'block';
                    previewThumb.style.backgroundImage = 'url("' + imageUrl + '")';
                    previewThumb.style.backgroundSize = 'cover';
                    previewThumb.style.backgroundPosition = 'center';
                };
                reader.readAsDataURL(file);
            });

            function validateNews() {
                clearErrors();

                let valid = true;

                if (!(titleInput.value || '').trim()) {
                    showError('title', 'Judul berita wajib diisi.');
                    valid = false;
                }

                if (!categoryInput.value) {
                    showError('category', 'Kategori wajib dipilih.');
                    valid = false;
                }

                if (!(contentInput.value || '').trim()) {
                    showError('content', 'Isi berita wajib diisi.');
                    valid = false;
                }

                return valid;
            }

            form.addEventListener('submit', function (event) {
    formAlert.style.display = 'none';

    if (!validateNews()) {
        event.preventDefault();
    }
});

            const defaultImage = @json($news->thumbnail ? asset('storage/' . $news->thumbnail) : '');

            if (defaultImage) {
            previewThumb.style.backgroundImage = 'url("' + defaultImage + '")';
}
            updatePreview();
        });
    </script>

    <style>
        .newstator-edit-page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 20px 42px;
        }

        .newstator-edit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .newstator-edit-eyebrow {
            margin: 0 0 8px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--game-accent);
            font-size: 0.7rem;
            font-weight: 800;
        }

        .newstator-edit-header h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.6rem);
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .newstator-edit-header p {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 1rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface-soft);
            color: var(--game-text);
            text-decoration: none;
            font-weight: 700;
        }

        .newstator-editor-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr);
            gap: 22px;
            align-items: start;
        }

        .editor-card,
        .preview-card {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 20px;
            box-shadow: var(--game-shadow-soft);
        }

        .editor-card {
            padding: 22px;
        }

        .preview-card {
            padding: 20px;
        }

        .preview-header h2 {
            margin: 0 0 18px;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            color: var(--game-text);
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 18px;
        }

        .field-group label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--game-text-soft);
        }

        .field-group input,
        .field-group select,
        .field-group textarea {
            width: 100%;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 12px 14px;
            font: inherit;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field-group input:focus,
        .field-group select:focus,
        .field-group textarea:focus {
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
            background: var(--game-surface);
        }

        .field-group textarea {
            min-height: 220px;
            resize: vertical;
        }

        .existing-thumb-wrap {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
            margin-bottom: 10px;
        }

        .existing-thumb-wrap img {
            display: block;
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .upload-box {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border: 1px dashed rgba(255, 210, 31, 0.45);
            background: var(--game-surface-soft);
            color: var(--game-accent);
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
        }

        .upload-box input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .thumbnail-preview {
            margin-top: 12px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
        }

        .thumbnail-preview img {
            display: block;
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .field-error {
            color: var(--game-red);
            font-size: 0.8rem;
            font-weight: 600;
            line-height: 1.4;
        }

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .primary-button,
        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 800;
            font-size: 0.92rem;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .primary-button {
            background: var(--game-accent);
            color: var(--game-bg);
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.14);
        }

        .secondary-button {
            background: var(--game-surface-soft);
            border-color: var(--game-border);
            color: var(--game-text);
        }

        .form-alert {
            margin-top: 18px;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .form-alert--success {
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.28);
            color: var(--game-success);
        }

        .preview-article {
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 16px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .preview-thumb {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-color: var(--game-surface);
            border: 1px solid var(--game-border);
        }

        .preview-meta {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .preview-category {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 6px 10px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.72rem;
            font-weight: 800;
        }

        .preview-article h3 {
            margin: 0;
            font-size: 1.3rem;
            color: var(--game-text);
            letter-spacing: -0.03em;
            line-height: 1.3;
        }

        .preview-article p {
    margin: 0;
    color: var(--game-text-soft);
    line-height: 1.7;
    font-size: 0.94rem;
    white-space: pre-wrap;

    /* Mencegah teks keluar dari kotak */
    overflow-wrap: anywhere;
    word-break: break-word;
    max-width: 100%;
    min-width: 0;
}

        .preview-status-wrap {
            margin-top: 4px;
        }

        .preview-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 0.72rem;
            font-weight: 800;
        }

        .preview-status--draft {
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
        }

        .preview-status--published {
            background: rgba(53, 208, 127, 0.12);
            color: var(--game-success);
        }

        @media (max-width: 820px) {
            .newstator-editor-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .newstator-edit-page {
                padding-left: 14px;
                padding-right: 14px;
            }

            .newstator-edit-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .primary-button,
            .secondary-button,
            .back-link {
                width: 100%;
            }
        }
    </style>
@endsection
