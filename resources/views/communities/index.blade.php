@extends('layouts.app')

@section('content')
    <style>
        .community-page {
             width: min(100%, 980px);
            margin: 0 auto;
            padding: 30px 0 40px;
        }

        .community-page__header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .community-page__title {
            margin: 0;
            font-size: clamp(2rem, 2.8vw, 2.7rem);
            line-height: 1.1;
            letter-spacing: -0.05em;
            color: var(--game-text);
        }

        .community-page__subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 0.98rem;
            line-height: 1.7;
        }

        .community-page__cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border: none;
            border-radius: 14px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.14);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .community-page__cta:hover {
            background: #ffe45c;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(255, 210, 31, 0.2);
        }

        .community-toolbar {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .community-search {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .community-search input {
            width: 100%;
            height: 48px;
            padding: 0 16px 0 44px;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            background: var(--game-surface);
            color: var(--game-text);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .community-search input:focus {
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .community-search__icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: var(--game-muted);
            pointer-events: none;
        }

        .community-filters {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px;
            border-radius: 12px;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
        }

        .community-filter {
            border: none;
            background: transparent;
            color: var(--game-muted);
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .community-filter.is-active {
            background: var(--game-accent);
            color: var(--game-bg);
        }

        .community-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .community-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-height: 100%;
            padding: 20px;
            border: 1px solid var(--game-border);
            border-radius: 20px;
            background: var(--game-surface);
            box-shadow: var(--game-shadow-soft);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .community-card:hover {
            transform: translateY(-2px);
            background: var(--game-surface-soft);
            box-shadow: var(--game-shadow);
            border-color: var(--game-border);
        }

        .community-card__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .community-card__identity {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .community-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
            color: var(--game-bg);
            font-weight: 800;
            font-size: 1.1rem;
        }

        .community-card__meta {
            min-width: 0;
        }

        .community-card__name {
            margin: 0;
            color: var(--game-text);
            font-size: 1.18rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .community-card__game {
            margin: 4px 0 0;
            color: var(--game-muted);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .community-card__badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(53, 208, 127, 0.12);
            color: var(--game-success);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .community-card__badge--private {
            background: var(--game-surface-soft);
            color: var(--game-muted);
        }

        .community-card__details {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--game-muted);
            font-size: 0.83rem;
            font-weight: 600;
        }

        .community-card__description {
            margin: 0;
            color: var(--game-text-soft);
            font-size: 0.94rem;
            line-height: 1.7;
        }

        .community-card__action {
            margin-top: auto;
        }

        .community-card__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 14px;
            border: none;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .community-card__button:hover {
            background: #ffe45c;
        }

        .community-empty {
            display: none;
            padding: 24px 18px;
            border-radius: 18px;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            color: var(--game-muted);
            font-weight: 600;
            text-align: center;
        }

        @media (max-width: 960px) {
            .community-page {
                width: 100%;
                padding-top: 24px;
            }

            .community-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .community-page__header {
                flex-direction: column;
                align-items: flex-start;
            }

            .community-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .community-search {
                width: 100%;
            }

            .community-filters {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>

    <div class="community-page">
        <header class="community-page__header">
            <div>
                <h1 class="community-page__title">Komunitas</h1>
                <p class="community-page__subtitle">Temukan dan bergabung dengan komunitas gaming yang sesuai dengan minatmu.</p>
            </div>
            <a href="/komunitas/buat" class="community-page__cta">+ Buat Komunitas</a>
        </header>

        <div class="community-toolbar">
            <label class="community-search" aria-label="Cari komunitas">
                <span class="community-search__icon" aria-hidden="true">🔍</span>
                <input id="community-search" type="search" placeholder="Cari komunitas..." />
            </label>

            <div class="community-filters" aria-label="Filter komunitas">
                <button type="button" class="community-filter is-active" data-filter="all">Semua</button>
                <button type="button" class="community-filter" data-filter="public">Public</button>
                <button type="button" class="community-filter" data-filter="private">Private</button>
            </div>
        </div>

        <div id="community-empty" class="community-empty">Tidak ada komunitas yang cocok dengan pencarian atau filter yang dipilih.</div>

       <div id="community-grid" class="community-grid">
    @forelse ($groups as $group)
        <article
            class="community-card"
            data-name="{{ $group->name }}"
            data-game="{{ $group->game?->name ?? 'Lainnya' }}"
            data-privacy="{{ $group->privacy }}"
        >
            <div class="community-card__top">
                <div class="community-card__identity">
                    <div class="community-avatar">
                        @if ($group->cover_images)
                            <img
                                src="{{ asset('storage/' . $group->cover_images) }}"
                                alt=""
                                style="width:100%;height:100%;object-fit:cover;border-radius:16px;"
                            >
                        @else
                            {{ strtoupper(substr($group->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="community-card__meta">
                        <h2 class="community-card__name">{{ $group->name }}</h2>
                        <p class="community-card__game">
                            {{ $group->game?->name ?? 'Lainnya' }}
                        </p>
                    </div>
                </div>

                <span class="community-card__badge {{ $group->privacy === 'private' ? 'community-card__badge--private' : '' }}">
                    {{ ucfirst($group->privacy) }}
                </span>
            </div>

            <div class="community-card__details">
                <span>{{ $group->approved_members_count }} anggota</span>
                <span>{{ $group->game?->name ?? 'Gaming' }}</span>
            </div>

            <p class="community-card__description">
                {{ $group->description }}
            </p>

            <div class="community-card__action">
                <a href="/komunitas/{{ $group->id_groups }}" class="community-card__button">
                    Lihat Komunitas
                </a>
            </div>
        </article>
    @empty
        <p>Belum ada komunitas yang tersedia.</p>
    @endforelse
</div>

    <script>
        const searchInput = document.getElementById('community-search');
        const filterButtons = document.querySelectorAll('.community-filter');
        const cards = document.querySelectorAll('.community-card');
        const emptyState = document.getElementById('community-empty');

        let currentFilter = 'all';

        function applyFilter() {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const name = card.dataset.name.toLowerCase();
                const game = card.dataset.game.toLowerCase();
                const privacy = card.dataset.privacy;
                const matchesText = name.includes(query) || game.includes(query);
                const matchesFilter = currentFilter === 'all' || privacy === currentFilter;
                const isVisible = matchesText && matchesFilter;

                card.style.display = isVisible ? 'flex' : 'none';
                if (isVisible) visibleCount += 1;
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        searchInput.addEventListener('input', applyFilter);

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                currentFilter = button.dataset.filter;

                filterButtons.forEach((item) => {
                    item.classList.toggle('is-active', item === button);
                });

                applyFilter();
            });
        });
    </script>
@endsection
