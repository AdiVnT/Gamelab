
@extends('layouts.admin')

@section('content')

<style>
    .admin-games-page {
        width: min(100%, 1120px);
        margin: 0 auto;
        padding: 28px 0 50px;
    }

    .admin-games-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .admin-games-eyebrow {
        color: var(--game-accent);
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .admin-games-title {
        margin: 8px 0;
        color: var(--game-text);
        font-size: clamp(2rem, 4vw, 2.7rem);
        font-weight: 850;
    }

    .admin-games-description {
        color: var(--game-muted);
        font-size: 0.95rem;
    }

    .admin-games-back {
        display: inline-flex;
        align-items: center;
        padding: 12px 16px;
        border: 1px solid var(--game-border);
        border-radius: 12px;
        background: var(--game-surface);
        color: var(--game-text-soft);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 750;
    }

    .admin-games-back:hover {
        border-color: var(--game-accent);
        color: var(--game-accent);
    }

    .admin-games-panel {
        padding: 35px;
        border: 1px solid var(--game-border);
        border-radius: 20px;
        background: var(--game-surface);
        text-align: center;
    }

    .admin-games-icon {
        display: grid;
        place-items: center;
        width: 85px;
        height: 85px;
        margin: 0 auto 22px;
        border-radius: 22px;
        background: rgba(255, 210, 31, 0.12);
        color: var(--game-accent);
        font-size: 2.5rem;
    }

    .admin-games-panel h2 {
        margin-bottom: 12px;
        color: var(--game-text);
        font-size: 1.4rem;
    }

    .admin-games-panel p {
        max-width: 580px;
        margin: 0 auto;
        color: var(--game-muted);
        line-height: 1.8;
    }

    .admin-games-status {
        display: inline-block;
        margin-top: 22px;
        padding: 9px 16px;
        border: 1px solid rgba(255, 210, 31, 0.25);
        border-radius: 30px;
        background: rgba(255, 210, 31, 0.1);
        color: var(--game-accent);
        font-size: 0.78rem;
        font-weight: 800;
    }

    .admin-games-note {
        margin-top: 22px;
        padding: 18px;
        border: 1px solid var(--game-border);
        border-radius: 14px;
        background: var(--game-surface-soft);
        text-align: left;
    }

    .admin-games-note h3 {
        margin-bottom: 8px;
        color: var(--game-text);
        font-size: 0.95rem;
    }

    .admin-games-note ul {
        padding-left: 20px;
        color: var(--game-muted);
        font-size: 0.85rem;
        line-height: 2;
    }

    @media (max-width: 650px) {
        .admin-games-page {
            padding: 20px 0;
        }

        .admin-games-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-games-panel {
            padding: 25px 18px;
        }
    }
</style>

<div class="admin-games-page">

    <header class="admin-games-header">
        <div>
            <p class="admin-games-eyebrow">GameLLab · Administrasi</p>
            <h1 class="admin-games-title">Kelola Games</h1>
            <p class="admin-games-description">
                Pengelolaan katalog game pada platform GameLLab.
            </p>
        </div>

        <a href="{{ route('admin.index') }}" class="admin-games-back">
            ← Kembali ke Dashboard
        </a>
    </header>

    <section class="admin-games-panel">

        <div class="admin-games-icon" aria-hidden="true">
            🎮
        </div>

        <h2>Fitur Kelola Games</h2>

        <p>
            Halaman pengelolaan games GameLLab sedang dalam tahap
            pengembangan. Fitur ini nantinya memungkinkan administrator
            mengelola daftar game yang tersedia di platform.
        </p>

        <span class="admin-games-status">
            ⚙ Dalam Pengembangan
        </span>

        <div class="admin-games-note">
            <h3>Fitur yang direncanakan</h3>

            <ul>
                <li>Menampilkan daftar game dari database.</li>
                <li>Menambahkan game baru ke katalog.</li>
                <li>Mengubah informasi dan ikon game.</li>
                <li>Menghapus game dari katalog.</li>
                <li>Melihat jumlah komunitas pada setiap game.</li>
            </ul>
        </div>

    </section>

</div>

@endsection
