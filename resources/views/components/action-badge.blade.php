@props(['action'])

@php
    $map = [
        'CREATE' => ['label' => 'Tambah', 'class' => 'badge-success'],
        'UPDATE' => ['label' => 'Ubah', 'class' => 'badge-info'],
        'DELETE' => ['label' => 'Hapus', 'class' => 'badge-danger'],
        'EXPORT' => ['label' => 'Export', 'class' => 'badge-neutral'],
        'SEED' => ['label' => 'Sistem', 'class' => 'badge-neutral'],
    ];
    $key = strtoupper((string) $action);
    $item = $map[$key] ?? ['label' => $key, 'class' => 'badge-neutral'];
@endphp

<span class="badge {{ $item['class'] }}">{{ $item['label'] }}</span>
