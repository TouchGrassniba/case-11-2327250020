@php
    $announcementThemes = [
        'indigo',
        'soft',
        'dark',
    ];
@endphp

<x-peserta-layout title="Dashboard">

    {{-- ====================================== --}}
    {{-- 1. IMMERSIVE HERO SECTION --}}
    {{-- ====================================== --}}

    <section class="relative isolate flex
                    min-h-[520px] items-center
                    justify-center overflow-hidden
                    rounded-xl bg-linear-to-br
                    from-slate-900 via-indigo-950
                    to-indigo-900 px-6 py-20
                    sm:py-24">

        {{-- Background Glow --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   left-1/2 top-1/2 -z-10
                   size-96 -translate-x-1/2
                   -translate-y-1/2 rounded-full
                   bg-indigo-500/30 blur-3xl
                   sm:size-[600px]"
        ></div>


        {{-- Rotating Geometry --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   left-1/2 top-1/2 -z-10
                   size-[440px]
                   -translate-x-1/2
                   -translate-y-1/2
                   sm:size-[600px]"
        >

            <div class="absolute inset-0
                        rounded-[35%]
                        border border-indigo-300/20
                        motion-safe:animate-[spin_40s_linear_infinite]">
            </div>

            <div class="absolute inset-10 rotate-45
                        rounded-[35%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-20 rotate-75
                        rounded-[35%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-28
                        rounded-full
                        border border-indigo-300/20">
            </div>

        </div>


        {{-- Large Background Heroicon --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   inset-0 -z-10 flex
                   items-center justify-center"
        >

            <x-icon
                name="academic-cap"
                class="size-[300px] -rotate-12
                       text-indigo-400/25
                       sm:size-[440px]
                       lg:size-[520px]"
            />

        </div>


        {{-- Hero Content --}}
        <div data-peserta-reveal
             class="relative mx-auto w-full
                    max-w-4xl text-center">

            <div class="inline-flex items-center
                        gap-2 rounded-full border
                        border-indigo-300/30
                        bg-white/5 px-4 py-2
                        text-xs font-medium
                        tracking-widest
                        text-indigo-200
                        backdrop-blur-sm">

                <x-icon
                    name="sparkles"
                    class="size-4"
                />

                YOUR LEARNING JOURNEY

            </div>

            <h1 class="mt-8 text-5xl font-semibold
                       leading-[1.05]
                       tracking-[-0.045em]
                       text-white sm:text-6xl
                       lg:text-7xl">

                Explore. Learn. Grow.

            </h1>

            <h2 class="mt-6 text-xl font-medium
                       text-indigo-100 sm:text-2xl">

                Selamat datang kembali,
                {{ $user->name }}.

            </h2>

            <p class="mx-auto mt-5 max-w-xl
                      text-sm leading-relaxed
                      text-indigo-200 sm:text-base">

                Temukan pengalaman belajar baru,
                perluas wawasan, dan bangun
                koneksi melalui berbagai seminar
                yang tersedia.

            </p>


            {{-- Hero Actions --}}
            <div class="mt-10 flex flex-col
                        items-center justify-center
                        gap-3 sm:flex-row">

                <a
                    href="#seminar"
                    class="group inline-flex w-full
                           items-center justify-center
                           gap-3 rounded-lg bg-white
                           px-7 py-4 text-sm
                           font-semibold text-indigo-900
                           transition-colors
                           hover:bg-indigo-100
                           sm:w-auto"
                >

                    Jelajahi Seminar

                    <x-icon
                        name="arrow-up-right"
                        class="size-5 transition-transform
                               motion-safe:group-hover:translate-x-0.5
                               motion-safe:group-hover:-translate-y-0.5"
                    />

                </a>

                <a
                    href="{{ route('peserta.registrations.index') }}"
                    class="inline-flex w-full
                           items-center justify-center
                           gap-3 rounded-lg border
                           border-white/30 bg-white/5
                           px-7 py-4 text-sm
                           font-semibold text-white
                           backdrop-blur-sm
                           transition-colors
                           hover:bg-white/15
                           sm:w-auto"
                >

                    Pendaftaran Saya

                    <x-icon
                        name="arrow-right"
                        class="size-5"
                    />

                </a>

            </div>

        </div>

    </section>


    {{-- ====================================== --}}
    {{-- 2. UPCOMING CONFIRMED SEMINARS --}}
    {{-- ====================================== --}}

    @if ($upcomingSeminars->isNotEmpty())

        <section data-peserta-reveal
                 class="pt-10">

            <div class="mb-6 flex flex-wrap
                        items-end justify-between gap-4">

                <div>

                    <span class="text-xs font-semibold
                                 uppercase tracking-widest
                                 text-indigo-600">

                        Your Schedule

                    </span>

                    <h2 class="mt-3 text-2xl font-bold
                               tracking-tight sm:text-3xl">

                        Seminar mendatang.

                    </h2>

                    <p class="mt-2 text-sm text-slate-500">

                        Kegiatan yang telah terkonfirmasi
                        dan akan Anda ikuti.

                    </p>

                </div>

                <a
                    href="{{ route('peserta.registrations.index') }}"
                    class="inline-flex items-center gap-2
                           text-sm font-medium
                           text-indigo-600
                           hover:text-indigo-700"
                >

                    Lihat Jadwal Saya

                    <x-icon
                        name="arrow-up-right"
                        class="size-4"
                    />

                </a>

            </div>


            <div class="divide-y divide-slate-200
                        overflow-hidden rounded-xl
                        border border-slate-200
                        bg-white">

                @foreach ($upcomingSeminars as $registration)

                    @php
                        $seminar = $registration->seminar;
                    @endphp

                    <a
                        href="{{ route(
                            'peserta.registrations.show',
                            $registration
                        ) }}"
                        class="group flex items-center
                               gap-4 p-4 transition-colors
                               hover:bg-slate-50 sm:p-5"
                    >

                        {{-- Date --}}
                        <div class="flex size-16 shrink-0
                                    flex-col items-center
                                    justify-center rounded-lg
                                    bg-indigo-50
                                    text-indigo-600">

                            <span class="font-mono text-xl
                                         font-semibold">

                                {{ $seminar->event_date->format('d') }}

                            </span>

                            <span class="text-[10px]
                                         font-medium uppercase">

                                {{ $seminar->event_date
                                    ->locale('id')
                                    ->translatedFormat('M') }}

                            </span>

                        </div>

                        {{-- Seminar Information --}}
                        <div class="min-w-0 flex-1">

                            <h3 class="font-semibold
                                       group-hover:text-indigo-600">

                                {{ $seminar->title }}

                            </h3>

                            <div class="mt-2 flex flex-wrap
                                        items-center gap-x-4
                                        gap-y-2 text-xs
                                        text-slate-500">

                                <span class="inline-flex
                                             items-center gap-1.5">

                                    <x-icon
                                        name="clock"
                                        class="size-4"
                                    />

                                    {{ $seminar->event_date->format('H:i') }}

                                </span>

                                <span class="inline-flex
                                             items-center gap-1.5">

                                    <x-icon
                                        name="map-pin"
                                        class="size-4 shrink-0"
                                    />

                                    {{ $seminar->location }}

                                </span>

                            </div>

                        </div>

                        <x-icon
                            name="arrow-up-right"
                            class="size-5 shrink-0
                                   text-slate-400
                                   group-hover:text-indigo-600"
                        />

                    </a>

                @endforeach

            </div>

        </section>

    @endif


    {{-- ====================================== --}}
    {{-- 3. SEMINAR DISCOVERY SECTION --}}
    {{-- ====================================== --}}

    <section
        id="seminar"
        class="scroll-mt-24 py-12 sm:py-16"
    >

        {{-- Section Header --}}
        <div data-peserta-reveal
             class="mb-8 flex flex-wrap
                    items-end justify-between gap-4">

            <div class="max-w-2xl">

                <span class="text-xs font-semibold
                             uppercase tracking-widest
                             text-indigo-600">

                    Discover

                </span>

                <h2 class="mt-4 text-3xl font-bold
                           tracking-tight sm:text-4xl">

                    Temukan seminar berikutnya.

                </h2>

                <p class="mt-4 text-sm
                          leading-relaxed
                          text-slate-500 sm:text-base">

                    Jelajahi berbagai kesempatan belajar
                    dan temukan seminar yang sesuai
                    dengan minat Anda.

                </p>

            </div>

            <x-button
                variant="secondary"
                :href="route('peserta.seminars.index')"
            >

                Lihat Semua Seminar

                <x-icon
                    name="arrow-up-right"
                    class="size-4"
                />

            </x-button>

        </div>


        {{-- Seminar Grid --}}
        <div class="grid grid-cols-1 gap-6
                    md:grid-cols-2 xl:grid-cols-3">

            @forelse ($seminars as $seminar)

                <div data-peserta-reveal
                     class="h-full">

                    <x-seminar-card
                        :seminar="$seminar"
                        :href="route(
                            'peserta.seminars.show',
                            $seminar
                        )"
                    />

                </div>

            @empty

                <x-empty-state
                    icon="calendar-days"
                    title="Belum ada seminar baru"
                    description="Nantikan seminar berikutnya yang dapat Anda ikuti."
                    class="col-span-full"
                />

            @endforelse

        </div>

    </section>


    {{-- ====================================== --}}
    {{-- 4. ANNOUNCEMENTS SECTION --}}
    {{-- ====================================== --}}

    <section class="border-t border-slate-200
                    py-12 sm:py-16">

        {{-- Section Header --}}
        <div data-peserta-reveal
             class="mb-8 flex flex-wrap
                    items-end justify-between gap-4">

            <div class="max-w-2xl">

                <span class="text-xs font-semibold
                             uppercase tracking-widest
                             text-indigo-600">

                    Stay Updated

                </span>

                <h2 class="mt-4 text-3xl font-bold
                           tracking-tight sm:text-4xl">

                    Jangan lewatkan informasi.

                </h2>

                <p class="mt-4 text-sm
                          leading-relaxed
                          text-slate-500 sm:text-base">

                    Tetap terhubung dengan informasi
                    terbaru dari penyelenggara seminar.

                </p>

            </div>

            <x-button
                variant="secondary"
                :href="route('peserta.announcements.index')"
            >

                Semua Pengumuman

                <x-icon
                    name="arrow-up-right"
                    class="size-4"
                />

            </x-button>

        </div>


        {{-- Announcement Grid --}}
        <div class="grid grid-cols-1 gap-6
                    md:grid-cols-2 xl:grid-cols-3">

            @forelse ($announcements as $announcement)

                <div data-peserta-reveal
                     class="h-full">

                    <x-announcement-card
                        :announcement="$announcement"
                        :href="route(
                            'peserta.announcements.show',
                            $announcement
                        )"
                        :theme="$announcementThemes[$loop->index % 3]"
                    />

                </div>

            @empty

                <x-empty-state
                    icon="megaphone"
                    title="Belum ada pengumuman"
                    description="Informasi terbaru akan ditampilkan di sini."
                    class="col-span-full"
                />

            @endforelse

        </div>

    </section>

</x-peserta-layout>