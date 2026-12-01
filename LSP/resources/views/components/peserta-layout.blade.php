@props([
    'title' => 'Dashboard',
])

@php
    $user = auth()->user();

    $initials = collect(
        preg_split('/\s+/', trim($user->name))
    )
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(
            mb_substr($word, 0, 1)
        ))
        ->implode('');

    $menus = [
        ['Dashboard', 'peserta.dashboard', 'peserta.dashboard'],
        ['Seminar', 'peserta.seminars.index', 'peserta.seminars.*'],
        ['Pendaftaran Saya', 'peserta.registrations.index', 'peserta.registrations.*'],
        ['Pembayaran', 'peserta.payments.index', 'peserta.payments.*'],
        ['Pengumuman', 'peserta.announcements.index', 'peserta.announcements.*'],
    ];

    $notifications = $participantNotifications ?? [];

    $notificationCount = array_sum(
        array_column($notifications, 'count')
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="motion-safe:scroll-smooth">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <title>{{ $title }} — SeminarHub</title>

    @fonts('sans')

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

</head>

<body class="flex min-h-screen flex-col
             bg-slate-50 font-sans text-slate-900
             antialiased selection:bg-indigo-100
             selection:text-indigo-700">


    {{-- ====================================== --}}
    {{-- 1. HORIZONTAL NAVBAR --}}
    {{-- ====================================== --}}

    <header class="sticky top-0 z-40
                   border-b border-slate-200
                   bg-white/95 backdrop-blur-xl">

        <nav
            aria-label="Navigasi peserta"
            class="relative mx-auto flex h-20
                   max-w-7xl items-center
                   justify-between gap-6
                   px-6 lg:px-8"
        >

            {{-- Logo --}}
            <a
                href="{{ route('peserta.dashboard') }}"
                class="flex shrink-0 items-center gap-3"
            >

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
            <div class="hidden h-full items-center
                        gap-7 xl:flex">

                @foreach ($menus as [$label, $route, $pattern])

                    @php
                        $active = request()->routeIs($pattern);
                    @endphp

                    <a
                        href="{{ route($route) }}"
                        @if ($active) aria-current="page" @endif
                        @class([
                            'relative flex h-full items-center',
                            'whitespace-nowrap text-sm font-medium',
                            'transition-colors',
                            'text-indigo-600' => $active,
                            'text-slate-600 hover:text-indigo-600' => !$active,
                        ])
                    >

                        {{ $label }}

                        @if ($active)

                            <span class="absolute inset-x-0
                                         bottom-0 h-0.5
                                         rounded-full
                                         bg-indigo-600">
                            </span>

                        @endif

                    </a>

                @endforeach

            </div>


            {{-- Desktop Profile Dropdown --}}
            <details
                data-peserta-dropdown
                class="group relative hidden xl:block"
            >

                <summary
                    aria-label="Menu akun"
                    class="flex cursor-pointer list-none
                           items-center gap-3 rounded-lg
                           p-2 transition-colors
                           hover:bg-slate-50
                           [&::-webkit-details-marker]:hidden"
                >

                    <span class="flex size-10 items-center
                                 justify-center rounded-full
                                 bg-indigo-50 text-sm
                                 font-semibold text-indigo-600">

                        {{ $initials }}

                    </span>

                    <x-icon
                        name="chevron-down"
                        class="size-4 text-slate-400
                               transition-transform
                               group-open:rotate-180"
                    />

                </summary>

                <div class="absolute right-0 top-full
                            mt-3 w-64 rounded-xl
                            border border-slate-200
                            bg-white p-2 shadow-lg">

                    <div class="border-b border-slate-200
                                px-3 py-4">

                        <p class="truncate text-sm
                                  font-semibold">

                            {{ $user->name }}

                        </p>

                        <p class="mt-1 truncate text-xs
                                  text-slate-500">

                            {{ $user->email }}

                        </p>

                    </div>

                    <a
                        href="{{ route('home') }}"
                        class="mt-2 flex items-center
                               gap-3 rounded-lg px-3 py-3
                               text-sm text-slate-600
                               hover:bg-slate-50"
                    >

                        <x-icon name="home" class="size-5" />

                        Kembali ke Beranda

                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center
                                   gap-3 rounded-lg
                                   px-3 py-3 text-sm
                                   text-rose-600
                                   hover:bg-rose-50"
                        >

                            <x-icon
                                name="arrow-right-start-on-rectangle"
                                class="size-5"
                            />

                            Logout

                        </button>

                    </form>

                </div>

            </details>


            {{-- Mobile Navigation --}}
            <details
                data-peserta-dropdown
                data-peserta-mobile-nav
                class="group xl:hidden"
            >

                <summary
                    aria-label="Buka menu navigasi"
                    class="flex size-10 cursor-pointer
                           list-none items-center
                           justify-center rounded-lg
                           border border-slate-200
                           [&::-webkit-details-marker]:hidden"
                >

                    <x-icon
                        name="bars-3"
                        class="size-6 group-open:hidden"
                    />

                    <x-icon
                        name="x-mark"
                        class="hidden size-6 group-open:block"
                    />

                </summary>

                <div class="absolute inset-x-0 top-full
                            max-h-[calc(100dvh-5rem)]
                            space-y-1 overflow-y-auto
                            border-b border-slate-200
                            bg-white p-6 shadow-lg">

                    {{-- Informasi Akun --}}
                    <div class="mb-3 flex items-center
                                gap-3 border-b
                                border-slate-200 pb-5">

                        <span class="flex size-11 shrink-0
                                     items-center
                                     justify-center
                                     rounded-full bg-indigo-50
                                     font-semibold
                                     text-indigo-600">

                            {{ $initials }}

                        </span>

                        <div class="min-w-0">

                            <p class="truncate text-sm
                                      font-semibold">

                                {{ $user->name }}

                            </p>

                            <p class="truncate text-xs
                                      text-slate-500">

                                {{ $user->email }}

                            </p>

                        </div>

                    </div>

                    @foreach ($menus as [$label, $route, $pattern])

                        @php
                            $active = request()->routeIs($pattern);
                        @endphp

                        <a
                            href="{{ route($route) }}"
                            @if ($active) aria-current="page" @endif
                            @class([
                                'block rounded-lg px-4 py-3',
                                'text-sm font-medium',
                                'bg-indigo-50 text-indigo-600' => $active,
                                'text-slate-600 hover:bg-slate-50' => !$active,
                            ])
                        >

                            {{ $label }}

                        </a>

                    @endforeach

                    <div class="mt-4 space-y-1 border-t
                                border-slate-200 pt-4">

                        <a
                            href="{{ route('home') }}"
                            class="flex items-center gap-3
                                   rounded-lg px-4 py-3
                                   text-sm text-slate-600
                                   hover:bg-slate-50"
                        >

                            <x-icon name="home" class="size-5" />

                            Kembali ke Beranda

                        </a>

                        <form action="{{ route('logout') }}"
                              method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="flex w-full items-center
                                       gap-3 rounded-lg
                                       px-4 py-3 text-sm
                                       text-rose-600
                                       hover:bg-rose-50"
                            >

                                <x-icon
                                    name="arrow-right-start-on-rectangle"
                                    class="size-5"
                                />

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            </details>

        </nav>

    </header>


    {{-- ====================================== --}}
    {{-- 2. MAIN CONTENT --}}
    {{-- ====================================== --}}

    <main class="mx-auto w-full max-w-7xl
                 min-w-0 flex-1 space-y-6
                 px-4 py-6 sm:px-6 lg:px-8">

        <x-alert />

        {{ $slot }}

    </main>


    {{-- ====================================== --}}
    {{-- 3. FOOTER --}}
    {{-- ====================================== --}}

    <footer class="border-t border-slate-200 bg-white">

        <div class="mx-auto flex max-w-7xl
                    flex-col justify-between gap-3
                    px-6 py-8 text-xs text-slate-500
                    sm:flex-row lg:px-8">

            <p>
                &copy; {{ date('Y') }} SeminarHub.
                All rights reserved.
            </p>

            <p>Explore. Learn. Grow.</p>

        </div>

    </footer>


    {{-- ====================================== --}}
    {{-- 4. FLOATING NOTIFICATION BUTTON --}}
    {{-- ====================================== --}}

    <button
        type="button"
        data-open-notifications
        aria-label="Buka notifikasi, {{ $notificationCount }} informasi status"
        aria-haspopup="dialog"
        aria-controls="participant-notifications"
        aria-expanded="false"
        class="fixed bottom-6 right-6 z-50
               inline-flex items-center gap-3
               rounded-full bg-indigo-600
               px-5 py-3.5 text-sm
               font-semibold text-white
               shadow-xl shadow-indigo-600/20
               transition duration-200
               hover:bg-indigo-700
               motion-safe:hover:-translate-y-1"
    >

        <x-icon name="bell" class="size-5" />

        Notifikasi

        @if ($notificationCount > 0)

            <span class="flex min-w-6 items-center
                         justify-center rounded-full
                         bg-white/20 px-1.5 py-1
                         font-mono text-xs
                         tabular-nums">

                {{ $notificationCount }}

            </span>

        @endif

    </button>


    {{-- ====================================== --}}
    {{-- 5. FLOATING NOTIFICATION PANEL --}}
    {{-- ====================================== --}}

    <dialog
        id="participant-notifications"
        data-notification-dialog
        aria-labelledby="notification-title"
        class="fixed bottom-20 right-4 left-auto
               top-auto m-0
               max-h-[calc(100dvh-7rem)]
               w-[calc(100vw_-_2rem)]
               max-w-md overflow-y-auto
               rounded-xl border border-slate-200
               bg-white p-0 text-slate-900
               shadow-2xl
               backdrop:bg-slate-900/15
               sm:right-6"
    >

        {{-- Notification Header --}}
        <div class="sticky top-0 z-10 flex
                    items-start justify-between
                    gap-4 border-b border-slate-200
                    bg-white p-5">

            <div class="flex items-start gap-3">

                <div class="flex size-11 shrink-0
                            items-center justify-center
                            rounded-lg bg-indigo-50
                            text-indigo-600">

                    <x-icon name="bell" />

                </div>

                <div>

                    <h2
                        id="notification-title"
                        class="text-base font-semibold"
                    >

                        Notifikasi

                    </h2>

                    <p class="mt-1 text-xs text-slate-500">

                        Informasi pendaftaran dan pembayaran Anda.

                    </p>

                </div>

            </div>

            <button
                type="button"
                autofocus
                data-close-notifications
                aria-label="Tutup notifikasi"
                class="rounded-lg p-2 text-slate-500
                       hover:bg-slate-100"
            >

                <x-icon name="x-mark" class="size-5" />

            </button>

        </div>


        {{-- Notification Content --}}
        <div class="space-y-2 p-4">

            @forelse ($notifications as $notification)

                <a
                    href="{{ $notification['href'] }}"
                    class="group flex items-start gap-3
                           rounded-lg border
                           border-transparent p-3
                           transition-colors
                           hover:border-slate-200
                           hover:bg-slate-50"
                >

                    <div class="flex size-10 shrink-0
                                items-center justify-center
                                rounded-lg
                                {{ $notification['color'] }}">

                        <x-icon
                            :name="$notification['icon']"
                            class="size-5"
                        />

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="text-sm font-semibold
                                   group-hover:text-indigo-600">

                            {{ $notification['title'] }}

                        </h3>

                        <p class="mt-1 text-xs
                                  leading-relaxed
                                  text-slate-500">

                            {{ $notification['description'] }}

                        </p>

                    </div>

                    <x-icon
                        name="chevron-right"
                        class="mt-1 size-4 shrink-0
                               text-slate-400"
                    />

                </a>

            @empty

                <div class="px-4 py-10 text-center">

                    <div class="mx-auto flex size-16
                                items-center justify-center
                                rounded-xl bg-slate-50
                                text-slate-400">

                        <x-icon
                            name="bell-slash"
                            class="size-8"
                        />

                    </div>

                    <h3 class="mt-4 text-sm font-semibold">

                        Belum ada notifikasi

                    </h3>

                    <p class="mt-2 text-xs
                              leading-relaxed
                              text-slate-500">

                        Informasi status terbaru akan
                        ditampilkan di sini.

                    </p>

                </div>

            @endforelse

        </div>


        {{-- Notification Footer --}}
        <div class="sticky bottom-0 border-t
                    border-slate-200 bg-white p-4">

            <x-button
                variant="secondary"
                :href="route('peserta.registrations.index')"
                class="w-full"
            >

                Lihat Semua Pendaftaran

                <x-icon
                    name="arrow-right"
                    class="size-4"
                />

            </x-button>

        </div>

    </dialog>

    <dialog
        id="site-confirmation-modal"
        aria-labelledby="site-confirmation-title"
        class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-900/40 backdrop:backdrop-blur-sm"
    >

        <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6">

            <div class="flex items-start gap-3">

                <div
                    data-confirm-icon
                    class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"
                >

                    <x-icon name="shield-check" class="size-6" />

                </div>

                <div>

                    <h2
                        id="site-confirmation-title"
                        data-confirm-title
                        class="text-lg font-semibold text-slate-900"
                    >

                        Konfirmasi tindakan

                    </h2>

                    <p class="mt-1 text-sm leading-relaxed text-slate-500">

                        Periksa kembali tindakan ini sebelum melanjutkan.

                    </p>

                </div>

            </div>

            <button
                type="button"
                data-confirm-cancel
                aria-label="Tutup dialog konfirmasi"
                class="rounded-lg p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700"
            >

                <x-icon name="x-mark" class="size-5" />

            </button>

        </div>

        <div class="space-y-6 p-6">

            <p
                data-confirm-message
                class="text-sm leading-relaxed text-slate-600"
            ></p>

            <div class="flex justify-end gap-3">

                <button
                    type="button"
                    data-confirm-cancel
                    class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50"
                >

                    Batal

                </button>

                <button
                    type="button"
                    data-confirm-submit
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                >

                    Lanjutkan

                </button>

            </div>

        </div>

    </dialog>

</body>
</html>
