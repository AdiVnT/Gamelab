@extends('layouts.app')

@section('content')
  
    <style>
        .game-home {
            width: min(100%, 980px);
            margin: 0 auto;
            padding: 32px 0 40px;
        }

        .game-home__content {
            width: 100%;
            min-width: 0;
        }

        .game-home__header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .game-home__eyebrow {
            margin-bottom: 8px;
            color: var(--game-accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .game-home__header h1 {
            margin: 0;
            color: var(--game-text);
            font-size: clamp(2rem, 2.5vw, 2.7rem);
            line-height: 1.12;
            letter-spacing: -0.05em;
        }

        .game-home__subtitle {
            max-width: 430px;
            margin: 0;
            color: var(--game-muted);
            font-size: 0.95rem;
            line-height: 1.7;
            text-align: right;
        }

        .game-feed {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .game-post {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 22px;
            padding: 22px 22px 18px;
            box-shadow: var(--game-shadow-soft);
        }

        .game-post__header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .game-post__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
            color: var(--game-bg);
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .game-post__meta {
            display: flex;
            flex: 1;
            flex-direction: column;
            min-width: 0;
        }

        .game-post__user-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .game-post__user-row h2 {
            margin: 0;
            font-size: 1.06rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--game-text);
        }

        .game-post__community {
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 700;
        }

        .game-post__meta p {
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 0.77rem;
        }

        .game-post__body {
            color: var(--game-text-soft);
            font-size: 0.98rem;
            line-height: 1.8;
        }

        .game-post__body p {
            margin-bottom: 0;
        }

        .game-post__media {
            width: 100%;
            margin-top: 16px;
            overflow: hidden;
            border: 1px solid var(--game-border);
            border-radius: 18px;
            background: var(--game-surface-soft);
        }

        .game-post__media img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .game-post__stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--game-border);
        }

        button.game-post__action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 8px 12px;
            color: var(--game-muted);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 11px;
            font: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: none;
            transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
        }

        button.game-post__action:hover {
            color: var(--game-text);
            background: var(--game-surface-soft);
            border-color: var(--game-accent);
            transform: translateY(-1px);
            box-shadow: none;
        }

        button.game-post__action.is-liked,
        button.game-post__action.is-liked:hover {
            color: var(--game-red);
            background: rgba(255, 77, 77, 0.1);
            border-color: rgba(255, 77, 77, 0.28);
            box-shadow: none;
        }

        .game-post__action-count {
            color: inherit;
            font-variant-numeric: tabular-nums;
        }

        .game-post__comments {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--game-border);
        }

        .game-post__comments[hidden] {
            display: none;
        }

        .game-post__comments-title {
            margin: 0 0 12px;
            color: var(--game-text);
            font-size: 0.92rem;
            font-weight: 800;
        }

        .game-post__comment-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 14px;
        }

        .game-post__comment {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px 12px;
            color: var(--game-text-soft);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 11px;
            font-size: 0.88rem;
            line-height: 1.55;
        }

        .game-post__comment strong {
            color: var(--game-text);
            font-size: 0.82rem;
        }

        .game-post__comment-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .game-post__comment-input {
            flex: 1;
            min-width: 0;
            min-height: 42px;
            padding: 0 12px;
            color: var(--game-text);
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 11px;
            font: inherit;
            font-size: 0.88rem;
        }

        .game-post__comment-input::placeholder {
            color: var(--game-muted-light);
        }

        .game-post__comment-input:focus {
            outline: none;
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        button.game-post__comment-submit {
            min-height: 42px;
            padding: 9px 15px;
            color: var(--game-bg);
            background: var(--game-accent);
            border: 0;
            border-radius: 11px;
            font: inherit;
            font-size: 0.88rem;
            font-weight: 800;
            cursor: pointer;
        }

        button.game-post__comment-submit:hover {
            background: #ffe45c;
            box-shadow: none;
        }

        @media (max-width: 960px) {
            .game-home {
                width: 100%;
                padding: 24px 0 30px;
            }
        }

        @media (max-width: 640px) {
            .game-home__header {
                flex-direction: column;
                align-items: flex-start;
            }

            .game-home__subtitle {
                text-align: left;
            }

            .game-post {
                padding: 18px 16px 16px;
            }

            button.game-post__action {
                flex: 1;
            }

            .game-post__comment-form {
                align-items: stretch;
            }

            .game-post__comment-submit {
                flex: 0 0 auto;
            }
        }
    </style>

    <div class="game-home">
        <div class="game-home__content">
            <header class="game-home__header">
                <div>
                    <p class="game-home__eyebrow">GameLab</p>
                    <h1>Beranda</h1>
                </div>
                <p class="game-home__subtitle">Temukan komunitas, postingan, dan berita gaming terbaru.</p>
            </header>

            <section class="game-feed" id="gameFeed" data-post-feed="all" aria-label="Daftar postingan">
                @foreach ($homePosts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </section>
        </div>
    </div>

    
@endsection
