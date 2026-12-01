@php
    $stats = [
        [
            'label' => 'Total Peserta',
            'value' => $statistics['users'],
            'icon' => 'user-group',
            'href' => route('admin.users.index'),
        ],
        [
            'label' => 'Seminar Aktif',
            'value' => $statistics['seminars'],
            'icon' => 'calendar-days',
            'href' => route('admin.seminars.index'),
        ],
        [
            'label' => 'Total Pendaftaran',
            'value' => $statistics['registrations'],
            'icon' => 'clipboard-document-list',
            'href' => route('admin.registrations.index'),
        ],
        [
            'label' => 'Pembayaran Disetujui',
            'value' => $statistics['payments'],
            'icon' => 'wallet',
            'href' => route('admin.payments.index', [
                'status' => 'approved'
            ]),
        ],
    ];

    $verificationItems = [
        [
            'label' => 'Verifikasi Akun',
            'count' => $pending['users'],
            'icon' => 'user-group',
            'href' => route('admin.users.index', [
                'status' => 'pending'
            ]),
        ],
        [
            'label' => 'Verifikasi Pendaftaran',
            'count' => $pending['registrations'],
            'icon' => 'clipboard-document-check',
            'href' => route('admin.registrations.index', [
                'status' => 'pending'
            ]),
        ],
        [
            'label' => 'Verifikasi Pembayaran',
            'count' => $pending['payments'],
            'icon' => 'credit-card',
            'href' => route('admin.payments.index', [
                'status' => 'pending'
            ]),
        ],
    ];

    $chartMax = max(1, $chart->max('total'));
@endphp

<x-app-layout title="Dashboard">

    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER & QUICK ACTIONS --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Overview"
        description="Ringkasan aktivitas dan pengelolaan seminar."
        eyebrow="Admin Dashboard"
    >

        <x-button
            variant="secondary"
            :href="route('admin.announcements.create')"
        >

            <x-icon name="megaphone" class="size-4" />

            Buat Pengumuman

        </x-button>

        <x-button :href="route('admin.seminars.create')">

            <x-icon name="plus" class="size-4" />

            Tambah Seminar

        </x-button>

    </x-page-header>


    {{-- ====================================== --}}
    {{-- 2. STATISTIC CARDS --}}
    {{-- ====================================== --}}

    <div class="grid grid-cols-1 gap-4
                sm:grid-cols-2 xl:grid-cols-4">

        @foreach ($stats as $stat)

            <a
                href="{{ $stat['href'] }}"
                class="group rounded-xl border
                       border-slate-200 bg-white p-5
                       transition-colors
                       hover:border-indigo-300"
            >

                <div class="flex items-start
                            justify-between gap-3">

                    <p class="text-sm font-medium
                              text-slate-500">

                        {{ $stat['label'] }}

                    </p>

                    <div class="flex size-10 shrink-0
                                items-center justify-center
                                rounded-lg bg-indigo-50
                                text-indigo-600">

                        <x-icon
                            :name="$stat['icon']"
                            class="size-5"
                        />

                    </div>

                </div>

                <p class="mt-4 font-mono text-3xl
                          font-semibold tabular-nums
                          tracking-tight">

                    {{ number_format(
                        $stat['value'], 0, ',', '.'
                    ) }}

                </p>

                <div class="mt-4 flex items-center
                            justify-between
                            text-xs text-slate-400">

                    <span>Lihat detail</span>

                    <x-icon
                        name="arrow-up-right"
                        class="size-4 transition-colors
                               group-hover:text-indigo-600"
                    />

                </div>

            </a>

        @endforeach

    </div>


    {{-- ====================================== --}}
    {{-- 3. CHART & VERIFICATION QUEUE --}}
    {{-- ====================================== --}}

    <div class="grid grid-cols-1 gap-6
                xl:grid-cols-3">

        {{-- Registration Activity Chart --}}
        <section class="min-w-0 rounded-xl border
                        border-slate-200 bg-white
                        p-6 xl:col-span-2">

            <div class="flex flex-wrap items-start
                        justify-between gap-3">

                <div>

                    <h2 class="font-semibold">
                        Aktivitas Pendaftaran
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Jumlah pendaftaran selama 7 hari terakhir.
                    </p>

                </div>

                <span class="inline-flex items-center
                             gap-2 rounded-lg border
                             border-slate-200 px-3 py-2
                             text-xs text-slate-500">

                    <x-icon name="calendar-days" class="size-4" />

                    7 Hari Terakhir

                </span>

            </div>

            <div class="mt-6">

                <p class="font-mono text-3xl
                          font-semibold tabular-nums">

                    {{ number_format(
                        $chart->sum('total'), 0, ',', '.'
                    ) }}

                </p>

                <p class="mt-1 text-xs text-slate-500">

                    Pendaftaran dalam periode ini

                </p>

            </div>

            {{-- Native Tailwind Bar Chart --}}
            <div class="relative mt-8">

                {{-- Gridlines --}}
                <div aria-hidden="true"
                     class="pointer-events-none absolute
                            inset-x-0 top-0 h-48
                            flex flex-col justify-between">

                    @for ($i = 0; $i < 5; $i++)

                        <div class="border-t border-dashed
                                    border-slate-200">
                        </div>

                    @endfor

                </div>

                <div class="relative grid grid-cols-7 gap-2
                            sm:gap-4">

                    @foreach ($chart as $point)

                        @php
                            $height = ($point['total'] / $chartMax) * 100;
                        @endphp

                        <div
                            class="group min-w-0"
                            title="{{ $point['date'] }}: {{ $point['total'] }} pendaftaran"
                        >

                            <div class="flex h-48 items-end
                                        justify-center">

                                <div
                                    style="--bar-height: {{ $height }}%"
                                    class="relative h-[var(--bar-height)]
                                           w-full max-w-12 rounded-t-md
                                           bg-indigo-500
                                           transition-colors
                                           group-hover:bg-indigo-600"
                                >

                                    <span class="absolute inset-x-0
                                                 -top-5 text-center
                                                 font-mono text-[10px]
                                                 text-slate-500">

                                        {{ $point['total'] }}

                                    </span>

                                </div>

                            </div>

                            <p class="mt-3 text-center
                                      font-mono text-[10px]
                                      text-slate-500 sm:text-xs">

                                {{ $point['date'] }}

                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>


        {{-- Verification Queue --}}
        <section class="rounded-xl border
                        border-slate-200 bg-white p-6">

            <h2 class="font-semibold">
                Perlu Verifikasi
            </h2>

            <p class="mt-1 text-sm text-slate-500">

                Pengajuan yang menunggu tindakan admin.

            </p>

            <div class="mt-6 divide-y divide-slate-100">

                @foreach ($verificationItems as $item)

                    <a
                        href="{{ $item['href'] }}"
                        class="group flex items-center
                               gap-3 py-4"
                    >

                        <div @class([
                            'flex size-10 shrink-0',
                            'items-center justify-center rounded-lg',
                            'bg-amber-50 text-amber-600' => $item['count'] > 0,
                            'bg-slate-100 text-slate-500' => $item['count'] === 0,
                        ])>

                            <x-icon
                                :name="$item['icon']"
                                class="size-5"
                            />

                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-sm font-medium
                                      group-hover:text-indigo-600">

                                {{ $item['label'] }}

                            </p>

                            <p class="mt-1 text-xs text-slate-500">

                                {{ $item['count'] > 0
                                    ? 'Menunggu verifikasi'
                                    : 'Tidak ada pengajuan' }}

                            </p>

                        </div>

                        <span class="font-mono text-xl
                                     font-semibold tabular-nums">

                            {{ $item['count'] }}

                        </span>

                        <x-icon
                            name="chevron-right"
                            class="size-4 shrink-0
                                   text-slate-400"
                        />

                    </a>

                @endforeach

            </div>

            {{-- Total Verified Revenue --}}
            <div class="mt-6 rounded-lg
                        border border-indigo-100
                        bg-indigo-50 p-4">

                <div class="flex items-center gap-2
                            text-indigo-600">

                    <x-icon name="banknotes" class="size-5" />

                    <p class="text-xs font-medium">

                        Total Pembayaran Disetujui

                    </p>

                </div>

                <p class="mt-3 break-all font-mono
                          text-xl font-semibold
                          text-indigo-700">

                    Rp{{ number_format(
                        $totalRevenue,
                        2,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>

        </section>

    </div>


    {{-- ====================================== --}}
    {{-- 4. RECENT REGISTRATIONS --}}
    {{-- ====================================== --}}

    <section class="overflow-hidden rounded-xl
                    border border-slate-200 bg-white">

        <div class="flex flex-wrap items-center
                    justify-between gap-4 p-6">

            <div>

                <h2 class="font-semibold">

                    Pendaftaran Terbaru

                </h2>

                <p class="mt-1 text-sm text-slate-500">

                    Lima pendaftaran seminar terakhir.

                </p>

            </div>

            <a
                href="{{ route('admin.registrations.index') }}"
                class="inline-flex items-center gap-2
                       text-sm font-medium text-indigo-600
                       hover:text-indigo-700"
            >

                Lihat Semua

                <x-icon name="arrow-right" class="size-4" />

            </a>

        </div>

        @if ($recentRegistrations->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px]
                              text-left text-sm">

                    <thead class="border-y border-slate-200
                                  bg-slate-50 text-xs
                                  font-medium text-slate-500">

                        <tr>

                            @foreach ([
                                'Peserta',
                                'Seminar',
                                'Tanggal Daftar',
                                'Pendaftaran',
                                'Pembayaran',
                                'Aksi',
                            ] as $heading)

                                <th scope="col"
                                    class="whitespace-nowrap
                                           px-6 py-3 font-medium">

                                    {{ $heading }}

                                </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($recentRegistrations as $registration)

                            <tr class="transition-colors
                                       hover:bg-slate-50">

                                <td class="px-6 py-4">

                                    <p class="font-medium">
                                        {{ $registration->user->name }}
                                    </p>

                                    <p class="mt-1 text-xs
                                              text-slate-500">

                                        {{ $registration->user->email }}

                                    </p>

                                </td>

                                <td class="px-6 py-4">

                                    <p class="font-medium">

                                        {{ $registration->seminar->title }}

                                    </p>

                                    <p class="mt-1 font-mono
                                              text-xs text-slate-400">

                                        {{ $registration->registration_code }}

                                    </p>

                                </td>

                                <td class="whitespace-nowrap
                                           px-6 py-4 font-mono
                                           text-xs text-slate-500">

                                    {{ $registration->created_at
                                        ->locale('id')
                                        ->translatedFormat('d M Y') }}

                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    <x-badge :status="$registration->status" />

                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @if ($registration->payment)

                                        <x-badge
                                            :status="$registration->payment->status"
                                        />

                                    @elseif ($registration->status === 'approved')

                                        <x-badge status="unpaid" />

                                    @else

                                        <span class="text-xs text-slate-400">
                                            Belum tersedia
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    <a
                                        href="{{ route(
                                            'admin.registrations.show',
                                            $registration
                                        ) }}"
                                        aria-label="Lihat detail pendaftaran"
                                        class="inline-flex size-9
                                               items-center justify-center
                                               rounded-lg text-slate-500
                                               hover:bg-indigo-50
                                               hover:text-indigo-600"
                                    >

                                        <x-icon
                                            name="arrow-up-right"
                                            class="size-5"
                                        />

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="px-6 pb-6">

                <x-empty-state
                    icon="clipboard-document-list"
                    title="Belum ada pendaftaran"
                    description="Pendaftaran peserta akan ditampilkan di sini."
                />

            </div>

        @endif

    </section>

</x-app-layout>