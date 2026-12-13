@extends('layouts.app')

@section('content')
    <div class="newstator-create-page">
        <div class="newstator-create-header">
            <div>
                <p class="newstator-create-eyebrow">Newstator</p>
                <h1>Buat Berita</h1>
                <p>Buat dan publikasikan artikel berita gaming untuk komunitas GameLLab.</p>
            </div>

            <a href="/newstator" class="back-link">← Kembali</a>
        </div>

        <div class="newstator-editor-grid">
            <div class="editor-card">
               <form id="newsForm" action="{{ route('newstator.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
                    <div class="field-group">
                        <label for="newsTitle">Judul Berita</label>
                        <input id="newsTitle" name="title" type="text" placeholder="Masukkan judul berita...">
                        <small class="field-error" id="titleError" style="display: none;"></small>
                    </div>

                    <div class="field-group">
                        <label for="newsCategory">Game / Kategori</label>
                      <select id="newsCategory" name="id_games" required>
    <option value="">Pilih game</option>

    @foreach ($games as $game)
        <option value="{{ $game->id_games }}">
            {{ $game->name }}
        </option>
    @endforeach
</select>
                        <small class="field-error" id="categoryError" style="display: none;"></small>
                    </div>

                    <div class="field-group">
                        <label for="thumbnailInput">Thumbnail Berita</label>
                        <label class="upload-box" for="thumbnailInput">
                            <span>Pilih Gambar</span>
                           <input
                             id="thumbnailInput"
                             name="thumbnail"
                             type="file"
                            accept="image/*"
>       
                        </label>
                        <div id="thumbnailPlaceholder" class="thumbnail-placeholder">Belum ada gambar</div>
                        <div id="thumbnailPreviewWrap" class="thumbnail-preview" style="display: none;">
                            <img id="thumbnailPreview" alt="Preview thumbnail berita">
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="newsContent">Isi Berita</label>
                        <textarea id="newsContent" name="content" placeholder="Tulis isi berita di sini..."></textarea>
                        <small class="field-error" id="contentError" style="display: none;"></small>
                    </div>

                    <select id="newsStatus" name="status">
    <option value="draft" selected>Draft</option>
    <option value="published">Published</option>
</select>

                    <div class="form-actions">
                        <a href="/newstator" class="secondary-button">Batal</a>
                        <button type="button" id="saveDraftButton" class="secondary-button secondary-button--alt">Simpan Draft</button>
                        <button type="submit" id="publishButton" class="primary-button">
                        Publikasikan
                        </button>
                    </div>

                    <div id="formAlert" class="form-alert" style="display: none;" role="status"></div>
                </form>
            </div>

            <aside class="preview-card" aria-live="polite">
                <div class="preview-header">
                    <h2>Preview</h2>
                </div>

                <div class="preview-article">
                    <div id="previewThumb" class="preview-thumb preview-thumb--empty">Thumbnail</div>
                    <div class="preview-meta">
                        <span id="previewCategory" class="preview-category">Pilih kategori</span>
                    </div>
                    <h3 id="previewTitle">Judul berita akan muncul di sini</h3>
                    <p id="previewContent">Isi berita akan muncul di sini...</p>
                    <div class="preview-status-wrap">
                        <span id="previewStatus" class="preview-status preview-status--draft">Draft</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('newsForm');
            const titleInput = document.getElementById('newsTitle');
            const categoryInput = document.getElementById('newsCategory');
            const contentInput = document.getElementById('newsContent');
            const statusInput = document.getElementById('newsStatus');
            const thumbnailInput = document.getElementById('thumbnailInput');
            const thumbnailPlaceholder = document.getElementById('thumbnailPlaceholder');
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
                const category = categoryInput.value || 'Pilih kategori';
                const content = (contentInput.value || '').trim();
                const status = statusInput.value || 'Draft';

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
                    thumbnailPlaceholder.style.display = 'block';
                    thumbnailPreviewWrap.style.display = 'none';
                    thumbnailPreview.src = '';
                    previewThumb.className = 'preview-thumb preview-thumb--empty';
                    previewThumb.textContent = 'Thumbnail';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    const imageUrl = loadEvent.target.result;
                    thumbnailPlaceholder.style.display = 'none';
                    thumbnailPreview.src = imageUrl;
                    thumbnailPreviewWrap.style.display = 'block';

                    previewThumb.className = 'preview-thumb';
                    previewThumb.textContent = '';
                    previewThumb.style.backgroundImage = 'url("' + imageUrl + '")';
                    previewThumb.style.backgroundSize = 'cover';
                    previewThumb.style.backgroundPosition = 'center';
                };
                reader.readAsDataURL(file);
            });

            function validateNews() {
                clearErrors();

                let valid = true;

                const title = (titleInput.value || '').trim();
                if (!title) {
                    showError('title', 'Judul berita wajib diisi.');
                    valid = false;
                }

                const category = categoryInput.value;
                if (!category) {
                    showError('category', 'Kategori wajib dipilih.');
                    valid = false;
                }

                const content = (contentInput.value || '').trim();
                if (!content) {
                    showError('content', 'Isi berita wajib diisi.');
                    valid = false;
                }

                return valid;
            }

           form.addEventListener('submit', function (event) {
    formAlert.style.display = 'none';

    // Periksa kelengkapan formulir
    if (!validateNews()) {
        event.preventDefault();
        return;
    }

    // Tombol Publikasikan mengirim status published
    if (event.submitter && event.submitter.id === 'publishButton') {
        statusInput.value = 'published';
    }

    updatePreview();
});

// Tombol Simpan Draft
document.getElementById('saveDraftButton').addEventListener('click', function () {
    formAlert.style.display = 'none';

    if (!validateNews()) {
        return;
    }

    statusInput.value = 'draft';
    updatePreview();

    // Kirim formulir ke Laravel
    form.requestSubmit();
});
        });
    </script>

    <style>
        .newstator-create-page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 20px 42px;
        }

        .preview-article p {
              overflow-wrap: anywhere;
                word-break: break-word;
            }

        .newstator-create-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .newstator-create-eyebrow {
            margin: 0 0 8px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--game-accent);
            font-size: 0.7rem;
            font-weight: 800;
        }

        .newstator-create-header h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.6rem);
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .newstator-create-header p {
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

        .thumbnail-placeholder {
            margin-top: 10px;
            border: 1px dashed var(--game-border);
            border-radius: 12px;
            padding: 18px 12px;
            text-align: center;
            color: var(--game-muted);
            background: var(--game-surface-soft);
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

        .secondary-button--alt {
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
            background: var(--game-surface);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--game-muted);
            font-weight: 700;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .preview-thumb--empty {
            background: var(--game-surface);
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
            .newstator-create-page {
                padding-left: 14px;
                padding-right: 14px;
            }

            .newstator-create-header {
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
