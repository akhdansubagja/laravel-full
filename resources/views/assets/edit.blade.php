@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Edit Aset</h1>
        <p class="page-subtitle">Perbarui informasi untuk <strong>{{ $asset->asset_code }}</strong> — {{ $asset->name }}.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">
            <x-icon name="arrow-left" />
            <span>Kembali</span>
        </a>
    </div>
</div>

<form method="post" action="{{ route('assets.update', $asset) }}" class="card form-card" novalidate>
    @csrf
    @method('PUT')
    @include('assets._form', ['asset' => $asset])
    <div class="form-actions">
        <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <x-icon name="check" />
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>
@endsection
