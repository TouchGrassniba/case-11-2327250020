@php
    $menus = [
        [
            'Dashboard',
            'squares-2x2',
            'admin.dashboard',
            'admin.dashboard'
        ],
        [
            'Data Peserta',
            'user-group',
            'admin.users.index',
            'admin.users.*'
        ],
        [
            'Data Seminar',
            'calendar-days',
            'admin.seminars.index',
            'admin.seminars.*'
        ],
        [
            'Pendaftaran',
            'clipboard-document-list',
            'admin.registrations.index',
            'admin.registrations.*'
        ],
        [
            'Pembayaran',
            'wallet',
            'admin.payments.index',
            'admin.payments.*'
        ],
        [
            'Pengumuman',
            'megaphone',
            'admin.announcements.index',
            'admin.announcements.*'
        ],
    ];
@endphp

<div class="flex h-full min-h-0 flex-col bg-white">

    {{-- Logo --}}
    <div class="flex h-16 shrink-0 items-center
                justify-between gap-3 px-5">

        <a href="{{ route('home') }}" class="flex items-center gap-3">

            <span class="flex size-9 items-center
                         justify-center rounded-lg
                         bg-indigo-600 text-white">

                <x-icon name="academic-cap" />

            </span>

            <span class="text-lg font-bold tracking-tight">
                SeminarHub
            </span>

        </a>

        <button type="button" data-close-sidebar aria-label="Tutup sidebar" class="rounded-lg p-2 text-slate-500
                   hover:bg-slate-100 lg:hidden">
            <x-icon name="x-mark" class="size-5" />
        </button>

    </div>

    {{-- Main Navigation --}}
    <nav class="min-h-0 flex-1 overflow-y-auto
                px-3 py-6" aria-label="Navigasi dashboard">

        <p class="mb-3 px-3 text-[11px]
                  font-semibold uppercase
                  tracking-widest text-slate-400">

            Admin Workspace

        </p>

        <div class="space-y-1">

            @foreach ($menus as [$label, $icon, $route, $pattern])

                @php
                    $active = request()->routeIs($pattern);
                @endphp

                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif @class([
                    'flex items-center gap-3 rounded-lg',
                    'px-3 py-2.5 text-sm font-medium',
                    'transition-colors duration-150',
                    'bg-indigo-50 text-indigo-600' => $active,
                    'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !$active,
                ])>

                    <x-icon :name="$icon" class="size-5 shrink-0" />

                    {{ $label }}

                </a>

            @endforeach

        </div>

    </nav>

    {{-- Bottom Navigation --}}
    <div class="shrink-0 space-y-1
                border-t border-slate-200 p-3">

        <a href="{{ route('home') }}" class="flex items-center gap-3
                   rounded-lg px-3 py-2.5
                   text-sm font-medium text-slate-600
                   transition-colors
                   hover:bg-slate-50 hover:text-slate-900">

            <x-icon name="home" class="size-5" />

            Kembali ke Beranda

        </a>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="flex w-full items-center gap-3
                       rounded-lg px-3 py-2.5
                       text-sm font-medium text-rose-600
                       transition-colors hover:bg-rose-50">

                <x-icon name="arrow-right-start-on-rectangle" class="size-5" />

                Logout

            </button>

        </form>

    </div>

</div>