@extends('layouts.app')

@section('title', 'Info Server')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Diagnostik Server &amp; Full Laravel</h1>
        <p class="page-subtitle">Ringkasan kondisi lingkungan PHP, Laravel (tanpa Vite/Node.js), dan koneksi MariaDB.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('server.index') }}" class="btn btn-secondary">Muat Ulang Status</a>
    </div>
</div>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon {{ $dbInfo['connected'] ? 'stat-icon-emerald' : 'stat-icon-danger' }}">
            <x-icon name="database" />
        </div>
        <div class="stat-body">
            <span class="stat-label">Status MariaDB</span>
            <strong class="stat-value">{{ $dbInfo['connected'] ? 'Terhubung' : 'Terputus' }}</strong>
            <span class="stat-hint">{{ config('database.connections.mysql.host') }}:{{ config('database.connections.mysql.port') }}</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-indigo"><x-icon name="server" /></div>
        <div class="stat-body">
            <span class="stat-label">Laravel / PHP</span>
            <strong class="stat-value">{{ app()->version() }}</strong>
            <span class="stat-hint">PHP {{ PHP_VERSION }} ({{ PHP_SAPI }})</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon {{ $staticAssetsOk ? 'stat-icon-emerald' : 'stat-icon-danger' }}">
            <x-icon name="check" />
        </div>
        <div class="stat-body">
            <span class="stat-label">Aset Statis</span>
            <strong class="stat-value">{{ $staticAssetsOk ? 'Siap' : 'Hilang' }}</strong>
            <span class="stat-hint">public/css &amp; public/js (tanpa Vite)</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><x-icon name="activity" /></div>
        <div class="stat-body">
            <span class="stat-label">Latensi DB</span>
            <strong class="stat-value">{{ $dbInfo['connected'] ? $dbInfo['ping_ms'] . ' ms' : '-' }}</strong>
            <span class="stat-hint">Driver: {{ config('database.default') }}</span>
        </div>
    </div>
</section>

@if ($dbInfo['error'])
    <div class="alert alert-error">
        <span class="alert-icon"><x-icon name="alert" /></span>
        <span class="alert-text">Detail error database: <code>{{ $dbInfo['error'] }}</code></span>
    </div>
@endif

<div class="detail-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Lingkungan Aplikasi</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table compact-table">
                <tbody>
                    <tr><th>APP_ENV / DEBUG</th><td class="mono">{{ config('app.env') }} / {{ config('app.debug') ? 'true' : 'false' }}</td></tr>
                    <tr><th>Versi Laravel</th><td class="mono">{{ app()->version() }}</td></tr>
                    <tr><th>Frontend Mode</th><td><span class="badge badge-success">Blade + Static CSS/JS (Tanpa Vite)</span></td></tr>
                    <tr><th>Web Server</th><td class="mono">{{ $_SERVER['SERVER_SOFTWARE'] ?? PHP_SAPI }}</td></tr>
                    <tr><th>Sistem Operasi</th><td class="mono">{{ PHP_OS }} ({{ php_uname('m') }})</td></tr>
                    <tr><th>Versi MariaDB / MySQL</th><td class="mono">{{ $dbInfo['version'] }}</td></tr>
                    <tr><th>Charset Database</th><td class="mono">{{ $dbInfo['charset'] }}</td></tr>
                    <tr><th>DB Name / User</th><td class="mono">{{ config('database.connections.mysql.database') }} / {{ config('database.connections.mysql.username') }}</td></tr>
                    <tr><th>Session / Cache / Queue</th><td class="mono">{{ config('session.driver') }} / {{ config('cache.default') }} / {{ config('queue.default') }}</td></tr>
                    <tr><th>Memory Limit</th><td class="mono">{{ ini_get('memory_limit') }}</td></tr>
                    <tr><th>Base Path</th><td class="mono break-all">{{ base_path() }}</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="detail-side">
        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Status Tabel Database</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table compact-table">
                    <thead>
                        <tr>
                            <th>Tabel</th>
                            <th>Status</th>
                            <th class="text-right">Baris</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dbInfo['tables'] as $tbl => $meta)
                            <tr>
                                <td class="mono">{{ $tbl }}</td>
                                <td>
                                    <span class="badge {{ $meta['exists'] ? 'badge-success' : 'badge-danger' }}">
                                        {{ $meta['exists'] ? 'OK' : 'Hilang' }}
                                    </span>
                                </td>
                                <td class="text-right tabular">{{ number_format($meta['count'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="muted-cell">Database terputus.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Ekstensi PHP</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table compact-table">
                    <tbody>
                        @foreach ($extensions as $ext => $label)
                            <tr>
                                <td>{{ $label }} <span class="cell-sub mono">({{ $ext }})</span></td>
                                <td class="text-right">
                                    <span class="badge {{ extension_loaded($ext) ? 'badge-success' : 'badge-neutral' }}">
                                        {{ extension_loaded($ext) ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
