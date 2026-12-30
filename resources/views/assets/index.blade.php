@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Inventaris Aset &amp; Perangkat IT</h1>
        <p class="page-subtitle">Kelola data perangkat, server, jaringan, dan inventaris menggunakan Full Laravel (tanpa Vite/Node.js) pada MariaDB.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('assets.export', request()->only(['q', 'category', 'status'])) }}" class="btn btn-secondary">
            <x-icon name="download" />
            <span>Export CSV</span>
        </a>
        <a href="{{ route('assets.create') }}" class="btn btn-primary">
            <x-icon name="plus" />
            <span>Tambah Aset</span>
        </a>
    </div>
</div>

<section class="stats-grid" aria-label="Ringkasan inventaris">
    <div class="stat-card">
        <div class="stat-icon stat-icon-indigo"><x-icon name="box" /></div>
        <div class="stat-body">
            <span class="stat-label">Jenis Aset</span>
            <strong class="stat-value">{{ number_format((int) $stats->total_items, 0, ',', '.') }}</strong>
            <span class="stat-hint">{{ $categories->count() }} kategori terdaftar</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><x-icon name="layers" /></div>
        <div class="stat-body">
            <span class="stat-label">Total Unit</span>
            <strong class="stat-value">{{ number_format((int) $stats->total_units, 0, ',', '.') }}</strong>
            <span class="stat-hint">Akumulasi kuantitas fisik</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-emerald"><x-icon name="wallet" /></div>
        <div class="stat-body">
            <span class="stat-label">Nilai Inventaris</span>
            <strong class="stat-value stat-value-money">Rp {{ number_format((float) $stats->total_value, 0, ',', '.') }}</strong>
            <span class="stat-hint">Harga satuan &times; jumlah unit</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-amber"><x-icon name="activity" /></div>
        <div class="stat-body">
            <span class="stat-label">Kondisi Aset</span>
            <strong class="stat-value">{{ (int) $stats->total_aktif }} <span class="stat-sub">aktif</span></strong>
            <span class="stat-hint">{{ (int) $stats->total_maintenance }} maintenance · {{ (int) $stats->total_rusak }} rusak</span>
        </div>
    </div>
</section>

<section class="card">
    <form method="get" action="{{ route('assets.index') }}" class="toolbar">
        <div class="search-field">
            <x-icon name="search" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, nama aset, merek, SN, lokasi, atau PIC...">
        </div>
        <div class="filter-group">
            <select name="category" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="sort" aria-label="Urutkan">
                <option value="newest" @selected($sortKey === 'newest')>Terbaru</option>
                <option value="oldest" @selected($sortKey === 'oldest')>Terlama</option>
                <option value="name_asc" @selected($sortKey === 'name_asc')>Nama A–Z</option>
                <option value="name_desc" @selected($sortKey === 'name_desc')>Nama Z–A</option>
                <option value="value_desc" @selected($sortKey === 'value_desc')>Nilai Tertinggi</option>
                <option value="value_asc" @selected($sortKey === 'value_asc')>Nilai Terendah</option>
                <option value="code_asc" @selected($sortKey === 'code_asc')>Kode Aset</option>
            </select>

            <button type="submit" class="btn btn-secondary">Terapkan</button>
            @if ($hasFilter || $sortKey !== 'newest')
                <a href="{{ route('assets.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Lokasi / PIC</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total Nilai</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assets as $row)
                    <tr>
                        <td>
                            <a href="{{ route('assets.show', $row) }}" class="code-pill">{{ $row->asset_code }}</a>
                        </td>
                        <td>
                            <div class="cell-primary">
                                <a href="{{ route('assets.show', $row) }}" class="row-link">{{ $row->name }}</a>
                                @if ($row->brand !== '' || $row->serial_number !== '')
                                    <span class="cell-sub">
                                        {{ $row->brand !== '' ? $row->brand : '-' }}
                                        @if ($row->serial_number !== '') · SN: {{ $row->serial_number }} @endif
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td><span class="cat-tag">{{ $row->category->name ?? '-' }}</span></td>
                        <td>
                            <div class="cell-primary">
                                <span>{{ $row->location !== '' ? $row->location : '-' }}</span>
                                <span class="cell-sub">PIC: {{ $row->pic_name !== '' ? $row->pic_name : '-' }}</span>
                            </div>
                        </td>
                        <td class="text-right tabular">{{ $row->quantity }}</td>
                        <td class="text-right tabular">
                            <div class="cell-primary align-right">
                                <strong>{{ $row->formatted_total_value }}</strong>
                                <span class="cell-sub">{{ $row->formatted_unit_price }}/unit</span>
                            </div>
                        </td>
                        <td><x-status-badge :status="$row->status" /></td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('assets.show', $row) }}" class="icon-btn" title="Lihat detail">
                                    <x-icon name="eye" />
                                </a>
                                <a href="{{ route('assets.edit', $row) }}" class="icon-btn" title="Edit aset">
                                    <x-icon name="edit" />
                                </a>
                                <form method="post" action="{{ route('assets.destroy', $row) }}" class="inline-form"
                                      data-confirm-delete="Hapus aset {{ $row->asset_code }} - {{ $row->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn-danger" title="Hapus aset">
                                        <x-icon name="trash" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon"><x-icon name="box" /></div>
                                <strong>Tidak ada data aset ditemukan</strong>
                                <p>{{ $hasFilter ? 'Coba ubah kata kunci pencarian atau filter yang aktif.' : 'Mulai tambahkan aset pertama Anda.' }}</p>
                                @if ($hasFilter)
                                    <a href="{{ route('assets.index') }}" class="btn btn-secondary btn-sm">Tampilkan Semua</a>
                                @else
                                    <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">Tambah Aset Pertama</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <div class="result-info">
            @if ($assets->total() > 0)
                Menampilkan <strong>{{ $assets->firstItem() }}–{{ $assets->lastItem() }}</strong>
                dari <strong>{{ $assets->total() }}</strong> aset
            @else
                0 aset ditampilkan
            @endif
        </div>
        @if ($assets->hasPages())
            {{ $assets->onEachSide(1)->links() }}
        @endif
    </div>
</section>
@endsection
