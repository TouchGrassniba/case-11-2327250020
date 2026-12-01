@props([
    'title' => 'Autentikasi',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}?v=4">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}?v=4">

    <title>{{ $title }} — SeminarHub</title>

    @fonts('sans')

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])
</head>

<body class="min-h-screen bg-white font-sans
             text-slate-900 antialiased
             selection:bg-indigo-100
             selection:text-indigo-700">

    <div class="relative isolate flex min-h-screen
                flex-col overflow-hidden">

        {{-- Dekorasi geometris kiri --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute left-0
                   top-32 -z-10 hidden lg:block"
        >
            <div class="flex items-center gap-1 opacity-40">

                @foreach ([8, 14, 20, 12, 24, 16, 8] as $height)
                    <div
                        class="w-2 rounded-sm bg-indigo-200
                               even:bg-indigo-400"
                        @class([
                            'h-8' => $height === 8,
                            'h-14' => $height === 14,
                            'h-20' => $height === 20,
                            'h-12' => $height === 12,
                            'h-24' => $height === 24,
                            'h-16' => $height === 16,
                        ])
                    ></div>
                @endforeach

            </div>

            <div class="ml-20 mt-16 flex gap-1 opacity-60">

                @foreach (range(1, 10) as $pixel)
                    <div class="h-3 w-2 rounded-xs
                                bg-indigo-200
                                even:bg-indigo-500">
                    </div>
                @endforeach

            </div>
        </div>

        {{-- Dekorasi geometris kanan --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute
                   bottom-32 right-0 -z-10
                   hidden lg:block"
        >
            <div class="flex items-end gap-1 opacity-30">

                <div class="h-10 w-2 rounded-sm bg-indigo-300"></div>
                <div class="h-16 w-2 rounded-sm bg-indigo-500"></div>
                <div class="h-24 w-2 rounded-sm bg-indigo-200"></div>
                <div class="h-14 w-2 rounded-sm bg-indigo-400"></div>
                <div class="h-28 w-2 rounded-sm bg-indigo-200"></div>
                <div class="h-12 w-2 rounded-sm bg-indigo-500"></div>

            </div>
        </div>

        {{-- Header --}}
        <header class="relative z-10">

            <nav class="mx-auto flex h-20 max-w-7xl
                        items-center justify-between
                        px-6 lg:px-8">

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-3">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="SeminarHub"
                        class="size-11 shrink-0 rounded-lg object-contain"
                    >

                    <span class="text-lg font-bold
                                 tracking-tight">

                        SeminarHub

                    </span>

                </a>

                @guest

                    @if (request()->routeIs('login'))

                        <div class="flex items-center gap-4">

                            <span class="hidden text-sm
                                         text-slate-500 sm:block">
                                Belum punya akun?
                            </span>

                            <x-button
                                :href="route('register')"
                                class="py-2"
                            >
                                Daftar
                            </x-button>

                        </div>

                    @elseif (request()->routeIs('register'))

                        <div class="flex items-center gap-4">

                            <span class="hidden text-sm
                                         text-slate-500 sm:block">
                                Sudah punya akun?
                            </span>

                            <x-button
                                :href="route('login')"
                                variant="secondary"
                                class="py-2"
                            >
                                Masuk
                            </x-button>

                        </div>

                    @endif

                @endguest

            </nav>

        </header>

        {{-- Main Content --}}
        <main class="flex flex-1 flex-col
                     items-center justify-center
                     px-6 py-12 sm:py-16">

            {{ $slot }}

        </main>

        {{-- Footer --}}
        <footer class="px-6 py-6 text-center
                       text-xs text-slate-400">

            &copy; {{ date('Y') }} SeminarHub.
            All rights reserved.

        </footer>

    </div>

</body>
</html>
