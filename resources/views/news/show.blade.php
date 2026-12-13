@extends('layouts.app')

@section('content')
    <style>
        .news-detail-page {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .news-detail-card {
    background: var(--game-surface);
    border: 1px solid var(--game-border);
    border-radius: 24px;
    box-shadow: var(--game-shadow-soft);
    overflow: hidden;
    min-width: 0;
}

        .news-detail-head {
            padding: 26px 26px 12px;
        }

        .news-detail-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            text-decoration: none;
            color: var(--game-accent);
            font-weight: 800;
        }

        .news-detail-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .news-detail-title {
            margin: 16px 0 10px;
            font-size: clamp(2rem, 3vw, 3rem);
            line-height: 1.15;
            letter-spacing: -0.06em;
            color: var(--game-text);
        }

        .news-detail-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            color: var(--game-muted);
            font-size: 0.9rem;
            font-weight: 700;
        }

        .news-detail-thumb {
            padding: 0 26px 18px;
        }

        .news-detail-thumb img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 20px;
            border: 1px solid var(--game-border);
        }

        .news-detail-body {
    padding: 0 26px 26px;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

.news-detail-body p {
    margin: 0 0 18px;
    color: var(--game-text-soft);
    line-height: 1.9;
    font-size: 1.02rem;

    /* Mencegah teks panjang menembus kartu */
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
    white-space: pre-wrap;
    box-sizing: border-box;
}

        .news-detail-body h2 {
            margin: 28px 0 14px;
            color: var(--game-text);
            font-size: 1.5rem;
            letter-spacing: -0.04em;
        }

        .news-quote {
            margin: 22px 0 26px;
            padding: 16px 18px;
            background: var(--game-surface-soft);
            border-left: 4px solid var(--game-accent);
            border-radius: 16px;
            color: var(--game-text);
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.7;
        }

        .related-news {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid var(--game-border);
        }

        .related-news h3 {
            margin: 0 0 18px;
            color: var(--game-text);
            font-size: 1.35rem;
            letter-spacing: -0.04em;
        }

        .related-news__grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .related-card {
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 18px;
            padding: 14px;
        }

        .related-card__badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: flex-start;
            padding: 5px 8px;
            border-radius: 999px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .related-card h4 {
            margin: 0;
            color: var(--game-text);
            font-size: 1rem;
            line-height: 1.4;
            letter-spacing: -0.03em;
        }

        .related-card__meta {
            color: var(--game-muted);
            font-size: 0.75rem;
            font-weight: 700;
        }

        .related-card__link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: auto;
            border: 0;
            border-radius: 10px;
            background: var(--game-accent);
            color: var(--game-bg);
            text-decoration: none;
            font-weight: 800;
            padding: 9px 12px;
        }

        @media (max-width: 720px) {
            .news-detail-page {
                padding-top: 18px;
            }

            .news-detail-head,
            .news-detail-thumb,
            .news-detail-body {
                padding-left: 18px;
                padding-right: 18px;
            }

            .related-news__grid {
                grid-template-columns: 1fr;
            }

            .news-detail-title {
                font-size: 2rem;
            }
        }
    </style>

    <div class="news-detail-page">
        <article class="news-detail-card">
            <header class="news-detail-head">
                <a href="/berita" class="news-detail-back">← Kembali ke Berita</a>
                <div class="news-detail-badge">
    {{ $news->game_name ?? 'Gaming' }}
</div>

<h1 class="news-detail-title">
    {{ $news->title }}
</h1>

<div class="news-detail-meta">
    <span>{{ $news->author_name ?? 'Penulis' }}</span>
    <span>•</span>
    <span>{{ \Carbon\Carbon::parse($news->created_at)->diffForHumans() }}</span>
</div>
</header>


            <div class="news-detail-thumb">
    @if ($news->thumbnail)
        <img
            src="{{ asset('storage/' . $news->thumbnail) }}"
            alt="{{ $news->title }}"
        >
    @endif
</div>

          <div class="news-detail-body">

    <p>{!! nl2br(e($news->content)) !!}</p>

    <div class="related-news">
        <h3>Berita Terkait</h3>

        <div class="related-news__grid">
            @forelse ($relatedNews as $item)
                <article class="related-card">

                    <span class="related-card__badge">
                        {{ $item->game_name ?? 'Gaming' }}
                    </span>

                    <h4>{{ $item->title }}</h4>

                    <div class="related-card__meta">
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                    </div>

                    <a
                        href="{{ route('news.show', $item->id_news) }}"
                        class="related-card__link"
                    >
                        Baca
                    </a>

                </article>
            @empty
                <p>Belum ada berita terkait.</p>
            @endforelse
        </div>
    </div>

</div>
        </article>
    </div>
@endsection
