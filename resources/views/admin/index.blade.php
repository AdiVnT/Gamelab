@extends('layouts.admin')

@section('content')
    @php
       $statistics = [
    [
        'label' => 'Total Pengguna',
        'value' => number_format(\App\Models\User::count(), 0, ',', '.'),
        'change' => '+8,2% bulan ini',
        'icon' => '◉',
        'tone' => 'yellow',
    ],
    [
        'label' => 'Total Komunitas',
        'value' => number_format(\App\Models\Group::count(), 0, ',', '.'),
        'change' => '+6 komunitas baru',
        'icon' => '◉',
        'tone' => 'yellow',
    ],
    [
        'label' => 'Total Postingan',
        'value' => number_format(\App\Models\GroupPost::count(), 0, ',', '.'),
        'change' => '+12,5% bulan ini',
        'icon' => '▤',
        'tone' => 'yellow',
    ],
    [
        'label' => 'Total Berita',
        'value' => '128',
        'change' => '9 berita terbit minggu ini',
        'icon' => '▣',
        'tone' => 'yellow',
    ],
];

      

        $newsItems = [
            ['category' => 'Update Game', 'title' => 'Update terbaru hadirkan map dan mode permainan baru', 'date' => 'Hari ini · 10.24'],
            ['category' => 'Esports', 'title' => 'Turnamen komunitas regional resmi dimulai pekan ini', 'date' => 'Kemarin · 16.40'],
            ['category' => 'Indie', 'title' => 'Developer lokal umumkan game petualangan terbaru', 'date' => '22 Nov 2026'],
        ];

        $managementLinks = [
            ['title' => 'Kelola Pengguna', 'description' => 'Atur akun dan akses pengguna', 'icon' => '◉', 'url' => '/admin/pengguna'],
            ['title' => 'Kelola Komunitas', 'description' => 'Pantau komunitas GameLLab', 'icon' => '◉', 'url' => '/admin/komunitas'],
            ['title' => 'Kelola Berita', 'description' => 'Tinjau dan terbitkan berita', 'icon' => '▣', 'url' => '/admin/berita'],
            ['title' => 'Kelola Game', 'description' => 'Atur katalog game platform', 'icon' => '▦', 'url' => '/admin/game'],
        ];
    @endphp

    <style>
        .admin-dashboard {
            width: min(100%, 1120px);
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .admin-dashboard__header,
        .admin-dashboard__section-header,
        .admin-dashboard__activity,
        .admin-dashboard__community,
        .admin-dashboard__news,
        .admin-dashboard__manage-link {
            display: flex;
            align-items: center;
        }

        .admin-dashboard__header {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .admin-dashboard__eyebrow {
            margin: 0 0 7px;
            color: var(--game-accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .admin-dashboard__title {
            margin: 0;
            color: var(--game-text);
            font-size: clamp(2rem, 3vw, 2.65rem);
            line-height: 1.12;
            letter-spacing: -0.05em;
        }

        .admin-dashboard__subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 0.95rem;
        }

        .admin-dashboard__status {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            flex: 0 0 auto;
            padding: 10px 14px;
            border: 1px solid var(--game-border);
            border-radius: 999px;
            background: var(--game-surface);
            color: var(--game-text-soft);
            font-size: 0.8rem;
            font-weight: 700;
        }

        .admin-dashboard__status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--game-success);
            box-shadow: 0 0 0 4px rgba(53, 208, 127, 0.12);
        }

        .admin-dashboard__stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .admin-dashboard__stat,
        .admin-dashboard__panel {
            border: 1px solid var(--game-border);
            border-radius: 20px;
            background: var(--game-surface);
            box-shadow: var(--game-shadow-soft);
        }

        .admin-dashboard__stat {
            min-width: 0;
            padding: 19px;
        }

        .admin-dashboard__stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .admin-dashboard__stat-label {
            color: var(--game-muted);
            font-size: 0.83rem;
            font-weight: 700;
        }

        .admin-dashboard__stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            border-radius: 13px;
            font-size: 1.15rem;
            font-weight: 800;
        }

        .admin-dashboard__stat-icon--yellow {
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
        }

        .admin-dashboard__stat-value {
            margin: 0 0 7px;
            color: var(--game-text);
            font-size: clamp(1.7rem, 2vw, 2.05rem);
            font-weight: 850;
            letter-spacing: -0.05em;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .admin-dashboard__stat-change {
            color: var(--game-muted);
            font-size: 0.75rem;
        }

        .admin-dashboard__content {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(300px, 0.85fr);
            align-items: start;
            gap: 18px;
            margin-top: 20px;
        }

        .admin-dashboard__panel {
            min-width: 0;
            padding: 20px;
        }

        .admin-dashboard__section-header {
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .admin-dashboard__section-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .admin-dashboard__section-caption {
            margin: 4px 0 0;
            color: var(--game-muted);
            font-size: 0.78rem;
        }

        .admin-dashboard__text-link {
            flex: 0 0 auto;
            color: var(--game-accent);
            font-size: 0.78rem;
            font-weight: 800;
        }

        .admin-dashboard__activity-list,
        .admin-dashboard__side-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-dashboard__activity {
            gap: 12px;
            min-width: 0;
            padding: 12px;
            border: 1px solid transparent;
            border-radius: 14px;
            transition: background 0.18s ease, border-color 0.18s ease;
        }

        .admin-dashboard__activity:hover,
        .admin-dashboard__community:hover,
        .admin-dashboard__news:hover {
            border-color: var(--game-border);
            background: var(--game-surface-soft);
        }

        .admin-dashboard__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--game-accent), #ffe45c);
            color: var(--game-bg);
            font-size: 0.75rem;
            font-weight: 900;
        }

        .admin-dashboard__activity-main {
            flex: 1;
            min-width: 0;
        }

        .admin-dashboard__activity-title,
        .admin-dashboard__community-name {
            display: block;
            overflow: hidden;
            color: var(--game-text);
            font-size: 0.84rem;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-dashboard__activity-detail,
        .admin-dashboard__activity-time {
            display: block;
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 0.75rem;
        }

        .admin-dashboard__activity-time {
            flex: 0 0 auto;
            margin: 0;
            white-space: nowrap;
        }

        .admin-dashboard__community,
        .admin-dashboard__news {
            gap: 12px;
            min-width: 0;
            padding: 11px;
            border: 1px solid transparent;
            border-radius: 13px;
            transition: background 0.18s ease, border-color 0.18s ease;
        }

        .admin-dashboard__community-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 13px;
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
            font-size: 1rem;
            font-weight: 900;
        }

        .admin-dashboard__community-main,
        .admin-dashboard__news-main {
            flex: 1;
            min-width: 0;
        }

        .admin-dashboard__community-game,
        .admin-dashboard__community-members,
        .admin-dashboard__news-date {
            display: block;
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 0.72rem;
        }

        .admin-dashboard__community-members {
            flex: 0 0 auto;
            color: var(--game-text-soft);
            font-weight: 700;
            text-align: right;
        }

        .admin-dashboard__news {
            align-items: flex-start;
        }

        .admin-dashboard__news-category {
            display: inline-flex;
            margin-bottom: 6px;
            color: var(--game-accent);
            font-size: 0.67rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .admin-dashboard__news-title {
            display: -webkit-box;
            overflow: hidden;
            color: var(--game-text);
            font-size: 0.8rem;
            font-weight: 750;
            line-height: 1.45;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .admin-dashboard__management {
            margin-top: 20px;
        }

        .admin-dashboard__management-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .admin-dashboard__manage-link {
            gap: 12px;
            min-width: 0;
            padding: 16px;
            border: 1px solid var(--game-border);
            border-radius: 16px;
            background: var(--game-surface);
            color: var(--game-text);
            box-shadow: var(--game-shadow-soft);
            transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease;
        }

        .admin-dashboard__manage-link:hover {
            transform: translateY(-2px);
            border-color: var(--game-accent);
            background: var(--game-surface-soft);
            color: var(--game-text);
        }

        .admin-dashboard__manage-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 13px;
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
            font-size: 1rem;
            font-weight: 900;
        }

        .admin-dashboard__manage-copy {
            min-width: 0;
        }

        .admin-dashboard__manage-title {
            display: block;
            color: var(--game-text);
            font-size: 0.8rem;
            font-weight: 800;
        }

        .admin-dashboard__manage-description {
            display: block;
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 0.7rem;
            line-height: 1.4;
        }

        .admin-dashboard a:focus-visible {
            outline: 2px solid var(--game-accent);
            outline-offset: 3px;
        }

        @media (max-width: 1020px) {
            .admin-dashboard__stats,
            .admin-dashboard__management-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-dashboard__content {
                grid-template-columns: minmax(0, 1fr);
            }

            .admin-dashboard__side-stack {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }
        }

        @media (max-width: 640px) {
            .admin-dashboard {
                padding: 18px 0 28px;
            }

            .admin-dashboard__header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .admin-dashboard__status {
                padding: 8px 12px;
            }

            .admin-dashboard__stats {
                gap: 10px;
            }

            .admin-dashboard__stat {
                padding: 14px;
                border-radius: 16px;
            }

            .admin-dashboard__stat-top {
                align-items: flex-start;
                flex-direction: column-reverse;
                gap: 9px;
                margin-bottom: 14px;
            }

            .admin-dashboard__stat-icon {
                width: 34px;
                height: 34px;
            }

            .admin-dashboard__stat-value {
                font-size: 1.55rem;
            }

            .admin-dashboard__stat-change {
                font-size: 0.68rem;
            }

            .admin-dashboard__content,
            .admin-dashboard__management {
                margin-top: 14px;
            }

            .admin-dashboard__panel {
                padding: 15px;
                border-radius: 17px;
            }

            .admin-dashboard__side-stack {
                grid-template-columns: minmax(0, 1fr);
            }

            .admin-dashboard__activity {
                align-items: flex-start;
                padding: 10px 6px;
            }

            .admin-dashboard__activity-time {
                display: none;
            }

            .admin-dashboard__management-grid {
                gap: 10px;
            }

            .admin-dashboard__manage-link {
                align-items: flex-start;
                flex-direction: column;
                padding: 13px;
            }
        }
    </style>

    <div class="admin-dashboard">
        <header class="admin-dashboard__header">
            <div>
                <p class="admin-dashboard__eyebrow">GameLLab · Control Center</p>
                <h1 class="admin-dashboard__title">Dashboard Admin</h1>
                <p class="admin-dashboard__subtitle">Pantau aktivitas dan perkembangan platform GameLLab.</p>
            </div>
            <div class="admin-dashboard__status">
                <span class="admin-dashboard__status-dot" aria-hidden="true"></span>
                Sistem berjalan normal
            </div>
        </header>

        <section class="admin-dashboard__stats" aria-label="Statistik platform">
            @foreach ($statistics as $statistic)
                <article class="admin-dashboard__stat">
                    <div class="admin-dashboard__stat-top">
                        <span class="admin-dashboard__stat-label">{{ $statistic['label'] }}</span>
                        <span class="admin-dashboard__stat-icon admin-dashboard__stat-icon--{{ $statistic['tone'] }}" aria-hidden="true">{{ $statistic['icon'] }}</span>
                    </div>
                    <p class="admin-dashboard__stat-value">{{ $statistic['value'] }}</p>
                    <span class="admin-dashboard__stat-change">{{ $statistic['change'] }}</span>
                </article>
            @endforeach
        </section>

        <div class="admin-dashboard__content">
            <section class="admin-dashboard__panel" aria-labelledby="admin-activity-title">
                <header class="admin-dashboard__section-header">
                    <div>
                        <h2 class="admin-dashboard__section-title" id="admin-activity-title">Aktivitas Terbaru</h2>
                        <p class="admin-dashboard__section-caption">Aktivitas terbaru di seluruh platform</p>
                    </div>
                    <span class="admin-dashboard__text-link">Hari ini</span>
                </header>

                <div class="admin-dashboard__activity-list">
                    @foreach ($activities as $activity)
                        <article class="admin-dashboard__activity">
                            <span class="admin-dashboard__avatar" aria-hidden="true">{{ $activity['initials'] }}</span>
                            <div class="admin-dashboard__activity-main">
                                <span class="admin-dashboard__activity-title">{{ $activity['title'] }}</span>
                                <span class="admin-dashboard__activity-detail">{{ $activity['detail'] }}</span>
                            </div>
                            <time class="admin-dashboard__activity-time">{{ $activity['time'] }}</time>
                        </article>
                    @endforeach
                </div>
            </section>

            <div class="admin-dashboard__side-stack">
                <section class="admin-dashboard__panel" aria-labelledby="admin-communities-title">
                    <header class="admin-dashboard__section-header">
                        <div>
                            <h2 class="admin-dashboard__section-title" id="admin-communities-title">Komunitas Terbaru</h2>
                            <p class="admin-dashboard__section-caption">Pertumbuhan komunitas</p>
                        </div>
                        <a class="admin-dashboard__text-link" href="/admin/komunitas">Kelola</a>
                    </header>

                  @foreach ($communities as $community)
    <article class="admin-dashboard__community">

        <span class="admin-dashboard__community-mark" aria-hidden="true">
            {{ mb_substr($community['name'], 0, 1) }}
        </span>

        <div class="admin-dashboard__community-main">
            <span class="admin-dashboard__community-name">
                {{ $community['name'] }}
            </span>

            <span class="admin-dashboard__community-game">
                {{ $community['game'] }} · {{ $community['growth'] }}
            </span>
        </div>

        <span class="admin-dashboard__community-members">
            {{ $community['members'] }}
        </span>

    </article>
@endforeach
                </section>

                <section class="admin-dashboard__panel" aria-labelledby="admin-news-title">
                    <header class="admin-dashboard__section-header">
                        <div>
                            <h2 class="admin-dashboard__section-title" id="admin-news-title">Berita Terbaru</h2>
                            <p class="admin-dashboard__section-caption">Publikasi terbaru</p>
                        </div>
                        <a class="admin-dashboard__text-link" href="/admin/berita">Kelola</a>
                    </header>

                    @foreach ($newsItems as $newsItem)
                        <article class="admin-dashboard__news">
                            <div class="admin-dashboard__news-main">
                                <span class="admin-dashboard__news-category">{{ $newsItem['category'] }}</span>
                                <span class="admin-dashboard__news-title">{{ $newsItem['title'] }}</span>
                                <time class="admin-dashboard__news-date">{{ $newsItem['date'] }}</time>
                            </div>
                        </article>
                    @endforeach
                </section>
            </div>
        </div>

        <section class="admin-dashboard__management" aria-labelledby="admin-management-title">
            <header class="admin-dashboard__section-header">
                <div>
                    <h2 class="admin-dashboard__section-title" id="admin-management-title">Akses Pengelolaan</h2>
                    <p class="admin-dashboard__section-caption">Pintasan ke area administrasi GameLLab</p>
                </div>
            </header>

            <nav class="admin-dashboard__management-grid" aria-label="Navigasi pengelolaan admin">
                @foreach ($managementLinks as $managementLink)
                    <a class="admin-dashboard__manage-link" href="{{ $managementLink['url'] }}">
                        <span class="admin-dashboard__manage-icon" aria-hidden="true">{{ $managementLink['icon'] }}</span>
                        <span class="admin-dashboard__manage-copy">
                            <span class="admin-dashboard__manage-title">{{ $managementLink['title'] }}</span>
                            <span class="admin-dashboard__manage-description">{{ $managementLink['description'] }}</span>
                        </span>
                    </a>
                @endforeach
            </nav>
        </section>
    </div>
@endsection