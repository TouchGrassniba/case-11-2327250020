@php
    $hasFilter =
        ($search !== null && $search !== '')
        || $kategori !== null
        || $availability !== null
        || $sort !== 'upcoming';
@endphp

<x-peserta-layout title="Seminar">

    {{-- ====================================== --}}
    {{-- 1. HERO SECTION --}}
    {{-- ====================================== --}}

    <section class="relative isolate flex min-h-[320px]
                    items-center overflow-hidden
                    rounded-xl bg-linear-to-br
                    from-slate-900 via-indigo-950
                    to-indigo-800
                    px-6 py-16 sm:px-10 lg:px-14">

        {{-- Background Glow --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   -right-24 -top-32 -z-10
                   size-[500px] rounded-full
                   bg-indigo-500/25 blur-3xl"
        ></div>


        {{-- Decorative Geometry --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   -right-24 top-1/2 -z-10
                   hidden size-[440px]
                   -translate-y-1/2
                   rounded-[35%]
                   border border-indigo-300/20
                   motion-safe:animate-[spin_45s_linear_infinite]
                   md:block"
        >

            <div class="absolute inset-10 rotate-45
                        rounded-[30%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-20 rotate-75
                        rounded-[30%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-28 rounded-full
                        border border-indigo-300/25">
            </div>

        </div>


        {{-- Decorative Icon --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   right-10 top-1/2 -z-10
                   hidden -translate-y-1/2
                   lg:block"
        >

            <x-icon
                name="academic-cap"
                class="size-[260px] -rotate-12
                       text-indigo-300/20"
            />

        </div>


        {{-- Hero Content --}}
        <div
            data-peserta-reveal
            class="max-w-3xl"
        >

            <p class="inline-flex items-center gap-2
                      text-xs font-semibold uppercase
                      tracking-widest text-indigo-200">

                <x-icon
                    name="sparkles"
                    class="size-5"
                />

                Discover New Opportunities

            </p>

            <h1 class="mt-6 text-4xl font-semibold
                       leading-tight tracking-tight
                       text-white sm:text-5xl lg:text-6xl">

                Find your next<br class="hidden sm:block">
                seminar.

            </h1>

            <p class="mt-5 max-w-xl text-sm
                      leading-relaxed text-indigo-200
                      sm:text-base">

                Temukan kesempatan belajar yang sesuai
                dengan minat Anda. Perluas wawasan,
                tingkatkan keterampilan, dan bangun
                koneksi baru melalui SeminarHub.

            </p>

            <a
                href="#katalog"
                class="mt-8 inline-flex items-center gap-3
                       rounded-lg bg-white px-5 py-3
                       text-sm font-semibold text-indigo-950
                       transition-colors hover:bg-indigo-50"
            >

                Jelajahi Seminar

                <x-icon
                    name="arrow-down"
                    class="size-4"
                />

            </a>

        </div>

    </section>


    {{-- ====================================== --}}
    {{-- 2. CATALOG HEADER --}}
    {{-- ====================================== --}}

    <section
        id="katalog"
        class="scroll-mt-28 py-8 sm:py-12"
    >

        <div
            data-peserta-reveal
            class="flex flex-wrap items-end
                   justify-between gap-4"
        >

            <div>

                <p class="text-xs font-semibold uppercase
                          tracking-widest text-indigo-600">

                    Explore Seminar

                </p>

                <h2 class="mt-3 text-3xl font-semibold
                           tracking-tight sm:text-4xl">

                    Seminar untuk Anda.

                </h2>

                <p class="mt-3 text-sm leading-relaxed
                          text-slate-500">

                    Pilih seminar yang ingin Anda ikuti
                    dan mulai perjalanan belajar berikutnya.

                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        bg-white px-4 py-3
                        text-sm text-slate-600">

                <x-icon
                    name="calendar-days"
                    class="size-5 text-indigo-600"
                />

                <span class="font-mono font-semibold
                             tabular-nums">

                    {{ $seminars->total() }}

                </span>

                Seminar ditemukan

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. SEARCH, FILTER & SORT --}}
        {{-- ====================================== --}}

        <form
            action="{{ route('peserta.seminars.index') }}#katalog"
            method="GET"
            data-peserta-reveal
            class="mt-8 grid items-end gap-4
                   rounded-xl border border-slate-200
                   bg-white p-4 sm:grid-cols-2
                   xl:grid-cols-[minmax(0,1fr)_repeat(3,minmax(0,160px))_auto]
                   sm:p-5"
        >

            {{-- Search --}}
            <div class="space-y-2">

                <label
                    for="seminar-search"
                    class="block text-xs font-medium
                           text-slate-500"
                >

                    Pencarian

                </label>

                <div class="relative">

                    <x-icon
                        name="magnifying-glass"
                        class="pointer-events-none absolute
                               left-3 top-1/2 size-5
                               -translate-y-1/2
                               text-slate-400"
                    />

                    <input
                        id="seminar-search"
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        maxlength="100"
                        placeholder="Cari seminar, pembicara, atau lokasi..."
                        class="block w-full rounded-lg
                               border border-slate-200
                               bg-white py-3 pl-11 pr-4
                               text-sm text-slate-900
                               outline-none
                               placeholder:text-slate-400
                               focus:border-indigo-600
                               focus:ring-2
                               focus:ring-indigo-600/20"
                    >

                </div>

            </div>


            <div class="space-y-2">

                <label for="kategori" class="block text-xs font-medium text-slate-500">
                    Kategori
                </label>

                <x-select
                    name="kategori"
                    :value="$kategori"
                    placeholder="Semua Kategori"
                    :options="array_combine(\App\Models\Seminar::KATEGORI, \App\Models\Seminar::KATEGORI)"
                />

            </div>


            {{-- Availability --}}
            <div class="space-y-2">

                <label
                    for="availability"
                    class="block text-xs font-medium
                           text-slate-500"
                >

                    Ketersediaan

                </label>

                <x-select
                    name="availability"
                    :value="$availability"
                    placeholder="Semua Seminar"
                    :options="[
                        'available' => 'Kuota Tersedia',
                        'full' => 'Kuota Penuh',
                    ]"
                />

            </div>


            {{-- Sorting --}}
            <div class="space-y-2">

                <label
                    for="sort"
                    class="block text-xs font-medium
                           text-slate-500"
                >

                    Urutkan

                </label>

                <x-select
                    name="sort"
                    :value="$sort"
                    :options="[
                        'upcoming' => 'Jadwal Terdekat',
                        'newest' => 'Seminar Terbaru',
                        'price_low' => 'Harga Terendah',
                        'price_high' => 'Harga Tertinggi',
                    ]"
                />

            </div>


            {{-- Filter Actions --}}
            <div class="flex items-center gap-2">

                <x-button
                    type="submit"
                    class="flex-1 xl:flex-none"
                >

                    <x-icon
                        name="magnifying-glass"
                        class="size-4"
                    />

                    Cari

                </x-button>

                @if ($hasFilter)

                    <x-button
                        variant="ghost"
                        :href="route('peserta.seminars.index') . '#katalog'"
                    >

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 4. SEARCH INFORMATION --}}
        {{-- ====================================== --}}

        @if ($hasFilter)

            <div class="mt-6 flex flex-wrap
                        items-center gap-2
                        text-sm text-slate-500">

                <x-icon
                    name="funnel"
                    class="size-4 text-indigo-600"
                />

                Menampilkan {{ $seminars->total() }} seminar

                @if ($search !== null && $search !== '')

                    untuk

                    <span class="break-all font-semibold
                                 text-slate-900">

                        "{{ $search }}"

                    </span>

                @endif

            </div>

        @endif


        {{-- ====================================== --}}
        {{-- 5. SEMINAR GRID --}}
        {{-- ====================================== --}}

        @if ($seminars->isNotEmpty())

            <div class="mt-8 grid grid-cols-1 gap-6
                        md:grid-cols-2 xl:grid-cols-3">

                @foreach ($seminars as $seminar)

                    <div
                        data-peserta-reveal
                        class="h-full"
                    >

                        <x-seminar-card
                            :seminar="$seminar"
                            :href="route('peserta.seminars.show', $seminar)"
                            class="h-full"
                        />

                    </div>

                @endforeach

            </div>


            {{-- ====================================== --}}
            {{-- 6. PAGINATION --}}
            {{-- ====================================== --}}

            <div class="mt-10 border-t
                        border-slate-200 pt-6">

                @if ($seminars->hasPages())

                    {{ $seminars->fragment('katalog')->links() }}

                @else

                    <p class="text-center text-sm text-slate-500">

                        Menampilkan {{ $seminars->total() }}
                        seminar yang tersedia.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="mt-8" data-peserta-reveal>

                <x-empty-state
                    icon="academic-cap"
                    :title="$hasFilter
                        ? 'Seminar tidak ditemukan'
                        : 'Belum ada seminar tersedia'"
                    :description="$hasFilter
                        ? 'Coba gunakan kata kunci atau filter lainnya.'
                        : 'Seminar terbaru akan ditampilkan ketika pendaftaran dibuka.'"
                >

                    @if ($hasFilter || $seminars->total() > 0)

                        <x-button
                            variant="secondary"
                            :href="route('peserta.seminars.index') . '#katalog'"
                        >

                            <x-icon
                                name="arrow-path"
                                class="size-4"
                            />

                            Reset Pencarian

                        </x-button>

                    @else

                        <x-button
                            variant="secondary"
                            :href="route('peserta.dashboard')"
                        >

                            <x-icon
                                name="arrow-left"
                                class="size-4"
                            />

                            Kembali ke Dashboard

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>

</x-peserta-layout>