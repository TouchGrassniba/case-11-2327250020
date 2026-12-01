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
@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <title>{{ $title }} — SeminarHub</title>

    @fonts('sans')

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

</head>

<body class="min-h-screen bg-slate-50
             font-sans text-slate-900 antialiased
             selection:bg-indigo-100
             selection:text-indigo-700">

    {{-- ====================================== --}}
    {{-- DESKTOP SIDEBAR --}}
    {{-- ====================================== --}}

    <aside class="fixed inset-y-0 left-0 z-40
                  hidden w-64 border-r
                  border-slate-200 bg-white lg:block">

        <x-sidebar />

    </aside>


    {{-- ====================================== --}}
    {{-- MOBILE SIDEBAR --}}
    {{-- ====================================== --}}

    <dialog
        id="mobile-sidebar"
        data-sidebar-dialog
        aria-label="Navigasi dashboard"
        class="fixed inset-y-0 left-0 right-auto
               m-0 h-dvh max-h-none w-72
               max-w-[85vw] overflow-hidden
               border-0 bg-white p-0
               backdrop:bg-slate-900/40
               lg:hidden"
    >

        <x-sidebar />

    </dialog>


    {{-- ====================================== --}}
    {{-- MAIN WRAPPER --}}
    {{-- ====================================== --}}

    <div class="flex min-h-screen min-w-0
                flex-col lg:pl-64">

        {{-- Sticky Topbar --}}
        <header class="sticky top-0 z-30
                       border-b border-slate-200
                       bg-white/95 backdrop-blur-xl">

            <div class="flex h-16 items-center
                        justify-between gap-4
                        px-4 sm:px-6 lg:px-8">

                {{-- Left --}}
                <div class="flex min-w-0
                            items-center gap-3">

                    <button
                        type="button"
                        data-open-sidebar
                        aria-label="Buka sidebar"
                        aria-controls="mobile-sidebar"
                        aria-expanded="false"
                        class="rounded-lg p-2
                               text-slate-600
                               hover:bg-slate-100
                               lg:hidden"
                    >

                        <x-icon name="bars-3" />

                    </button>

                    <span class="truncate text-sm
                                 font-medium text-slate-600">

                        {{ $title }}

                    </span>

                </div>

                {{-- User Information --}}
                <div class="flex shrink-0
                            items-center gap-3">

                    <div class="hidden text-right sm:block">

                        <p class="max-w-48 truncate
                                  text-sm font-semibold">

                            {{ $user->name }}

                        </p>

                        <p class="text-xs text-slate-500">

                            {{ $user->isAdmin() ? 'Administrator' : 'Peserta' }}

                        </p>

                    </div>

                    <div class="flex size-10
                                items-center justify-center
                                rounded-full bg-indigo-50
                                text-sm font-semibold
                                text-indigo-600">

                        {{ $initials }}

                    </div>

                </div>

            </div>

        </header>


        {{-- Page Content --}}
        <main class="min-w-0 flex-1
                     p-4 sm:p-6 lg:p-8">

            <div class="space-y-6">

                <x-alert />

                {{ $slot }}

            </div>

        </main>

    </div>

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
