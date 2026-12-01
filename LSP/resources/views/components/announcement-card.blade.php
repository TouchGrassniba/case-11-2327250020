@props([
    'announcement',
    'href',
    'theme' => 'indigo',
])

@php
    $themes = [
        'indigo' => 'bg-indigo-600 text-white',
        'soft' => 'bg-indigo-100 text-indigo-900',
        'dark' => 'bg-slate-900 text-white',
    ];

    $themeClass = $themes[$theme] ?? $themes['indigo'];
@endphp

<article {{ $attributes->class([
    'group flex h-full flex-col overflow-hidden',
    'rounded-xl border border-slate-200 bg-white',
    'transition duration-300',
    'hover:border-indigo-300 hover:shadow-lg',
    'motion-safe:hover:-translate-y-1',
]) }}>

    {{-- Banner --}}
    <div class="relative aspect-video overflow-hidden">

        @if ($announcement->image)

            <img
                src="{{ asset('storage/' . $announcement->image) }}"
                alt="{{ $announcement->title }}"
                loading="lazy"
                class="size-full object-cover
                       transition-transform duration-700
                       motion-safe:group-hover:scale-105"
            >

        @else

            <div class="relative isolate flex size-full
                        flex-col justify-between
                        overflow-hidden p-6
                        {{ $themeClass }}">

                <div aria-hidden="true"
                     class="absolute -bottom-16 -right-16
                            -z-10 size-48 rounded-full
                            border-2 border-current/10">
                </div>

                <div aria-hidden="true"
                     class="absolute -bottom-10 -right-10
                            -z-10 size-48 rounded-full
                            border-2 border-current/10">
                </div>

                <div class="flex items-center justify-between">

                    <span class="text-xs font-semibold
                                 uppercase tracking-widest
                                 opacity-70">

                        Pengumuman

                    </span>

                    <x-icon name="arrow-up-right" />

                </div>

                <p class="line-clamp-3 text-2xl
                          font-bold leading-tight tracking-tight">

                    {{ $announcement->title }}

                </p>

                <span class="text-xs font-semibold
                             tracking-widest opacity-70">

                    SEMINARHUB

                </span>

            </div>

        @endif

    </div>

    {{-- Informasi Pengumuman --}}
    <div class="flex flex-1 flex-col p-6">

        <span class="font-mono text-xs text-slate-500">

            {{ $announcement->created_at
                ->locale('id')
                ->translatedFormat('d M Y') }}

        </span>

        <h3 class="mt-3 line-clamp-2 text-xl
                   font-semibold tracking-tight">

            {{ $announcement->title }}

        </h3>

        <p class="mb-6 mt-3 line-clamp-3
                  text-sm leading-relaxed text-slate-500">

            {{ \Illuminate\Support\Str::limit(
                strip_tags($announcement->content),
                120
            ) }}

        </p>

        <a
            href="{{ $href }}"
            class="mt-auto inline-flex items-center gap-2
                   text-sm font-semibold text-indigo-600
                   hover:text-indigo-700"
        >

            Baca selengkapnya

            <x-icon
                name="arrow-right"
                class="size-4 transition-transform
                       motion-safe:group-hover:translate-x-1"
            />

        </a>

    </div>

</article>