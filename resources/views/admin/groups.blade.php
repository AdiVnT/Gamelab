@extends('layouts.admin')

@section('content')
    

    <style>
        .admin-groups {
            width: min(100%, 1120px);
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .admin-groups__header,
        .admin-groups__toolbar,
        .admin-groups__section-header,
        .admin-groups__identity,
        .admin-groups__actions,
        .admin-groups__modal-actions {
            display: flex;
            align-items: center;
        }

        .admin-groups__header {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .admin-groups__eyebrow {
            margin: 0 0 7px;
            color: var(--game-accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .admin-groups__title {
            margin: 0;
            color: var(--game-text);
            font-size: clamp(2rem, 3vw, 2.65rem);
            line-height: 1.12;
            letter-spacing: -0.05em;
        }

        .admin-groups__subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 0.95rem;
        }

        .admin-groups__back {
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

        .admin-groups__back:hover {
            border-color: var(--game-accent);
            background: var(--game-surface-soft);
            color: var(--game-accent);
        }

        .admin-groups__stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .admin-groups__stat,
        .admin-groups__panel {
            min-width: 0;
            border: 1px solid var(--game-border);
            border-radius: 19px;
            background: var(--game-surface);
            box-shadow: var(--game-shadow-soft);
        }

        .admin-groups__stat {
            padding: 18px;
        }

        .admin-groups__stat-icon {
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

        .admin-groups__stat-label {
            display: block;
            margin-bottom: 12px;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 750;
        }

        .admin-groups__stat-value {
            margin: 0;
            color: var(--game-text);
            font-size: 1.9rem;
            font-weight: 850;
            letter-spacing: -0.05em;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .admin-groups__panel {
            overflow: hidden;
        }

        .admin-groups__panel-head {
            padding: 20px 20px 17px;
            border-bottom: 1px solid var(--game-border);
        }

        .admin-groups__section-header {
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .admin-groups__section-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .admin-groups__section-caption {
            margin: 4px 0 0;
            color: var(--game-muted);
            font-size: 0.78rem;
        }

        .admin-groups__toolbar {
            gap: 12px;
        }

        .admin-groups__search {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .admin-groups__search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--game-muted);
            pointer-events: none;
        }

        .admin-groups__search input,
        .admin-groups__privacy-filter,
        .admin-groups__field input,
        .admin-groups__field select {
            min-height: 44px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface-soft);
            color: var(--game-text);
            font: inherit;
            font-size: 0.84rem;
        }

        .admin-groups__search input {
            width: 100%;
            padding: 0 14px 0 40px;
        }

        .admin-groups__privacy-filter {
            width: min(100%, 190px);
            padding: 0 34px 0 12px;
            cursor: pointer;
        }

        .admin-groups__search input:focus,
        .admin-groups__privacy-filter:focus,
        .admin-groups__field input:focus,
        .admin-groups__field select:focus {
            border-color: var(--game-accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .admin-groups__feedback {
            min-height: 20px;
            margin: 11px 0 0;
            color: var(--game-accent);
            font-size: 0.78rem;
        }

        .admin-groups__table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .admin-groups__table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .admin-groups__table th {
            padding: 13px 12px;
            border-bottom: 1px solid var(--game-border);
            color: var(--game-muted-light);
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .admin-groups__table td {
            padding: 13px 12px;
            border-bottom: 1px solid rgba(42, 42, 42, 0.8);
            color: var(--game-text-soft);
            font-size: 0.78rem;
            vertical-align: middle;
        }

        .admin-groups__table tbody tr:last-child td {
            border-bottom: 0;
        }

        .admin-groups__table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025);
        }

        .admin-groups__table tbody tr[hidden],
        .admin-groups__empty[hidden] {
            display: none !important;
        }

        .admin-groups__identity {
            gap: 10px;
            min-width: 190px;
        }

        .admin-groups__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex: 0 0 auto;
            border: 1px solid rgba(255, 210, 31, 0.2);
            border-radius: 13px;
            background: linear-gradient(135deg, rgba(255, 210, 31, 0.2), rgba(255, 228, 92, 0.08));
            color: var(--game-accent);
            font-size: 0.75rem;
            font-weight: 850;
        }

        .admin-groups__identity-copy {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .admin-groups__name {
            overflow: hidden;
            color: var(--game-text);
            font-size: 0.8rem;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-groups__pending {
            color: #ffe45c;
            font-size: 0.65rem;
            font-weight: 750;
        }

        .admin-groups__member-count,
        .admin-groups__date {
            white-space: nowrap;
        }

        .admin-groups__privacy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 9px;
            border: 1px solid rgba(255, 210, 31, 0.22);
            border-radius: 999px;
            background: rgba(255, 210, 31, 0.1);
            color: var(--game-accent);
            font-size: 0.67rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .admin-groups__privacy--private {
            border-color: var(--game-border);
            background: var(--game-surface-soft);
            color: var(--game-text-soft);
        }

        .admin-groups__actions {
            gap: 6px;
            white-space: nowrap;
        }

        .admin-groups__action {
            min-height: 32px;
            padding: 0 9px;
            border: 1px solid var(--game-border);
            border-radius: 9px;
            background: transparent;
            color: var(--game-text-soft);
            font: inherit;
            font-size: 0.68rem;
            font-weight: 800;
            cursor: pointer;
            transition: border-color 0.18s ease, background 0.18s ease, color 0.18s ease;
        }

        .admin-groups__action--detail:hover,
        .admin-groups__action--edit:hover {
            border-color: var(--game-accent);
            background: rgba(255, 210, 31, 0.1);
            color: var(--game-accent);
        }

        .admin-groups__action--delete {
            color: #ff8585;
        }

        .admin-groups__action--delete:hover {
            border-color: rgba(255, 77, 77, 0.45);
            background: rgba(255, 77, 77, 0.1);
            color: #ff8585;
        }

        .admin-groups__empty {
            padding: 28px 18px;
            color: var(--game-muted);
            font-size: 0.85rem;
            text-align: center;
        }

        .admin-groups__modal {
            width: min(92vw, 500px);
            max-width: 500px;
            max-height: 88vh;
            padding: 0;
            overflow-y: auto;
            border: 1px solid var(--game-border);
            border-radius: 20px;
            background: var(--game-surface);
            color: var(--game-text);
            box-shadow: var(--game-shadow);
        }

        .admin-groups__modal::backdrop {
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(3px);
        }

        .admin-groups__modal-content {
            padding: 23px;
        }

        .admin-groups__modal-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.2rem;
            font-weight: 850;
            letter-spacing: -0.03em;
        }

        .admin-groups__modal-description {
            margin: 8px 0 20px;
            color: var(--game-muted);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        .admin-groups__detail-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
        }

        .admin-groups__detail-item {
            padding: 12px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface-soft);
        }

        .admin-groups__detail-item dt {
            margin-bottom: 5px;
            color: var(--game-muted);
            font-size: 0.68rem;
            font-weight: 750;
            text-transform: uppercase;
        }

        .admin-groups__detail-item dd {
            margin: 0;
            color: var(--game-text);
            font-size: 0.83rem;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .admin-groups__field {
            display: block;
            margin-top: 14px;
        }

        .admin-groups__field span {
            display: block;
            margin-bottom: 7px;
            color: var(--game-text-soft);
            font-size: 0.78rem;
            font-weight: 750;
        }

        .admin-groups__field input,
        .admin-groups__field select {
            width: 100%;
            padding: 0 12px;
        }

        .admin-groups__modal-actions {
            justify-content: flex-end;
            gap: 9px;
            margin-top: 22px;
        }

        .admin-groups__modal-button {
            min-height: 40px;
            padding: 0 15px;
            border: 1px solid var(--game-border);
            border-radius: 11px;
            background: var(--game-surface-soft);
            color: var(--game-text-soft);
            font: inherit;
            font-size: 0.8rem;
            font-weight: 800;
            cursor: pointer;
        }

        .admin-groups__modal-button--primary {
            border-color: var(--game-accent);
            background: var(--game-accent);
            color: var(--game-bg);
        }

        .admin-groups__modal-button--danger {
            border-color: #ff4d4d;
            background: #ff4d4d;
            color: #160909;
        }

        .admin-groups__modal-button:hover {
            filter: brightness(1.08);
        }

        .admin-groups button:focus-visible,
        .admin-groups a:focus-visible,
        .admin-groups select:focus-visible,
        .admin-groups input:focus-visible,
        .admin-groups__modal button:focus-visible,
        .admin-groups__modal input:focus-visible,
        .admin-groups__modal select:focus-visible {
            outline: 2px solid var(--game-accent);
            outline-offset: 3px;
        }

        @media (max-width: 1060px) {
            .admin-groups__stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .admin-groups {
                padding: 18px 0 28px;
            }

            .admin-groups__header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .admin-groups__stats {
                gap: 10px;
                margin-bottom: 14px;
            }

            .admin-groups__stat {
                padding: 14px;
                border-radius: 16px;
            }

            .admin-groups__stat-value {
                font-size: 1.65rem;
            }

            .admin-groups__panel-head {
                padding: 16px 14px 13px;
            }

            .admin-groups__toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .admin-groups__search {
                min-width: 0;
            }

            .admin-groups__privacy-filter {
                width: 100%;
            }

            .admin-groups__table-wrap {
                overflow: visible;
                padding: 12px;
            }

            .admin-groups__table,
            .admin-groups__table tbody {
                display: block;
                width: 100%;
            }

            .admin-groups__table thead {
                display: none;
            }

            .admin-groups__table tbody tr {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 4px 12px;
                margin-bottom: 11px;
                padding: 13px;
                border: 1px solid var(--game-border);
                border-radius: 15px;
                background: var(--game-surface);
            }

            .admin-groups__table tbody tr[data-community-row][hidden] {
                display: none;
            }

            .admin-groups__table tbody tr:last-child {
                margin-bottom: 0;
            }

            .admin-groups__table tbody tr:hover {
                background: var(--game-surface-soft);
            }

            .admin-groups__table td {
                display: flex;
                align-items: center;
                min-width: 0;
                padding: 5px 0;
                border: 0;
                font-size: 0.76rem;
            }

            .admin-groups__table td[data-label]::before {
                content: attr(data-label);
                display: block;
                margin-right: 7px;
                color: var(--game-muted-light);
                font-size: 0.63rem;
                font-weight: 800;
                text-transform: uppercase;
            }

            .admin-groups__table td:nth-child(1) {
                grid-column: 1 / -1;
                grid-row: 1;
            }

            .admin-groups__table td:nth-child(2) {
                grid-column: 1;
                grid-row: 2;
            }

            .admin-groups__table td:nth-child(3) {
                grid-column: 2;
                grid-row: 2;
            }

            .admin-groups__table td:nth-child(4) {
                grid-column: 1;
                grid-row: 3;
            }

            .admin-groups__table td:nth-child(5) {
                grid-column: 2;
                grid-row: 3;
            }

            .admin-groups__table td:nth-child(6) {
                grid-column: 1;
                grid-row: 4;
            }

            .admin-groups__table td:nth-child(7) {
                grid-column: 1 / -1;
                grid-row: 5;
                padding-top: 9px;
                border-top: 1px solid var(--game-border);
            }

            .admin-groups__identity {
                min-width: 0;
            }

            .admin-groups__actions {
                width: 100%;
            }

            .admin-groups__action {
                flex: 1;
            }
        }
    </style>

    <div class="admin-groups">
        <header class="admin-groups__header">
            <div>
                <p class="admin-groups__eyebrow">GameLLab · Administrasi</p>
                <h1 class="admin-groups__title">Kelola Komunitas</h1>
                <p class="admin-groups__subtitle">Tinjau komunitas, pemilik, dan akses publikasi.</p>
            </div>
            <a class="admin-groups__back" href="/admin">← Kembali ke Dashboard</a>
        </header>
<section class="admin-groups__stats" aria-label="Statistik komunitas">

    <article class="admin-groups__stat">
        <span class="admin-groups__stat-icon" aria-hidden="true">◉</span>
        <span class="admin-groups__stat-label">Total Komunitas</span>
        <p class="admin-groups__stat-value" id="groupsCountTotal">
            {{ $statistics['total'] }}
        </p>
    </article>

    <article class="admin-groups__stat">
        <span class="admin-groups__stat-icon" aria-hidden="true">◎</span>
        <span class="admin-groups__stat-label">Komunitas Public</span>
        <p class="admin-groups__stat-value" id="groupsCountPublic">
            {{ $statistics['public'] }}
        </p>
    </article>

    <article class="admin-groups__stat">
        <span class="admin-groups__stat-icon" aria-hidden="true">◌</span>
        <span class="admin-groups__stat-label">Komunitas Private</span>
        <p class="admin-groups__stat-value" id="groupsCountPrivate">
            {{ $statistics['private'] }}
        </p>
    </article>

    <article class="admin-groups__stat">
        <span class="admin-groups__stat-icon" aria-hidden="true">◷</span>
        <span class="admin-groups__stat-label">Menunggu Persetujuan</span>
        <p class="admin-groups__stat-value" id="groupsCountPending">
            {{ $statistics['pending'] }}
        </p>
    </article>

</section>

        <section class="admin-groups__panel" aria-labelledby="groups-list-title">
            <div class="admin-groups__panel-head">
                <header class="admin-groups__section-header">
                    <div>
                        <h2 class="admin-groups__section-title" id="groups-list-title">Daftar Komunitas</h2>
                        <p class="admin-groups__section-caption">Data contoh untuk pengelolaan komunitas GameLLab.</p>
                    </div>
                </header>

                <div class="admin-groups__toolbar">
                    <label class="admin-groups__search">
                        <span class="admin-groups__search-icon" aria-hidden="true">⌕</span>
                        <input id="groupSearch" type="search" placeholder="Cari nama, game, atau pemilik..." autocomplete="off" aria-label="Cari komunitas berdasarkan nama, game, atau pemilik">
                    </label>
                    <select class="admin-groups__privacy-filter" id="groupPrivacyFilter" aria-label="Filter berdasarkan privasi">
                        <option value="all">Semua Privasi</option>
                        <option value="public">Public</option>
                        <option value="private">Private</option>
                    </select>
                </div>
                <p class="admin-groups__feedback" id="groupFeedback" role="status" aria-live="polite"></p>
            </div>

            <div class="admin-groups__table-wrap">
                <table class="admin-groups__table">
                    <thead>
                        <tr>
                            <th scope="col">Komunitas</th>
                            <th scope="col">Game</th>
                            <th scope="col">Pemilik</th>
                            <th scope="col">Anggota</th>
                            <th scope="col">Privasi</th>
                            <th scope="col">Tanggal Dibuat</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                   
<tbody id="groupsTableBody">
    @forelse ($groups as $community)
        @php
            $ownerName = $community->creator?->username ?? 'Tidak diketahui';
            $gameName = $community->game?->name ?? 'Tidak diketahui';
        @endphp

        <tr
            data-community-row
            data-id="{{ $community->id_groups }}"
            data-name="{{ $community->name }}"
            data-game="{{ $gameName }}"
            data-owner="{{ $ownerName }}"
            data-members="{{ $community->approved_members_count }}"
            data-privacy="{{ $community->privacy }}"
            data-status="active"
            data-search="{{ strtolower($community->name . ' ' . $gameName . ' ' . $ownerName) }}"
        >
            <td data-label="Komunitas">
                <div class="admin-groups__identity">
                    <span class="admin-groups__avatar">
                        {{ mb_substr($community->name, 0, 1) }}
                    </span>

                    <span class="admin-groups__identity-copy">
                        <span class="admin-groups__name" data-field="name">
                            {{ $community->name }}
                        </span>
                    </span>
                </div>
            </td>

            <td data-label="Game">
                <span data-field="game">{{ $gameName }}</span>
            </td>

            <td data-label="Pemilik">
                <span data-field="owner">{{ $ownerName }}</span>
            </td>

            <td data-label="Anggota">
                <span class="admin-groups__member-count" data-field="members">
                    {{ number_format($community->approved_members_count, 0, ',', '.') }} anggota
                </span>
            </td>

            <td data-label="Privasi">
                <span class="admin-groups__privacy admin-groups__privacy--{{ $community->privacy }}" data-field="privacy">
                    {{ ucfirst($community->privacy) }}
                </span>
            </td>

            <td data-label="Dibuat">
                <time class="admin-groups__date">
                    {{ $community->created_at?->format('d M Y') ?? '-' }}
                </time>
            </td>

            <td data-label="Aksi">
                <div class="admin-groups__actions">
                    <button
                        class="admin-groups__action admin-groups__action--detail"
                        type="button"
                        data-detail-group
                    >
                        Detail
                    </button>

                    <button
                        class="admin-groups__action admin-groups__action--edit"
                        type="button"
                        disabled
                        title="Fitur edit belum diaktifkan"
                    >
                        Edit
                    </button>

                    <button
                        class="admin-groups__action admin-groups__action--delete"
                        type="button"
                        disabled
                        title="Fitur hapus belum diaktifkan"
                    >
                        Hapus
                    </button>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="admin-groups__empty">
                Belum ada komunitas yang terdaftar.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
                <p class="admin-groups__empty" id="groupsEmptyState" hidden>Tidak ada komunitas yang cocok dengan pencarian atau filter.</p>
            </div>
        </section>
    </div>

    <dialog class="admin-groups__modal" id="groupDetailModal" aria-labelledby="groupDetailTitle">
        <div class="admin-groups__modal-content">
            <h2 class="admin-groups__modal-title" id="groupDetailTitle">Detail Komunitas</h2>
            <p class="admin-groups__modal-description" id="detailGroupName"></p>
            <dl class="admin-groups__detail-list">
                <div class="admin-groups__detail-item"><dt>Game</dt><dd id="detailGroupGame"></dd></div>
                <div class="admin-groups__detail-item"><dt>Pemilik</dt><dd id="detailGroupOwner"></dd></div>
                <div class="admin-groups__detail-item"><dt>Anggota</dt><dd id="detailGroupMembers"></dd></div>
                <div class="admin-groups__detail-item"><dt>Privasi</dt><dd id="detailGroupPrivacy"></dd></div>
                <div class="admin-groups__detail-item"><dt>Tanggal Dibuat</dt><dd id="detailGroupCreated"></dd></div>
                <div class="admin-groups__detail-item"><dt>Status</dt><dd id="detailGroupStatus"></dd></div>
            </dl>
            <div class="admin-groups__modal-actions">
                <button class="admin-groups__modal-button admin-groups__modal-button--primary" type="button" data-modal-close>Tutup</button>
            </div>
        </div>
    </dialog>

    <dialog class="admin-groups__modal" id="editGroupModal" aria-labelledby="editGroupTitle">
        <form class="admin-groups__modal-content" id="editGroupForm">
            <h2 class="admin-groups__modal-title" id="editGroupTitle">Edit Komunitas</h2>
            <p class="admin-groups__modal-description">Perubahan informasi ini hanya disimpan sementara di tampilan.</p>
            <label class="admin-groups__field">
                <span>Nama komunitas</span>
                <input id="editGroupName" name="name" type="text" maxlength="80" required>
            </label>
            <label class="admin-groups__field">
                <span>Game</span>
                <input id="editGroupGame" name="game" type="text" maxlength="60" required>
            </label>
            <label class="admin-groups__field">
                <span>Pemilik komunitas</span>
                <input id="editGroupOwner" name="owner" type="text" maxlength="40" required>
            </label>
            <label class="admin-groups__field">
                <span>Jumlah anggota</span>
                <input id="editGroupMembers" name="members" type="number" min="0" step="1" required>
            </label>
            <label class="admin-groups__field">
                <span>Privasi</span>
                <select id="editGroupPrivacy" name="privacy">
                    <option value="public">Public</option>
                    <option value="private">Private</option>
                </select>
            </label>
            <div class="admin-groups__modal-actions">
                <button class="admin-groups__modal-button" type="button" data-modal-close>Batal</button>
                <button class="admin-groups__modal-button admin-groups__modal-button--primary" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <dialog class="admin-groups__modal" id="deleteGroupModal" aria-labelledby="deleteGroupTitle">
        <div class="admin-groups__modal-content">
            <h2 class="admin-groups__modal-title" id="deleteGroupTitle">Hapus Komunitas?</h2>
            <p class="admin-groups__modal-description">Komunitas <strong id="deleteGroupName"></strong> akan dihapus dari daftar contoh. Tindakan ini hanya simulasi.</p>
            <div class="admin-groups__modal-actions">
                <button class="admin-groups__modal-button" type="button" data-modal-close>Batal</button>
                <button class="admin-groups__modal-button admin-groups__modal-button--danger" type="button" id="confirmDeleteGroup">Ya, Hapus</button>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBody = document.getElementById('groupsTableBody');
            const searchInput = document.getElementById('groupSearch');
            const privacyFilter = document.getElementById('groupPrivacyFilter');
            const emptyState = document.getElementById('groupsEmptyState');
            const feedback = document.getElementById('groupFeedback');
            const detailModal = document.getElementById('groupDetailModal');
            const editModal = document.getElementById('editGroupModal');
            const deleteModal = document.getElementById('deleteGroupModal');
            const editForm = document.getElementById('editGroupForm');
            let selectedRow = null;

            function applyFilters() {
                const searchTerm = searchInput.value.trim().toLowerCase();
                const selectedPrivacy = privacyFilter.value;
                const rows = Array.from(tableBody.querySelectorAll('[data-community-row]'));
                let visibleRows = 0;

                rows.forEach(function (row) {
                    const matchesSearch = row.dataset.search.includes(searchTerm);
                    const matchesPrivacy = selectedPrivacy === 'all' || row.dataset.privacy === selectedPrivacy;
                    const isVisible = matchesSearch && matchesPrivacy;

                    row.hidden = !isVisible;
                    if (isVisible) {
                        visibleRows += 1;
                    }
                });

                emptyState.hidden = visibleRows > 0;
            }

            function updateStatistics() {
                const rows = Array.from(tableBody.querySelectorAll('[data-community-row]'));
                const counts = rows.reduce(function (result, row) {
                    result[row.dataset.privacy] += 1;
                    if (row.dataset.status === 'pending') {
                        result.pending += 1;
                    }

                    return result;
                }, { public: 0, private: 0, pending: 0 });

                document.getElementById('groupsCountTotal').textContent = rows.length.toLocaleString('id-ID');
                document.getElementById('groupsCountPublic').textContent = counts.public.toLocaleString('id-ID');
                document.getElementById('groupsCountPrivate').textContent = counts.private.toLocaleString('id-ID');
                document.getElementById('groupsCountPending').textContent = counts.pending.toLocaleString('id-ID');
            }

            function updateSearchData(row) {
                row.dataset.search = [
                    row.dataset.name,
                    row.dataset.game,
                    row.dataset.owner,
                ].join(' ').toLowerCase();
            }

            function closeModal(modal) {
                modal.close();
                selectedRow = null;
            }

            function showGroupDetails(row) {
                document.getElementById('detailGroupName').textContent = row.dataset.name;
                document.getElementById('detailGroupGame').textContent = row.dataset.game;
                document.getElementById('detailGroupOwner').textContent = row.dataset.owner;
                document.getElementById('detailGroupMembers').textContent = Number(row.dataset.members).toLocaleString('id-ID');
                document.getElementById('detailGroupPrivacy').textContent = row.dataset.privacy.charAt(0).toUpperCase() + row.dataset.privacy.slice(1);
                document.getElementById('detailGroupCreated').textContent = row.querySelector('.admin-groups__date').textContent;
                document.getElementById('detailGroupStatus').textContent = row.dataset.status === 'pending' ? 'Menunggu persetujuan' : 'Aktif';
                detailModal.showModal();
            }

            searchInput.addEventListener('input', applyFilters);
            privacyFilter.addEventListener('change', applyFilters);

            tableBody.addEventListener('click', function (event) {
                const detailButton = event.target.closest('[data-detail-group]');
                const editButton = event.target.closest('[data-edit-group]');
                const deleteButton = event.target.closest('[data-delete-group]');

                if (detailButton) {
                    showGroupDetails(detailButton.closest('[data-community-row]'));
                }

                if (editButton) {
                    selectedRow = editButton.closest('[data-community-row]');
                    document.getElementById('editGroupName').value = selectedRow.dataset.name;
                    document.getElementById('editGroupGame').value = selectedRow.dataset.game;
                    document.getElementById('editGroupOwner').value = selectedRow.dataset.owner;
                    document.getElementById('editGroupMembers').value = selectedRow.dataset.members;
                    document.getElementById('editGroupPrivacy').value = selectedRow.dataset.privacy;
                    editModal.showModal();
                }

                if (deleteButton) {
                    selectedRow = deleteButton.closest('[data-community-row]');
                    document.getElementById('deleteGroupName').textContent = selectedRow.dataset.name;
                    deleteModal.showModal();
                }
            });

            editForm.addEventListener('submit', function (event) {
                event.preventDefault();

                if (!selectedRow) {
                    editModal.close();
                    return;
                }

                const updatedName = document.getElementById('editGroupName').value.trim();
                const updatedGame = document.getElementById('editGroupGame').value.trim();
                const updatedOwner = document.getElementById('editGroupOwner').value.trim();
                const updatedMembers = Number(document.getElementById('editGroupMembers').value);
                const updatedPrivacy = document.getElementById('editGroupPrivacy').value;
                const previousName = selectedRow.dataset.name;

                if (!updatedName || !updatedGame || !updatedOwner) {
                    feedback.textContent = 'Nama komunitas, game, dan pemilik wajib diisi.';
                    document.getElementById('editGroupName').focus();
                    return;
                }

                if (!Number.isInteger(updatedMembers) || updatedMembers < 0) {
                    feedback.textContent = 'Jumlah anggota harus berupa bilangan bulat nol atau lebih.';
                    document.getElementById('editGroupMembers').focus();
                    return;
                }

                selectedRow.dataset.name = updatedName;
                selectedRow.dataset.game = updatedGame;
                selectedRow.dataset.owner = updatedOwner;
                selectedRow.dataset.members = String(updatedMembers);
                selectedRow.dataset.privacy = updatedPrivacy;
                selectedRow.querySelector('[data-field="name"]').textContent = updatedName;
                selectedRow.querySelector('[data-field="game"]').textContent = updatedGame;
                selectedRow.querySelector('[data-field="owner"]').textContent = updatedOwner;
                selectedRow.querySelector('[data-field="members"]').textContent = updatedMembers.toLocaleString('id-ID') + ' anggota';
                selectedRow.querySelector('[data-field="initial"]').textContent = updatedName.charAt(0).toUpperCase();
                selectedRow.querySelector('[data-detail-group]').setAttribute('aria-label', 'Lihat detail ' + updatedName);
                selectedRow.querySelector('[data-edit-group]').setAttribute('aria-label', 'Edit ' + updatedName);
                selectedRow.querySelector('[data-delete-group]').setAttribute('aria-label', 'Hapus ' + updatedName);

                const privacyBadge = selectedRow.querySelector('[data-field="privacy"]');
                privacyBadge.className = 'admin-groups__privacy admin-groups__privacy--' + updatedPrivacy;
                privacyBadge.textContent = updatedPrivacy.charAt(0).toUpperCase() + updatedPrivacy.slice(1);

                updateSearchData(selectedRow);
                closeModal(editModal);
                applyFilters();
                feedback.textContent = 'Informasi ' + previousName + ' berhasil diperbarui (simulasi).';
            });

            document.querySelectorAll('[data-modal-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    closeModal(button.closest('dialog'));
                });
            });

            document.getElementById('confirmDeleteGroup').addEventListener('click', function () {
                if (!selectedRow) {
                    deleteModal.close();
                    return;
                }

                const deletedName = selectedRow.dataset.name;
                selectedRow.remove();
                closeModal(deleteModal);
                updateStatistics();
                applyFilters();
                feedback.textContent = 'Komunitas ' + deletedName + ' dihapus dari daftar contoh.';
            });

            [detailModal, editModal, deleteModal].forEach(function (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeModal(modal);
                    }
                });

                modal.addEventListener('close', function () {
                    selectedRow = null;
                });
            });

            applyFilters();
            updateStatistics();
        });
    </script>
@endsection