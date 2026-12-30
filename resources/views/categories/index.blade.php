@extends('layouts.app')

@section('title', 'Kategori Aset')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Kategori Aset</h1>
        <p class="page-subtitle">Kelola pengelompokan perangkat dan kode prefiks untuk inventaris.</p>
    </div>
</div>

<div class="split-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="section-title">{{ $editing ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
        </div>
        <form method="post" action="{{ $editing ? route('categories.update', $editing) : route('categories.store') }}" class="card-body form-stack" novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group @error('name') has-error @enderror">
                <label for="cat_name">Nama Kategori <span class="req">*</span></label>
                <input type="text" id="cat_name" name="name" maxlength="100" value="{{ old('name', $editing->name ?? '') }}" placeholder="Contoh: Periferal & Aksesoris" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group @error('code') has-error @enderror">
                <label for="cat_code">Kode Prefiks <span class="req">*</span></label>
                <input type="text" id="cat_code" name="code" maxlength="30" value="{{ old('code', $editing->code ?? '') }}" placeholder="Contoh: PRF" required>
                <span class="field-help">Huruf kapital/angka singkat untuk kode aset.</span>
                @error('code') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group @error('description') has-error @enderror">
                <label for="cat_desc">Deskripsi</label>
                <textarea id="cat_desc" name="description" rows="3" maxlength="255" placeholder="Keterangan singkat...">{{ old('description', $editing->description ?? '') }}</textarea>
                @error('description') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="btn-row">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" />
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}</span>
                </button>
                @if ($editing)
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Daftar Kategori ({{ $categories->count() }})</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th class="text-right">Aset</th>
                        <th class="text-right">Unit</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td><span class="code-pill">{{ $cat->code }}</span></td>
                            <td>
                                <div class="cell-primary">
                                    <a href="{{ route('assets.index', ['category' => $cat->id]) }}" class="row-link">{{ $cat->name }}</a>
                                    @if ($cat->description !== '')
                                        <span class="cell-sub">{{ $cat->description }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-right tabular">{{ $cat->assets_count }}</td>
                            <td class="text-right tabular">{{ (int) ($cat->unit_total ?? 0) }}</td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a href="{{ route('categories.index', ['edit' => $cat->id]) }}" class="icon-btn" title="Edit kategori">
                                        <x-icon name="edit" />
                                    </a>
                                    <form method="post" action="{{ route('categories.destroy', $cat) }}" class="inline-form"
                                          data-confirm-delete="Hapus kategori {{ $cat->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus kategori">
                                            <x-icon name="trash" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state"><strong>Belum ada kategori</strong></div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
