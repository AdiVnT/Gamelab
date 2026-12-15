
<nav class="game-navbar" aria-label="Main navigation">
    <div class="game-navbar__inner">
        <label for="sidebar-toggle"
       class="sidebar-toggle-button"
       aria-label="Buka atau tutup menu">
    <span></span>
    <span></span>
    <span></span>
</label>

        <div class="game-navbar__menu" aria-label="Primary navigation">
            <a href="/" class="game-navbar__link {{ request()->is('/') ? 'is-active' : '' }}">
                <span>Beranda</span>
            </a>

            <a href="/komunitas" class="game-navbar__link {{ request()->is('komunitas*') ? 'is-active' : '' }}">
                <span>Komunitas</span>
            </a>

            <a href="/berita" class="game-navbar__link {{ request()->is('berita*') ? 'is-active' : '' }}">
                <span>Berita</span>
            </a>
        </div>

        <div class="game-navbar__account" aria-label="User account">

            {{-- Tampilan untuk pengunjung --}}
            @guest
                <div class="game-navbar__guest">
                    <a href="{{ route('login') }}"
                       class="game-navbar__auth-button game-navbar__auth-button--primary">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="game-navbar__auth-button game-navbar__auth-button--secondary">
                        Daftar
                    </a>
                </div>
            @endguest

            {{-- Tampilan untuk pengguna yang sudah login --}}
            @auth
                <a href="/profil/edit"
                   class="game-navbar__user"
                   title="Akun pengguna">

                    <span class="game-navbar__avatar" aria-hidden="true">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </span>

                    <span class="game-navbar__user-name">
                        {{ Auth::user()->username }}
                    </span>
                </a>
            @endauth

        </div>
    </div>
</nav>
