@php
    $user = auth()->user();

    $navigation = [
        'seminar' => 'Seminar',
        'alur-pendaftaran' => 'Alur Pendaftaran',
        'pengumuman' => 'Pengumuman',
    ];

    $steps = [
        [
            'number' => '01',
            'icon' => 'user-plus',
            'title' => 'Buat akun',
            'description' =>
                'Daftarkan akun dan tunggu persetujuan admin.',
            'delay' => 'delay-0',
        ],
        [
            'number' => '02',
            'icon' => 'calendar-days',
            'title' => 'Pilih seminar',
            'description' =>
                'Temukan seminar yang sesuai dengan minat
                            Anda dan ajukan pendaftaran.',
            'delay' => 'delay-100',
        ],
        [
            'number' => '03',
            'icon' => 'wallet',
            'title' => 'Lakukan pembayaran',
            'description' =>
                'Setelah pendaftaran diterima, lakukan
                            transfer dan unggah bukti pembayaran.',
            'delay' => 'delay-200',
        ],
        [
            'number' => '04',
            'icon' => 'check-circle',
            'title' => 'Ikuti seminar',
            'description' =>
                'Setelah pembayaran disetujui,
                            Anda siap mengikuti seminar.',
            'delay' => 'delay-300',
        ],
    ];

    $delays = [
        'delay-0',
        'delay-100',
        'delay-200',
    ];

    $announcementThemes = [
        'indigo',
        'soft',
        'dark',
    ];

    if ($user?->isAdmin()) {
        $catalogUrl = route('admin.seminars.index');
        $catalogLabel = 'Kelola Seminar';
    } elseif ($user?->isApproved()) {
        $catalogUrl = route('peserta.seminars.index');
        $catalogLabel = 'Lihat Semua Seminar';
    } elseif ($user) {
        $catalogUrl = route('account.status');
        $catalogLabel = 'Lihat Status Akun';
    } else {
        $catalogUrl = route('register');
        $catalogLabel = 'Daftar untuk Mengikuti Seminar';
    }
@endphp

<!DOCTYPE html>
<html lang="id" class="motion-safe:scroll-smooth">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Temukan dan ikuti seminar melalui SeminarHub.">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <title>SeminarHub — Belajar Tanpa Batas</title>

    @fonts('sans')

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

</head>

<body class="flex min-h-screen flex-col bg-white
             font-sans text-slate-900 antialiased
             selection:bg-indigo-100
             selection:text-indigo-700">

    {{-- ====================================== --}}
    {{-- LANDING PAGE PRELOADER --}}
    {{-- ====================================== --}}

    <div id="home-preloader" hidden aria-hidden="true" class="fixed inset-0 z-[100] bg-slate-900
           transition-opacity duration-350
           motion-reduce:transition-none">

        <div class="flex min-h-dvh items-center
                justify-center px-12 sm:px-20">

            <div class="w-full max-w-xl">

                {{-- Animated landing logo --}}
                <div class="mb-10 flex justify-center">

                    <img
                        src="{{ asset('images/logo.jpg') }}"
                        alt="SeminarHub"
                        class="size-28 rounded-3xl object-cover shadow-2xl shadow-indigo-950/50 motion-safe:animate-pulse"
                    >

                </div>

                {{-- Progress Track --}}
                <div data-preloader-track class="relative">

                    {{-- Percentage Indicator --}}
                    <div class="absolute bottom-full
                            left-[var(--loading-progress,0%)]
                            h-12 border-l border-dashed
                            border-slate-500">

                        <div class="absolute -left-1 -top-3
                                flex items-center gap-2
                                whitespace-nowrap">

                            <span class="size-2.5
                                     bg-indigo-400">
                            </span>

                            <span data-preloader-percent class="font-mono text-lg
                                   font-medium text-white">
                                0%
                            </span>

                        </div>

                    </div>

                    {{-- Loading Bar --}}
                    <div class="h-3 overflow-hidden
                            bg-slate-800">

                        <div class="h-full
                               w-[var(--loading-progress,0%)]
                               bg-linear-to-r
                               from-indigo-950
                               via-indigo-600
                               to-indigo-200"></div>

                    </div>

                </div>

                {{-- Brand --}}
                <p class="mt-6 text-xs font-medium
                      uppercase tracking-[0.3em]
                      text-slate-400">

                    SeminarHub

                </p>

            </div>

        </div>

    </div>

    {{-- Menampilkan preloader sebelum halaman dirender sepenuhnya --}}
    <script>
        (() => {
            const preloader = document.getElementById(
                'home-preloader'
            );

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            if (reducedMotion) return;

            preloader.hidden = false;

            document.documentElement.classList.add(
                'overflow-hidden'
            );

            // Fallback apabila landing.js gagal dimuat.
            setTimeout(() => {
                if (!preloader.hidden) {
                    preloader.hidden = true;

                    document.documentElement.classList.remove(
                        'overflow-hidden'
                    );
                }
            }, 3500);
        })();
    </script>
    {{-- ====================================== --}}
    {{-- 1. PUBLIC NAVBAR --}}
    {{-- ====================================== --}}

    <header data-public-navbar class="sticky top-0 z-50 border-b border-transparent
               bg-white/90 backdrop-blur-xl
               transition-shadow duration-300">

        <nav aria-label="Navigasi utama" class="relative mx-auto flex h-20 max-w-7xl
                   items-center justify-between px-6 lg:grid lg:grid-cols-[1fr_auto_1fr]
                   lg:px-8">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="SeminarHub"
                    class="size-11 shrink-0 rounded-lg object-contain"
                >

                <span class="text-lg font-bold tracking-tight">

                    SeminarHub

                </span>

            </a>


            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-8 lg:flex lg:justify-self-center">

                @foreach ($navigation as $anchor => $label)

                    <a href="#{{ $anchor }}" class="text-sm font-medium
                                           text-slate-600 transition-colors
                                           hover:text-indigo-600">

                        {{ $label }}

                    </a>

                @endforeach

            </div>


            {{-- Desktop Authentication --}}
            <div class="hidden items-center gap-3 lg:flex lg:justify-self-end">

                @auth

                    <x-button :href="route('dashboard')">

                        Dashboard

                    </x-button>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <x-button type="submit" variant="ghost" class="text-rose-600 hover:bg-rose-50
                                   hover:text-rose-700">

                            <x-icon name="arrow-right-start-on-rectangle" class="size-5" />

                            Logout

                        </x-button>

                    </form>

                @else

                    <x-button variant="ghost" :href="route('login')">
                        Masuk
                    </x-button>

                    <x-button :href="route('register')">

                        Daftar Sekarang

                        <x-icon name="arrow-right" class="size-4" />

                    </x-button>

                @endauth

            </div>


            {{-- Mobile Navigation --}}
            <details class="group lg:hidden" data-mobile-nav>

                <summary aria-label="Menu navigasi" class="flex size-10 cursor-pointer list-none
                           items-center justify-center rounded-lg
                           border border-slate-200
                           [&::-webkit-details-marker]:hidden">

                    <x-icon name="bars-3" class="group-open:hidden" />

                    <x-icon name="x-mark" class="hidden group-open:block" />

                </summary>

                <div class="absolute inset-x-0 top-full
                            space-y-2 border-b border-slate-200
                            bg-white p-6 shadow-sm">

                    @foreach ($navigation as $anchor => $label)

                        <a href="#{{ $anchor }}" class="block rounded-lg px-4 py-3
                                               text-sm font-medium
                                               hover:bg-indigo-50
                                               hover:text-indigo-600">

                            {{ $label }}

                        </a>

                    @endforeach

                    <div class="border-t border-slate-200 pt-4">

                        @auth

                            <div class="grid grid-cols-2 gap-3">

                                <x-button :href="route('dashboard')" class="w-full">

                                    Dashboard

                                </x-button>

                                <form action="{{ route('logout') }}" method="POST">

                                    @csrf

                                    <x-button type="submit" variant="ghost" class="w-full bg-rose-50 text-rose-600
                                   hover:bg-rose-100 hover:text-rose-700">

                                        <x-icon name="arrow-right-start-on-rectangle" class="size-5" />

                                        Logout

                                    </x-button>

                                </form>

                            </div>

                        @else

                            <div class="grid grid-cols-2 gap-3">

                                <x-button variant="secondary" :href="route('login')">
                                    Masuk
                                </x-button>

                                <x-button :href="route('register')">
                                    Daftar
                                </x-button>

                            </div>

                        @endauth

                    </div>

                </div>

            </details>

        </nav>

    </header>


    <main class="flex-1">

        {{-- ====================================== --}}
        {{-- 2. HERO SECTION --}}
        {{-- ====================================== --}}

        <section id="beranda" class="relative isolate flex
                   min-h-[calc(100svh-5rem)]
                   items-center justify-center
                   overflow-hidden bg-white
                   px-6 py-24 lg:py-32">

            {{-- Left Geometric Decoration --}}
            <div aria-hidden="true" class="pointer-events-none absolute
                       -left-48 top-1/4 -z-10
                       hidden size-96 lg:block">

                <div class="absolute inset-0 rounded-[35%]
                            border border-indigo-100
                            motion-safe:animate-[spin_35s_linear_infinite]">

                    <span class="absolute left-1/2 top-0
                                 size-3 rounded-full
                                 bg-indigo-400">
                    </span>

                </div>

                <div class="absolute inset-6 rotate-45
                            rounded-[35%]
                            border border-indigo-200">
                </div>

                <div class="absolute inset-12 rotate-75
                            rounded-[35%]
                            border border-indigo-100">
                </div>

                <div class="absolute inset-20 rotate-105
                            rounded-[35%]
                            border border-indigo-300">
                </div>

            </div>


            {{-- Right Geometric Decoration --}}
            <div aria-hidden="true" class="pointer-events-none absolute
                       -right-48 bottom-16 -z-10
                       hidden size-96 lg:block">

                <div class="absolute inset-0 rounded-full
                            border border-indigo-100
                            motion-safe:animate-[spin_28s_linear_infinite]">

                    <span class="absolute left-1/2 top-0
                                 size-4 rounded-full
                                 bg-indigo-300">
                    </span>

                </div>

                @foreach ([
                        'inset-6',
                        'inset-12',
                        'inset-20',
                        'inset-28',
                    ] as $inset)

                    <div class="absolute {{ $inset }}
                                            rounded-full
                                            border border-indigo-200">
                    </div>

                @endforeach

            </div>


            {{-- Hero Content --}}
            <div class="mx-auto w-full max-w-5xl text-center">

                <div data-reveal>

                    <span class="inline-flex items-center gap-2
                                 rounded-full border
                                 border-indigo-100 bg-indigo-50
                                 px-4 py-2 text-xs
                                 font-semibold text-indigo-700">

                        <x-icon name="sparkles" class="size-4" />

                        Platform Seminar Digital

                    </span>

                </div>

                <h1 class="mt-8 text-5xl font-bold
                           leading-[1.08]
                           tracking-[-0.045em]
                           sm:text-6xl lg:text-7xl xl:text-8xl">

                    <span data-reveal class="block delay-100">

                        Belajar tanpa batas.

                    </span>

                    <span data-reveal class="mt-2 block text-indigo-600
                               delay-200">

                        Berkembang bersama.

                    </span>

                </h1>

                <p data-reveal class="mx-auto mt-8 max-w-2xl
                           text-base leading-relaxed
                           text-slate-500 delay-300
                           sm:text-xl">

                    Temukan seminar, perluas wawasan,
                    dan bangun koneksi melalui pengalaman
                    belajar yang lebih bermakna.

                </p>

                <div data-reveal class="mt-10 flex flex-col items-center
                           justify-center gap-4
                           delay-500 sm:flex-row">

                    <x-button href="#seminar" class="group w-full px-8 py-4 sm:w-auto">

                        Jelajahi Seminar

                    </x-button>

                    <x-button variant="secondary" href="#alur-pendaftaran" class="w-full px-8 py-4 sm:w-auto">

                        Cara Mendaftar

                    </x-button>

                </div>

                <a href="#seminar" aria-label="Lihat katalog seminar" data-reveal class="mx-auto mt-20 flex size-11
                           items-center justify-center
                           rounded-full border
                           border-slate-200 text-slate-400
                           transition-colors delay-500
                           hover:border-indigo-600
                           hover:text-indigo-600">

                    <x-icon name="arrow-down" />

                </a>

            </div>

        </section>


        {{-- ====================================== --}}
        {{-- 3. KATALOG SEMINAR AKTIF --}}
        {{-- ====================================== --}}

        <section id="seminar" class="scroll-mt-20 border-y border-slate-100
                   bg-slate-50 py-24 lg:py-32">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                {{-- Section Header --}}
                <div data-reveal class="max-w-3xl">

                    <span class="text-xs font-semibold uppercase
                                 tracking-widest text-indigo-600">

                        01 / Explore

                    </span>

                    <h2 class="mt-4 text-4xl font-bold
                               tracking-tight sm:text-5xl">

                        Temukan seminar pilihan.

                    </h2>

                    <p class="mt-5 text-base leading-relaxed
                              text-slate-500 sm:text-lg">

                        Jelajahi berbagai seminar dan temukan
                        kesempatan baru untuk mengembangkan
                        pengetahuan serta keterampilan Anda.

                    </p>

                </div>


                {{-- Seminar Grid --}}
                <div class="mt-12 grid grid-cols-1 gap-6
                            sm:grid-cols-2 lg:grid-cols-3">

                    @forelse ($seminars as $seminar)

                        @php
                            $seminarUrl = match (true) {
                                $user?->isAdmin() =>
                                    route(
                                        'admin.seminars.show',
                                        $seminar
                                    ),

                                $user?->isApproved() =>
                                    route(
                                        'peserta.seminars.show',
                                        $seminar
                                    ),

                                $user !== null =>
                                    route('account.status'),

                                default =>
                                    route('login'),
                            };
                        @endphp

                        <div data-reveal class="h-full
                                               {{ $delays[$loop->index % 3] }}">

                            <x-seminar-card :seminar="$seminar" :href="$seminarUrl" />

                        </div>

                    @empty

                        <x-empty-state icon="calendar-days" title="Belum ada seminar aktif"
                            description="Nantikan informasi seminar berikutnya." class="col-span-full" />

                    @endforelse

                </div>


                {{-- Catalog Action --}}
                @if ($seminars->isNotEmpty())

                    <div data-reveal class="mt-12 text-center">

                        <x-button variant="secondary" :href="$catalogUrl">

                            {{ $catalogLabel }}

                            <x-icon name="arrow-right" class="size-4" />

                        </x-button>

                    </div>

                @endif

            </div>

        </section>


        {{-- ====================================== --}}
        {{-- 4. ALUR PENDAFTARAN --}}
        {{-- ====================================== --}}

        <section id="alur-pendaftaran" class="scroll-mt-20 bg-white
                   py-24 lg:py-32">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                {{-- Section Header --}}
                <div data-reveal class="mx-auto max-w-3xl text-center">

                    <span class="text-xs font-semibold uppercase
                                 tracking-widest text-indigo-600">

                        02 / How It Works

                    </span>

                    <h2 class="mt-4 text-4xl font-bold
                               tracking-tight sm:text-5xl">

                        Empat langkah sederhana.

                    </h2>

                    <p class="mt-5 text-base leading-relaxed
                              text-slate-500 sm:text-lg">

                        Mulai perjalanan belajar Anda melalui
                        proses pendaftaran yang mudah
                        dan terstruktur.

                    </p>

                </div>


                {{-- Four-Step Process --}}
                <div class="relative mt-16 grid grid-cols-1
                            gap-12 sm:grid-cols-2
                            lg:grid-cols-4 lg:gap-6">

                    {{-- Connecting Line --}}
                    <div aria-hidden="true" class="absolute left-[12.5%]
                               right-[12.5%] top-9 hidden
                               border-t-2 border-dashed
                               border-indigo-200 lg:block"></div>

                    @foreach ($steps as $step)

                        <div data-reveal class="relative text-center
                                               {{ $step['delay'] }}">

                            <div class="mx-auto flex size-[72px]
                                                    items-center justify-center
                                                    rounded-xl border
                                                    border-indigo-100
                                                    bg-indigo-50
                                                    text-indigo-600">

                                <x-icon :name="$step['icon']" class="size-8" />

                            </div>

                            <span class="mt-6 block font-mono
                                                     text-xs font-medium
                                                     text-indigo-600">

                                STEP {{ $step['number'] }}

                            </span>

                            <h3 class="mt-3 text-xl
                                                   font-semibold tracking-tight">

                                {{ $step['title'] }}

                            </h3>

                            <p class="mx-auto mt-3 max-w-xs
                                                  text-sm leading-relaxed
                                                  text-slate-500">

                                {{ $step['description'] }}

                            </p>

                        </div>

                    @endforeach

                </div>


                {{-- Registration Action --}}
                <div data-reveal class="mt-16 text-center">

                    @auth

                        <x-button :href="route('dashboard')">

                            Buka Dashboard

                        </x-button>

                    @else

                        <x-button :href="route('register')" class="px-8 py-4">

                            Mulai Sekarang

                            <x-icon name="arrow-right" class="size-4" />

                        </x-button>

                    @endauth

                </div>

            </div>

        </section>


        {{-- ====================================== --}}
        {{-- 5. PENGUMUMAN TERBARU --}}
        {{-- ====================================== --}}

        <section id="pengumuman" class="scroll-mt-20 border-t border-slate-100
                   bg-slate-50 py-24 lg:py-32">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                {{-- Section Header --}}
                <div data-reveal class="max-w-3xl">

                    <span class="text-xs font-semibold uppercase
                                 tracking-widest text-indigo-600">

                        03 / Stay Updated

                    </span>

                    <h2 class="mt-4 text-4xl font-bold
                               tracking-tight sm:text-5xl">

                        Jangan lewatkan informasi.

                    </h2>

                    <p class="mt-5 text-base leading-relaxed
                              text-slate-500 sm:text-lg">

                        Tetap terhubung dengan pengumuman
                        terbaru, informasi seminar,
                        serta kegiatan mendatang.

                    </p>

                </div>


                {{-- Announcement Grid --}}
                <div class="mt-12 grid grid-cols-1
                            gap-6 md:grid-cols-3">

                    @forelse ($announcements as $announcement)

                        @php
                            $announcementUrl = match (true) {
                                $user?->isAdmin() =>
                                    route(
                                        'admin.announcements.edit',
                                        $announcement
                                    ),

                                $user?->isApproved() =>
                                    route(
                                        'peserta.announcements.show',
                                        $announcement
                                    ),

                                $user !== null =>
                                    route('account.status'),

                                default =>
                                    route('login'),
                            };

                            $index = $loop->index % 3;
                        @endphp

                        <div data-reveal class="h-full {{ $delays[$index] }}">

                            <x-announcement-card :announcement="$announcement" :href="$announcementUrl"
                                :theme="$announcementThemes[$index]" />

                        </div>

                    @empty

                        <x-empty-state icon="megaphone" title="Belum ada pengumuman"
                            description="Informasi terbaru akan ditampilkan di sini." class="col-span-full" />

                    @endforelse

                </div>

            </div>

        </section>

    </main>


    {{-- ====================================== --}}
    {{-- 6. FOOTER --}}
    {{-- ====================================== --}}

    <footer class="border-t border-slate-200 bg-white">

        <div class="mx-auto max-w-7xl
                    px-6 py-12 lg:px-8">

            <div class="flex flex-col justify-between
                        gap-10 md:flex-row md:items-start">

                <div class="max-w-sm">

                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">

                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="SeminarHub"
                            class="size-10 shrink-0 rounded-lg object-contain"
                        >

                        <span class="text-lg font-bold">

                            SeminarHub

                        </span>

                    </a>

                    <p class="mt-5 text-sm leading-relaxed
                              text-slate-500">

                        Platform pendaftaran seminar digital
                        untuk memperluas wawasan,
                        mengembangkan kemampuan,
                        dan membangun koneksi baru.

                    </p>

                </div>

                <div>

                    <h3 class="text-sm font-semibold">

                        Navigasi

                    </h3>

                    <div class="mt-4 flex flex-col
                                gap-3 text-sm text-slate-500">

                        @foreach ($navigation as $anchor => $label)

                            <a href="#{{ $anchor }}" class="hover:text-indigo-600">

                                {{ $label }}

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>

            <div class="mt-10 flex flex-col
                        justify-between gap-3
                        border-t border-slate-200
                        pt-6 text-xs text-slate-500
                        sm:flex-row">

                <p>

                    &copy; {{ date('Y') }} SeminarHub.
                    All rights reserved.

                </p>

                <p>Learn. Connect. Grow.</p>

            </div>

        </div>

    </footer>

</body>

</html>
