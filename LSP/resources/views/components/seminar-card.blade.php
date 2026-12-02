@props([
    'seminar',
    'href',
])

@php
    $remaining = max(
        0,
        $seminar->quota - $seminar->approved_count
    );

    $isClosed =
        $seminar->status !== 'open' ||
        $seminar->registration_deadline->isPast() ||
        $seminar->event_date->lessThanOrEqualTo(now());

    $status = $isClosed
        ? 'closed'
        : ($remaining > 0 ? 'open' : 'full');

    $statusLabel = match ($status) {
        'open' => 'Pendaftaran Dibuka',
        'closed' => 'Pendaftaran Ditutup',
        'full' => 'Kuota Penuh',
    };

    $decimals = str_ends_with(
        (string) $seminar->price,
        '.00'
    ) ? 0 : 2;
@endphp

<article {{ $attributes->class([
    'group flex h-full flex-col overflow-hidden',
    'rounded-xl border border-slate-200 bg-white',
    'transition duration-300',
    'hover:border-indigo-300 hover:shadow-lg',
    'motion-safe:hover:-translate-y-1',
]) }}>

    {{-- Poster --}}
    <div class="relative aspect-[16/10]
                overflow-hidden bg-indigo-50">

        @if ($seminar->poster)

            <img
                src="{{ asset('storage/' . $seminar->poster) }}"
                alt="Poster {{ $seminar->title }}"
                loading="lazy"
                class="size-full object-cover
                       transition-transform duration-700
                       motion-safe:group-hover:scale-105"
            >

        @else

            <div class="relative isolate flex size-full
                        items-center justify-center
                        overflow-hidden">

                <div aria-hidden="true"
                     class="absolute -right-12 -top-12
                            -z-10 size-48 rounded-full
                            border border-indigo-200">
                </div>

                <div aria-hidden="true"
                     class="absolute -bottom-16 -left-12
                            -z-10 size-48 rounded-full
                            border border-indigo-200">
                </div>

                <div class="flex flex-col items-center gap-4">

                    <x-icon
                        name="academic-cap"
                        class="size-16 text-indigo-400"
                    />

                    <span class="text-xs font-semibold uppercase
                                 tracking-widest text-indigo-600">

                        SeminarHub

                    </span>

                </div>

            </div>

        @endif

        <x-badge
            :status="$status"
            :label="$statusLabel"
            class="absolute left-4 top-4"
        />

    </div>

    {{-- Informasi Seminar --}}
    <div class="flex flex-1 flex-col p-6">

        @if ($seminar->kategori)
            <x-badge
                :status="$seminar->kategori"
                :label="$seminar->kategori"
                class="mb-3 self-start"
            />
        @endif

        <h3 class="line-clamp-2 text-xl
                   font-semibold tracking-tight">

            {{ $seminar->title }}

        </h3>

        <p class="mt-3 line-clamp-2 text-sm
                  leading-relaxed text-slate-500">

            {{ $seminar->description }}

        </p>

        <div class="my-6 space-y-3 text-sm text-slate-500">

            <div class="flex items-center gap-3">

                <x-icon
                    name="calendar-days"
                    class="size-5 shrink-0"
                />

                <span class="font-mono text-xs">

                    {{ $seminar->event_date
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i') }}

                </span>

            </div>

            <div class="flex items-start gap-3">

                <x-icon
                    name="map-pin"
                    class="size-5 shrink-0"
                />

                <span>{{ $seminar->location }}</span>

            </div>

            <div class="flex items-center gap-3">

                <x-icon
                    name="user-group"
                    class="size-5 shrink-0"
                />

                <span>{{ $remaining }} kuota tersisa</span>

            </div>

        </div>

        {{-- Harga dan Tombol Detail --}}
        <div class="mt-auto flex items-center justify-between
                    gap-3 border-t border-slate-200 pt-5">

            <div>

                <p class="text-xs text-slate-500">
                    Biaya seminar
                </p>

                <p class="mt-1 font-mono text-lg font-semibold">

                    Rp{{ number_format(
                        (float) $seminar->price,
                        $decimals,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>

            <a
                href="{{ $href }}"
                aria-label="Lihat {{ $seminar->title }}"
                class="flex size-11 shrink-0 items-center
                       justify-center rounded-lg
                       bg-indigo-50 text-indigo-600
                       transition-colors
                       hover:bg-indigo-600 hover:text-white"
            >

                <x-icon name="arrow-up-right" />

            </a>

        </div>

    </div>

</article>