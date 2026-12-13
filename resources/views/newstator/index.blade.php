@extends('layouts.app')

@section('content')
    <div class="newstator-page">
        <div class="newstator-header">
            <div>
                <p class="newstator-eyebrow">Newstator</p>
                <h1>Kelola Berita</h1>
                <p class="newstator-subtitle">Kelola artikel berita gaming yang kamu buat.</p>
            </div>

            <a href="/newstator/buat" class="newstator-button">+ Buat Berita</a>
        </div>

        <div class="newstator-stats" aria-label="Statistik berita">
            <div class="stat-card">
                <span class="stat-label">Total Berita</span>
                <strong class="stat-value">{{ $statistics['total'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Published</span>
                <strong class="stat-value">{{ $statistics['published'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Draft</span>
                <strong class="stat-value">{{ $statistics['draft'] }}</strong>
            </div>
           
        </div>

        <div class="newstator-toolbar">
            <div class="newstator-search">
                <span class="newstator-search__icon" aria-hidden="true">⌕</span>
                <input id="newsSearchInput" type="text" placeholder="Cari berita..." aria-label="Cari berita">
            </div>

            <div class="newstator-filters" aria-label="Filter berita">
                <button type="button" class="filter-button is-active" data-filter="all">Semua</button>
                <button type="button" class="filter-button" data-filter="Published">Published</button>
                <button type="button" class="filter-button" data-filter="Draft">Draft</button>
               
            </div>
        </div>

        <div class="newstator-list-wrap">
            <div class="newstator-list" id="newsList">
            
<div class="newstator-list" id="newsList">
    @forelse ($news as $item)
        @php
            $status = strtolower($item->status);
            $statusLabel = ucfirst($status);
        @endphp

        <article
            class="news-item"
            data-title="{{ $item->title }}"
            data-category="{{ $item->game_name ?? '' }}"
            data-status="{{ $status }}"
        >
            <div class="news-thumb">
                @if ($item->thumbnail)
                    <img
                        src="{{ asset('storage/' . $item->thumbnail) }}"
                        alt="{{ $item->title }}"
                    >
                @else
                    <div style="height: 100%; display: grid; place-items: center; color: var(--game-muted);">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            <div class="news-content">
                <div class="news-topline">
                    <h2>{{ $item->title }}</h2>

                    <span class="status-badge status-{{ $status }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="news-meta">
                    <span>{{ $item->game_name ?? 'Game tidak tersedia' }}</span>
                    <span>•</span>
                    <span>
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                    </span>
                </div>

              <div class="news-actions">

    {{-- Tombol Edit --}}
    <a
        href="{{ route('newstator.edit', $item->id_news) }}"
        class="action-button action-button--secondary"
    >
        Edit
    </a>

    {{-- Tombol Lihat --}}
    <a
        href="{{ route('news.show', $item->id_news) }}"
        class="action-button action-button--ghost"
    >
        Lihat
    </a>

    {{-- Tombol Hapus --}}
    <form
        action="{{ route('newstator.destroy', $item->id_news) }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menghapus berita ini? Berita yang dihapus tidak dapat dikembalikan.');"
    >
        @csrf
        @method('DELETE')

        <button type="submit" class="action-button action-button--danger">
            Hapus
        </button>
    </form>

</div>
            </div>
        </article>
    @empty
        <p class="empty-state">
            Kamu belum memiliki berita. Klik Buat Berita untuk mulai menulis.
        </p>
    @endforelse
</div>

            </div>

            <div id="emptyState" class="empty-state" style="display: none;">
                <p>Tidak ada berita ditemukan.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('newsSearchInput');
            const filterButtons = document.querySelectorAll('.filter-button');
            const newsItems = Array.from(document.querySelectorAll('.news-item'));
            const emptyState = document.getElementById('emptyState');

            let activeFilter = 'all';

            function applyFilters() {
                const query = (searchInput.value || '').trim().toLowerCase();

                let visibleCount = 0;

                newsItems.forEach(function (item) {
                    const title = (item.dataset.title || '').toLowerCase();
                    const category = (item.dataset.category || '').toLowerCase();
                    const status = item.dataset.status || '';
                    const matchesQuery = !query || title.includes(query) || category.includes(query);
                    const matchesFilter = activeFilter === 'all' || status === activeFilter;

                    const visible = matchesQuery && matchesFilter;
                    item.style.display = visible ? 'flex' : 'none';
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }

            searchInput.addEventListener('input', applyFilters);

            filterButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    filterButtons.forEach(function (btn) {
                        btn.classList.toggle('is-active', btn === button);
                    });

                    activeFilter = button.dataset.filter || 'all';
                    applyFilters();
                });
            });

            

            applyFilters();
        });
    </script>

    <style>
        .newstator-page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 20px 40px;
        }

        .newstator-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .newstator-eyebrow {
            margin: 0 0 8px;
            color: var(--game-accent);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 0.7rem;
            font-weight: 800;
        }

        .newstator-header h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.7rem);
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .newstator-subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 1rem;
        }

        .newstator-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            text-decoration: none;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.14);
        }

        .newstator-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 18px;
            box-shadow: var(--game-shadow-soft);
            padding: 20px 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stat-label {
            color: var(--game-muted);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .stat-value {
            color: var(--game-text);
            font-size: clamp(1.5rem, 2vw, 2rem);
            letter-spacing: -0.04em;
        }

        .newstator-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .newstator-search {
            flex: 1 1 300px;
            position: relative;
            max-width: 420px;
        }

        .newstator-search__icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--game-muted);
            font-size: 1.1rem;
        }

        .newstator-search input {
            width: 100%;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface);
            padding: 12px 14px 12px 38px;
            font-size: 0.96rem;
            color: var(--game-text);
            outline: none;
        }

        .newstator-search input:focus {
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .newstator-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-button {
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
            color: var(--game-muted);
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-button.is-active {
            background: var(--game-accent);
            border-color: var(--game-accent);
            color: var(--game-bg);
        }

        .newstator-list-wrap {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 20px;
            box-shadow: var(--game-shadow-soft);
            padding: 18px;
        }

        .newstator-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .news-item {
            display: flex;
            align-items: stretch;
            gap: 18px;
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 18px;
            padding: 12px;
        }

        .news-thumb {
            width: 180px;
            min-width: 180px;
            height: 130px;
            border-radius: 14px;
            overflow: hidden;
            background: var(--game-surface);
        }

        .news-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .news-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }

        .news-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .news-topline h2 {
            margin: 0;
            font-size: 1.08rem;
            line-height: 1.45;
            color: var(--game-text);
            letter-spacing: -0.02em;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 0.72rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-published {
            background: rgba(53, 208, 127, 0.12);
            color: var(--game-success);
        }

        .status-draft {
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
        }


        .news-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            color: var(--game-muted);
            font-size: 0.8rem;
            margin-bottom: 14px;
        }

        .news-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid transparent;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .action-button--secondary {
            background: var(--game-accent);
            color: var(--game-bg);
            border-color: var(--game-accent);
        }

        .action-button--ghost {
            background: var(--game-surface-soft);
            border-color: var(--game-border);
            color: var(--game-text);
        }

        .action-button--danger {
            background: rgba(255, 77, 77, 0.1);
            border-color: rgba(255, 77, 77, 0.28);
            color: var(--game-red);
        }

        .empty-state {
            padding: 26px 12px 8px;
            text-align: center;
            color: var(--game-muted);
            font-size: 0.96rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .newstator-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .newstator-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .news-item {
                flex-direction: column;
            }

            .news-thumb {
                width: 100%;
                min-width: 100%;
                height: 180px;
            }
        }

        @media (max-width: 520px) {
            .newstator-page {
                padding-left: 14px;
                padding-right: 14px;
            }

            .newstator-stats {
                grid-template-columns: 1fr;
            }

            .newstator-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .newstator-search {
                max-width: none;
            }

            .news-topline {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endsection
