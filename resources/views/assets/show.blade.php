@extends('layouts.app')

@section('title', 'Detail Aset')

@section('content')
<div class="page-head">
    <div>
        <div class="title-with-badge">
            <span class="code-pill code-pill-lg">{{ $asset->asset_code }}</span>
            <x-status-badge :status="$asset->status" />
        </div>
        <h1 class="page-title mt-sm">{{ $asset->name }}</h1>
        <p class="page-subtitle">
            Kategori {{ $asset->category->name ?? '-' }} · Terakhir diperbarui {{ $asset->updated_at ? $asset->updated_at->format('d M Y, H:i') : '-' }}
        </p>
    </div>
    <div class="page-actions">
        <a href="{{ route('assets.index') }}" class="btn btn-secondary">
            <x-icon name="arrow-left" />
            <span>Kembali</span>
        </a>
        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary">
            <x-icon name="edit" />
            <span>Edit Aset</span>
        </a>
        <form method="post" action="{{ route('assets.destroy', $asset) }}" class="inline-form"
              data-confirm-delete="Hapus aset {{ $asset->asset_code }} - {{ $asset->name }}?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-outline">
                <x-icon name="trash" />
                <span>Hapus</span>
            </button>
        </form>
    </div>
</div>

<div class="detail-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Informasi Lengkap</h2>
        </div>
        <div class="card-body">
            <dl class="kv-grid">
                <div><dt>Kode Aset</dt><dd class="mono">{{ $asset->asset_code }}</dd></div>
                <div><dt>Kategori</dt><dd><span class="cat-tag">{{ $asset->category->name ?? '-' }}</span></dd></div>
                <div><dt>Merek / Vendor</dt><dd>{{ $asset->brand !== '' ? $asset->brand : '-' }}</dd></div>
                <div><dt>Nomor Seri (S/N)</dt><dd class="mono">{{ $asset->serial_number !== '' ? $asset->serial_number : '-' }}</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $asset->location !== '' ? $asset->location : '-' }}</dd></div>
                <div><dt>Penanggung Jawab</dt><dd>{{ $asset->pic_name !== '' ? $asset->pic_name : '-' }}</dd></div>
                <div><dt>Tanggal Beli</dt><dd>{{ $asset->purchase_date ? $asset->purchase_date->format('d M Y') : '-' }}</dd></div>
                <div><dt>Status</dt><dd><x-status-badge :status="$asset->status" /></dd></div>
            </dl>
            <div class="notes-box">
                <div class="notes-label">Catatan</div>
                <p style="white-space:pre-line;">{{ $asset->notes !== '' && $asset->notes !== null ? $asset->notes : 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </div>
    </section>

    <div class="detail-side">
        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Valuasi Aset</h2>
            </div>
            <div class="card-body valuation-box">
                <div class="val-total-label">Total Nilai</div>
                <div class="val-total-amount">{{ $asset->formatted_total_value }}</div>
                <div class="val-breakdown">
                    <div><span>Jumlah Unit</span><strong>{{ $asset->quantity }} unit</strong></div>
                    <div><span>Harga Satuan</span><strong>{{ $asset->formatted_unit_price }}</strong></div>
                    <div><span>Ditambahkan</span><strong>{{ $asset->created_at ? $asset->created_at->format('d M Y, H:i') : '-' }}</strong></div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Riwayat Perubahan</h2>
            </div>
            <div class="card-body">
                @if ($logs->isEmpty())
                    <p class="muted-text">Belum ada riwayat perubahan tercatat untuk aset ini.</p>
                @else
                    <ul class="timeline">
                        @foreach ($logs as $log)
                            <li>
                                <div class="timeline-head">
                                    <x-action-badge :action="$log->action" />
                                    <span class="timeline-time">{{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}</span>
                                </div>
                                @if ($log->details !== '')
                                    <p class="timeline-desc">{{ $log->details }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
