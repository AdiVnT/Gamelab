@extends('layouts.app')

@section('content')
    <style>
        .news-page {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .news-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .news-title h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 3vw, 2.7rem);
            line-height: 1.1;
            letter-spacing: -0.06em;
            color: var(--game-text);
        }

        .news-title p {
            margin: 0;
            color: var(--game-muted);
            line-height: 1.7;
            font-size: 1rem;
        }

        .news-search {
            width: min(100%, 340px);
            position: relative;
        }

        .news-search input {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 0 14px 0 42px;
            font: inherit;
        }

        .news-search span {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: var(--game-muted);
        }

        .news-filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-chip {
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
            color: var(--game-muted);
            border-radius: 999px;
            padding: 9px 14px;
            cursor: pointer;
            font-weight: 800;
            transition: all 0.2s ease;
        }

        .filter-chip.is-active {
            background: var(--game-accent);
            border-color: var(--game-accent);
            color: var(--game-bg);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .news-card {
            display: flex;
            flex-direction: column;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 22px;
            box-shadow: var(--game-shadow-soft);
            overflow: hidden;
        }

        .news-card__thumb {
            position: relative;
            display: block;
            width: 100%;
            height: 200px;
            background: var(--game-surface-soft);
        }

        .news-card__thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .news-card__body {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 18px 18px 16px;
            flex: 1;
        }

        .news-card__badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: flex-start;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .news-card__title {
            margin: 0;
            font-size: 1.22rem;
            line-height: 1.35;
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .news-card__desc {
            margin: 0;
            color: var(--game-text-soft);
            line-height: 1.7;
            font-size: 0.96rem;
        }

        .news-card__meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 700;
            margin-top: auto;
        }

        .news-card__link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            text-decoration: none;
            font-weight: 800;
            padding: 10px 16px;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .empty-state {
            display: none;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 22px;
            box-shadow: var(--game-shadow-soft);
            padding: 40px 24px;
            text-align: center;
        }

        .empty-state.is-visible {
            display: block;
        }

        .empty-state h3 {
            margin: 0 0 10px;
            font-size: 1.5rem;
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .empty-state p {
            margin: 0 0 18px;
            color: var(--game-muted);
            line-height: 1.7;
        }

        .empty-state button {
            border: 0;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            padding: 11px 18px;
            cursor: pointer;
        }

        @media (max-width: 860px) {
            .news-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .news-page {
                padding-top: 18px;
            }

            .news-header {
                align-items: flex-start;
            }

            .news-search {
                width: 100%;
            }
        }
    </style>

    <div class="news-page">
        <header class="news-header">
            <div class="news-title">
                <h1>Berita</h1>
                <p>Ikuti berita, update, event, dan informasi terbaru dari dunia gaming.</p>
            </div>

            <div class="news-search">
                <span>🔍</span>
                <input id="newsSearch" type="text" placeholder="Cari berita..." aria-label="Cari berita">
            </div>
        </header>

        <div class="news-filters" aria-label="Filter berita">
    <button type="button"
        class="filter-chip is-active"
        data-filter="Semua">
        Semua
    </button>

    @foreach ($games as $game)
        <button type="button"
            class="filter-chip"
            data-filter="{{ $game->name }}">
            {{ $game->name }}
        </button>
    @endforeach
</div>

      <div id="newsGrid" class="news-grid">

    @forelse ($news as $item)

        <article class="news-card"
            data-category="{{ $item->game_name ?? 'Gaming' }}"
            data-title="{{ $item->title }}"
            data-description="{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 200) }}">

            <div class="news-card__thumb">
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

            <div class="news-card__body">

                <span class="news-card__badge">
                    {{ $item->game_name ?? 'Gaming' }}
                </span>

                <h2 class="news-card__title">
                    {{ $item->title }}
                </h2>

                <p class="news-card__desc">
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}
                </p>

                <div class="news-card__meta">
                    <span>{{ $item->author_name ?? 'Penulis' }}</span>

                    <span>
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                    </span>
                </div>

                <a href="{{ route('news.show', $item->id_news) }}"
                    class="news-card__link">
                    Baca Selengkapnya
                </a>

            </div>
        </article>

    @empty
        <p>Belum ada berita yang dipublikasikan.</p>
    @endforelse

</div>

        <div id="emptyState" class="empty-state" aria-live="polite">
            <h3>Tidak ada berita yang ditemukan.</h3>
            <button type="button" id="resetFilterButton">Reset Filter</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('newsSearch');
            const filterButtons = document.querySelectorAll('.filter-chip');
            const cards = document.querySelectorAll('.news-card');
            const emptyState = document.getElementById('emptyState');
            const grid = document.getElementById('newsGrid');
            const resetButton = document.getElementById('resetFilterButton');

            let activeFilter = 'Semua';

            function applyFilters() {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const category = card.dataset.category;
                    const title = (card.dataset.title || '').toLowerCase();
                    const description = (card.dataset.description || '').toLowerCase();

                    const matchesCategory = activeFilter === 'Semua' || category === activeFilter;
                    const matchesSearch = !keyword || title.includes(keyword) || category.toLowerCase().includes(keyword) || description.includes(keyword);
                    const shouldShow = matchesCategory && matchesSearch;

                    card.style.display = shouldShow ? '' : 'none';

                    if (shouldShow) {
                        visibleCount += 1;
                    }
                });

                const hasVisibleCards = visibleCount > 0;
                grid.style.display = hasVisibleCards ? 'grid' : 'none';
                emptyState.classList.toggle('is-visible', !hasVisibleCards);
            }

            filterButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    filterButtons.forEach(function (item) {
                        item.classList.toggle('is-active', item === button);
                    });

                    activeFilter = button.dataset.filter;
                    applyFilters();
                });
            });

            searchInput.addEventListener('input', function () {
                applyFilters();
            });

            resetButton.addEventListener('click', function () {
                searchInput.value = '';
                activeFilter = 'Semua';
                filterButtons.forEach(function (button) {
                    button.classList.toggle('is-active', button.dataset.filter === 'Semua');
                });
                applyFilters();
            });

            applyFilters();
        });
    </script>
@endsection
