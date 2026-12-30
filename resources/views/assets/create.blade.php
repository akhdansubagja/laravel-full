@extends('layouts.app')

@section('title', 'Tambah Aset')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Aset Baru</h1>
        <p class="page-subtitle">Isi informasi perangkat atau aset untuk disimpan ke database.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('assets.index') }}" class="btn btn-secondary">
            <x-icon name="arrow-left" />
            <span>Kembali</span>
        </a>
    </div>
</div>

@if ($categories->isEmpty())
    <div class="alert alert-error">
        <span class="alert-icon"><x-icon name="alert" /></span>
        <span class="alert-text">Belum ada kategori aset. Tambahkan di halaman <a href="{{ route('categories.index') }}"><strong>Kategori</strong></a> terlebih dahulu.</span>
    </div>
@else
    <form method="post" action="{{ route('assets.store') }}" class="card form-card" novalidate>
        @csrf
        @include('assets._form')
        <div class="form-actions">
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" />
                <span>Simpan Aset</span>
            </button>
        </div>
    </form>
@endif
@endsection
