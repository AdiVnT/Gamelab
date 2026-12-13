@extends('layouts.admin')

@section('content')
    @php
        $newsItems = [
            [
                'id' => 1,
                'title' => 'Elden Ring: Shadow of the Erdtree Pecahkan Rekor Pemain Baru',
                'category' => 'Update Game',
                'game' => 'Elden Ring',
                'author' => 'DewaPlay',
                'created' => '28 Nov 2026',
                'status' => 'published',
                'summary' => 'Ekspansi terbaru kembali menarik pemain ke Lands Between. Komunitas mencatat lonjakan pemain aktif setelah pembaruan konten dan sejumlah penyesuaian gameplay dirilis.',
                'thumbnail' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=320&q=80',
                'icon' => '⚔',
            ],
            [
                'id' => 2,
                'title' => 'Tim Indonesia Amankan Tiket ke Babak Final Valorant Masters',
                'category' => 'Esports',
                'game' => 'Valorant',
                'author' => 'NadiaArc',
                'created' => '27 Nov 2026',
                'status' => 'published',
                'summary' => 'Performa konsisten dan strategi agresif membawa wakil Indonesia melewati semifinal. Mereka akan bertanding di partai puncak akhir pekan ini.',
                'thumbnail' => 'https://images.unsplash.com/photo-1560253023-3ec5d502959f?auto=format&fit=crop&w=320&q=80',
                'icon' => '🏆',
            ],
            [
                'id' => 3,
                'title' => 'Review: Petualangan Baru di Dunia Hyrule yang Lebih Luas',
                'category' => 'Review',
                'game' => 'The Legend of Zelda',
                'author' => 'PixelMori',
                'created' => '26 Nov 2026',
                'status' => 'review',
                'summary' => 'Kami menjelajahi berbagai wilayah baru, menguji mekanik eksplorasi, dan melihat bagaimana cerita terbarunya berkembang tanpa kehilangan pesona seri.',
                'thumbnail' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=320&q=80',
                'icon' => '🧭',
            ],
            [
                'id' => 4,
                'title' => 'Studio Lokal Rilis Demo Game Horor Berlatar Stasiun Tua',
                'category' => 'Indie',
                'game' => 'Lorong Terakhir',
                'author' => 'RakaNova',
                'created' => '25 Nov 2026',
                'status' => 'draft',
                'summary' => 'Demo perdana dari studio kecil asal Bandung ini mengajak pemain menyusuri stasiun yang ditinggalkan, lengkap dengan teka-teki dan cerita rakyat lokal.',
                'thumbnail' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=320&q=80',
                'icon' => '👻',
            ],
            [
                'id' => 5,
                'title' => 'Patch 2.8 Hadirkan Map Baru dan Penyeimbangan Hero',
                'category' => 'Update Game',
                'game' => 'Mobile Legends',
                'author' => 'MikaGG',
                'created' => '24 Nov 2026',
                'status' => 'published',
                'summary' => 'Pembaruan bulan ini membawa arena baru, penyesuaian beberapa hero, serta peningkatan kualitas permainan berdasarkan masukan komunitas.',
                'thumbnail' => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&fit=crop&w=320&q=80',
                'icon' => '🗺',
            ],
            [
                'id' => 6,
                'title' => 'Jadwal Lengkap Grand Final PUBG Mobile Nusantara',
                'category' => 'Esports',
                'game' => 'PUBG Mobile',
                'author' => 'AdminRahma',
                'created' => '23 Nov 2026',
                'status' => 'review',
                'summary' => 'Enam belas tim terbaik akan memperebutkan gelar juara di Jakarta. Simak jadwal pertandingan, daftar tim, dan cara menyaksikan siaran langsungnya.',
                'thumbnail' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=320&q=80',
                'icon' => '🎯',
            ],
            [
                'id' => 7,
                'title' => 'Developer Umumkan Tanggal Rilis RPG Sci-Fi Terbaru',
                'category' => 'Indie',
                'game' => 'Project Orion',
                'author' => 'DevianX',
                'created' => '22 Nov 2026',
                'status' => 'draft',
                'summary' => 'RPG garapan studio independen ini mengangkat kisah kru penjelajah di galaksi yang belum dipetakan. Trailer baru memperlihatkan sistem pertarungan dan eksplorasi.',
                'thumbnail' => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=320&q=80',
                'icon' => '🚀',
            ],
            [
                'id' => 8,
                'title' => 'Turnamen Komunitas Tekken 8 Buka Pendaftaran Peserta',
                'category' => 'Esports',
                'game' => 'Tekken 8',
                'author' => 'GameLLab Official',
                'created' => '21 Nov 2026',
                'status' => 'published',
                'summary' => 'Pemain dari berbagai kota dapat mengikuti kompetisi komunitas bulan depan. Pendaftaran terbuka untuk pemula maupun pemain berpengalaman.',
                'thumbnail' => 'https://images.unsplash.com/photo-1560253023-3ec5d502959f?auto=format&fit=crop&w=320&q=80',
                'icon' => '🥊',
            ],
        ];

        $publishedCount = count(array_filter($newsItems, fn (array $item): bool => $item['status'] === 'published'));
        $draftCount = count(array_filter($newsItems, fn (array $item): bool => $item['status'] === 'draft'));
        $reviewCount = count(array_filter($newsItems, fn (array $item): bool => $item['status'] === 'review'));
        $statusLabels = [
            'published' => 'Published',
            'draft' => 'Draft',
            'review' => 'Menunggu Review',
        ];
    @endphp

    <style>
        .admin-news {
            width: min(100%, 1120px);
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .admin-news__header,
        .admin-news__toolbar,
        .admin-news__section-header,
        .admin-news__identity,
        .admin-news__actions,
        .admin-news__modal-actions {
            display: flex;
            align-items: center;
        }

        .admin-news__header {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .admin-news__eyebrow {
            margin: 0 0 7px;
            color: var(--game-accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .admin-news__title {
            margin: 0;
            color: var(--game-text);
            font-size: clamp(2rem, 3vw, 2.65rem);
            line-height: 1.12;
            letter-spacing: -0.05em;
        }

        .admin-news__subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 0.95rem;
        }

        .admin-news__back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            min-height: 42px;
            padding: 0 15px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface);
            color: var(--game-text-soft);
            font-size: 0.82rem;
            font-weight: 750;
            transition: border-color 0.18s ease, color 0.18s ease, background 0.18s ease;
        }

        .admin-news__back:hover {
            border-color: var(--game-accent);
            background: var(--game-surface-soft);
            color: var(--game-accent);
        }

        .admin-news__stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .admin-news__stat,
        .admin-news__panel {
            min-width: 0;
            border: 1px solid var(--game-border);
            border-radius: 19px;
            background: var(--game-surface);
            box-shadow: var(--game-shadow-soft);
        }

        .admin-news__stat {
            padding: 18px;
        }

        .admin-news__stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            margin-bottom: 13px;
            border-radius: 12px;
            background: rgba(255, 210, 31, 0.12);
            color: var(--game-accent);
            font-size: 1rem;
            font-weight: 900;
        }

        .admin-news__stat-label {
            display: block;
            margin-bottom: 12px;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 750;
        }

        .admin-news__stat-value {
            margin: 0;
            color: var(--game-text);
            font-size: 1.9rem;
            font-weight: 850;
            letter-spacing: -0.05em;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .admin-news__panel {
            overflow: hidden;
        }

        .admin-news__panel-head {
            padding: 20px 20px 17px;
            border-bottom: 1px solid var(--game-border);
        }

        .admin-news__section-header {
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .admin-news__section-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .admin-news__section-caption {
            margin: 4px 0 0;
            color: var(--game-muted);
            font-size: 0.78rem;
        }

        .admin-news__toolbar {
            gap: 12px;
        }

        .admin-news__search {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .admin-news__search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--game-muted);
            pointer-events: none;
        }

        .admin-news__search input,
        .admin-news__filter,
        .admin-news__field input,
        .admin-news__field select,
        .admin-news__field textarea {
            min-height: 44px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface-soft);
            color: var(--game-text);
            font: inherit;
            font-size: 0.84rem;
        }

        .admin-news__search input {
            width: 100%;
            padding: 0 14px 0 40px;
        }

        .admin-news__filter {
            width: min(100%, 205px);
            padding: 0 34px 0 12px;
            cursor: pointer;
        }

        .admin-news__search input:focus,
        .admin-news__filter:focus,
        .admin-news__field input:focus,
        .admin-news__field select:focus,
        .admin-news__field textarea:focus {
            border-color: var(--game-accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .admin-news__feedback {
            min-height: 20px;
            margin: 12px 0 0;
            color: var(--game-accent);
            font-size: 0.78rem;
        }

        .admin-news__table-wrap {
            overflow-x: auto;
        }

        .admin-news__table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .admin-news__table th {
            padding: 13px 15px;
            border-bottom: 1px solid var(--game-border);
            color: var(--game-muted-light);
            font-size: 0.67rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .admin-news__table td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--game-border);
            color: var(--game-text-soft);
            font-size: 0.8rem;
            vertical-align: middle;
        }

        .admin-news__table tbody tr:last-child td {
            border-bottom: 0;
        }

        .admin-news__table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025);
        }

        .admin-news__identity {
            gap: 12px;
            min-width: 250px;
        }

        .admin-news__thumbnail {
            position: relative;
            display: grid;
            flex: 0 0 76px;
            place-items: center;
            width: 76px;
            height: 54px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            background: linear-gradient(135deg, #332b0c, #191919 72%);
            color: var(--game-accent);
            font-size: 1.45rem;
        }

        .admin-news__thumbnail img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-news__thumbnail-icon {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.65);
        }

        .admin-news__identity-copy {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .admin-news__article-title {
            display: -webkit-box;
            overflow: hidden;
            color: var(--game-text);
            font-size: 0.82rem;
            font-weight: 750;
            line-height: 1.45;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .admin-news__article-summary {
            display: -webkit-box;
            overflow: hidden;
            color: var(--game-muted);
            font-size: 0.72rem;
            line-height: 1.4;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }

        .admin-news__category {
            display: block;
            color: var(--game-text);
            font-size: 0.77rem;
            font-weight: 750;
        }

        .admin-news__game {
            display: block;
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 0.72rem;
        }

        .admin-news__author,
        .admin-news__date {
            color: var(--game-text-soft);
            white-space: nowrap;
        }

        .admin-news__status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 800;
            line-height: 1;
            white-space: nowrap;
        }

        .admin-news__status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .admin-news__status--published {
            border-color: rgba(53, 208, 127, 0.22);
            background: rgba(53, 208, 127, 0.1);
            color: #50d995;
        }

        .admin-news__status--draft {
            border-color: rgba(163, 163, 163, 0.2);
            background: rgba(163, 163, 163, 0.1);
            color: #c1c1c1;
        }

        .admin-news__status--review {
            border-color: rgba(255, 184, 77, 0.24);
            background: rgba(255, 184, 77, 0.1);
            color: #ffc15e;
        }

        .admin-news__actions {
            gap: 6px;
            white-space: nowrap;
        }

        .admin-news__action {
            min-height: 32px;
            padding: 0 9px;
            border: 1px solid var(--game-border);
            border-radius: 9px;
            background: var(--game-surface-soft);
            color: var(--game-text-soft);
            font-size: 0.7rem;
            font-weight: 750;
            cursor: pointer;
            transition: border-color 0.18s ease, color 0.18s ease, background 0.18s ease;
        }

        .admin-news__action:hover {
            border-color: var(--game-accent);
            color: var(--game-accent);
        }

        .admin-news__action--delete:hover {
            border-color: var(--game-red);
            color: var(--game-red);
        }

        .admin-news__empty {
            padding: 28px 16px;
            color: var(--game-muted);
            font-size: 0.84rem;
            text-align: center;
        }

        .admin-news__modal {
            width: min(100% - 32px, 520px);
            max-height: min(85vh, 760px);
            padding: 0;
            overflow: auto;
            border: 1px solid var(--game-border);
            border-radius: 20px;
            background: var(--game-surface);
            color: var(--game-text);
            box-shadow: 0 28px 90px rgba(0, 0, 0, 0.6);
        }

        .admin-news__modal::backdrop {
            background: rgba(0, 0, 0, 0.74);
            backdrop-filter: blur(4px);
        }

        .admin-news__modal-content {
            padding: 24px;
        }

        .admin-news__modal-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.18rem;
            font-weight: 850;
            letter-spacing: -0.03em;
        }

        .admin-news__modal-description {
            margin: 8px 0 20px;
            color: var(--game-muted);
            font-size: 0.85rem;
            line-height: 1.65;
        }

        .admin-news__detail-image {
            width: 100%;
            height: 190px;
            margin: 16px 0;
            overflow: hidden;
            border-radius: 14px;
            background: linear-gradient(135deg, #332b0c, #191919 72%);
            object-fit: cover;
        }

        .admin-news__detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            color: var(--game-muted);
            font-size: 0.78rem;
        }

        .admin-news__field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .admin-news__field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .admin-news__field--full {
            grid-column: 1 / -1;
        }

        .admin-news__field-label {
            color: var(--game-text-soft);
            font-size: 0.75rem;
            font-weight: 750;
        }

        .admin-news__field input,
        .admin-news__field select,
        .admin-news__field textarea {
            width: 100%;
            padding: 10px 12px;
        }

        .admin-news__field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .admin-news__modal-actions {
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .admin-news__modal-button {
            min-height: 42px;
            padding: 0 15px;
            border: 1px solid var(--game-border);
            border-radius: 11px;
            background: var(--game-surface-soft);
            color: var(--game-text-soft);
            font-size: 0.8rem;
            font-weight: 800;
            cursor: pointer;
        }

        .admin-news__modal-button--primary {
            border-color: var(--game-accent);
            background: var(--game-accent);
            color: #111;
        }

        .admin-news__modal-button--danger {
            border-color: rgba(255, 77, 77, 0.4);
            background: rgba(255, 77, 77, 0.14);
            color: #ff7777;
        }

        .admin-news__modal-button:hover {
            filter: brightness(1.08);
        }

        .admin-news button:focus-visible,
        .admin-news a:focus-visible,
        .admin-news select:focus-visible,
        .admin-news input:focus-visible,
        .admin-news textarea:focus-visible,
        .admin-news__modal button:focus-visible {
            outline: 2px solid var(--game-accent);
            outline-offset: 3px;
        }

        @media (max-width: 1050px) {
            .admin-news__stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-news__table th,
            .admin-news__table td {
                padding-right: 10px;
                padding-left: 10px;
            }
        }

        @media (max-width: 760px) {
            .admin-news {
                padding: 18px 0 28px;
            }

            .admin-news__header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .admin-news__stats {
                gap: 10px;
                margin-bottom: 14px;
            }

            .admin-news__stat {
                padding: 14px;
                border-radius: 16px;
            }

            .admin-news__stat-value {
                font-size: 1.65rem;
            }

            .admin-news__panel-head {
                padding: 16px 14px 13px;
            }

            .admin-news__toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .admin-news__search {
                min-width: 0;
            }

            .admin-news__filter {
                width: 100%;
            }

            .admin-news__table-wrap {
                overflow: visible;
                padding: 12px;
            }

            .admin-news__table,
            .admin-news__table tbody {
                display: block;
                width: 100%;
            }

            .admin-news__table thead {
                display: none;
            }

            .admin-news__table tbody tr[data-news-row] {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 4px 12px;
                margin-bottom: 11px;
                padding: 13px;
                border: 1px solid var(--game-border);
                border-radius: 15px;
                background: var(--game-surface);
            }

            .admin-news__table tbody tr[data-news-row][hidden] {
                display: none;
            }

            .admin-news__table tbody tr[data-news-row]:last-child {
                margin-bottom: 0;
            }

            .admin-news__table td {
                display: flex;
                align-items: center;
                min-width: 0;
                padding: 5px 0;
                border: 0;
                font-size: 0.77rem;
            }

            .admin-news__table td[data-label]::before {
                content: attr(data-label);
                display: block;
                margin-right: 7px;
                color: var(--game-muted-light);
                font-size: 0.62rem;
                font-weight: 800;
                text-transform: uppercase;
            }

            .admin-news__table td:nth-child(1) {
                grid-column: 1 / -1;
                grid-row: 1;
            }

            .admin-news__table td:nth-child(2) {
                grid-column: 1;
                grid-row: 2;
            }

            .admin-news__table td:nth-child(3) {
                grid-column: 2;
                grid-row: 2;
            }

            .admin-news__table td:nth-child(4) {
                grid-column: 1;
                grid-row: 3;
            }

            .admin-news__table td:nth-child(5) {
                grid-column: 2;
                grid-row: 3;
            }

            .admin-news__table td:nth-child(6) {
                grid-column: 1 / -1;
                grid-row: 4;
                padding-top: 9px;
                border-top: 1px solid var(--game-border);
            }

            .admin-news__identity {
                width: 100%;
                min-width: 0;
            }

            .admin-news__actions {
                width: 100%;
            }

            .admin-news__action {
                flex: 1;
            }
        }

        @media (max-width: 430px) {
            .admin-news__stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-news__field-grid {
                grid-template-columns: 1fr;
            }

            .admin-news__field--full {
                grid-column: auto;
            }

            .admin-news__modal-content {
                padding: 20px;
            }
        }
    </style>

    <div class="admin-news">
        <header class="admin-news__header">
            <div>
                <p class="admin-news__eyebrow">GameLLab · Administrasi</p>
                <h1 class="admin-news__title">Kelola Berita</h1>
                <p class="admin-news__subtitle">Tinjau, perbarui, dan kelola publikasi berita GameLLab.</p>
            </div>
            <a class="admin-news__back" href="/admin">← Kembali ke Dashboard</a>
        </header>

        <section class="admin-news__stats" aria-label="Statistik berita">
            <article class="admin-news__stat">
                <span class="admin-news__stat-icon" aria-hidden="true">▣</span>
                <span class="admin-news__stat-label">Total Berita</span>
                <p class="admin-news__stat-value" id="newsCountTotal">{{ count($newsItems) }}</p>
            </article>
            <article class="admin-news__stat">
                <span class="admin-news__stat-icon" aria-hidden="true">●</span>
                <span class="admin-news__stat-label">Berita Published</span>
                <p class="admin-news__stat-value" id="newsCountPublished">{{ $publishedCount }}</p>
            </article>
            <article class="admin-news__stat">
                <span class="admin-news__stat-icon" aria-hidden="true">◷</span>
                <span class="admin-news__stat-label">Berita Draft</span>
                <p class="admin-news__stat-value" id="newsCountDraft">{{ $draftCount }}</p>
            </article>
            <article class="admin-news__stat">
                <span class="admin-news__stat-icon" aria-hidden="true">◌</span>
                <span class="admin-news__stat-label">Menunggu Review</span>
                <p class="admin-news__stat-value" id="newsCountReview">{{ $reviewCount }}</p>
            </article>
        </section>

        <section class="admin-news__panel" aria-labelledby="news-list-title">
            <div class="admin-news__panel-head">
                <header class="admin-news__section-header">
                    <div>
                        <h2 class="admin-news__section-title" id="news-list-title">Daftar Berita</h2>
                        <p class="admin-news__section-caption">Cari artikel atau saring berdasarkan game dan status.</p>
                    </div>
                </header>

                <div class="admin-news__toolbar">
                    <label class="admin-news__search">
                        <span class="admin-news__search-icon" aria-hidden="true">⌕</span>
                        <input id="newsSearch" type="search" placeholder="Cari judul berita..." autocomplete="off" aria-label="Cari berita berdasarkan judul">
                    </label>
                    <select class="admin-news__filter" id="newsCategoryFilter" aria-label="Filter berdasarkan kategori atau game">
                        <option value="all">Semua Kategori / Game</option>
                        <option value="Update Game">Update Game</option>
                        <option value="Esports">Esports</option>
                        <option value="Review">Review</option>
                        <option value="Indie">Indie</option>
                        <option value="Elden Ring">Elden Ring</option>
                        <option value="Valorant">Valorant</option>
                        <option value="The Legend of Zelda">The Legend of Zelda</option>
                        <option value="Lorong Terakhir">Lorong Terakhir</option>
                        <option value="Mobile Legends">Mobile Legends</option>
                        <option value="PUBG Mobile">PUBG Mobile</option>
                        <option value="Project Orion">Project Orion</option>
                        <option value="Tekken 8">Tekken 8</option>
                    </select>
                    <select class="admin-news__filter" id="newsStatusFilter" aria-label="Filter berdasarkan status berita">
                        <option value="all">Semua Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="review">Menunggu Review</option>
                    </select>
                </div>
                <p class="admin-news__feedback" id="newsFeedback" role="status" aria-live="polite"></p>
            </div>

            <div class="admin-news__table-wrap">
                <table class="admin-news__table">
                    <thead>
                        <tr>
                            <th scope="col">Berita</th>
                            <th scope="col">Kategori / Game</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Tanggal Dibuat</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="newsTableBody">
                        @foreach ($newsItems as $item)
                            <tr
                                data-news-row
                                data-id="{{ $item['id'] }}"
                                data-title="{{ $item['title'] }}"
                                data-category="{{ $item['category'] }}"
                                data-game="{{ $item['game'] }}"
                                data-author="{{ $item['author'] }}"
                                data-created="{{ $item['created'] }}"
                                data-status="{{ $item['status'] }}"
                                data-status-label="{{ $statusLabels[$item['status']] }}"
                                data-summary="{{ $item['summary'] }}"
                                data-thumbnail="{{ $item['thumbnail'] }}"
                                data-search="{{ mb_strtolower($item['title']) }}"
                            >
                                <td data-label="Berita">
                                    <div class="admin-news__identity">
                                        <span class="admin-news__thumbnail" aria-hidden="true">
                                            <span class="admin-news__thumbnail-icon">{{ $item['icon'] }}</span>
                                            <img src="{{ $item['thumbnail'] }}" alt="" loading="lazy">
                                        </span>
                                        <span class="admin-news__identity-copy">
                                            <span class="admin-news__article-title" data-news-title>{{ $item['title'] }}</span>
                                            <span class="admin-news__article-summary" data-news-summary>{{ $item['summary'] }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Kategori / Game">
                                    <span>
                                        <span class="admin-news__category" data-news-category>{{ $item['category'] }}</span>
                                        <span class="admin-news__game" data-news-game>{{ $item['game'] }}</span>
                                    </span>
                                </td>
                                <td data-label="Penulis"><span class="admin-news__author" data-news-author>{{ $item['author'] }}</span></td>
                                <td data-label="Dibuat"><time class="admin-news__date">{{ $item['created'] }}</time></td>
                                <td data-label="Status">
                                    <span class="admin-news__status admin-news__status--{{ $item['status'] }}" data-news-status>{{ $statusLabels[$item['status']] }}</span>
                                </td>
                                <td data-label="Aksi">
                                    <div class="admin-news__actions">
                                        <button class="admin-news__action" type="button" data-view-news aria-haspopup="dialog">Lihat</button>
                                        <button class="admin-news__action" type="button" data-edit-news aria-haspopup="dialog">Edit</button>
                                        <button class="admin-news__action admin-news__action--delete" type="button" data-delete-news aria-haspopup="dialog">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="admin-news__empty" id="newsEmptyState" hidden>Tidak ada berita yang cocok dengan pencarian atau filter.</p>
            </div>
        </section>
    </div>

    <dialog class="admin-news__modal" id="viewNewsModal" aria-labelledby="viewNewsTitle">
        <div class="admin-news__modal-content">
            <h2 class="admin-news__modal-title" id="viewNewsTitle"></h2>
            <img class="admin-news__detail-image" id="viewNewsImage" src="" alt="">
            <div class="admin-news__detail-meta">
                <span id="viewNewsCategory"></span>
                <span aria-hidden="true">·</span>
                <span id="viewNewsGame"></span>
                <span aria-hidden="true">·</span>
                <span id="viewNewsStatus"></span>
            </div>
            <p class="admin-news__modal-description" id="viewNewsSummary"></p>
            <p class="admin-news__detail-meta">
                <span>Ditulis oleh <strong id="viewNewsAuthor"></strong></span>
                <span aria-hidden="true">·</span>
                <time id="viewNewsDate"></time>
            </p>
            <div class="admin-news__modal-actions">
                <button class="admin-news__modal-button" type="button" data-close-view>Tutup</button>
            </div>
        </div>
    </dialog>

    <dialog class="admin-news__modal" id="editNewsModal" aria-labelledby="editNewsTitle">
        <form class="admin-news__modal-content" id="editNewsForm">
            <h2 class="admin-news__modal-title" id="editNewsTitle">Edit Berita</h2>
            <p class="admin-news__modal-description">Perubahan hanya berlaku sementara di halaman ini.</p>
            <div class="admin-news__field-grid">
                <label class="admin-news__field admin-news__field--full">
                    <span class="admin-news__field-label">Judul berita</span>
                    <input id="editNewsHeadline" name="title" type="text" maxlength="160" required>
                </label>
                <label class="admin-news__field">
                    <span class="admin-news__field-label">Kategori</span>
                    <select id="editNewsCategory" name="category" required>
                        <option value="Update Game">Update Game</option>
                        <option value="Esports">Esports</option>
                        <option value="Review">Review</option>
                        <option value="Indie">Indie</option>
                    </select>
                </label>
                <label class="admin-news__field">
                    <span class="admin-news__field-label">Game</span>
                    <input id="editNewsGame" name="game" type="text" maxlength="80" required>
                </label>
                <label class="admin-news__field">
                    <span class="admin-news__field-label">Penulis</span>
                    <input id="editNewsAuthor" name="author" type="text" maxlength="80" required>
                </label>
                <label class="admin-news__field">
                    <span class="admin-news__field-label">Status</span>
                    <select id="editNewsStatus" name="status" required>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="review">Menunggu Review</option>
                    </select>
                </label>
                <label class="admin-news__field admin-news__field--full">
                    <span class="admin-news__field-label">Ringkasan berita</span>
                    <textarea id="editNewsSummary" name="summary" maxlength="500" required></textarea>
                </label>
            </div>
            <div class="admin-news__modal-actions">
                <button class="admin-news__modal-button" type="button" data-close-edit>Batal</button>
                <button class="admin-news__modal-button admin-news__modal-button--primary" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <dialog class="admin-news__modal" id="deleteNewsModal" aria-labelledby="deleteNewsTitle">
        <div class="admin-news__modal-content">
            <h2 class="admin-news__modal-title" id="deleteNewsTitle">Hapus Berita?</h2>
            <p class="admin-news__modal-description">Berita “<strong id="deleteNewsHeadline"></strong>” akan dihapus dari daftar contoh ini. Tindakan ini hanya simulasi.</p>
            <div class="admin-news__modal-actions">
                <button class="admin-news__modal-button" type="button" data-close-delete>Batal</button>
                <button class="admin-news__modal-button admin-news__modal-button--danger" type="button" id="confirmDeleteNews">Ya, Hapus</button>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBody = document.getElementById('newsTableBody');
            const searchInput = document.getElementById('newsSearch');
            const categoryFilter = document.getElementById('newsCategoryFilter');
            const statusFilter = document.getElementById('newsStatusFilter');
            const emptyState = document.getElementById('newsEmptyState');
            const feedback = document.getElementById('newsFeedback');
            const viewModal = document.getElementById('viewNewsModal');
            const editModal = document.getElementById('editNewsModal');
            const deleteModal = document.getElementById('deleteNewsModal');
            const editForm = document.getElementById('editNewsForm');
            let selectedRow = null;

            function applyFilters() {
                const searchTerm = searchInput.value.trim().toLocaleLowerCase('id-ID');
                const selectedCategory = categoryFilter.value;
                const selectedStatus = statusFilter.value;
                const rows = Array.from(tableBody.querySelectorAll('[data-news-row]'));
                let visibleRows = 0;

                rows.forEach(function (row) {
                    const matchesSearch = row.dataset.search.includes(searchTerm);
                    const matchesCategory = selectedCategory === 'all'
                        || row.dataset.category === selectedCategory
                        || row.dataset.game === selectedCategory;
                    const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
                    const isVisible = matchesSearch && matchesCategory && matchesStatus;

                    row.hidden = !isVisible;
                    if (isVisible) {
                        visibleRows += 1;
                    }
                });

                emptyState.hidden = visibleRows > 0;
            }

            function updateStatistics() {
                const rows = Array.from(tableBody.querySelectorAll('[data-news-row]'));
                const counts = rows.reduce(function (result, row) {
                    result[row.dataset.status] += 1;
                    return result;
                }, { published: 0, draft: 0, review: 0 });

                document.getElementById('newsCountTotal').textContent = rows.length.toLocaleString('id-ID');
                document.getElementById('newsCountPublished').textContent = counts.published.toLocaleString('id-ID');
                document.getElementById('newsCountDraft').textContent = counts.draft.toLocaleString('id-ID');
                document.getElementById('newsCountReview').textContent = counts.review.toLocaleString('id-ID');
            }

            function setFeedback(message) {
                feedback.textContent = message;
            }

            function refreshCategoryOptions() {
                const selectedValue = categoryFilter.value;
                const filterValues = new Set();
                const defaultOption = document.createElement('option');
                defaultOption.value = 'all';
                defaultOption.textContent = 'Semua Kategori / Game';

                tableBody.querySelectorAll('[data-news-row]').forEach(function (row) {
                    filterValues.add(row.dataset.category);
                    filterValues.add(row.dataset.game);
                });

                categoryFilter.replaceChildren(defaultOption);
                Array.from(filterValues)
                    .sort(function (firstValue, secondValue) {
                        return firstValue.localeCompare(secondValue, 'id-ID');
                    })
                    .forEach(function (value) {
                        const option = document.createElement('option');
                        option.value = value;
                        option.textContent = value;
                        categoryFilter.appendChild(option);
                    });

                categoryFilter.value = filterValues.has(selectedValue) ? selectedValue : 'all';
            }

            function closeSelection(modal) {
                modal.close();
                selectedRow = null;
            }

            refreshCategoryOptions();
            searchInput.addEventListener('input', applyFilters);
            categoryFilter.addEventListener('change', applyFilters);
            statusFilter.addEventListener('change', applyFilters);

            tableBody.addEventListener('click', function (event) {
                const target = event.target;
                if (!(target instanceof Element)) {
                    return;
                }

                const row = target.closest('[data-news-row]');
                if (!row) {
                    return;
                }

                const viewButton = target.closest('[data-view-news]');
                const editButton = target.closest('[data-edit-news]');
                const deleteButton = target.closest('[data-delete-news]');

                if (viewButton) {
                    document.getElementById('viewNewsTitle').textContent = row.dataset.title;
                    document.getElementById('viewNewsImage').src = row.dataset.thumbnail;
                    document.getElementById('viewNewsImage').alt = row.dataset.title;
                    document.getElementById('viewNewsCategory').textContent = row.dataset.category;
                    document.getElementById('viewNewsGame').textContent = row.dataset.game;
                    document.getElementById('viewNewsStatus').textContent = row.dataset.statusLabel;
                    document.getElementById('viewNewsSummary').textContent = row.dataset.summary;
                    document.getElementById('viewNewsAuthor').textContent = row.dataset.author;
                    document.getElementById('viewNewsDate').textContent = row.dataset.created;
                    viewModal.showModal();
                }

                if (editButton) {
                    selectedRow = row;
                    document.getElementById('editNewsHeadline').value = row.dataset.title;
                    document.getElementById('editNewsCategory').value = row.dataset.category;
                    document.getElementById('editNewsGame').value = row.dataset.game;
                    document.getElementById('editNewsAuthor').value = row.dataset.author;
                    document.getElementById('editNewsStatus').value = row.dataset.status;
                    document.getElementById('editNewsSummary').value = row.dataset.summary;
                    editModal.showModal();
                }

                if (deleteButton) {
                    selectedRow = row;
                    document.getElementById('deleteNewsHeadline').textContent = row.dataset.title;
                    deleteModal.showModal();
                }
            });

            editForm.addEventListener('submit', function (event) {
                event.preventDefault();

                if (!selectedRow) {
                    closeSelection(editModal);
                    return;
                }

                const formData = new FormData(editForm);
                const title = formData.get('title').trim();
                const category = formData.get('category');
                const game = formData.get('game').trim();
                const author = formData.get('author').trim();
                const status = formData.get('status');
                const summary = formData.get('summary').trim();
                const previousTitle = selectedRow.dataset.title;
                const statusLabels = {
                    published: 'Published',
                    draft: 'Draft',
                    review: 'Menunggu Review',
                };

                const requiredFields = [
                    { input: document.getElementById('editNewsHeadline'), value: title },
                    { input: document.getElementById('editNewsGame'), value: game },
                    { input: document.getElementById('editNewsAuthor'), value: author },
                    { input: document.getElementById('editNewsSummary'), value: summary },
                ];
                const emptyField = requiredFields.find(function (field) {
                    return field.value === '';
                });

                if (emptyField) {
                    setFeedback('Judul, game, penulis, dan ringkasan wajib diisi.');
                    emptyField.input.focus();
                    return;
                }

                selectedRow.dataset.title = title;
                selectedRow.dataset.search = title.toLocaleLowerCase('id-ID');
                selectedRow.dataset.category = category;
                selectedRow.dataset.game = game;
                selectedRow.dataset.author = author;
                selectedRow.dataset.status = status;
                selectedRow.dataset.statusLabel = statusLabels[status];
                selectedRow.dataset.summary = summary;
                selectedRow.querySelector('[data-news-title]').textContent = title;
                selectedRow.querySelector('[data-news-summary]').textContent = summary;
                selectedRow.querySelector('[data-news-category]').textContent = category;
                selectedRow.querySelector('[data-news-game]').textContent = game;
                selectedRow.querySelector('[data-news-author]').textContent = author;

                const statusBadge = selectedRow.querySelector('[data-news-status]');
                statusBadge.className = 'admin-news__status admin-news__status--' + status;
                statusBadge.textContent = statusLabels[status];

                closeSelection(editModal);
                updateStatistics();
                refreshCategoryOptions();
                applyFilters();
                setFeedback('Berita "' + previousTitle + '" berhasil diperbarui (simulasi).');
            });

            document.querySelector('[data-close-view]').addEventListener('click', function () {
                closeSelection(viewModal);
            });

            document.querySelector('[data-close-edit]').addEventListener('click', function () {
                closeSelection(editModal);
            });

            document.querySelector('[data-close-delete]').addEventListener('click', function () {
                closeSelection(deleteModal);
            });

            document.getElementById('confirmDeleteNews').addEventListener('click', function () {
                if (!selectedRow) {
                    closeSelection(deleteModal);
                    return;
                }

                const title = selectedRow.dataset.title;
                selectedRow.remove();
                closeSelection(deleteModal);
                updateStatistics();
                refreshCategoryOptions();
                applyFilters();
                setFeedback('Berita "' + title + '" dihapus dari daftar contoh.');
            });

            [viewModal, editModal, deleteModal].forEach(function (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeSelection(modal);
                    }
                });
            });

            document.querySelectorAll('.admin-news__thumbnail img').forEach(function (image) {
                image.addEventListener('error', function () {
                    image.hidden = true;
                });
            });

            document.getElementById('viewNewsImage').addEventListener('error', function (event) {
                event.currentTarget.hidden = true;
            });

            viewModal.addEventListener('close', function () {
                document.getElementById('viewNewsImage').hidden = false;
            });

            applyFilters();
            updateStatistics();
        });
    </script>
@endsection