@props([
    'status',
    'label' => null,
])

@php
    $statuses = [
        'pending' => [
            'label' => 'Menunggu Verifikasi',
            'color' => 'bg-amber-50 text-amber-700',
            'icon' => 'clock',
        ],

        'approved' => [
            'label' => 'Disetujui',
            'color' => 'bg-emerald-50 text-emerald-700',
            'icon' => 'check-circle',
        ],

        'rejected' => [
            'label' => 'Ditolak',
            'color' => 'bg-rose-50 text-rose-700',
            'icon' => 'x-circle',
        ],

        'open' => [
            'label' => 'Dibuka',
            'color' => 'bg-emerald-50 text-emerald-700',
            'icon' => 'lock-open',
        ],

        'closed' => [
            'label' => 'Ditutup',
            'color' => 'bg-rose-50 text-rose-700',
            'icon' => 'lock-closed',
        ],

        'full' => [
            'label' => 'Kuota Penuh',
            'color' => 'bg-rose-50 text-rose-700',
            'icon' => 'user-group',
        ],

        'unpaid' => [
            'label' => 'Belum Membayar',
            'color' => 'bg-slate-100 text-slate-600',
            'icon' => 'wallet',
        ],
    ];

    $config = $statuses[$status] ?? [
        'label' => ucfirst($status),
        'color' => 'bg-slate-100 text-slate-600',
        'icon' => 'information-circle',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1.5',
    'rounded-full px-3 py-1.5',
    'text-xs font-medium',
    $config['color'],
]) }}>

    <x-icon
        :name="$config['icon']"
        class="size-4 shrink-0"
    />

    {{ $label ?? $config['label'] }}

</span>