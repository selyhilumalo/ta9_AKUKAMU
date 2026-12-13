@props(['status'])

@php
    $class = match ($status) {
        'berhasil' => 'badge-success',
        'ditolak'  => 'badge-danger',
        default    => 'badge-warning',
    };
@endphp

<span class="badge {{ $class }}">{{ ucfirst($status) }}</span>
