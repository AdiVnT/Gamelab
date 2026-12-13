@extends('layouts.app')

@section('content')
    <style>
        .my-group-page {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .my-group-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .my-group-title-wrap h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 3vw, 2.7rem);
            line-height: 1.1;
            letter-spacing: -0.06em;
            color: var(--game-text);
        }

        .my-group-title-wrap p {
            margin: 0;
            color: var(--game-muted);
            font-size: 1rem;
            line-height: 1.7;
        }

        .create-group-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 14px;
            background: var(--game-accent);
            color: var(--game-bg);
            text-decoration: none;
            font-weight: 800;
            padding: 12px 18px;
            box-shadow: 0 8px 20px rgba(255, 210, 31, 0.14);
        }

        .my-group-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            border: 1px solid var(--game-border);
            background: var(--game-surface);
            color: var(--game-muted);
            border-radius: 999px;
            padding: 9px 14px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-btn.is-active {
            background: var(--game-accent);
            border-color: var(--game-accent);
            color: var(--game-bg);
        }

        .search-box {
            position: relative;
            min-width: min(100%, 300px);
        }

        .search-box input {
            width: 100%;
            min-height: 46px;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 0 14px 0 42px;
            font: inherit;
        }

        .search-box span {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--game-muted);
            font-size: 1rem;
        }

        .my-group-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .group-card {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-height: 100%;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 22px;
            box-shadow: var(--game-shadow-soft);
            padding: 18px;
        }

        .group-card__top {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .group-card__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
            color: var(--game-bg);
            font-weight: 900;
            font-size: 1.2rem;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.16);
        }

        .group-card__meta {
            flex: 1;
            min-width: 0;
        }

        .group-card__meta h3 {
            margin: 0 0 6px;
            font-size: 1.2rem;
            letter-spacing: -0.04em;
            color: var(--game-text);
        }

        .group-card__meta small {
            display: block;
            color: var(--game-muted);
            font-weight: 700;
        }

        .group-card__badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .group-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .group-badge--role {
            background: var(--game-accent);
            color: var(--game-bg);
        }

        .group-badge--privacy {
            background: rgba(53, 208, 127, 0.12);
            color: var(--game-success);
        }

        .group-badge--privacy.private {
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
        }

        .group-card__info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            color: var(--game-muted);
            font-size: 0.83rem;
            font-weight: 700;
        }

        .group-card__desc {
            margin: 0;
            color: var(--game-text-soft);
            line-height: 1.7;
            font-size: 0.96rem;
        }

        .group-card__footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 6px;
        }

        .group-card__link {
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

        .empty-state a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            text-decoration: none;
            font-weight: 800;
            padding: 11px 18px;
        }

        @media (max-width: 820px) {
            .my-group-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .my-group-page {
                padding-top: 18px;
            }

            .my-group-header {
                align-items: flex-start;
            }

            .create-group-btn {
                width: 100%;
            }

            .my-group-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                width: 100%;
            }

            .search-box {
                width: 100%;
                min-width: 100%;
            }
        }
    </style>

    <div class="my-group-page">
        <header class="my-group-header">
            <div class="my-group-title-wrap">
                <h1>Grup Saya</h1>
                <p>Komunitas yang kamu ikuti dan kelola.</p>
            </div>

            <a href="/komunitas/buat" class="create-group-btn">+ Buat Komunitas</a>
        </header>

        <div class="my-group-toolbar">
            <div class="filter-group" aria-label="Filter grup">
                <button type="button" class="filter-btn is-active" data-filter="all">Semua</button>
                <button type="button" class="filter-btn" data-filter="Owner">Owner</button>
                <button type="button" class="filter-btn" data-filter="Admin">Admin</button>
                <button type="button" class="filter-btn" data-filter="Member">Member</button>
            </div>

            <div class="search-box">
                <span>🔍</span>
                <input type="text" id="groupSearch" placeholder="Cari grup..." aria-label="Cari grup">
            </div>
        </div>

       
<div id="groupGrid" class="my-group-grid">
    @forelse ($groups as $group)
        @php
            $role = ucfirst($group->members->first()?->role ?? 'Member');
            $gameName = $group->game?->name ?? 'Gaming';
        @endphp

        <article
            class="group-card"
            data-role="{{ $role }}"
            data-name="{{ $group->name }}"
            data-game="{{ $gameName }}"
        >
            <div class="group-card__top">
                <div class="group-card__avatar">
                    @if ($group->cover_images)
                        <img
                            src="{{ asset('storage/' . $group->cover_images) }}"
                            alt="{{ $group->name }}"
                            style="width:100%;height:100%;object-fit:cover;border-radius:18px;"
                        >
                    @else
                        {{ strtoupper(substr($group->name, 0, 2)) }}
                    @endif
                </div>

                <div class="group-card__meta">
                    <h3>{{ $group->name }}</h3>
                    <small>{{ $gameName }}</small>
                </div>
            </div>

            <div class="group-card__badges">
                <span class="group-badge group-badge--role">
                    {{ $role }}
                </span>

                <span class="group-badge group-badge--privacy {{ $group->privacy === 'private' ? 'private' : '' }}">
                    {{ ucfirst($group->privacy) }}
                </span>
            </div>

            <div class="group-card__info">
                <span>{{ $group->approved_members_count }} anggota</span>
                <span>{{ ucfirst($group->privacy) }}</span>
            </div>

            <p class="group-card__desc">
                {{ $group->description }}
            </p>

            <div class="group-card__footer">
                <span></span>
                <a href="/komunitas/{{ $group->id_groups }}" class="group-card__link">
                    Buka Komunitas
                </a>
            </div>
        </article>
    @empty
    @endforelse
</div>


        <div id="emptyState" class="empty-state" aria-live="polite">
            <h3>Tidak ada grup yang ditemukan.</h3>
            <p>Coba ubah kata kunci pencarian atau filter untuk melihat komunitas lain.</p>
            <a href="/komunitas">Jelajahi Komunitas</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const searchInput = document.getElementById('groupSearch');
            const cards = document.querySelectorAll('.group-card');
            const emptyState = document.getElementById('emptyState');
            const grid = document.getElementById('groupGrid');

            let activeFilter = 'all';

            function applyFilters() {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const role = card.dataset.role;
                    const name = card.dataset.name.toLowerCase();
                    const game = card.dataset.game.toLowerCase();
                    const matchesFilter = activeFilter === 'all' || role === activeFilter;
                    const matchesSearch = !keyword || name.includes(keyword) || game.includes(keyword);

                    const shouldShow = matchesFilter && matchesSearch;
                    card.style.display = shouldShow ? '' : 'none';

                    if (shouldShow) {
                        visibleCount += 1;
                    }
                });

                emptyState.classList.toggle('is-visible', visibleCount === 0);
                grid.style.display = visibleCount === 0 ? 'none' : 'grid';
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

            applyFilters();
        });
    </script>
@endsection
