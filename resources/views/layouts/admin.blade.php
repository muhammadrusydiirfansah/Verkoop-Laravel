<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin | Verkoop')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>

<body class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="">
                <span>Verkoop <small>ADMIN</small></span>
            </a>

            <div class="admin-sidebar-label">MENU UTAMA</div>
            <nav class="admin-sidebar-nav" aria-label="Navigasi admin">
                <a class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
                    href="{{ route('admin.dashboard') }}"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}"
                    href="{{ route('admin.categories.index') }}"
                    @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.partners.*') ? 'is-active' : '' }}"
                    href="{{ route('admin.partners.index') }}"
                    @if (request()->routeIs('admin.partners.*')) aria-current="page" @endif>
                    <i class="bi bi-people"></i>
                    <span>Mitra</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <a class="admin-sidebar-link" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Lihat website</span>
                </a>
            </div>
        </aside>

        <button class="admin-sidebar-backdrop" type="button" aria-label="Tutup menu" data-sidebar-backdrop></button>

        <div class="admin-main">
            <header class="admin-navbar">
                <button
                    class="admin-menu-toggle"
                    type="button"
                    aria-label="Buka navigasi admin"
                    aria-controls="admin-sidebar"
                    aria-expanded="false"
                    data-sidebar-toggle>
                    <i class="bi bi-list"></i>
                </button>

                <div class="admin-navbar-context">
                    <span class="admin-navbar-overline">VERKOOP MANAGEMENT</span>
                    <strong>@yield('navbar-title', 'Dashboard')</strong>
                </div>

                <div class="admin-account">
                    <div class="admin-account-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role->label }}</span>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="admin-logout-button" type="submit">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                <nav class="admin-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    @hasSection('breadcrumb-items')
                        @yield('breadcrumb-items')
                    @else
                        <span aria-current="page">@yield('breadcrumb', 'Dashboard')</span>
                    @endif
                </nav>

                @if (session('status'))
                    <div class="admin-alert admin-alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="admin-alert admin-alert-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
