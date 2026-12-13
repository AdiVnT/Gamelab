@extends('layouts.app')

@section('content')
    @php
    $communityName = $group->name;
    $communityPosts = collect();
@endphp
    <style>
        .community-page {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .community-shell {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .community-card,
        .community-tabs,
        .composer-card,
        .post-card,
        .composer-modal__panel {
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 24px;
            box-shadow: var(--game-shadow-soft);
        }

        .community-card {
            overflow: hidden;
        }

        .community-cover {
            position: relative;
            height: 220px;
            background: linear-gradient(135deg, #ffd21f, #e5b900);
        }

        .community-cover__image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: 0.9;
        }

        .community-header {
             display: flex;
          align-items: center;
          gap: 18px;
         padding: 22px 28px 22px;
          margin-top: 0;
        }

        .community-avatar {
             flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 90px;
    height: 90px;
    border: 4px solid var(--game-surface);
    border-radius: 22px;
    background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
    color: var(--game-bg);
    font-size: 1.8rem;
    font-weight: 900;
    box-shadow: 0 8px 20px rgba(255, 210, 31, 0.16);
        }

        .community-meta {
            flex: 1;
            min-width: 0;
            padding-bottom: 8px;
        }

        .community-meta__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .community-meta h1 {
            margin: 0;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            line-height: 1.1;
            letter-spacing: -0.05em;
            color: var(--game-text);
        }

        .community-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .community-info {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            color: var(--game-muted);
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .community-desc {
            margin: 0;
            color: var(--game-text-soft);
            font-size: 0.98rem;
            line-height: 1.7;
        }

        .community-join {
            align-self: center;
            border: 0;
            border-radius: 14px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            padding: 12px 22px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .community-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
        }

        .community-tab {
            border: 0;
            background: transparent;
            color: var(--game-muted);
            font-weight: 800;
            padding: 10px 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .community-tab.is-active {
            background: var(--game-accent);
            color: var(--game-bg);
        }

        .composer-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 20px;
        }

        .composer-body {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 0;
        }

        .composer-user-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--game-accent) 0%, #ffe45c 100%);
            color: var(--game-bg);
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .composer-trigger {
            flex: 1;
            min-height: 52px;
            border: 1px solid var(--game-border);
            border-radius: 16px;
            background: var(--game-surface-soft);
            color: var(--game-muted);
            font-weight: 700;
            text-align: left;
            padding: 0 18px;
            cursor: pointer;
        }

        .composer-button {
            border: 0;
            border-radius: 14px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            padding: 12px 18px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(255, 210, 31, 0.14);
        }

        .composer-error {
            display: none;
            margin-top: 6px;
            color: var(--game-red);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .composer-error.is-visible {
            display: block;
        }

        .community-feed {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .post-card {
            padding: 22px 22px 18px;
        }

        .post-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .post-user-avatar {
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

        .post-user-meta {
            flex: 1;
            min-width: 0;
        }

        .post-user-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }

        .post-user-row strong {
            color: var(--game-text);
            font-size: 1.04rem;
            letter-spacing: -0.03em;
        }

        .post-user-row span,
        .post-user-row small,
        .post-user-meta time {
            color: var(--game-muted);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .post-content {
            margin: 0 0 16px;
            color: var(--game-text-soft);
            line-height: 1.8;
            font-size: 0.98rem;
        }

        .post-media {
            margin-bottom: 16px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
        }

        .post-media img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 12px;
        }

        .post-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--game-border);
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--game-border);
            background: var(--game-surface-soft);
            color: var(--game-muted);
            border-radius: 12px;
            padding: 9px 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-button.is-liked {
            background: rgba(255, 77, 77, 0.1);
            border-color: rgba(255, 77, 77, 0.28);
            color: var(--game-red);
        }

        .action-button:hover {
            transform: translateY(-1px);
        }

        button.edit-post-button {
            color: var(--game-bg);
            background: var(--game-accent);
            border: 1px solid var(--game-accent);
            box-shadow: none;
        }

        button.edit-post-button:hover {
            color: var(--game-bg);
            background: #ffe45c;
            border-color: #ffe45c;
        }

        .post-actions__meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
            flex-wrap: wrap;
        }

        .action-counter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 800;
        }

        .comment-thread {
            display: none;
            margin-top: 16px;
            border-top: 1px solid var(--game-border);
            padding-top: 16px;
        }

        .comment-thread.is-open {
            display: block;
        }

      .comment-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 14px;
}

.comment-item {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    background: var(--game-surface-soft);
    border: 1px solid var(--game-border);
    border-radius: 12px;
    padding: 10px 12px;
    color: var(--game-text-soft);
    font-size: 0.9rem;
}

        .comment-item strong {
            color: var(--game-text);
            font-size: 0.8rem;
        }

        .comment-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .comment-form input {
            flex: 1;
            min-height: 42px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 0 12px;
            outline: none;
        }

        .comment-form button {
            border: 0;
            border-radius: 12px;
            background: var(--game-accent);
            color: var(--game-bg);
            font-weight: 800;
            padding: 10px 14px;
            cursor: pointer;
        }

        .composer-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding: 20px;
        }

        .composer-modal.is-open {
            display: flex;
        }

        .composer-modal__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.72);
        }

        .composer-modal__panel {
            position: relative;
            width: min(100%, 560px);
            padding: 20px;
            z-index: 1;
        }

        .composer-modal__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            color: var(--game-text);
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .composer-modal__close {
            border: 0;
            background: transparent;
            color: var(--game-muted);
            font-size: 1.4rem;
            cursor: pointer;
        }

        .composer-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .composer-form textarea {
            width: 100%;
            min-height: 128px;
            resize: vertical;
            border: 1px solid var(--game-border);
            border-radius: 16px;
            background: var(--game-surface);
            color: var(--game-text);
            padding: 14px 16px;
            font: inherit;
        }

        .file-picker {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 1px solid var(--game-border);
            border-radius: 14px;
            padding: 10px 14px;
            background: var(--game-surface-soft);
            color: var(--game-muted);
            font-weight: 700;
        }

        .file-picker input {
            max-width: 180px;
            color: var(--game-muted);
        }

        .image-preview {
            display: none;
            border: 1px solid var(--game-border);
            border-radius: 16px;
            overflow: hidden;
            background: var(--game-surface-soft);
        }

        .image-preview.is-visible {
            display: block;
        }

        .image-preview img {
            display: block;
            width: 100%;
            max-height: 260px;
            object-fit: cover;
        }

        .post-edit-modal[hidden] {
            display: none;
        }

        .post-edit-modal {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .post-edit-modal__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.76);
        }

        .post-edit-modal__panel {
            position: relative;
            width: min(100%, 560px);
            max-height: min(88vh, 760px);
            overflow-y: auto;
            padding: 22px;
            background: var(--game-surface);
            border: 1px solid var(--game-border);
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.55);
        }

        .post-edit-modal__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .post-edit-modal__header h2 {
            margin: 0;
            color: var(--game-text);
            font-size: 1.2rem;
        }

        button.post-edit-modal__close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            padding: 0;
            color: var(--game-muted);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 10px;
            font-size: 1.25rem;
            cursor: pointer;
        }

        button.post-edit-modal__close:hover {
            color: var(--game-text);
            background: var(--game-surface-soft);
            box-shadow: none;
            transform: none;
        }

        .post-edit-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .post-edit-form label {
            color: var(--game-text-soft);
            font-size: 0.88rem;
            font-weight: 700;
        }

        .post-edit-form textarea {
            width: 100%;
            min-height: 150px;
            padding: 12px 14px;
            color: var(--game-text);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 12px;
            font: inherit;
            resize: vertical;
        }

        .post-edit-form textarea:focus {
            outline: none;
            border-color: var(--game-accent);
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .post-edit-form input[type='file'] {
            width: 100%;
            padding: 10px;
            color: var(--game-muted);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 12px;
        }

        .post-edit-preview {
            display: none;
            overflow: hidden;
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            border-radius: 12px;
        }

        .post-edit-preview.is-visible {
            display: block;
        }

        .post-edit-preview img {
            display: block;
            width: 100%;
            max-height: 280px;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .post-edit-error {
            display: none;
            margin: 0;
            color: var(--game-red);
            font-size: 0.84rem;
        }

        .post-edit-error.is-visible {
            display: block;
        }

        .post-edit-form__actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 4px;
        }

        .post-edit-form__actions button {
            min-height: 42px;
            padding: 10px 16px;
            border-radius: 11px;
            font: inherit;
            font-size: 0.88rem;
            font-weight: 800;
            cursor: pointer;
        }

        button.post-edit-cancel {
            color: var(--game-text);
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
        }

        button.post-edit-save {
            color: var(--game-bg);
            background: var(--game-accent);
            border: 1px solid var(--game-accent);
        }

        button.post-edit-save:hover {
            background: #ffe45c;
            border-color: #ffe45c;
        }

        button.post-edit-cancel:hover {
            color: var(--game-text);
            background: #2a2a2a;
            box-shadow: none;
            transform: none;
        }

        .post-edit-status {
            display: none;
            margin: 14px 0 0;
            padding: 10px 12px;
            color: var(--game-success);
            background: rgba(53, 208, 127, 0.12);
            border: 1px solid rgba(53, 208, 127, 0.28);
            border-radius: 11px;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .post-edit-status.is-visible {
            display: block;
        }

        .composer-form__actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .secondary-button,
        .primary-button {
            border: 0;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            padding: 10px 16px;
        }

        .secondary-button {
            background: var(--game-surface-soft);
            border: 1px solid var(--game-border);
            color: var(--game-text);
        }

        .primary-button {
            background: var(--game-accent);
            color: var(--game-bg);
        }

/* DAFTAR ANGGOTA KOMUNITAS */
.member-section {
    display: none;
    padding: 22px;
    background: var(--game-surface);
    border: 1px solid var(--game-border);
    border-radius: 20px;
}

.member-section.is-active {
    display: block;
}

.member-section h2 {
    margin: 0 0 18px;
    color: var(--game-text);
    font-size: 1.25rem;
}

.member-list {
    display: grid;
    gap: 12px;
}

.member-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px;
    background: var(--game-surface-soft);
    border: 1px solid var(--game-border);
    border-radius: 14px;
}

.member-avatar {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 50%;
    background: var(--game-accent);
    color: var(--game-bg);
    font-weight: 800;
}

.member-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.member-info {
    flex: 1;
    min-width: 0;
}

.member-info strong {
    display: block;
    color: var(--game-text);
}

.member-info small {
    color: var(--game-muted);
}

.member-role {
    padding: 6px 10px;
    border-radius: 20px;
    background: rgba(255, 210, 31, 0.12);
    color: var(--game-accent);
    font-size: 0.75rem;
    font-weight: 800;
}

.remove-member-button {
    padding: 7px 11px;
    border: 1px solid rgba(255, 77, 77, 0.3);
    border-radius: 10px;
    background: rgba(255, 77, 77, 0.12);
    color: #ff5c5c;
    font-size: 0.75rem;
    font-weight: 800;
    cursor: pointer;
    transition: 0.2s ease;
}

.remove-member-button:hover {
    background: #ff5c5c;
    color: white;
}



        @media (max-width: 720px) {
            .community-page {
                padding-top: 18px;
            }

            .community-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 0 18px 18px;
                margin-top: -24px;
            }

            .community-avatar {
                width: 90px;
                height: 90px;
                border-width: 4px;
            }

            .community-join {
                width: 100%;
            }

            .composer-card {
                flex-direction: column;
                align-items: stretch;
            }

            .composer-body {
                width: 100%;
            }

            .composer-button {
                width: 100%;
            }

            .comment-form {
                flex-direction: column;
                align-items: stretch;
            }

            .comment-form button {
                width: 100%;
            }

            .post-edit-modal__panel {
                padding: 18px 16px;
            }

            .post-edit-form__actions {
                flex-direction: column-reverse;
            }

            .post-edit-form__actions button {
                width: 100%;
            }
        }
    </style>

    <div class="community-page">
        <div class="community-shell">
            @if (session('success'))
    <div class="post-card">
        {{ session('success') }}
    </div>
@endif

@if (session('info'))
    <div class="post-card">
        {{ session('info') }}
    </div>
@endif
            <section class="community-card" aria-label="Detail komunitas">
                <div class="community-cover">
                  @if ($group->cover_images)
    <img
        class="community-cover__image"
        src="{{ asset('storage/' . $group->cover_images) }}"
        alt="Banner komunitas {{ $group->name }}"
    >
@endif
                </div>

                <div class="community-header">
                  <div class="community-avatar" aria-label="Avatar komunitas">
    {{ strtoupper(substr($group->name, 0, 2)) }}
</div>

                 <div class="community-meta">
    <div class="community-meta__top">
        <h1>{{ $group->name }}</h1>

        <span class="community-badge">
            {{ ucfirst($group->privacy) }}
        </span>
    </div>

    <div class="community-info">
        <span>{{ $group->game?->name ?? 'Gaming' }}</span>
        <span>•</span>
        <span>{{ $group->approved_members_count }} anggota</span>
    </div>

    <p class="community-desc">
        {{ $group->description }}
    </p>
</div>

                   @if (!$membership)
    <form action="{{ route('groups.join', $group->id_groups) }}" method="POST">
        @csrf
        <button type="submit" class="community-join">
            Bergabung
        </button>
    </form>
@elseif ($membership->status === 'pending')
    <button type="button" class="community-join" disabled>
        Menunggu Persetujuan
    </button>
@elseif ($membership->status === 'approved')
    <button type="button" class="community-join" disabled>
        Sudah Bergabung
    </button>
@endif
                </div>
            </section>

           <nav class="community-tabs" aria-label="Tab komunitas">
    <button type="button" class="community-tab is-active"
            data-tab="posts">Postingan</button>

    <button type="button" class="community-tab"
            data-tab="about">Tentang</button>

    <button type="button" class="community-tab"
            data-tab="members">Anggota</button>
</nav>

            <section class="composer-card" aria-label="Composer komunitas">
                <div class="composer-body">
                    <div class="composer-user-avatar" aria-hidden="true">R</div>
                    <button type="button" class="composer-trigger">Bagikan sesuatu di komunitas ini...</button>
                </div>

                <button type="button" class="composer-button">+ Buat Postingan</button>
            </section>

          
{{-- TAB POSTINGAN --}}
<div class="community-feed" id="communityFeed">

    @forelse ($group->posts as $post)
        <x-post-card :post="$post" />
    @empty
        <div class="post-card">
            Belum ada postingan di komunitas ini.
            Jadilah orang pertama yang berbagi!
        </div>
    @endforelse

</div>

{{-- TAB TENTANG --}}
<section class="member-section" data-content="about">
    <h2>Tentang Komunitas</h2>
    <p>{{ $group->description }}</p>
    <p>Game: {{ $group->game?->name ?? 'Gaming' }}</p>
    <p>Privasi: {{ ucfirst($group->privacy) }}</p>
</section>

{{-- TAB ANGGOTA --}}
<section class="member-section" data-content="members">

    <h2>
        Anggota Komunitas ({{ $group->approved_members_count }})
    </h2>
    {{-- PERMINTAAN BERGABUNG --}}
@if (
    $membership &&
    $membership->status === 'approved' &&
    in_array($membership->role, ['owner', 'admin'])
)

    <div style="margin-bottom: 25px;">

        <h3 style="color: var(--game-text); margin-bottom: 15px;">
            Permintaan Bergabung ({{ $pendingMembers->count() }})
        </h3>

        @forelse ($pendingMembers as $pending)

            <div class="member-item" style="margin-bottom: 12px;">

                <div class="member-avatar">
                    @if ($pending->user?->avatar)
                        <img
                            src="{{ asset('storage/' . $pending->user->avatar) }}"
                            alt="Avatar"
                        >
                    @else
                        {{ strtoupper(substr($pending->user?->username ?? 'P', 0, 1)) }}
                    @endif
                </div>

                <div class="member-info">
                    <strong>
                        {{ $pending->user?->username ?? 'Pengguna' }}
                    </strong>

                    <small>Menunggu persetujuan</small>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">

                    {{-- TERIMA --}}
                    <form
                        action="{{ route('groups.approve-member', [
                            'id' => $group->id_groups,
                            'memberId' => $pending->id_group_members
                        ]) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PUT')

                        <button
                            type="submit"
                            class="composer-button"
                        >
                            Terima
                        </button>
                    </form>

                    {{-- TOLAK --}}
                    <form
                        action="{{ route('groups.reject-member', [
                            'id' => $group->id_groups,
                            'memberId' => $pending->id_group_members
                        ]) }}"
                        method="POST"
                        onsubmit="return confirm('Tolak permintaan bergabung ini?');"
                    >
                        @csrf
                        @method('PUT')

                        <button
                            type="submit"
                            class="remove-member-button"
                        >
                            Tolak
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <p style="color: var(--game-muted);">
                Belum ada permintaan bergabung.
            </p>

        @endforelse

    </div>

@endif

    <div class="member-list">

        @forelse ($group->members as $member)

            <div class="member-item">

                <div class="member-avatar">
                    @if ($member->user?->avatar)
                        <img
                            src="{{ asset('storage/' . $member->user->avatar) }}"
                            alt="Avatar"
                        >
                    @else
                        {{ strtoupper(substr($member->user?->username ?? 'P', 0, 1)) }}
                    @endif
                </div>

                <div class="member-info">
                    <strong>
                        {{ $member->user?->username ?? 'Pengguna' }}
                    </strong>

                    <small>
                        {{ ucfirst($member->role) }}
                    </small>
                </div>

            
@if ($membership && $membership->role === 'owner' && $member->role !== 'owner')

    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">

        {{-- Dropdown Role --}}
        <form
            action="{{ route('groups.update-role', [
                'id' => $group->id_groups,
                'memberId' => $member->id_group_members
            ]) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <select
                name="role"
                onchange="this.form.submit()"
                class="member-role"
            >
                <option value="member" {{ $member->role === 'member' ? 'selected' : '' }}>
                    Member
                </option>

                <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
            </select>
        </form>




        {{-- Tombol Keluarkan --}}
        <form
            action="{{ route('groups.remove-member', [
                'id' => $group->id_groups,
                'memberId' => $member->id_group_members
            ]) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin mengeluarkan anggota ini dari komunitas?');"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="remove-member-button">
                Keluarkan
            </button>
        </form>

    </div>

@else

    <span class="member-role">
        {{ ucfirst($member->role) }}
    </span>

@endif


            </div>

        @empty

            <p>Belum ada anggota komunitas.</p>

        @endforelse

    </div>
</section>

{{-- MODAL BUAT POSTINGAN --}}
<div class="composer-modal" id="composerModal" aria-hidden="true">

    <div class="composer-modal__backdrop"></div>

    <div class="composer-modal__panel">

        <div class="composer-modal__header">
            <span>Buat Postingan</span>

            <button type="button" class="composer-modal__close">
                &times;
            </button>
        </div>

        <p>Bagikan sesuatu dengan anggota komunitas {{ $group->name }}.</p>

        <form
            class="composer-form"
            id="composerForm"
            action="{{ route('posts.store', $group->id_groups) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <textarea
                name="content"
                placeholder="Apa yang ingin kamu bagikan?"
                required
            ></textarea>

            <label class="file-picker">
                <span>Pilih gambar</span>
                <input
                    id="composerImageInput"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >
            </label>

            <div class="image-preview" id="imagePreviewWrap">
                <img id="imagePreview" alt="Preview gambar">
            </div>

            <div class="composer-error" id="composerError">
                Tulis isi postingan terlebih dahulu.
            </div>

            <div class="composer-form__actions">
                <button type="button" class="secondary-button js-cancel-post">
                    Batal
                </button>

                <button type="submit" class="primary-button">
                    Posting
                </button>
            </div>
        </form>

    </div>
</div>


         
              
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Pergantian tab komunitas
const tabs = document.querySelectorAll('.community-tab');
const feed = document.getElementById('communityFeed');
const tabContents = document.querySelectorAll('.member-section');

tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {

        const selectedTab = tab.dataset.tab;

        tabs.forEach(function(item) {
            item.classList.remove('is-active');
        });

        tab.classList.add('is-active');

        feed.style.display = selectedTab === 'posts' ? 'flex' : 'none';

        tabContents.forEach(function(content) {
            content.classList.toggle(
                'is-active',
                content.dataset.content === selectedTab
            );
        });
    });
});
        const modal = document.getElementById('composerModal');
        const form = document.getElementById('composerForm');
        const errorBox = document.getElementById('composerError');
        const imageInput = document.getElementById('composerImageInput');
        const imagePreviewWrap = document.getElementById('imagePreviewWrap');
        const imagePreview = document.getElementById('imagePreview');
        const communityName = @json($communityName);
        let imageData = '';

        function resetComposer() {
            form.reset();
            imageData = '';
            imagePreviewWrap.classList.remove('is-visible');
            imagePreview.removeAttribute('src');
            errorBox.classList.remove('is-visible');
            errorBox.textContent = 'Tulis isi postingan terlebih dahulu.';
        }

        function openComposer() {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            form.querySelector('textarea').focus();
        }

        function closeComposer() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            resetComposer();
        }

        document.querySelectorAll('.composer-trigger, .composer-button').forEach(function (button) {
            button.addEventListener('click', openComposer);
        });
        document.querySelectorAll('.composer-modal__close, .js-cancel-post').forEach(function (button) {
            button.addEventListener('click', closeComposer);
        });
        modal.addEventListener('click', function (event) {
            if (event.target === modal || event.target.classList.contains('composer-modal__backdrop')) closeComposer();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) closeComposer();
        });

        imageInput.addEventListener('change', function () {
            const file = imageInput.files && imageInput.files[0];
            imageData = '';
            if (!file) {
                imagePreviewWrap.classList.remove('is-visible');
                imagePreview.removeAttribute('src');
                return;
            }
            if (!file.type.startsWith('image/')) {
                imageInput.value = '';
                errorBox.textContent = 'Pilih file gambar yang valid.';
                errorBox.classList.add('is-visible');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (event) {
                if (typeof event.target.result !== 'string') {
                    errorBox.textContent = 'Gambar tidak dapat dibaca.';
                    errorBox.classList.add('is-visible');
                    return;
                }
                imageData = event.target.result;
                imagePreview.src = imageData;
                imagePreviewWrap.classList.add('is-visible');
                errorBox.classList.remove('is-visible');
            };
            reader.onerror = function () {
                errorBox.textContent = 'Gambar tidak dapat dibaca.';
                errorBox.classList.add('is-visible');
            };
            reader.readAsDataURL(file);
        });

    
    });
</script>
@endsection
