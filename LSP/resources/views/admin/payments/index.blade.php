@php
    $filters = request()->only([
        'search',
        'status',
        'seminar_id',
        'page',
    ]);

    $indexUrl = route(
        'admin.payments.index',
        $filters
    );

    $hasFilter = $search !== null
        || $status
        || $seminarId;
@endphp

<x-app-layout title="Pembayaran">

    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Pembayaran Seminar"
        description="Kelola dan verifikasi pembayaran peserta seminar."
        eyebrow="Payment Management"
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
                    Daftar Pembayaran
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi konfirmasi pembayaran peserta.
                </p>
            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        px-3 py-2 text-sm text-slate-600">

                <x-icon name="wallet" class="size-5" />

                <span class="font-mono font-semibold tabular-nums">
                    {{ $payments->total() }}
                </span>

                Pembayaran

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. SEARCH & FILTER --}}
        {{-- ====================================== --}}

        <form
            action="{{ route('admin.payments.index') }}"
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
                    aria-label="Cari pembayaran"
                    placeholder="Cari peserta, kode, atau pengirim..."
                    class="block w-full rounded-lg
                           border border-slate-200 bg-white
                           py-3 pl-11 pr-4 text-sm outline-none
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
                           bg-white px-4 py-3 pr-10 text-sm
                           text-slate-900 outline-none transition
                           focus:border-indigo-600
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
                    aria-label="Filter status pembayaran"
                    class="block w-full appearance-none
                           rounded-lg border border-slate-200
                           bg-white px-4 py-3 pr-10 text-sm
                           text-slate-900 outline-none transition
                           focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

                    <option value="">
                        Semua Status
                    </option>

                    @foreach ([
                        'pending' => 'Menunggu Verifikasi',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected($status === $value)
                        >
                            {{ $label }}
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


            {{-- Filter Actions --}}
            <div class="flex items-center gap-2">

                <x-button type="submit">
                    <x-icon name="funnel" class="size-4" />
                    Filter
                </x-button>

                @if ($hasFilter)

                    <x-button
                        variant="ghost"
                        :href="route('admin.payments.index')"
                    >
                        Reset
                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 4. PAYMENT TABLE --}}
        {{-- ====================================== --}}

        @if ($payments->isNotEmpty())

            <x-table table-class="min-w-[1200px]">

                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Peserta</th>
                        <th scope="col">Seminar</th>
                        <th scope="col">Tanggal Bayar</th>
                        <th scope="col">Nominal</th>
                        <th scope="col">Metode</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($payments as $payment)

                        @php
                            $routeParams = array_merge(
                                ['payment' => $payment->id],
                                $filters
                            );

                            $participant = $payment->registration->user;

                            $initials = collect(
                                preg_split(
                                    '/\s+/',
                                    trim($participant->name)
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

                                {{ $payments->firstItem() + $loop->index }}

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

                                        <p class="font-medium">

                                            {{ $participant->name }}

                                        </p>

                                        <p class="mt-1 break-all
                                                  text-xs text-slate-500">

                                            {{ $participant->email }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Seminar --}}
                            <td>

                                <p class="max-w-64 font-medium">

                                    {{ $payment->registration->seminar->title }}

                                </p>

                                <p class="mt-2 break-all font-mono
                                          text-xs text-slate-400">

                                    {{ $payment->registration->registration_code }}

                                </p>

                            </td>


                            {{-- Payment Date --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs text-slate-500">

                                {{ $payment->payment_date
                                    ->locale('id')
                                    ->translatedFormat('d M Y, H:i') }}

                            </td>


                            {{-- Amount --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs font-medium">

                                Rp{{ number_format(
                                    $payment->amount,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            </td>


                            {{-- Payment Method --}}
                            <td>

                                <p class="text-sm font-medium">

                                    {{ $payment->payment_method }}

                                </p>

                                <p class="mt-1 text-xs text-slate-500">

                                    {{ $payment->sender_name }}

                                </p>

                            </td>


                            {{-- Status --}}
                            <td class="whitespace-nowrap">

                                <x-badge :status="$payment->status" />

                            </td>


                            {{-- Action --}}
                            <td>

                                <a
                                    href="{{ route(
                                        'admin.payments.show',
                                        $routeParams
                                    ) }}"
                                    title="Lihat Detail Pembayaran"
                                    aria-label="Lihat detail pembayaran {{ $participant->name }}"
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

                @if ($payments->hasPages())

                    {{ $payments->links() }}

                @else

                    <p class="text-sm text-slate-500">

                        Menampilkan {{ $payments->firstItem() }}
                        hingga {{ $payments->lastItem() }}
                        dari {{ $payments->total() }} pembayaran.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="px-6 pb-6">

                <x-empty-state
                    icon="wallet"
                    :title="$hasFilter
                        ? 'Pembayaran tidak ditemukan'
                        : 'Belum ada pembayaran'"
                    :description="$hasFilter
                        ? 'Coba gunakan kata kunci atau filter lainnya.'
                        : 'Konfirmasi pembayaran peserta akan ditampilkan di sini.'"
                >

                    @if ($hasFilter || $payments->total() > 0)

                        <x-button
                            variant="secondary"
                            :href="route('admin.payments.index')"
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
    {{-- 5. PAYMENT DETAIL MODAL --}}
    {{-- ====================================== --}}

    @if ($selectedPayment)

        @php
            $registration = $selectedPayment->registration;

            $participant = $registration->user;

            $seminar = $registration->seminar;

            $amountMatches =
                (string) $selectedPayment->amount
                === (string) $registration->amount_due;

            $registrationApproved =
                $registration->status === 'approved';

            $canApprove =
                $selectedPayment->status === 'pending'
                && $registrationApproved
                && $amountMatches
                && $proofAvailable;

            $proofUrl = route(
                'admin.payments.proof',
                [
                    'payment' => $selectedPayment->id,
                    'preview' => 1,
                ]
            );

            $downloadUrl = route(
                'admin.payments.proof',
                $selectedPayment
            );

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

            $paymentDetails = [
                [
                    'Nama Pengirim',
                    $selectedPayment->sender_name,
                    false,
                ],
                [
                    'Metode Pembayaran',
                    $selectedPayment->payment_method,
                    false,
                ],
                [
                    'Tanggal Pembayaran',
                    $selectedPayment->payment_date
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i'),
                    true,
                ],
                [
                    'Konfirmasi Terakhir',
                    $selectedPayment->updated_at
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i'),
                    true,
                ],
            ];
        @endphp


        <dialog
            id="payment-modal"
            open
            aria-labelledby="payment-modal-title"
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
                        id="payment-modal-title"
                        class="text-xl font-semibold tracking-tight"
                    >

                        Detail Pembayaran

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        Periksa bukti pembayaran dan
                        tentukan hasil verifikasi.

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
                            gap-6 lg:grid-cols-2">


                    {{-- ====================================== --}}
                    {{-- LEFT COLUMN --}}
                    {{-- ====================================== --}}

                    <div class="min-w-0 space-y-6">


                        {{-- 7. Payment Proof --}}
                        <section class="overflow-hidden rounded-xl
                                        border border-slate-200">

                            <div class="flex items-start gap-3 p-5">

                                <div class="flex size-11 shrink-0
                                            items-center justify-center
                                            rounded-lg bg-indigo-50
                                            text-indigo-600">

                                    <x-icon name="photo" class="size-6" />

                                </div>

                                <div>

                                    <h3 class="font-semibold">
                                        Bukti Pembayaran
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">

                                        Bukti transfer yang dikirimkan peserta.

                                    </p>

                                </div>

                            </div>


                            @if ($proofAvailable)

                                {{-- Image Preview --}}
                                <div class="mx-5 flex min-h-56
                                            items-center justify-center
                                            overflow-hidden rounded-lg
                                            border border-slate-200
                                            bg-slate-50 p-3">

                                    <a
                                        href="{{ $proofUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Buka bukti pembayaran ukuran asli"
                                        class="group block w-full
                                               cursor-zoom-in"
                                    >

                                        <img
                                            src="{{ $proofUrl }}"
                                            alt="Bukti pembayaran {{ $registration->registration_code }}"
                                            class="mx-auto max-h-[520px]
                                                   w-full rounded-lg
                                                   object-contain"
                                        >

                                    </a>

                                </div>


                                {{-- Proof Actions --}}
                                <div class="flex flex-wrap
                                            items-center gap-3 p-5">

                                    <a
                                        href="{{ $proofUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center
                                               justify-center gap-2
                                               rounded-lg border
                                               border-slate-200 bg-white
                                               px-4 py-3 text-sm
                                               font-medium text-slate-700
                                               transition-colors
                                               hover:bg-slate-50"
                                    >

                                        <x-icon
                                            name="magnifying-glass-plus"
                                            class="size-4"
                                        />

                                        Perbesar

                                    </a>

                                    <x-button
                                        variant="secondary"
                                        :href="$downloadUrl"
                                    >

                                        <x-icon
                                            name="arrow-down-tray"
                                            class="size-4"
                                        />

                                        Unduh Bukti

                                    </x-button>

                                </div>

                            @else

                                <div class="px-5 pb-5">

                                    <x-empty-state
                                        icon="photo"
                                        title="Bukti tidak tersedia"
                                        description="File bukti pembayaran tidak ditemukan pada penyimpanan."
                                    />

                                </div>

                            @endif

                        </section>


                        {{-- 8. Participant Information --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex flex-wrap items-center
                                        justify-between gap-3">

                                <div class="flex items-center gap-3">

                                    <div class="flex size-11 shrink-0
                                                items-center justify-center
                                                rounded-lg bg-indigo-50
                                                text-indigo-600">

                                        <x-icon name="user" class="size-6" />

                                    </div>

                                    <div>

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
                                                sm:grid-cols-[140px_minmax(0,1fr)]
                                                sm:items-center">

                                        <dt class="flex items-center gap-2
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


                        {{-- 9. Registration Information --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex items-center gap-3">

                                <div class="flex size-11 shrink-0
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

                                        Seminar yang diikuti peserta.

                                    </p>

                                </div>

                            </div>


                            {{-- Seminar Preview --}}
                            <div class="mt-5 flex items-center gap-4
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
                                            class="size-8"
                                        />

                                    @endif

                                </div>

                                <div class="min-w-0 flex-1">

                                    <h4 class="break-words font-semibold">

                                        {{ $seminar->title }}

                                    </h4>

                                    <p class="mt-1 font-mono
                                              text-xs text-slate-500">

                                        {{ $seminar->event_date
                                            ->locale('id')
                                            ->translatedFormat('d M Y, H:i') }}

                                    </p>

                                    <p class="mt-2 text-xs text-slate-500">

                                        {{ $seminar->location }}

                                    </p>

                                </div>

                            </div>


                            <div class="mt-5 space-y-4">

                                <div>

                                    <p class="text-xs text-slate-500">

                                        Kode Pendaftaran

                                    </p>

                                    <p class="mt-2 break-all font-mono
                                              text-sm font-medium">

                                        {{ $registration->registration_code }}

                                    </p>

                                </div>

                                <div class="flex flex-wrap items-center
                                            justify-between gap-3">

                                    <span class="text-sm text-slate-500">

                                        Status Pendaftaran

                                    </span>

                                    <x-badge
                                        :status="$registration->status"
                                    />

                                </div>

                                <x-button
                                    variant="secondary"
                                    :href="route(
                                        'admin.registrations.show',
                                        $registration
                                    )"
                                    class="w-full"
                                >

                                    Lihat Pendaftaran

                                    <x-icon
                                        name="arrow-up-right"
                                        class="size-4"
                                    />

                                </x-button>

                            </div>

                        </section>

                    </div>


                    {{-- ====================================== --}}
                    {{-- RIGHT COLUMN --}}
                    {{-- ====================================== --}}

                    <div class="min-w-0 space-y-6">


                        {{-- 10. Payment Information --}}
                        <section class="rounded-xl border
                                        border-slate-200 p-5">

                            <div class="flex items-center gap-3">

                                <div class="flex size-11 shrink-0
                                            items-center justify-center
                                            rounded-lg bg-indigo-50
                                            text-indigo-600">

                                    <x-icon name="wallet" class="size-6" />

                                </div>

                                <div>

                                    <h3 class="font-semibold">

                                        Informasi Pembayaran

                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">

                                        Detail transaksi yang dikonfirmasi.

                                    </p>

                                </div>

                            </div>


                            {{-- Payment Amount --}}
                            <div class="mt-5 rounded-xl
                                        border border-indigo-100
                                        bg-indigo-50 p-5">

                                <p class="text-xs font-medium
                                          text-indigo-600">

                                    Nominal Pembayaran

                                </p>

                                <p class="mt-3 break-all font-mono
                                          text-3xl font-semibold
                                          tracking-tight text-indigo-700
                                          tabular-nums">

                                    Rp{{ number_format(
                                        $selectedPayment->amount,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>


                            {{-- Amount Comparison --}}
                            <div class="mt-5 divide-y divide-slate-100">

                                <div class="flex flex-wrap items-center
                                            justify-between gap-3 py-3">

                                    <span class="text-sm text-slate-500">

                                        Jumlah Tagihan

                                    </span>

                                    <span class="font-mono
                                                 text-sm font-medium">

                                        Rp{{ number_format(
                                            $registration->amount_due,
                                            2,
                                            ',',
                                            '.'
                                        ) }}

                                    </span>

                                </div>

                                <div class="flex flex-wrap items-center
                                            justify-between gap-3 py-3">

                                    <span class="text-sm text-slate-500">

                                        Kesesuaian Nominal

                                    </span>

                                    @if ($amountMatches)

                                        <span class="inline-flex items-center
                                                     gap-2 text-xs font-medium
                                                     text-emerald-600">

                                            <x-icon
                                                name="check-circle"
                                                class="size-5"
                                            />

                                            Nominal Sesuai

                                        </span>

                                    @else

                                        <span class="inline-flex items-center
                                                     gap-2 text-xs font-medium
                                                     text-rose-600">

                                            <x-icon
                                                name="x-circle"
                                                class="size-5"
                                            />

                                            Nominal Tidak Sesuai

                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- Transaction Details --}}
                            <dl class="mt-3 divide-y divide-slate-100">

                                @foreach ($paymentDetails as [$label, $value, $mono])

                                    <div class="grid grid-cols-1 gap-2 py-4
                                                sm:grid-cols-[145px_minmax(0,1fr)]">

                                        <dt class="text-sm text-slate-500">

                                            {{ $label }}

                                        </dt>

                                        <dd @class([
                                            'min-w-0 break-words font-medium',
                                            'font-mono text-xs tabular-nums' => $mono,
                                            'text-sm' => !$mono,
                                        ])>

                                            {{ $value }}

                                        </dd>

                                    </div>

                                @endforeach

                            </dl>

                        </section>


                        {{-- ====================================== --}}
                        {{-- 11. PAYMENT VERIFICATION --}}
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

                                        Verifikasi Pembayaran

                                    </h3>

                                    <p class="mt-1 text-xs leading-relaxed
                                              text-slate-500">

                                        Tentukan hasil pemeriksaan transaksi.

                                    </p>

                                </div>

                            </div>


                            {{-- Current Status --}}
                            <div class="mt-5 flex flex-wrap
                                        items-center justify-between
                                        gap-3 rounded-lg bg-slate-50 p-4">

                                <span class="text-sm text-slate-500">

                                    Status Saat Ini

                                </span>

                                <x-badge
                                    :status="$selectedPayment->status"
                                />

                            </div>


                            {{-- ====================================== --}}
                            {{-- 12. PENDING STATUS --}}
                            {{-- ====================================== --}}

                            @if ($selectedPayment->status === 'pending')

                                {{-- Verification Checklist --}}
                                <div class="mt-5 space-y-3">

                                    <p class="text-sm font-medium">

                                        Pemeriksaan Sistem

                                    </p>

                                    @foreach ([
                                        [
                                            'Pendaftaran telah disetujui',
                                            $registrationApproved,
                                        ],
                                        [
                                            'Nominal sesuai dengan tagihan',
                                            $amountMatches,
                                        ],
                                        [
                                            'File bukti pembayaran tersedia',
                                            $proofAvailable,
                                        ],
                                    ] as [$label, $passed])

                                        <div class="flex items-center
                                                    gap-3 text-sm">

                                            <x-icon
                                                :name="$passed
                                                    ? 'check-circle'
                                                    : 'x-circle'"
                                                @class([
                                                    'size-5 shrink-0',
                                                    'text-emerald-600' => $passed,
                                                    'text-rose-600' => !$passed,
                                                ])
                                            />

                                            <span @class([
                                                'text-slate-600' => $passed,
                                                'text-rose-600' => !$passed,
                                            ])>

                                                {{ $label }}

                                            </span>

                                        </div>

                                    @endforeach

                                </div>


                                {{-- Approval Form --}}
                                <div class="mt-6 space-y-4">

                                    @if (!$canApprove)

                                        <div class="flex items-start gap-3
                                                    rounded-lg bg-rose-50 p-4">

                                            <x-icon
                                                name="exclamation-circle"
                                                class="size-5 shrink-0
                                                       text-rose-600"
                                            />

                                            <p class="text-xs leading-relaxed
                                                      text-rose-700">

                                                Pembayaran belum memenuhi
                                                persyaratan persetujuan.
                                                Periksa informasi transaksi.

                                            </p>

                                        </div>

                                    @else

                                        <p class="text-sm leading-relaxed
                                                  text-slate-500">

                                            Pastikan bukti pembayaran valid
                                            dan dana telah diterima sebelum
                                            menyetujui pembayaran.

                                        </p>

                                    @endif


                                    <form
                                        action="{{ route(
                                            'admin.payments.verify',
                                            $selectedPayment
                                        ) }}"
                                        method="POST"
                                        data-confirm-form
                                        data-confirm-title="Setujui pembayaran?"
                                        data-confirm-message="Pastikan bukti pembayaran valid dan dana telah diterima sebelum menyetujui pembayaran ini."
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

                                            Setujui Pembayaran

                                        </x-button>

                                    </form>

                                </div>


                                {{-- Rejection Form --}}
                                <div class="mt-6 border-t
                                            border-slate-200 pt-6">

                                    <form
                                        action="{{ route(
                                            'admin.payments.verify',
                                            $selectedPayment
                                        ) }}"
                                        method="POST"
                                        class="space-y-4"
                                        data-confirm-form
                                        data-confirm-title="Tolak pembayaran?"
                                        data-confirm-message="Pembayaran ini akan ditolak. Pastikan alasan penolakan sudah diisi."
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
                                            placeholder="Jelaskan alasan pembayaran ditolak..."
                                            :rows="4"
                                            maxlength="1000"
                                            required
                                        />

                                        <p class="text-xs leading-relaxed
                                                  text-slate-500">

                                            Alasan penolakan akan
                                            ditampilkan kepada peserta
                                            agar dapat memperbaiki
                                            konfirmasi pembayaran.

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

                                            Tolak Pembayaran

                                        </x-button>

                                    </form>

                                </div>


                                {{-- Verification Notice --}}
                                <div class="mt-6 flex items-start gap-2
                                            rounded-lg bg-amber-50 p-3">

                                    <x-icon
                                        name="exclamation-triangle"
                                        class="size-5 shrink-0
                                               text-amber-600"
                                    />

                                    <p class="text-xs leading-relaxed
                                              text-amber-700">

                                        Pembayaran yang telah disetujui
                                        tidak dapat diverifikasi ulang.
                                        Pembayaran yang ditolak dapat
                                        dikonfirmasi kembali oleh peserta.

                                    </p>

                                </div>


                            {{-- ====================================== --}}
                            {{-- 13. APPROVED STATUS --}}
                            {{-- ====================================== --}}

                            @elseif ($selectedPayment->status === 'approved')

                                <div class="mt-5 rounded-lg
                                            border border-emerald-100
                                            bg-emerald-50 p-4">

                                    <div class="flex items-center gap-2
                                                text-emerald-700">

                                        <x-icon
                                            name="check-circle"
                                            class="size-5 shrink-0"
                                        />

                                        <h4 class="text-sm font-semibold">

                                            Pembayaran Disetujui

                                        </h4>

                                    </div>

                                    <p class="mt-3 text-sm leading-relaxed
                                              text-emerald-700">

                                        Pembayaran peserta telah
                                        diverifikasi dan dinyatakan
                                        valid oleh admin.

                                    </p>

                                    @if ($registrationApproved)

                                        <div class="mt-4 border-t
                                                    border-emerald-200 pt-4">

                                            <div class="flex items-start gap-2">

                                                <x-icon
                                                    name="check-badge"
                                                    class="size-5 shrink-0
                                                           text-emerald-600"
                                                />

                                                <div>

                                                    <p class="text-sm font-semibold
                                                              text-emerald-800">

                                                        Pendaftaran Terkonfirmasi

                                                    </p>

                                                    <p class="mt-1 text-xs
                                                              leading-relaxed
                                                              text-emerald-700">

                                                        Peserta telah menyelesaikan
                                                        proses pendaftaran dan
                                                        pembayaran seminar.

                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    @endif

                                </div>


                            {{-- ====================================== --}}
                            {{-- 14. REJECTED STATUS --}}
                            {{-- ====================================== --}}

                            @elseif ($selectedPayment->status === 'rejected')

                                <div class="mt-5 rounded-lg
                                            border border-rose-100
                                            bg-rose-50 p-4">

                                    <div class="flex items-center gap-2
                                                text-rose-700">

                                        <x-icon
                                            name="x-circle"
                                            class="size-5 shrink-0"
                                        />

                                        <h4 class="text-sm font-semibold">

                                            Pembayaran Ditolak

                                        </h4>

                                    </div>

                                    <p class="mt-3 text-sm leading-relaxed
                                              text-rose-700">

                                        Peserta perlu memperbaiki
                                        konfirmasi pembayaran sebelum
                                        dapat menyelesaikan pendaftaran.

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
                                                  text-rose-700">{{ $selectedPayment->rejection_reason ?: 'Tidak ada alasan penolakan.' }}</p>

                                    </div>

                                </div>


                                <div class="mt-4 flex items-start gap-3
                                            rounded-lg bg-slate-50 p-4">

                                    <x-icon
                                        name="arrow-path"
                                        class="size-5 shrink-0
                                               text-slate-500"
                                    />

                                    <p class="text-xs leading-relaxed
                                              text-slate-600">

                                        Status akan kembali menjadi
                                        Menunggu Verifikasi setelah
                                        peserta mengirimkan ulang
                                        konfirmasi pembayaran.

                                    </p>

                                </div>

                            @endif

                        </section>

                    </div>

                </div>

            </div>


            {{-- ====================================== --}}
            {{-- 15. MODAL FOOTER --}}
            {{-- ====================================== --}}

            <div class="sticky bottom-0 z-20 flex
                        flex-wrap items-center justify-between
                        gap-3 border-t border-slate-200
                        bg-white px-6 py-4">

                <p class="break-all font-mono
                          text-xs text-slate-500">

                    {{ $registration->registration_code }}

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
        {{-- 16. MODAL INITIALIZATION --}}
        {{-- ====================================== --}}

        <script>
            (() => {

                const modal = document.getElementById(
                    'payment-modal'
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
