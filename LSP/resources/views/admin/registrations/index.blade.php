@php
    $filters = request()->only([
        'search',
        'status',
        'seminar_id',
        'page',
    ]);

    $indexUrl = route(
        'admin.registrations.index',
        $filters
    );
@endphp

<x-app-layout title="Pendaftaran">


    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Pendaftaran Seminar"
        description="Kelola dan verifikasi pendaftaran peserta seminar."
        eyebrow="Registration Management"
    />


    {{-- ====================================== --}}
    {{-- 2. TABLE CONTAINER --}}
    {{-- ====================================== --}}

    <section class="overflow-hidden rounded-xl
                    border border-slate-200 bg-white">

        {{-- Table Header --}}
        <div class="flex flex-wrap items-center
                    justify-between gap-4 p-6">

            <div>

                <h2 class="font-semibold">
                    Daftar Pendaftaran
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi seluruh pendaftaran seminar.
                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        px-3 py-2 text-sm text-slate-600">

                <x-icon
                    name="clipboard-document-list"
                    class="size-5"
                />

                <span class="font-mono font-semibold tabular-nums">
                    {{ $registrations->total() }}
                </span>

                Pendaftaran

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. SEARCH & FILTER --}}
        {{-- ====================================== --}}

        <form
            action="{{ route('admin.registrations.index') }}"
            method="GET"
            class="grid gap-3 px-6 pb-6
                   sm:grid-cols-2
                   2xl:grid-cols-[minmax(0,1fr)_220px_210px_auto]"
        >

            {{-- Search --}}
            <div class="relative">

                <x-icon
                    name="magnifying-glass"
                    class="pointer-events-none absolute
                           left-3 top-1/2 size-5
                           -translate-y-1/2 text-slate-400"
                />

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    maxlength="100"
                    aria-label="Cari pendaftaran"
                    placeholder="Cari kode, peserta, atau seminar..."
                    class="block w-full rounded-lg
                           border border-slate-200
                           bg-white py-3 pl-11 pr-4
                           text-sm outline-none
                           placeholder:text-slate-400
                           focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

            </div>


            {{-- Seminar Filter --}}
            <div class="relative">

                <select
                    id="filter-seminar"
                    name="seminar_id"
                    aria-label="Filter seminar"
                    class="block w-full appearance-none
                           rounded-lg border border-slate-200
                           bg-white px-4 py-3 pr-10
                           text-sm text-slate-900 outline-none
                           transition focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

                    <option value="">
                        Semua Seminar
                    </option>

                    @foreach ($seminarOptions as $id => $title)

                        <option
                            value="{{ $id }}"
                            @selected(
                                (string) $seminarId === (string) $id
                            )
                        >

                            {{ $title }}

                        </option>

                    @endforeach

                </select>

                <x-icon
                    name="chevron-down"
                    class="pointer-events-none absolute
                           right-3 top-1/2 size-4
                           -translate-y-1/2 text-slate-400"
                />

            </div>


            {{-- Status Filter --}}
            <div class="relative">

                <select
                    id="filter-status"
                    name="status"
                    aria-label="Filter status pendaftaran"
                    class="block w-full appearance-none
                           rounded-lg border border-slate-200
                           bg-white px-4 py-3 pr-10
                           text-sm text-slate-900 outline-none
                           transition focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option value="pending"
                            @selected($status === 'pending')>

                        Menunggu Verifikasi

                    </option>

                    <option value="approved"
                            @selected($status === 'approved')>

                        Disetujui

                    </option>

                    <option value="rejected"
                            @selected($status === 'rejected')>

                        Ditolak

                    </option>

                </select>

                <x-icon
                    name="chevron-down"
                    class="pointer-events-none absolute
                           right-3 top-1/2 size-4
                           -translate-y-1/2 text-slate-400"
                />

            </div>


            {{-- Filter Actions --}}
            <div class="flex items-center gap-2">

                <x-button type="submit">

                    <x-icon name="funnel" class="size-4" />

                    Filter

                </x-button>

                @if ($search !== null || $status || $seminarId)

                    <x-button
                        variant="ghost"
                        :href="route('admin.registrations.index')"
                    >

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 4. REGISTRATION TABLE --}}
        {{-- ====================================== --}}

        @if ($registrations->isNotEmpty())

            <x-table table-class="min-w-[1200px]">

                <thead>

                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Peserta</th>
                        <th scope="col">Seminar</th>
                        <th scope="col">Tanggal Daftar</th>
                        <th scope="col">Tagihan</th>
                        <th scope="col">Pendaftaran</th>
                        <th scope="col">Pembayaran</th>
                        <th scope="col">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($registrations as $registration)

                        @php
                            $routeParams = array_merge(
                                ['registration' => $registration->id],
                                $filters
                            );

                            $initials = collect(
                                preg_split(
                                    '/\s+/',
                                    trim($registration->user->name)
                                )
                            )
                                ->take(2)
                                ->map(fn ($word) =>
                                    mb_strtoupper(
                                        mb_substr($word, 0, 1)
                                    )
                                )
                                ->implode('');
                        @endphp

                        <tr>

                            {{-- Number --}}
                            <td class="font-mono text-xs text-slate-500">

                                {{ $registrations->firstItem() + $loop->index }}

                            </td>


                            {{-- Participant --}}
                            <td>

                                <div class="flex items-center gap-3">

                                    <div class="flex size-10 shrink-0
                                                items-center justify-center
                                                rounded-full bg-indigo-50
                                                text-xs font-semibold
                                                text-indigo-600">

                                        {{ $initials }}

                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-medium text-slate-900">

                                            {{ $registration->user->name }}

                                        </p>

                                        <p class="mt-1 break-all
                                                  text-xs text-slate-500">

                                            {{ $registration->user->email }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Seminar --}}
                            <td>

                                <p class="max-w-64 font-medium">

                                    {{ $registration->seminar->title }}

                                </p>

                                <p class="mt-2 break-all font-mono
                                          text-xs text-slate-400">

                                    {{ $registration->registration_code }}

                                </p>

                            </td>


                            {{-- Registration Date --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs text-slate-500">

                                {{ $registration->created_at
                                    ->locale('id')
                                    ->translatedFormat('d M Y, H:i') }}

                            </td>


                            {{-- Amount Due --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs font-medium">

                                Rp{{ number_format(
                                    $registration->amount_due,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            </td>


                            {{-- Registration Status --}}
                            <td class="whitespace-nowrap">

                                <x-badge
                                    :status="$registration->status"
                                />

                            </td>


                            {{-- Payment Status --}}
                            <td class="whitespace-nowrap">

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


                            {{-- Action --}}
                            <td>

                                <a
                                    href="{{ route(
                                        'admin.registrations.show',
                                        $routeParams
                                    ) }}"
                                    title="Lihat Detail"
                                    aria-label="Lihat detail {{ $registration->registration_code }}"
                                    class="inline-flex size-9
                                           items-center justify-center
                                           rounded-lg text-slate-500
                                           transition-colors
                                           hover:bg-indigo-50
                                           hover:text-indigo-600"
                                >

                                    <x-icon name="eye" class="size-5" />

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </x-table>


            {{-- Pagination --}}
            <div class="border-t border-slate-200 px-6 py-4">

                @if ($registrations->hasPages())

                    {{ $registrations->links() }}

                @else

                    <p class="text-sm text-slate-500">

                        Menampilkan {{ $registrations->firstItem() }}
                        hingga {{ $registrations->lastItem() }}
                        dari {{ $registrations->total() }} pendaftaran.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="px-6 pb-6">

                <x-empty-state
                    icon="clipboard-document-list"
                    :title="($search !== null || $status || $seminarId)
                        ? 'Pendaftaran tidak ditemukan'
                        : 'Belum ada pendaftaran'"
                    :description="($search !== null || $status || $seminarId)
                        ? 'Coba gunakan kata kunci atau filter lainnya.'
                        : 'Pendaftaran peserta akan ditampilkan di sini.'"
                >

                    @if (
                        $search !== null
                        || $status
                        || $seminarId
                        || $registrations->total() > 0
                    )

                        <x-button
                            variant="secondary"
                            :href="route('admin.registrations.index')"
                        >

                            <x-icon name="arrow-path" class="size-4" />

                            Reset Filter

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>


    {{-- ====================================== --}}
    {{-- 5. REGISTRATION DETAIL MODAL --}}
    {{-- ====================================== --}}

    @if ($selectedRegistration)

        @php
            $participant = $selectedRegistration->user;

            $seminar = $selectedRegistration->seminar;

            $payment = $selectedRegistration->payment;

            $remaining = max(
                0,
                $seminar->quota - $seminar->approved_count
            );

            $percentage = $seminar->quota > 0
                ? min(
                    100,
                    $seminar->approved_count / $seminar->quota * 100
                )
                : 0;

            $eventStarted = $seminar->event_date
                ->lessThanOrEqualTo(now());

            $canApprove =
                $selectedRegistration->status === 'pending'
                && !$eventStarted
                && $remaining > 0;

            $participantDetails = [
                [
                    'user',
                    'Nama Lengkap',
                    $participant->name,
                ],
                [
                    'envelope',
                    'Email',
                    $participant->email,
                ],
                [
                    'phone',
                    'Nomor Telepon',
                    $participant->phone ?: 'Tidak tersedia',
                ],
                [
                    'building-office-2',
                    'Institusi',
                    $participant->institution ?: 'Tidak tersedia',
                ],
            ];

            $registrationDetails = [
                [
                    'clipboard-document-list',
                    'Kode Pendaftaran',
                    $selectedRegistration->registration_code,
                    true,
                ],
                [
                    'calendar-days',
                    'Tanggal Pendaftaran',
                    $selectedRegistration->created_at
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i'),
                    true,
                ],
                [
                    'calendar-days',
                    'Pelaksanaan Seminar',
                    $seminar->event_date
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i'),
                    true,
                ],
                [
                    'map-pin',
                    'Lokasi',
                    $seminar->location,
                    false,
                ],
                [
                    'wallet',
                    'Jumlah Tagihan',
                    'Rp' . number_format(
                        $selectedRegistration->amount_due,
                        2,
                        ',',
                        '.'
                    ),
                    true,
                ],
            ];
        @endphp

        <dialog
            id="registration-modal"
            open
            aria-labelledby="registration-modal-title"
            class="fixed inset-0 z-50 m-auto
                   max-h-[calc(100dvh_-_2rem)]
                   w-[calc(100%_-_2rem)]
                   max-w-5xl overflow-y-auto
                   rounded-xl border border-slate-200
                   bg-white p-0 text-slate-900
                   shadow-2xl backdrop:bg-slate-900/40
                   backdrop:backdrop-blur-sm"
        >


            {{-- Modal Header --}}
            <div class="sticky top-0 z-20 flex
                        items-start justify-between gap-4
                        border-b border-slate-200
                        bg-white px-6 py-5">

                <div>

                    <h2
                        id="registration-modal-title"
                        class="text-xl font-semibold tracking-tight"
                    >

                        Detail Pendaftaran

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        Periksa informasi dan tentukan
                        hasil verifikasi pendaftaran.

                    </p>

                </div>

                <a
                    href="{{ $indexUrl }}"
                    autofocus
                    aria-label="Tutup modal"
                    class="flex size-9 shrink-0
                           items-center justify-center
                           rounded-lg text-slate-500
                           transition-colors hover:bg-slate-100"
                >

                    <x-icon name="x-mark" class="size-6" />

                </a>

            </div>


            {{-- ====================================== --}}
            {{-- 6. MODAL CONTENT --}}
            {{-- ====================================== --}}

            <div class="space-y-6 p-4 sm:p-6">

                <x-alert />

                @error('status')

                    <p class="text-sm text-rose-600">
                        {{ $message }}
                    </p>

                @enderror

                <div class="grid grid-cols-1 items-start
                            gap-6 lg:grid-cols-3">


                    {{-- ====================================== --}}
                    {{-- LEFT COLUMN --}}
                    {{-- ====================================== --}}

                    <div class="min-w-0 space-y-6 lg:col-span-2">


                        {{-- Participant Information --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex flex-wrap items-center
                                        justify-between gap-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    <div class="flex size-12 shrink-0
                                                items-center justify-center
                                                rounded-lg bg-indigo-50
                                                text-indigo-600">

                                        <x-icon name="user" class="size-6" />

                                    </div>

                                    <div class="min-w-0">

                                        <h3 class="font-semibold">
                                            Informasi Peserta
                                        </h3>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Identitas peserta terdaftar.
                                        </p>

                                    </div>

                                </div>

                                <x-badge :status="$participant->status" />

                            </div>

                            <dl class="mt-5 divide-y divide-slate-100">

                                @foreach ($participantDetails as [$icon, $label, $value])

                                    <div class="grid grid-cols-1 gap-2 py-4
                                                sm:grid-cols-[160px_minmax(0,1fr)]
                                                sm:items-center">

                                        <dt class="flex items-center gap-3
                                                   text-sm text-slate-500">

                                            <x-icon
                                                :name="$icon"
                                                class="size-5 shrink-0"
                                            />

                                            {{ $label }}

                                        </dt>

                                        <dd class="min-w-0 break-words
                                                   text-sm font-medium">

                                            {{ $value }}

                                        </dd>

                                    </div>

                                @endforeach

                            </dl>

                        </section>


                        {{-- Registration Information --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex items-center gap-3">

                                <div class="flex size-12 shrink-0
                                            items-center justify-center
                                            rounded-lg bg-indigo-50
                                            text-indigo-600">

                                    <x-icon
                                        name="clipboard-document-list"
                                        class="size-6"
                                    />

                                </div>

                                <div>

                                    <h3 class="font-semibold">
                                        Informasi Pendaftaran
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Detail seminar yang didaftarkan.
                                    </p>

                                </div>

                            </div>


                            {{-- Seminar Preview --}}
                            <div class="mt-6 flex items-center gap-4
                                        rounded-lg bg-slate-50 p-4">

                                <div class="flex h-20 w-24 shrink-0
                                            items-center justify-center
                                            overflow-hidden rounded-lg
                                            bg-indigo-50 text-indigo-400">

                                    @if ($seminar->poster)

                                        <img
                                            src="{{ asset('storage/' . $seminar->poster) }}"
                                            alt="Poster {{ $seminar->title }}"
                                            class="size-full object-cover"
                                        >

                                    @else

                                        <x-icon
                                            name="academic-cap"
                                            class="size-9"
                                        />

                                    @endif

                                </div>

                                <div class="min-w-0 flex-1">

                                    <h4 class="break-words font-semibold">

                                        {{ $seminar->title }}

                                    </h4>

                                    <p class="mt-1 text-xs text-slate-500">

                                        {{ $seminar->speaker }}

                                    </p>

                                    <a
                                        href="{{ route(
                                            'admin.seminars.show',
                                            $seminar
                                        ) }}"
                                        class="mt-3 inline-flex items-center
                                               gap-2 text-xs font-medium
                                               text-indigo-600
                                               hover:text-indigo-700"
                                    >

                                        Lihat Seminar

                                        <x-icon
                                            name="arrow-up-right"
                                            class="size-4"
                                        />

                                    </a>

                                </div>

                            </div>


                            <dl class="mt-4 divide-y divide-slate-100">

                                @foreach ($registrationDetails as [$icon, $label, $value, $mono])

                                    <div class="grid grid-cols-1 gap-2 py-4
                                                sm:grid-cols-[160px_minmax(0,1fr)]
                                                sm:items-center">

                                        <dt class="flex items-center gap-3
                                                   text-sm text-slate-500">

                                            <x-icon
                                                :name="$icon"
                                                class="size-5 shrink-0"
                                            />

                                            {{ $label }}

                                        </dt>

                                        <dd @class([
                                            'min-w-0 break-words text-sm font-medium',
                                            'font-mono text-xs tabular-nums' => $mono,
                                        ])>

                                            {{ $value }}

                                        </dd>

                                    </div>

                                @endforeach

                            </dl>

                        </section>


                        {{-- Seminar Capacity --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex flex-wrap items-center
                                        justify-between gap-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex size-11 shrink-0
                                                items-center justify-center
                                                rounded-lg bg-indigo-50
                                                text-indigo-600">

                                        <x-icon
                                            name="user-group"
                                            class="size-6"
                                        />

                                    </div>

                                    <div>

                                        <h3 class="font-semibold">
                                            Kapasitas Seminar
                                        </h3>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Jumlah pendaftaran yang disetujui.
                                        </p>

                                    </div>

                                </div>

                                <p class="font-mono text-2xl
                                          font-semibold tabular-nums">

                                    {{ $seminar->approved_count }}

                                    <span class="text-base font-normal
                                                 text-slate-400">

                                        / {{ $seminar->quota }}

                                    </span>

                                </p>

                            </div>

                            <div
                                role="progressbar"
                                aria-label="Kapasitas seminar terisi"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="{{ round($percentage, 2) }}"
                                class="mt-6 h-2 overflow-hidden
                                       rounded-full bg-slate-100"
                            >

                                <div
                                    style="--capacity: {{ $percentage }}%"
                                    @class([
                                        'h-full rounded-full w-[var(--capacity)]',
                                        'bg-indigo-600' => $remaining > 0,
                                        'bg-rose-600' => $remaining === 0,
                                    ])
                                ></div>

                            </div>

                            <div class="mt-3 flex flex-wrap items-center
                                        justify-between gap-3
                                        text-xs text-slate-500">

                                <span>

                                    {{ $remaining }} kuota tersisa

                                </span>

                                <span class="font-mono">

                                    {{ number_format(
                                        $percentage, 1, ',', '.'
                                    ) }}%

                                </span>

                            </div>

                            @if ($remaining === 0)

                                <div class="mt-5 flex items-start gap-3
                                            rounded-lg bg-rose-50 p-4">

                                    <x-icon
                                        name="exclamation-circle"
                                        class="size-5 shrink-0
                                               text-rose-600"
                                    />

                                    <p class="text-xs leading-relaxed
                                              text-rose-700">

                                        Kuota seminar telah penuh.
                                        Pendaftaran baru tidak dapat
                                        disetujui.

                                    </p>

                                </div>

                            @endif

                        </section>

                    </div>


                    {{-- ====================================== --}}
                    {{-- RIGHT COLUMN --}}
                    {{-- ====================================== --}}

                    <div class="min-w-0 space-y-6">


                        {{-- ====================================== --}}
                        {{-- 7. REGISTRATION VERIFICATION --}}
                        {{-- ====================================== --}}

                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex items-start gap-3">

                                <div class="flex size-11 shrink-0
                                            items-center justify-center
                                            rounded-lg bg-indigo-50
                                            text-indigo-600">

                                    <x-icon
                                        name="shield-check"
                                        class="size-6"
                                    />

                                </div>

                                <div>

                                    <h3 class="font-semibold">
                                        Verifikasi Pendaftaran
                                    </h3>

                                    <p class="mt-1 text-xs leading-relaxed
                                              text-slate-500">

                                        Tentukan hasil verifikasi
                                        pendaftaran peserta.

                                    </p>

                                </div>

                            </div>


                            {{-- Current Status --}}
                            <div class="mt-5 rounded-lg bg-slate-50 p-4">

                                <p class="mb-2 text-xs text-slate-500">

                                    Status Saat Ini

                                </p>

                                <x-badge
                                    :status="$selectedRegistration->status"
                                />

                            </div>


                            {{-- Pending Status --}}
                            @if ($selectedRegistration->status === 'pending')

                                <div class="mt-5 space-y-4">

                                    @if (!$canApprove)

                                        <div class="flex items-start gap-2
                                                    rounded-lg bg-rose-50
                                                    p-3 text-rose-700">

                                            <x-icon
                                                name="exclamation-circle"
                                                class="size-5 shrink-0"
                                            />

                                            <p class="text-xs leading-relaxed">

                                                @if ($eventStarted)

                                                    Seminar telah dimulai
                                                    atau berakhir.

                                                @else

                                                    Kuota seminar telah penuh.

                                                @endif

                                                Pendaftaran tidak dapat
                                                disetujui.

                                            </p>

                                        </div>

                                    @else

                                        <p class="text-sm leading-relaxed
                                                  text-slate-500">

                                            Pastikan informasi peserta
                                            dan kapasitas seminar telah
                                            diperiksa.

                                        </p>

                                    @endif


                                    {{-- Approve Form --}}
                                    <form
                                        action="{{ route(
                                            'admin.registrations.verify',
                                            $selectedRegistration
                                        ) }}"
                                        method="POST"
                                        data-confirm-form
                                        data-confirm-title="Setujui pendaftaran?"
                                        data-confirm-message="Pendaftaran ini akan disetujui dan peserta dapat melanjutkan pembayaran."
                                        data-confirm-variant="success"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="approved"
                                        >

                                        <x-button
                                            type="submit"
                                            variant="success"
                                            class="w-full"
                                            :disabled="!$canApprove"
                                        >

                                            <x-icon
                                                name="check-circle"
                                                class="size-5"
                                            />

                                            Setujui Pendaftaran

                                        </x-button>

                                    </form>

                                </div>


                                {{-- Reject Form --}}
                                <div class="mt-6 border-t
                                            border-slate-200 pt-6">

                                    <form
                                        action="{{ route(
                                            'admin.registrations.verify',
                                            $selectedRegistration
                                        ) }}"
                                        method="POST"
                                        class="space-y-4"
                                        data-confirm-form
                                        data-confirm-title="Tolak pendaftaran?"
                                        data-confirm-message="Pendaftaran ini akan ditolak. Pastikan alasan penolakan sudah diisi dengan jelas."
                                        data-confirm-variant="danger"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="rejected"
                                        >

                                        <x-textarea
                                            name="rejection_reason"
                                            label="Alasan Penolakan"
                                            placeholder="Jelaskan alasan pendaftaran ditolak..."
                                            :rows="4"
                                            maxlength="1000"
                                            required
                                        />

                                        <p class="text-xs leading-relaxed
                                                  text-slate-500">

                                            Alasan ini akan ditampilkan
                                            kepada peserta.

                                        </p>

                                        <x-button
                                            type="submit"
                                            variant="danger"
                                            class="w-full"
                                        >

                                            <x-icon
                                                name="x-circle"
                                                class="size-5"
                                            />

                                            Tolak Pendaftaran

                                        </x-button>

                                    </form>

                                </div>


                                {{-- Warning --}}
                                <div class="mt-6 flex items-start gap-2
                                            rounded-lg bg-amber-50 p-3">

                                    <x-icon
                                        name="exclamation-triangle"
                                        class="size-5 shrink-0
                                               text-amber-600"
                                    />

                                    <p class="text-xs leading-relaxed
                                              text-amber-700">

                                        Keputusan verifikasi bersifat
                                        final dan tidak dapat diubah
                                        kembali melalui halaman ini.

                                    </p>

                                </div>


                            {{-- Approved Status --}}
                            @elseif ($selectedRegistration->status === 'approved')

                                <div class="mt-5 rounded-lg
                                            bg-emerald-50 p-4">

                                    <div class="flex items-center gap-2
                                                text-emerald-700">

                                        <x-icon
                                            name="check-circle"
                                            class="size-5 shrink-0"
                                        />

                                        <h4 class="text-sm font-semibold">

                                            Pendaftaran Disetujui

                                        </h4>

                                    </div>

                                    <p class="mt-3 text-sm leading-relaxed
                                              text-emerald-700">

                                        @if ($payment?->status === 'approved')

                                            Pendaftaran dan pembayaran
                                            peserta telah terkonfirmasi.

                                        @elseif ($payment?->status === 'pending')

                                            Pendaftaran telah disetujui
                                            dan pembayaran sedang ditinjau.

                                        @elseif ($payment?->status === 'rejected')

                                            Pendaftaran telah disetujui.
                                            Peserta perlu memperbaiki
                                            konfirmasi pembayaran.

                                        @else

                                            Peserta dapat melanjutkan
                                            proses konfirmasi pembayaran.

                                        @endif

                                    </p>

                                </div>


                            {{-- Rejected Status --}}
                            @elseif ($selectedRegistration->status === 'rejected')

                                <div class="mt-5 rounded-lg bg-rose-50 p-4">

                                    <div class="flex items-center gap-2
                                                text-rose-700">

                                        <x-icon
                                            name="x-circle"
                                            class="size-5 shrink-0"
                                        />

                                        <h4 class="text-sm font-semibold">

                                            Pendaftaran Ditolak

                                        </h4>

                                    </div>

                                    <p class="mt-3 text-sm leading-relaxed
                                              text-rose-700">

                                        Peserta tidak dapat melanjutkan
                                        pembayaran untuk pendaftaran ini.

                                    </p>

                                    <div class="mt-4 border-t
                                                border-rose-200 pt-4">

                                        <p class="text-xs font-semibold
                                                  text-rose-800">

                                            Alasan Penolakan

                                        </p>

                                        <p class="mt-2 whitespace-pre-line
                                                  break-words text-sm
                                                  leading-relaxed
                                                  text-rose-700">{{ $selectedRegistration->rejection_reason ?: 'Tidak ada alasan penolakan.' }}</p>

                                    </div>

                                </div>

                            @endif

                        </section>


                        {{-- ====================================== --}}
                        {{-- 8. PAYMENT INFORMATION --}}
                        {{-- ====================================== --}}

                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex items-start gap-3">

                                <div class="flex size-11 shrink-0
                                            items-center justify-center
                                            rounded-lg bg-indigo-50
                                            text-indigo-600">

                                    <x-icon
                                        name="credit-card"
                                        class="size-6"
                                    />

                                </div>

                                <div>

                                    <h3 class="font-semibold">
                                        Informasi Pembayaran
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Status pembayaran peserta.
                                    </p>

                                </div>

                            </div>

                            <div class="mt-5 rounded-lg bg-slate-50 p-4">

                                <p class="text-xs text-slate-500">

                                    Jumlah Tagihan

                                </p>

                                <p class="mt-2 break-all font-mono
                                          text-xl font-semibold
                                          tabular-nums">

                                    Rp{{ number_format(
                                        $selectedRegistration->amount_due,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>


                            @if ($payment)

                                <div class="mt-5 space-y-4">

                                    <div class="flex flex-wrap items-center
                                                justify-between gap-3">

                                        <span class="text-xs text-slate-500">

                                            Status Pembayaran

                                        </span>

                                        <x-badge :status="$payment->status" />

                                    </div>

                                    <dl class="divide-y divide-slate-100">

                                        <div class="space-y-1 py-3">

                                            <dt class="text-xs text-slate-500">
                                                Nama Pengirim
                                            </dt>

                                            <dd class="break-words text-sm
                                                       font-medium">

                                                {{ $payment->sender_name }}

                                            </dd>

                                        </div>

                                        <div class="space-y-1 py-3">

                                            <dt class="text-xs text-slate-500">
                                                Metode Pembayaran
                                            </dt>

                                            <dd class="text-sm font-medium">

                                                {{ $payment->payment_method }}

                                            </dd>

                                        </div>

                                        <div class="space-y-1 py-3">

                                            <dt class="text-xs text-slate-500">
                                                Nominal Pembayaran
                                            </dt>

                                            <dd class="font-mono text-sm
                                                       font-medium">

                                                Rp{{ number_format(
                                                    $payment->amount,
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}

                                            </dd>

                                        </div>

                                    </dl>

                                    <x-button
                                        variant="secondary"
                                        :href="route(
                                            'admin.payments.show',
                                            $payment
                                        )"
                                        class="w-full"
                                    >

                                        Lihat Pembayaran

                                        <x-icon
                                            name="arrow-up-right"
                                            class="size-4"
                                        />

                                    </x-button>

                                </div>


                            @elseif ($selectedRegistration->status === 'approved')

                                <div class="mt-5 space-y-3">

                                    <x-badge status="unpaid" />

                                    <p class="text-xs leading-relaxed
                                              text-slate-500">

                                        Peserta belum mengirimkan
                                        konfirmasi pembayaran.

                                    </p>

                                </div>


                            @else

                                <div class="mt-5 flex items-start gap-3">

                                    <x-icon
                                        name="information-circle"
                                        class="size-5 shrink-0
                                               text-slate-400"
                                    />

                                    <p class="text-xs leading-relaxed
                                              text-slate-500">

                                        @if ($selectedRegistration->status === 'rejected')

                                            Pembayaran tidak tersedia
                                            karena pendaftaran ditolak.

                                        @else

                                            Pembayaran tersedia setelah
                                            pendaftaran disetujui admin.

                                        @endif

                                    </p>

                                </div>

                            @endif

                        </section>

                    </div>

                </div>

            </div>


            {{-- ====================================== --}}
            {{-- 9. MODAL FOOTER --}}
            {{-- ====================================== --}}

            <div class="sticky bottom-0 z-20 flex
                        flex-wrap items-center justify-between
                        gap-3 border-t border-slate-200
                        bg-white px-6 py-4">

                <p class="break-all font-mono text-xs text-slate-500">

                    {{ $selectedRegistration->registration_code }}

                </p>

                <x-button
                    variant="secondary"
                    :href="$indexUrl"
                >

                    Tutup

                </x-button>

            </div>

        </dialog>


        {{-- ====================================== --}}
        {{-- 10. VERIFICATION CONFIRMATION MODAL --}}
        {{-- ====================================== --}}

        <dialog
            id="verification-confirmation"
            aria-labelledby="verification-confirmation-title"
            class="fixed inset-0 m-auto w-[calc(100%_-_2rem)] max-w-md
                   rounded-xl border border-slate-200 bg-white p-0
                   text-slate-900 shadow-2xl
                   backdrop:bg-slate-900/40
                   backdrop:backdrop-blur-sm"
        >
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6">
                <div class="flex items-start gap-3">
                    <div id="verification-confirmation-icon" class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <x-icon name="shield-check" class="size-6" />
                    </div>
                    <div>
                        <h2 id="verification-confirmation-title" class="text-lg font-semibold">Konfirmasi tindakan</h2>
                        <p class="mt-1 text-xs text-slate-500">Periksa kembali keputusan sebelum melanjutkan.</p>
                    </div>
                </div>
                <button type="button" data-confirm-cancel aria-label="Tutup konfirmasi" class="flex size-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100">
                    <x-icon name="x-mark" class="size-6" />
                </button>
            </div>

            <div class="space-y-5 p-6">
                <p id="verification-confirmation-message" class="text-sm leading-6 text-slate-600"></p>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-confirm-cancel class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="button" data-confirm-submit class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Lanjutkan
                    </button>
                </div>
            </div>
        </dialog>


        {{-- ====================================== --}}
        {{-- 11. MODAL INITIALIZATION --}}
        {{-- ====================================== --}}

        <script>
            (() => {
                const modal = document.getElementById('verification-confirmation');
                const forms = document.querySelectorAll('[data-confirm-form]');

                if (!modal || !forms.length) return;

                const message = modal.querySelector('#verification-confirmation-message');
                const title = modal.querySelector('#verification-confirmation-title');
                const submitButton = modal.querySelector('[data-confirm-submit]');
                const icon = modal.querySelector('#verification-confirmation-icon');
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
                let pendingForm = null;

                const closeModal = () => {
                    if (modal.open) modal.close();
                };

                forms.forEach((form) => {
                    form.addEventListener('submit', (event) => {
                        event.preventDefault();
                        pendingForm = form;
                        title.textContent = form.dataset.confirmTitle;
                        message.textContent = form.dataset.confirmMessage;

                        const isDanger = form.dataset.confirmVariant === 'danger';
                        submitButton.textContent = isDanger ? 'Tolak pendaftaran' : 'Setujui pendaftaran';
                        submitButton.classList.toggle('bg-rose-600', isDanger);
                        submitButton.classList.toggle('hover:bg-rose-700', isDanger);
                        submitButton.classList.toggle('bg-indigo-600', !isDanger);
                        submitButton.classList.toggle('hover:bg-indigo-700', !isDanger);
                        icon.classList.toggle('bg-rose-50', isDanger);
                        icon.classList.toggle('text-rose-600', isDanger);
                        icon.classList.toggle('bg-indigo-50', !isDanger);
                        icon.classList.toggle('text-indigo-600', !isDanger);

                        if (!reducedMotion.matches) {
                            modal.classList.add('opacity-0', 'translate-y-4', 'transition', 'duration-200', 'ease-out');
                        }

                        modal.showModal();
                        document.documentElement.classList.add('overflow-hidden');

                        requestAnimationFrame(() => {
                            requestAnimationFrame(() => modal.classList.remove('opacity-0', 'translate-y-4'));
                        });
                    });
                });

                modal.querySelectorAll('[data-confirm-cancel]').forEach((button) => {
                    button.addEventListener('click', closeModal);
                });

                submitButton.addEventListener('click', () => {
                    if (!pendingForm) return;
                    pendingForm.submit();
                });

                modal.addEventListener('cancel', (event) => {
                    event.preventDefault();
                    closeModal();
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) closeModal();
                });

                modal.addEventListener('close', () => {
                    document.documentElement.classList.remove('overflow-hidden');
                    modal.classList.remove('opacity-0', 'translate-y-4');
                    pendingForm = null;
                });
            })();
        </script>

        <script>
            (() => {

                const modal = document.getElementById(
                    'registration-modal'
                );

                const indexUrl = @js($indexUrl);

                if (!modal) return;

                const reducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                );

                // Open modal
                if (typeof modal.showModal === 'function') {

                    modal.removeAttribute('open');

                    modal.showModal();

                }

                document.documentElement.classList.add(
                    'overflow-hidden'
                );


                // Entrance animation
                if (!reducedMotion.matches) {

                    modal.classList.add(
                        'opacity-0',
                        'translate-y-4',
                        'transition',
                        'duration-200',
                        'ease-out'
                    );

                    requestAnimationFrame(() => {

                        requestAnimationFrame(() => {

                            modal.classList.remove(
                                'opacity-0',
                                'translate-y-4'
                            );

                        });

                    });

                }


                // Close modal
                function closeModal() {

                    window.location.assign(indexUrl);

                }


                // Escape key
                modal.addEventListener('cancel', (event) => {

                    event.preventDefault();

                    closeModal();

                });


                // Backdrop click
                modal.addEventListener('click', (event) => {

                    if (event.target !== modal) return;

                    const rect = modal.getBoundingClientRect();

                    const outside =
                        event.clientX < rect.left ||
                        event.clientX > rect.right ||
                        event.clientY < rect.top ||
                        event.clientY > rect.bottom;

                    if (outside) {

                        closeModal();

                    }

                });


                // Restore document scroll
                modal.addEventListener('close', () => {

                    document.documentElement.classList.remove(
                        'overflow-hidden'
                    );

                });

            })();
        </script>

    @endif

</x-app-layout>
