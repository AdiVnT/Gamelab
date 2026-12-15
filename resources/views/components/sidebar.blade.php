
<aside class="game-sidebar" id="game-sidebar" aria-label="Sidebar navigation">
    <div class="game-sidebar__header">
        <a href="/" class="game-sidebar__brand" title="GameLab">
            <span class="game-sidebar__brand-mark" aria-hidden="true">G</span>
            <span class="game-sidebar__brand-name">GameLab</span>
        </a>
    </div>

    <nav class="game-sidebar__nav" aria-label="Main menu">

        {{-- Menu utama untuk semua pengguna --}}
        <div class="game-sidebar__section">
            <ul class="game-sidebar__list">
                <li>
                    <a href="/"
                       class="game-sidebar__item {{ request()->is('/') ? 'is-active' : '' }}">
                        <span class="game-sidebar__icon">⌂</span>
                        <span>Beranda</span>
                    </a>
                </li>

                <li>
                    <a href="/komunitas"
                       class="game-sidebar__item {{ request()->is('komunitas*') ? 'is-active' : '' }}">
                        <span class="game-sidebar__icon">◉</span>
                        <span>Komunitas</span>
                    </a>
                </li>

                <li>
                    <a href="/berita"
                       class="game-sidebar__item {{ request()->is('berita*') ? 'is-active' : '' }}">
                        <span class="game-sidebar__icon">▣</span>
                        <span>Berita</span>
                    </a>
                </li>
            </ul>
        </div>

        @auth

          
{{-- MENU KOMUNITAS UNTUK SEMUA ROLE --}}
<div class="game-sidebar__section">
    <p class="game-sidebar__label">Komunitas</p>

    <ul class="game-sidebar__list">
        <li>
            <a href="/grup-saya"
               class="game-sidebar__item {{ request()->is('grup-saya*') ? 'is-active' : '' }}">
                <span class="game-sidebar__icon">◎</span>
                <span>Grup Saya</span>
            </a>
        </li>

        <li>
            <a href="/komunitas/buat"
               class="game-sidebar__item {{ request()->is('komunitas/buat*') ? 'is-active' : '' }}">
                <span class="game-sidebar__icon">＋</span>
                <span>Buat Grup</span>
            </a>
        </li>
    </ul>
</div>

{{-- MENU KHUSUS NEWSTATOR --}}
@if (auth()->user()->role === 'newstator')
    <div class="game-sidebar__section">
        <p class="game-sidebar__label">Pengelolaan Berita</p>

        <ul class="game-sidebar__list">
            <li>
                <a href="{{ route('newstator.index') }}"
                   class="game-sidebar__item {{ request()->is('newstator') || request()->is('newstator/*/edit') ? 'is-active' : '' }}">
                    <span class="game-sidebar__icon">▤</span>
                    <span>Kelola Berita</span>
                </a>
            </li>

            <li>
                <a href="{{ route('newstator.create') }}"
                   class="game-sidebar__item {{ request()->is('newstator/buat') ? 'is-active' : '' }}">
                    <span class="game-sidebar__icon">＋</span>
                    <span>Buat Berita</span>
                </a>
            </li>
        </ul>
    </div>
@endif

            {{-- MENU ADMIN --}}
            @if (auth()->user()->role === 'admin')
                <div class="game-sidebar__section">
                    <p class="game-sidebar__label">Administrasi</p>

                    <ul class="game-sidebar__list">
                        <li>
                            <a href="{{ route('admin.index') }}"
                               class="game-sidebar__item {{ request()->is('admin*') ? 'is-active' : '' }}">
                                <span class="game-sidebar__icon">♛</span>
                                <span>Admin Panel</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            {{-- MENU AKUN UNTUK SEMUA ROLE --}}
            <div class="game-sidebar__section game-sidebar__section--account">
                <p class="game-sidebar__label">Akun</p>

                <ul class="game-sidebar__list">
                    <li>
                        <a href="/profil/edit"
                           class="game-sidebar__item {{ request()->is('profil/edit*') ? 'is-active' : '' }}">
                            <span class="game-sidebar__icon">◌</span>
                            <span>Profil</span>
                        </a>
                    </li>

                    <li>
                        <a href="/pengaturan"
                           class="game-sidebar__item {{ request()->is('pengaturan*') ? 'is-active' : '' }}">
                            <span class="game-sidebar__icon">⚙</span>
                            <span>Pengaturan</span>
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="game-sidebar__item game-sidebar__item--logout"
                                style="width: 100%; border: 0; background: transparent; text-align: left; cursor: pointer;">
                                <span class="game-sidebar__icon">↩</span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        @endauth

        {{-- MENU PENGUNJUNG --}}
        @guest
            <div class="game-sidebar__section game-sidebar__section--account">
                <p class="game-sidebar__label">Akun</p>

                <ul class="game-sidebar__list">
                    <li>
                        <a href="{{ route('login') }}" class="game-sidebar__item">
                            <span class="game-sidebar__icon">🔑</span>
                            <span>Login</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}" class="game-sidebar__item">
                            <span class="game-sidebar__icon">📝</span>
                            <span>Daftar</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endguest

    </nav>
</aside>
