<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Griya Daksinapati Asri') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/premium-app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fintech-theme.css') }}">
</head>
<body class="dashboard-body">
    <aside class="sidebar" id="appSidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="Logo Griya Daksinapati Asri"></span>
            <span class="brand-copy">
                <strong>Griya Daksinapati<br>Asri</strong>
            </span>
        </a>

        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('pemasukan.*') ? 'active' : '' }}"
               href="{{ route('pemasukan.index') }}">
                <i class="fa-solid fa-arrow-trend-up"></i><span>Pemasukan</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}" href="{{ route('pengeluaran.index') }}">
                <i class="fa-solid fa-arrow-trend-down"></i><span>Pengeluaran</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                <i class="fa-solid fa-chart-pie"></i><span>Laporan Keuangan</span>
            </a>
            <div class="sidebar-label">OTORITAS FISKAL</div>
            <a class="sidebar-link {{ request()->routeIs('direktur.*') ? 'active' : '' }}" href="{{ route('direktur.index') }}">
                <i class="fa-solid fa-user-tie"></i><span>Keuangan Direktur</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('komisaris.*') ? 'active' : '' }}" href="{{ route('komisaris.index') }}">
                <i class="fa-solid fa-scale-balanced"></i><span>Keuangan Komisaris</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <i class="fa-solid fa-gear"></i><span>Pengaturan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link logout-link" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Keluar</span>
                </button>
            </form>
            <small class="sidebar-copyright">© 2026 Griya Daksinapati Asri v1.0.0</small>
        </div>
        <span class="sidebar-leaf" aria-hidden="true"></span>
    </aside>

    <div class="dashboard-main">
        <header class="topbar" aria-label="Akses akun">
            @php
                $topSearchRoute = null;
                if (request()->routeIs('transaksi.*')) {
                    $topSearchRoute = 'transaksi.index';
                } elseif (request()->routeIs('dashboard')) {
                    $topSearchRoute = 'dashboard';
                } elseif (request()->routeIs('laporan.*')) {
                    $topSearchRoute = 'laporan.index';
                } elseif (request()->routeIs('pemasukan.*')) {
                    $topSearchRoute = 'pemasukan.index';
                } elseif (request()->routeIs('pengeluaran.*')) {
                    $topSearchRoute = 'pengeluaran.index';
                } elseif (request()->routeIs('direktur.*')) {
                    $topSearchRoute = 'direktur.index';
                } elseif (request()->routeIs('komisaris.*')) {
                    $topSearchRoute = 'komisaris.index';
                }
            @endphp
            @if($topSearchRoute)
                <div class="transaction-search-bar">
                    <form class="app-search-top" method="GET" action="{{ route($topSearchRoute) }}">
                        <label class="app-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari transaksi..." aria-label="Cari transaksi di menu ini">
                        </label>
                        @if(request()->routeIs('transaksi.*'))
                            <input type="hidden" name="mode" value="{{ request('mode', 'harian') }}">
                            <input type="hidden" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}">
                            <input type="hidden" name="jenis" value="{{ request('jenis', 'semua') }}">
                        @elseif(request()->routeIs('pemasukan.*'))
                            <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                            <input type="hidden" name="metode" value="{{ request('metode') }}">
                        @elseif(request()->routeIs('pengeluaran.*'))
                            <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                            <input type="hidden" name="metode" value="{{ request('metode') }}">
                        @elseif(request()->routeIs('direktur.*') || request()->routeIs('komisaris.*'))
                            <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                            <input type="hidden" name="jenis" value="{{ request('jenis', 'semua') }}">
                            <input type="hidden" name="metode" value="{{ request('metode') }}">
                        @elseif(request()->routeIs('laporan.*'))
                            <input type="hidden" name="periode" value="{{ request('periode') }}">
                            <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
                            <input type="hidden" name="mulai" value="{{ request('mulai') }}">
                            <input type="hidden" name="akhir" value="{{ request('akhir') }}">
                            <input type="hidden" name="entitas" value="{{ request('entitas') }}">
                            <input type="hidden" name="jenis" value="{{ request('jenis') }}">
                            <input type="hidden" name="grafik" value="{{ request('grafik') }}">
                        @endif
                        <button class="search-submit" type="submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            @endif
            <div class="topbar-user">
                <button class="topbar-date" type="button" aria-label="Tanggal hari ini">
                    <i class="fa-regular fa-calendar"></i>
                    <span>@userDate(now())</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <button class="topbar-bell" type="button" aria-label="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                    <span aria-hidden="true"></span>
                </button>
                <a class="topbar-profile" href="{{ route('profile.edit') }}" aria-label="Buka pengaturan profil">
                    <span class="avatar">
                        @if(auth()->user()->avatar_path)
                            <img src="{{ route('profile.avatar') }}" alt="">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </span>
                    <span class="user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </span>
                    <i class="fa-solid fa-chevron-down"></i>
                </a>
            </div>
        </header>
        <main class="dashboard-content">
            @yield('content')
        </main>
    </div>

    @if(session('success'))
        <div class="toast show" id="toast" role="status">
            <i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span>
        </div>
    @endif

    <script>
        window.setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.classList.remove('show');
        }, 3500);
    </script>
    <script src="{{ asset('js/format-amount-input.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
