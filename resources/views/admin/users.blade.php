    
@extends('layouts.admin')

@section('content')
   

    <style>
        .admin-users {
            width: min(100%, 1120px);
            margin: 0 auto;
            padding: 28px 0 42px;
        }

        .admin-users__header,
        .admin-users__toolbar,
        .admin-users__section-header,
        .admin-users__identity,
        .admin-users__actions,
        .admin-users__modal-actions {
            display: flex;
            align-items: center;
        }

        .admin-users__header {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .admin-users__eyebrow {
            margin: 0 0 7px;
            color: var(--game-accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .admin-users__title {
            margin: 0;
            color: var(--game-text);
            font-size: clamp(2rem, 3vw, 2.65rem);
            line-height: 1.12;
            letter-spacing: -0.05em;
        }

        .admin-users__subtitle {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 0.95rem;
        }

        .admin-users__back {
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

        .admin-users__back:hover {
            border-color: var(--game-accent);
            background: var(--game-surface-soft);
            color: var(--game-accent);
        }

        .admin-users__stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .admin-users__stat,
        .admin-users__panel {
            min-width: 0;
            border: 1px solid var(--game-border);
            border-radius: 19px;
            background: var(--game-surface);
            box-shadow: var(--game-shadow-soft);
        }

        .admin-users__stat {
            padding: 18px;
        }

        .admin-users__stat-label {
            display: block;
            margin-bottom: 12px;
            color: var(--game-muted);
            font-size: 0.8rem;
            font-weight: 750;
        }

        .admin-users__stat-value {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin: 0;
            color: var(--game-text);
            font-size: 1.9rem;
            font-weight: 850;
            letter-spacing: -0.05em;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .admin-users__stat-icon {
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

        .admin-users__panel {
            overflow: hidden;
        }

        .admin-users__panel-head {
            padding: 20px 20px 17px;
            border-bottom: 1px solid var(--game-border);
        }

        .admin-users__section-header {
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .admin-users__section-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .admin-users__section-caption {
            margin: 4px 0 0;
            color: var(--game-muted);
            font-size: 0.78rem;
        }

        .admin-users__toolbar {
            gap: 12px;
        }

        .admin-users__search {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .admin-users__search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--game-muted);
            pointer-events: none;
        }

        .admin-users__search input,
        .admin-users__role-filter,
        .admin-users__role-select {
            min-height: 44px;
            border: 1px solid var(--game-border);
            border-radius: 12px;
            background: var(--game-surface-soft);
            color: var(--game-text);
            font: inherit;
            font-size: 0.84rem;
        }

        .admin-users__search input {
            width: 100%;
            padding: 0 14px 0 40px;
        }

        .admin-users__role-filter {
            width: min(100%, 190px);
            padding: 0 34px 0 12px;
            cursor: pointer;
        }

        .admin-users__search input:focus,
        .admin-users__role-filter:focus,
        .admin-users__role-select:focus {
            border-color: var(--game-accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 210, 31, 0.12);
        }

        .admin-users__feedback {
            min-height: 20px;
            margin: 11px 0 0;
            color: var(--game-accent);
            font-size: 0.78rem;
        }

        .admin-users__table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .admin-users__table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .admin-users__table th {
            padding: 13px 15px;
            border-bottom: 1px solid var(--game-border);
            color: var(--game-muted-light);
            font-size: 0.69rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .admin-users__table td {
            padding: 13px 15px;
            border-bottom: 1px solid rgba(42, 42, 42, 0.8);
            color: var(--game-text-soft);
            font-size: 0.82rem;
            vertical-align: middle;
        }

        .admin-users__table tbody tr:last-child td {
            border-bottom: 0;
        }

        .admin-users__table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025);
        }

        .admin-users__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid rgba(255, 210, 31, 0.2);
            border-radius: 13px;
            background: linear-gradient(135deg, rgba(255, 210, 31, 0.2), rgba(255, 228, 92, 0.08));
            color: var(--game-accent);
            font-size: 0.74rem;
            font-weight: 850;
        }

        .admin-users__identity {
            gap: 11px;
            min-width: 180px;
        }

        .admin-users__username {
            color: var(--game-text);
            font-weight: 800;
        }

        .admin-users__email {
            color: var(--game-muted);
            white-space: nowrap;
        }

        .admin-users__role {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 9px;
            border: 1px solid rgba(255, 210, 31, 0.22);
            border-radius: 999px;
            background: rgba(255, 210, 31, 0.1);
            color: var(--game-accent);
            font-size: 0.68rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .admin-users__role--newstator {
            border-color: rgba(255, 228, 92, 0.16);
            background: rgba(255, 228, 92, 0.06);
            color: #ffe45c;
        }

        .admin-users__role--user {
            border-color: var(--game-border);
            background: var(--game-surface-soft);
            color: var(--game-text-soft);
        }

        .admin-users__joined {
            white-space: nowrap;
        }

        .admin-users__actions {
            gap: 7px;
        }

        .admin-users__action {
            min-height: 33px;
            padding: 0 10px;
            border: 1px solid var(--game-border);
            border-radius: 9px;
            background: transparent;
            color: var(--game-text-soft);
            font: inherit;
            font-size: 0.72rem;
            font-weight: 800;
            cursor: pointer;
            transition: border-color 0.18s ease, background 0.18s ease, color 0.18s ease;
        }

        .admin-users__action--edit:hover {
            border-color: var(--game-accent);
            background: rgba(255, 210, 31, 0.1);
            color: var(--game-accent);
        }

        .admin-users__action--delete {
            color: #ff8585;
        }

        .admin-users__action--delete:hover {
            border-color: rgba(255, 77, 77, 0.45);
            background: rgba(255, 77, 77, 0.1);
            color: #ff8585;
        }

        .admin-users__empty {
            padding: 28px 18px;
            color: var(--game-muted);
            font-size: 0.85rem;
            text-align: center;
        }

        .admin-users__modal {
            width: min(92vw, 440px);
            max-width: 440px;
            padding: 0;
            border: 1px solid var(--game-border);
            border-radius: 20px;
            background: var(--game-surface);
            color: var(--game-text);
            box-shadow: var(--game-shadow);
        }

        .admin-users__modal::backdrop {
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(3px);
        }

        .admin-users__modal-content {
            padding: 23px;
        }

        .admin-users__modal-title {
            margin: 0;
            color: var(--game-text);
            font-size: 1.2rem;
            font-weight: 850;
            letter-spacing: -0.03em;
        }

        .admin-users__modal-description {
            margin: 8px 0 20px;
            color: var(--game-muted);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        .admin-users__field-label {
            display: block;
            margin-bottom: 7px;
            color: var(--game-text-soft);
            font-size: 0.78rem;
            font-weight: 750;
        }

        .admin-users__role-select {
            width: 100%;
            padding: 0 12px;
        }

        .admin-users__modal-actions {
            justify-content: flex-end;
            gap: 9px;
            margin-top: 22px;
        }

        .admin-users__modal-button {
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

        .admin-users__modal-button--primary {
            border-color: var(--game-accent);
            background: var(--game-accent);
            color: var(--game-bg);
        }

        .admin-users__modal-button--danger {
            border-color: #ff4d4d;
            background: #ff4d4d;
            color: #160909;
        }

        .admin-users__modal-button:hover {
            filter: brightness(1.08);
        }

        .admin-users button:focus-visible,
        .admin-users a:focus-visible,
        .admin-users select:focus-visible,
        .admin-users input:focus-visible,
        .admin-users__modal button:focus-visible,
        .admin-users__modal select:focus-visible {
            outline: 2px solid var(--game-accent);
            outline-offset: 3px;
        }

        @media (max-width: 1000px) {
            .admin-users__stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-users__table th,
            .admin-users__table td {
                padding-right: 11px;
                padding-left: 11px;
            }
        }

        @media (max-width: 700px) {
            .admin-users {
                padding: 18px 0 28px;
            }

            .admin-users__header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .admin-users__stats {
                gap: 10px;
                margin-bottom: 14px;
            }

            .admin-users__stat {
                padding: 14px;
                border-radius: 16px;
            }

            .admin-users__stat-value {
                font-size: 1.65rem;
            }

            .admin-users__panel-head {
                padding: 16px 14px 13px;
            }

            .admin-users__toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .admin-users__search {
                min-width: 0;
            }

            .admin-users__role-filter {
                width: 100%;
            }

            .admin-users__table-wrap {
                overflow: visible;
                padding: 12px;
            }

            .admin-users__table,
            .admin-users__table tbody {
                display: block;
                width: 100%;
            }

            .admin-users__table thead {
                display: none;
            }

            .admin-users__table tbody tr {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 4px 12px;
                margin-bottom: 11px;
                padding: 13px;
                border: 1px solid var(--game-border);
                border-radius: 15px;
                background: var(--game-surface);
            }

            .admin-users__table tbody tr[data-user-row][hidden] {
                display: none;
            }

            .admin-users__table tbody tr:last-child {
                margin-bottom: 0;
            }

            .admin-users__table tbody tr:hover {
                background: var(--game-surface-soft);
            }

            .admin-users__table td {
                display: flex;
                align-items: center;
                min-width: 0;
                padding: 5px 0;
                border: 0;
                font-size: 0.77rem;
            }

            .admin-users__table td[data-label]::before {
                content: attr(data-label);
                display: block;
                margin-right: 7px;
                color: var(--game-muted-light);
                font-size: 0.65rem;
                font-weight: 800;
                text-transform: uppercase;
            }

            .admin-users__table td:nth-child(1) {
                grid-column: 1;
                grid-row: 1 / span 2;
                align-self: center;
            }

            .admin-users__table td:nth-child(2) {
                grid-column: 2;
                grid-row: 1;
            }

            .admin-users__table td:nth-child(3) {
                grid-column: 2;
                grid-row: 2;
            }

            .admin-users__table td:nth-child(4) {
                grid-column: 1;
                grid-row: 3;
            }

            .admin-users__table td:nth-child(5) {
                grid-column: 2;
                grid-row: 3;
            }

            .admin-users__table td:nth-child(6) {
                grid-column: 1 / -1;
                grid-row: 4;
                padding-top: 9px;
                border-top: 1px solid var(--game-border);
            }

            .admin-users__identity {
                min-width: 0;
            }

            .admin-users__avatar {
                width: 36px;
                height: 36px;
            }

            .admin-users__username {
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .admin-users__email {
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .admin-users__actions {
                width: 100%;
            }

            .admin-users__action {
                flex: 1;
            }
        }
    </style>

    <div class="admin-users">
        <header class="admin-users__header">
            <div>
                <p class="admin-users__eyebrow">GameLLab · Administrasi</p>
                <h1 class="admin-users__title">Kelola Pengguna</h1>
                <p class="admin-users__subtitle">Atur akun, peran, dan akses pengguna GameLLab.</p>
            </div>
            <a class="admin-users__back" href="/admin">← Kembali ke Dashboard</a>
        </header>

        <section class="admin-users__stats" aria-label="Statistik pengguna">
    <article class="admin-users__stat">
        <span class="admin-users__stat-icon">◉</span>
        <span class="admin-users__stat-label">Total Pengguna</span>
        <p class="admin-users__stat-value" id="usersCountTotal">
            {{ $statistics['total'] }}
        </p>
    </article>

    <article class="admin-users__stat">
        <span class="admin-users__stat-icon">♛</span>
        <span class="admin-users__stat-label">Admin</span>
        <p class="admin-users__stat-value" id="usersCountAdmin">
            {{ $statistics['admin'] }}
        </p>
    </article>

    <article class="admin-users__stat">
        <span class="admin-users__stat-icon">▣</span>
        <span class="admin-users__stat-label">Newstator</span>
        <p class="admin-users__stat-value" id="usersCountNewstator">
            {{ $statistics['newstator'] }}
        </p>
    </article>

    <article class="admin-users__stat">
        <span class="admin-users__stat-icon">●</span>
        <span class="admin-users__stat-label">User</span>
        <p class="admin-users__stat-value" id="usersCountUser">
            {{ $statistics['user'] }}
        </p>
    </article>
</section>

        <section class="admin-users__panel" aria-labelledby="users-list-title">
            <div class="admin-users__panel-head">
                <header class="admin-users__section-header">
                    <div>
                        <h2 class="admin-users__section-title" id="users-list-title">Daftar Pengguna</h2>
                        <p class="admin-users__section-caption">Kelola peran dan akun yang terdaftar.</p>
                    </div>
                </header>

                <div class="admin-users__toolbar">
                    <label class="admin-users__search">
                        <span class="admin-users__search-icon" aria-hidden="true">⌕</span>
                        <input id="userSearch" type="search" placeholder="Cari username atau email..." autocomplete="off" aria-label="Cari pengguna berdasarkan username atau email">
                    </label>
                    <select class="admin-users__role-filter" id="userRoleFilter" aria-label="Filter berdasarkan role">
                        <option value="all">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="newstator">Newstator</option>
                        <option value="user">User</option>
                    </select>
                </div>
                @if (session('success'))
    <p class="admin-users__feedback" role="status">
        {{ session('success') }}
    </p>
@endif

@if (session('error'))
    <p class="admin-users__feedback" role="alert" style="color: #ff8585;">
        {{ session('error') }}
    </p>
@endif

@if ($errors->any())
    <p class="admin-users__feedback" role="alert" style="color: #ff8585;">
        {{ $errors->first() }}
    </p>
@endif
            </div>

            <div class="admin-users__table-wrap">
                <table class="admin-users__table">
                    <thead>
                        <tr>
                            <th scope="col" colspan="2">Pengguna</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Tanggal Bergabung</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                      
@foreach ($users as $user)
    <tr
        data-user-row
        data-user-id="{{ $user->id_users }}"
        data-role="{{ $user->role }}"
        data-search="{{ strtolower($user->username . ' ' . $user->email) }}"
        data-username="{{ $user->username }}"
    >
        <td>
            <span class="admin-users__avatar">
                {{ strtoupper(substr($user->username, 0, 2)) }}
            </span>
        </td>

        <td data-label="Username">
            <span class="admin-users__username">
                {{ $user->username }}
            </span>
        </td>

        <td data-label="Email">
            <span class="admin-users__email">
                {{ $user->email }}
            </span>
        </td>

        <td data-label="Role">
            <span class="admin-users__role admin-users__role--{{ $user->role }}" data-role-badge>
                {{ ucfirst($user->role) }}
            </span>
        </td>

        <td data-label="Bergabung">
            <time class="admin-users__joined">
                {{ $user->created_at?->format('d M Y') ?? '-' }}
            </time>
        </td>

        <td data-label="Aksi">
            <div class="admin-users__actions">
                <button
                    class="admin-users__action admin-users__action--edit"
                    type="button"
                    data-edit-user
                >
                    Edit
                </button>

                <button
                    class="admin-users__action admin-users__action--delete"
                    type="button"
                    data-delete-user
                >
                    Hapus
                </button>
            </div>
        </td>
    </tr>
@endforeach

                    </tbody>
                </table>
                <p class="admin-users__empty" id="usersEmptyState" hidden>Tidak ada pengguna yang cocok dengan pencarian atau filter.</p>
            </div>
        </section>
    </div>

   <dialog class="admin-users__modal" id="editUserModal" aria-labelledby="editUserTitle">
    <form
        class="admin-users__modal-content"
        id="editUserForm"
        method="POST"
        action=""
        data-role-url="{{ url('/admin/users') }}"
    >
        @csrf
        @method('PUT')

        <h2 class="admin-users__modal-title" id="editUserTitle">
            Ubah Role Pengguna
        </h2>

        <p class="admin-users__modal-description">
            Ubah akses untuk <strong id="editUsername"></strong>.
        </p>

        <label class="admin-users__field-label" for="editUserRole">
            Role pengguna
        </label>

        <select class="admin-users__role-select" id="editUserRole" name="role">
            <option value="admin">Admin</option>
            <option value="newstator">Newstator</option>
            <option value="user">User</option>
        </select>

        <div class="admin-users__modal-actions">
            <button class="admin-users__modal-button" type="button" data-close-edit>
                Batal
            </button>

            <button class="admin-users__modal-button admin-users__modal-button--primary" type="submit">
                Simpan Perubahan
            </button>
        </div>
    </form>
</dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBody = document.getElementById('usersTableBody');
            const searchInput = document.getElementById('userSearch');
            const roleFilter = document.getElementById('userRoleFilter');
            const emptyState = document.getElementById('usersEmptyState');
            const feedback = document.getElementById('userFeedback');
            const editModal = document.getElementById('editUserModal');
            const deleteModal = document.getElementById('deleteUserModal');
            const editForm = document.getElementById('editUserForm');
            const editUsername = document.getElementById('editUsername');
            const editRole = document.getElementById('editUserRole');
            const deleteUsername = document.getElementById('deleteUsername');
            const confirmDelete = document.getElementById('confirmDeleteUser');
            let selectedRow = null;

            function applyFilters() {
                const searchTerm = searchInput.value.trim().toLowerCase();
                const selectedRole = roleFilter.value;
                const rows = Array.from(tableBody.querySelectorAll('[data-user-row]'));
                let visibleRows = 0;

                rows.forEach(function (row) {
                    const matchesSearch = row.dataset.search.includes(searchTerm);
                    const matchesRole = selectedRole === 'all' || row.dataset.role === selectedRole;
                    const isVisible = matchesSearch && matchesRole;

                    row.hidden = !isVisible;
                    if (isVisible) {
                        visibleRows += 1;
                    }
                });

                emptyState.hidden = visibleRows > 0;
            }

            function updateStatistics() {
                const rows = Array.from(tableBody.querySelectorAll('[data-user-row]'));
                const counts = rows.reduce(function (result, row) {
                    result[row.dataset.role] += 1;
                    return result;
                }, { admin: 0, newstator: 0, user: 0 });

                document.getElementById('usersCountTotal').textContent = rows.length.toLocaleString('id-ID');
                document.getElementById('usersCountAdmin').textContent = counts.admin.toLocaleString('id-ID');
                document.getElementById('usersCountNewstator').textContent = counts.newstator.toLocaleString('id-ID');
                document.getElementById('usersCountUser').textContent = counts.user.toLocaleString('id-ID');
            }

            function setFeedback(message) {
                feedback.textContent = message;
            }

            searchInput.addEventListener('input', applyFilters);
            roleFilter.addEventListener('change', applyFilters);

            tableBody.addEventListener('click', function (event) {
                const editButton = event.target.closest('[data-edit-user]');
                const deleteButton = event.target.closest('[data-delete-user]');

                if (editButton) {
    selectedRow = editButton.closest('[data-user-row]');

    editUsername.textContent = selectedRow.dataset.username;
    editRole.value = selectedRow.dataset.role;

    editForm.action =
        editForm.dataset.roleUrl + '/' +
        selectedRow.dataset.userId + '/role';

    editModal.showModal();
}

                if (deleteButton) {
                    selectedRow = deleteButton.closest('[data-user-row]');
                    deleteUsername.textContent = selectedRow.dataset.username;
                    deleteModal.showModal();
                }
            });

          

            document.querySelector('[data-close-edit]').addEventListener('click', function () {
                editModal.close();
                selectedRow = null;
            });

            document.querySelector('[data-close-delete]').addEventListener('click', function () {
                deleteModal.close();
                selectedRow = null;
            });

            confirmDelete.addEventListener('click', function () {
                if (!selectedRow) {
                    deleteModal.close();
                    return;
                }

                const username = selectedRow.dataset.username;
                selectedRow.remove();
                selectedRow = null;
                deleteModal.close();
                updateStatistics();
                applyFilters();
                setFeedback('Pengguna ' + username + ' dihapus dari daftar contoh.');
            });

            [editModal, deleteModal].forEach(function (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        modal.close();
                        selectedRow = null;
                    }
                });
            });

            applyFilters();
            updateStatistics();
        });
    </script>
@endsection