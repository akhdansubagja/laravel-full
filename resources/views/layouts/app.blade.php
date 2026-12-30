<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Data Aset') — {{ config('app.name', 'PanelVault') }} (Full Laravel)</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('assets.index') }}" class="brand-link">
                <span class="brand-mark" style="background:linear-gradient(135deg,#f43f5e,#e11d48);box-shadow:0 4px 12px rgba(225,29,72,0.35);">
                    <x-icon name="layers" />
                </span>
                <span class="brand-text">
                    <strong>{{ config('app.name', 'PanelVault') }}</strong>
                    <small>Full Laravel (Tanpa Vite)</small>
                </span>
            </a>
            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup menu">
                <x-icon name="x" />
            </button>
        </div>

        @php
            $nav = [
                ['route' => 'assets.index', 'match' => ['home', 'assets.*'], 'label' => 'Data Aset', 'icon' => 'box'],
                ['route' => 'categories.index', 'match' => ['categories.*'], 'label' => 'Kategori', 'icon' => 'layers'],
                ['route' => 'logs.index', 'match' => ['logs.*'], 'label' => 'Log Aktivitas', 'icon' => 'activity'],
                ['route' => 'server.index', 'match' => ['server.*'], 'label' => 'Info Server', 'icon' => 'server'],
            ];
        @endphp

        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <div class="nav-label">Menu Utama</div>
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="nav-item{{ $active ? ' is-active' : '' }}">
                    <x-icon :name="$item['icon']" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-footer">
            <div class="env-pill">
                <span class="status-dot is-online"></span>
                <span>
                    <strong>Laravel {{ app()->version() }}</strong>
                    <small>PHP {{ PHP_VERSION }} · Static CSS/JS</small>
                </span>
            </div>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="sidebarOpen" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>
                <div class="breadcrumb">
                    <span class="breadcrumb-root">{{ config('app.name', 'PanelVault') }}</span>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-current">@yield('title', 'Data Aset')</span>
                </div>
            </div>
            <div class="topbar-right">
                <span class="db-chip" title="Database aktif">
                    <x-icon name="database" />
                    <span>{{ config('database.connections.' . config('database.default') . '.database') }}</span>
                </span>
                @unless (request()->routeIs('assets.create'))
                    <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">
                        <x-icon name="plus" />
                        <span>Tambah Aset</span>
                    </a>
                @endunless
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success" role="alert" data-auto-dismiss="5000">
                    <span class="alert-icon"><x-icon name="check" /></span>
                    <span class="alert-text">{{ session('success') }}</span>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span class="alert-icon"><x-icon name="alert" /></span>
                    <span class="alert-text">{{ session('error') }}</span>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">
            <span>{{ config('app.name', 'PanelVault') }} — Aplikasi Uji Coba Hosting Panel (Full Laravel {{ app()->version() }} + MariaDB, tanpa Node/Vite)</span>
            <span>Waktu server: {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
        </footer>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-overlay" id="deleteModal" hidden>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="modal-header">
            <h3 id="deleteModalTitle">Konfirmasi Hapus</h3>
            <button type="button" class="modal-close" id="deleteModalClose" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <p id="deleteModalMessage">Apakah Anda yakin ingin menghapus data ini?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="deleteModalCancel">Batal</button>
            <button type="button" class="btn btn-danger" id="deleteModalConfirm">
                <x-icon name="trash" />
                <span>Ya, Hapus</span>
            </button>
        </div>
    </div>
</div>

<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
