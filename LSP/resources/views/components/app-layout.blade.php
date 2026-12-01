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

</body>
</html>