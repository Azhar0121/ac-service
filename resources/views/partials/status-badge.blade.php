@php
    $badgeClass = match($status) {
        'Pending'           => 'bg-warning text-dark',
        'Diproses'          => 'bg-info text-dark',
        'Teknisi Berangkat' => 'bg-primary',
        'Selesai'           => 'bg-success',
        'Dibatalkan'        => 'bg-danger',
        default             => 'bg-secondary',
    };
@endphp

<span class="badge {{ $badgeClass }}">{{ $status }}</span>
