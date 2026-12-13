@props([
    'post' => null,
    'postId' => null,
    'userName' => null,
    'userAvatar' => null,
    'ownerUsername' => null,
    'communityName' => null,
    'createdAt' => null,
    'content' => null,
    'image' => null,
    'likes' => null,
    'comments' => null,
    'isOwner' => null,
])


@php

    $userName = $userName ?? data_get($post, 'user.username', 'Player');
    $userAvatar = $userAvatar ?? data_get($post, 'user.avatar');
    $ownerUsername = $ownerUsername ?? $userName;
    $communityName = $communityName ?? data_get($post, 'group.name', 'GameLLab');

    
$rawCreatedAt = $createdAt ?? data_get($post, 'created_at');

if ($rawCreatedAt instanceof \DateTimeInterface) {
    $createdAt = \Illuminate\Support\Carbon::instance($rawCreatedAt)->diffForHumans();
} elseif (
    is_string($rawCreatedAt) &&
    preg_match('/^\d{4}-\d{2}-\d{2}/', $rawCreatedAt)
) {
    $createdAt = \Illuminate\Support\Carbon::parse($rawCreatedAt)->diffForHumans();
} else {
    $createdAt = $rawCreatedAt ?: 'Baru saja';
}


    $content = $content ?? data_get($post, 'content', '');
    $image = $image ?? data_get($post, 'image');
    $likes = $likes ?? data_get($post, 'likes_count', 0);
    $comments = collect($comments ?? data_get($post, 'comments', []));

$isLiked = false;

if (auth()->check() && is_object($post) && method_exists($post, 'likes')) {
    $isLiked = $post->likes()
        ->where('id_users', auth()->id())
        ->exists();
}

    if ($isOwner === null) {
        $postUserId = data_get($post, 'id_users');
        $isOwner = auth()->check()
            && $postUserId !== null
            && (string) $postUserId === (string) auth()->id();
    }

    $postId = $postId ?? data_get($post, 'id_group_posts', uniqid('post-', true));
    $postCardId = 'gll-post-' . $postId;
    $avatarInitial = mb_strtoupper(mb_substr(trim($userName) ?: 'P', 0, 1));
@endphp

@once
    <style>
        .gll-post-card {
            --post-yellow: #FFD21F;
            --post-muted: #9B9B9B;
            box-sizing: border-box;
            width: 100%;
            overflow: hidden;
            color: #F7F7F7;
            background: #181818;
            border: 1px solid #2A2A2A;
            border-radius: 16px;
            font-family: inherit;
        }

        .gll-post-card *,
        .gll-post-card *::before,
        .gll-post-card *::after {
            box-sizing: border-box;
        }

        .gll-post-card [hidden] {
            display: none !important;
        }

        .gll-post-card__main {
            padding: 20px;
        }

        .gll-post-card__header,
        .gll-post-card__identity,
        .gll-post-card__actions,
        .gll-post-card__action {
            display: flex;
            align-items: center;
        }

        .gll-post-card__header {
            justify-content: space-between;
            gap: 12px;
        }

        .gll-post-card__identity {
            min-width: 0;
            gap: 12px;
        }

        .gll-post-card__avatar {
            display: grid;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            place-items: center;
            overflow: hidden;
            color: #181818;
            background: var(--post-yellow);
            border-radius: 50%;
            font-size: 17px;
            font-weight: 800;
        }

        .gll-post-card__avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gll-post-card__user-details {
            min-width: 0;
        }

        .gll-post-card__user,
        .gll-post-card__community,
        .gll-post-card__time {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .gll-post-card__user {
            margin: 0;
            color: #FFF;
            font-size: 15px;
            font-weight: 700;
        }

        .gll-post-card__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            margin-top: 3px;
            color: var(--post-muted);
            font-size: 12px;
        }

        .gll-post-card__community {
            color: var(--post-yellow);
            font-weight: 600;
        }

        .gll-post-card__separator {
            color: #666;
        }

        .gll-post-card__time {
            max-width: 150px;
        }

        .gll-post-card__content {
            margin: 18px 0;
            color: #E8E8E8;
            font-size: 15px;
            line-height: 1.65;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .gll-post-card__image {
            display: block;
            width: 100%;
            max-height: 480px;
            margin: 0 0 16px;
            object-fit: cover;
            border: 1px solid #2A2A2A;
            border-radius: 12px;
        }

        .gll-post-card__actions {
            gap: 20px;
            padding-top: 14px;
            border-top: 1px solid #2A2A2A;
        }

        .gll-post-card__action {
            gap: 7px;
            padding: 4px 0;
            color: #A7A7A7;
            background: transparent;
            border: 0;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            transition: color .16s ease;
        }

        .gll-post-card__action:hover,
        .gll-post-card__action[aria-pressed="true"] {
            color: var(--post-yellow);
        }

        .gll-post-card__action svg {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
        }

        .gll-post-card__like-icon {
            font-size: 19px;
            line-height: 1;
        }

        .gll-post-card__owner-actions {
            display: flex;
            gap: 6px;
        }

        .gll-post-card__owner-button {
            padding: 7px 9px;
            color: var(--post-muted);
            background: transparent;
            border: 1px solid #303030;
            border-radius: 8px;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
        }

        .gll-post-card__owner-button:hover {
            color: var(--post-yellow);
            border-color: var(--post-yellow);
        }

        .gll-post-card__owner-button--delete:hover {
            color: #FF7777;
            border-color: #FF7777;
        }

        .gll-post-card__comments {
            padding: 16px 20px 20px;
            background: #141414;
            border-top: 1px solid #2A2A2A;
        }

        .gll-post-card__comment-list {
            display: grid;
            gap: 13px;
            margin-bottom: 16px;
        }

        .gll-post-card__comment {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            color: #D7D7D7;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .gll-post-card__comment-delete {
            flex: 0 0 auto;
            margin-left: auto;
            padding: 2px 0 2px 8px;
            color: #888;
            background: transparent;
            border: 0;
            cursor: pointer;
            font: inherit;
            font-size: 11px;
        }

        .gll-post-card__comment-delete:hover {
            color: #FF7777;
        }

        .gll-post-card__comment strong {
            margin-right: 5px;
            color: #FFF;
        }

        .gll-post-card__empty-comments {
            margin: 0 0 14px;
            color: var(--post-muted);
            font-size: 13px;
        }

        .gll-post-card__comment-form,
        .gll-post-card__edit-form {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .gll-post-card__input,
        .gll-post-card__edit-input {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            color: #F5F5F5;
            background: #1D1D1D;
            border: 1px solid #363636;
            border-radius: 10px;
            outline: none;
            font: inherit;
            font-size: 13px;
        }

        .gll-post-card__input:focus,
        .gll-post-card__edit-input:focus {
            border-color: var(--post-yellow);
        }

        .gll-post-card__send,
        .gll-post-card__edit-save {
            flex: 0 0 auto;
            padding: 10px 14px;
            color: #181818;
            background: var(--post-yellow);
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
        }

        .gll-post-card__edit-form {
            flex-wrap: wrap;
            margin: -4px 0 18px;
        }

        .gll-post-card__edit-input {
            min-height: 90px;
            resize: vertical;
        }

        .gll-post-card__edit-controls {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .gll-post-card__edit-cancel {
            padding: 9px 12px;
            color: #CCC;
            background: transparent;
            border: 1px solid #363636;
            border-radius: 9px;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
        }

        @media (max-width: 520px) {
            .gll-post-card__main {
                padding: 16px;
            }

            .gll-post-card__comments {
                padding: 14px 16px 16px;
            }

            .gll-post-card__actions {
                gap: 16px;
            }

            .gll-post-card__action {
                font-size: 12px;
            }

            .gll-post-card__owner-button {
                padding: 6px 7px;
                font-size: 11px;
            }
        }
    </style>


<script>
// =====================================
// 1. EVENT KLIK: KOMENTAR DAN EDIT POST
// =====================================
document.addEventListener('click', function(event) {
    const button = event.target.closest('[data-post-action]');

    if (!button) return;

    const card = button.closest('[data-post-card]');

    if (!card) return;

    const action = button.dataset.postAction;

    // Membuka komentar
    if (action === 'comments') {
        const panel = card.querySelector('[data-comments-panel]');
        const isOpen = button.getAttribute('aria-expanded') === 'true';

        panel.hidden = isOpen;
        button.setAttribute('aria-expanded', String(!isOpen));
    }

    // Membuka form edit
    if (action === 'edit') {
        const form = card.querySelector('[data-edit-form]');
        const content = card.querySelector('[data-post-content]');
        const input = card.querySelector('[data-edit-input]');

        input.value = content.textContent.trim();

        form.hidden = false;
        content.hidden = true;

        input.focus();
    }

    // Membatalkan edit
    if (action === 'cancel-edit') {
        const form = card.querySelector('[data-edit-form]');
        const content = card.querySelector('[data-post-content]');

        form.hidden = true;
        content.hidden = false;
    }
});



// =====================================
// LIKE / UNLIKE TANPA REFRESH HALAMAN
// =====================================
document.addEventListener('submit', async function(event) {
    const form = event.target.closest('.like-form');

    if (!form) return;

    event.preventDefault();

    const button = form.querySelector('button[type="submit"]');
    const icon = button.querySelector('.gll-post-card__like-icon');
    const spans = button.querySelectorAll('span');

    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal memproses Like.');
        }

        const data = await response.json();

        // Perbarui tampilan Like
        icon.textContent = data.liked ? '♥' : '♡';
        spans[1].textContent = data.liked ? 'Unlike' : 'Like';
        spans[2].textContent = `(${data.likes_count})`;

        // Perbarui status tombol
        button.setAttribute(
            'aria-pressed',
            data.liked ? 'true' : 'false'
        );

    } catch (error) {
        alert('Terjadi kesalahan saat memproses Like. Silakan coba lagi.');
        console.error(error);
    } finally {
        button.disabled = false;
    }
});

</script>

@endonce

<article
    {{ $attributes->merge(['class' => 'gll-post-card']) }}
    id="{{ $postCardId }}"
    data-post-card
    data-post-id="{{ $postId }}"
    data-owner-username="{{ $ownerUsername }}"
    data-community="{{ $communityName }}"
   data-current-user="{{ auth()->user()->username ?? 'Anda' }}"
>
    <div class="gll-post-card__main">
        <header class="gll-post-card__header">
            <div class="gll-post-card__identity">
                <div class="gll-post-card__avatar" aria-hidden="true">
                    @if ($userAvatar)
                       <img src="{{ asset('storage/' . $userAvatar) }}" alt="">
                    @else
                        {{ $avatarInitial }}
                    @endif
                </div>
                <div class="gll-post-card__user-details">
                    <p class="gll-post-card__user">{{ $userName }}</p>
                    <div class="gll-post-card__meta">
                        <span class="gll-post-card__community">{{ $communityName }}</span>
                        <span class="gll-post-card__separator" aria-hidden="true">&middot;</span>
                        <time class="gll-post-card__time">{{ $createdAt }}</time>
                    </div>
                </div>
            </div>

           <div class="gll-post-card__owner-actions" @if (! $isOwner) hidden @endif>

    <button
        class="gll-post-card__owner-button"
        type="button"
        data-post-action="edit"
    >
        Edit
    </button>

    <form
        action="{{ route('posts.destroy', $post->id_group_posts) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menghapus postingan ini?')"
    >
        @csrf
        @method('DELETE')

        <button
            class="gll-post-card__owner-button gll-post-card__owner-button--delete"
            type="submit"
        >
            Hapus
        </button>
    </form>

</div>
        </header>

      <form
    class="gll-post-card__edit-form"
    data-edit-form
    action="{{ route('posts.update', $post->id_group_posts) }}"
    method="POST"
    hidden
>
    @csrf
    @method('PUT')

    <textarea
        class="gll-post-card__edit-input"
        name="content"
        data-edit-input
        aria-label="Edit isi postingan"
        required
    >{{ $content }}</textarea>

    <div class="gll-post-card__edit-controls">
        <button
            class="gll-post-card__edit-cancel"
            type="button"
            data-post-action="cancel-edit"
        >
            Batal
        </button>

        <button class="gll-post-card__edit-save" type="submit">
            Simpan
        </button>
    </div>
</form>

        <p class="gll-post-card__content" data-post-content>{{ $content }}</p>

        @if ($image)
            <img class="gll-post-card__image"
     src="{{ asset('storage/' . $image) }}"
     alt="Gambar postingan">
        @endif

        <div class="gll-post-card__actions">
          <form class="like-form" action="{{ route('posts.like', $post->id_group_posts) }}" method="POST">
    @csrf

    <button class="gll-post-card__action"
            type="submit"
            aria-pressed="{{ $isLiked ? 'true' : 'false' }}">

        <span class="gll-post-card__like-icon">
            {{ $isLiked ? '♥' : '♡' }}
        </span>

        <span>{{ $isLiked ? 'Unlike' : 'Like' }}</span>

        <span>({{ $likes }})</span>
    </button>
</form>
            <button class="gll-post-card__action" type="button" data-post-action="comments" aria-expanded="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H6l-3 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z"/><path d="M8 11h8M8 14h5"/></svg>
                <span>Komentar</span>
                <span>(<span data-comment-count>{{ $comments->count() }}</span>)</span>
            </button>
        </div>
    </div>

    <section class="gll-post-card__comments" data-comments-panel hidden aria-label="Komentar postingan">
        <div class="gll-post-card__comment-list" data-comment-list>
            @forelse ($comments as $comment)
    <div class="gll-post-card__comment">

        <strong>
            {{ data_get($comment, 'user.username', 'Player') }}

            @if (auth()->check() && $comment->id_users == auth()->id())
                (Kamu)
            @endif
        </strong>

        <span>{{ $comment->comment }}</span>

        @if (auth()->check() && $comment->id_users == auth()->id())
            <form action="{{ route('comments.destroy', $comment->id_post_comments) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus komentar ini?')">

                @csrf
                @method('DELETE')

                <button class="gll-post-card__comment-delete" type="submit">
                    Hapus
                </button>
            </form>
        @endif

    </div>
@empty
    <p class="gll-post-card__empty-comments">
        Belum ada komentar. Jadilah yang pertama berkomentar!
    </p>
@endforelse
        </div>

        @if (auth()->check())
    <form class="gll-post-card__comment-form"
          action="{{ route('posts.comment', $post->id_group_posts) }}"
          method="POST">

        @csrf

        <input
            class="gll-post-card__input"
            type="text"
            name="comment"
            placeholder="Tulis komentar..."
            maxlength="500"
            required
        >

        <button class="gll-post-card__send" type="submit">
            Kirim
        </button>

    </form>
@else
    <p>Silakan login untuk memberikan komentar.</p>
@endif
           
    </section>
</article>
