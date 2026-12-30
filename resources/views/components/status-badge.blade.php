@props(['status'])

@php
    $map = [
        'aktif' => ['label' => 'Aktif', 'class' => 'badge-success'],
        'maintenance' => ['label' => 'Maintenance', 'class' => 'badge-warning'],
        'rusak' => ['label' => 'Rusak', 'class' => 'badge-danger'],
        'nonaktif' => ['label' => 'Nonaktif', 'class' => 'badge-neutral'],
    ];
    $item = $map[$status] ?? ['label' => $status, 'class' => 'badge-neutral'];
@endphp

<span class="badge {{ $item['class'] }}"><span class="badge-dot"></span>{{ $item['label'] }}</span>
