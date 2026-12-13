
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin GameLLab')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .admin-layout {
            min-height: 100vh;
            background: var(--game-bg);
        }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: 245px;
            padding: 25px 18px;
            background: #111111;
            border-right: 1px solid var(--game-border);
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 38px 8px;
            color: white;
            font-size: 1.2rem;
            font-weight: 900;
        }

        .admin-brand-mark {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--game-accent);
            color: #111;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            border-radius: 11px;
            color: #aaa;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: rgba(255, 210, 31, .12);
            color: var(--game-accent);
        }

        .admin-nav-label {
            margin: 24px 0 8px 10px;
            color: #777;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .12em;
        }

        .admin-main {
            min-height: 100vh;
            margin-left: 245px;
            padding: 30px;
        }

        .admin-topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .admin-topbar span {
            color: var(--game-text);
            font-size: .9rem;
        }

        .admin-logout {
            padding: 9px 13px;
            color: #ff7777;
            background: transparent;
            border: 1px solid var(--game-border);
            border-radius: 9px;
            cursor: pointer;
        }

        @media(max-width: 760px) {
            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .admin-nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-main {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>
<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-brand">
            <span class="admin-brand-mark">G</span>
            <span>GameLLab Admin</span>
        </div>

        <nav class="admin-nav">

            <a href="{{ route('admin.index') }}"
               class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">
                ◈ Dashboard
            </a>

            <p class="admin-nav-label">MANAJEMEN</p>

            <a href="{{ route('admin.users') }}"
               class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                ◉ Pengguna
            </a>

            <a href="{{ route('admin.groups') }}"
               class="{{ request()->routeIs('admin.groups') ? 'active' : '' }}">
                ◉ Komunitas
            </a>

            <a href="{{ route('admin.games') }}"
               class="{{ request()->routeIs('admin.games') ? 'active' : '' }}">
                ▦ Games
            </a>

            <a href="{{ route('admin.news') }}"
               class="{{ request()->routeIs('admin.news') ? 'active' : '' }}">
                ▣ Berita
            </a>

            <p class="admin-nav-label">AKUN</p>

            <a href="{{ route('home') }}">↗ Kembali ke Website</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout">
                    ↪ Logout
                </button>
            </form>

        </nav>
    </aside>

    <main class="admin-main">

        <div class="admin-topbar">
            <span>
                Administrator: {{ Auth::user()->username }}
            </span>
        </div>

        @yield('content')

    </main>
</div>
</body>
</html>
