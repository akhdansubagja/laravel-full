@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Log Aktivitas CRUD</h1>
        <p class="page-subtitle">Riwayat setiap operasi tambah, ubah, hapus, dan export pada MariaDB.</p>
    </div>
</div>

<section class="card">
    <div class="toolbar">
        <div class="filter-pills">
            <a href="{{ route('logs.index') }}" class="pill{{ $actionFilter === '' ? ' is-active' : '' }}">Semua</a>
            @foreach ($allowedActions as $act)
                <a href="{{ route('logs.index', ['action' => $act]) }}" class="pill{{ $actionFilter === $act ? ' is-active' : '' }}">
                    {{ $act }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>Label</th>
                    <th>Detail</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="nowrap tabular">{{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}</td>
                        <td><x-action-badge :action="$log->action" /></td>
                        <td><span class="cat-tag">{{ $log->entity_type }}</span></td>
                        <td>
                            @if ($log->entity_type === 'asset' && $log->entity_id && $log->action !== 'DELETE')
                                <a href="{{ route('assets.show', $log->entity_id) }}" class="row-link">{{ $log->entity_label }}</a>
                            @else
                                {{ $log->entity_label }}
                            @endif
                        </td>
                        <td class="muted-cell">{{ $log->details !== '' ? $log->details : '-' }}</td>
                        <td class="mono">{{ $log->ip_address !== '' ? $log->ip_address : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state"><strong>Belum ada aktivitas tercatat</strong></div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <div class="result-info">
            @if ($logs->total() > 0)
                Menampilkan <strong>{{ $logs->firstItem() }}–{{ $logs->lastItem() }}</strong> dari <strong>{{ $logs->total() }}</strong> log
            @else
                0 log ditampilkan
            @endif
        </div>
        @if ($logs->hasPages())
            {{ $logs->onEachSide(1)->links() }}
        @endif
    </div>
</section>
@endsection
