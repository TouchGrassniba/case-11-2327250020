@php
    $filters = request()->only([
        'search',
        'status',
        'page',
    ]);

    $indexUrl = route('peserta.payments.index', $filters);

    $hasFilter = filled($search) || $status !== null;

    $tabs = [
        [null, 'Semua', 'all', 'squares-2x2'],
        ['unpaid', 'Belum Membayar', 'unpaid', 'wallet'],
        ['pending', 'Menunggu Verifikasi', 'pending', 'clock'],
        ['approved', 'Disetujui', 'approved', 'check-circle'],
        ['rejected', 'Ditolak', 'rejected', 'x-circle'],
    ];

    $money = fn($amount) =>
        'Rp' . number_format($amount, 2, ',', '.');

    $getPresentation = function ($payment) {
        return match ($payment?->status) {

            'pending' => [
                'status' => 'pending',
                'label' => 'Menunggu Verifikasi',
                'icon' => 'clock',
                'color' => 'bg-amber-50 text-amber-700',
                'description' => 'Bukti pembayaran Anda sedang diperiksa oleh admin.',
            ],

            'approved' => [
                'status' => 'approved',
                'label' => 'Pembayaran Disetujui',
                'icon' => 'check-circle',
                'color' => 'bg-emerald-50 text-emerald-700',
                'description' => 'Pembayaran telah disetujui dan pendaftaran Anda terkonfirmasi.',
            ],

            'rejected' => [
                'status' => 'rejected',
                'label' => 'Pembayaran Ditolak',
                'icon' => 'x-circle',
                'color' => 'bg-rose-50 text-rose-700',
                'description' => 'Silakan perbaiki konfirmasi pembayaran sesuai alasan penolakan.',
            ],

            default => [
                'status' => 'unpaid',
                'label' => 'Belum Membayar',
                'icon' => 'wallet',
                'color' => 'bg-indigo-50 text-indigo-700',
                'description' => 'Pendaftaran telah disetujui. Silakan lakukan pembayaran.',
            ],
        };
    };
@endphp

<x-peserta-layout title="Pembayaran">

    {{-- ================================================== --}}
    {{-- 1. HERO SECTION --}}
    {{-- ================================================== --}}

    <section class="relative isolate overflow-hidden rounded-xl
                    bg-linear-to-br from-slate-900 via-indigo-950
                    to-indigo-800 px-6 py-12 sm:px-10
                    lg:px-14 lg:py-16">

        {{-- Background Decoration --}}
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-28
                    -z-10 size-[400px] rounded-full
                    bg-indigo-500/25 blur-3xl">
        </div>

        <div aria-hidden="true" class="pointer-events-none absolute -right-16 top-1/2
                    -z-10 hidden size-[340px] -translate-y-1/2
                    rounded-[35%] border border-indigo-300/20
                    motion-safe:animate-[spin_45s_linear_infinite]
                    md:block">

            <div class="absolute inset-10 rotate-45 rounded-[35%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-20 rounded-full
                        border border-indigo-300/20">
            </div>
        </div>

        <div aria-hidden="true" class="pointer-events-none absolute right-12 top-1/2
                    -z-10 hidden -translate-y-1/2 lg:block">

            <x-icon name="wallet" class="size-56 -rotate-12 text-indigo-300/20" />

        </div>

        {{-- Hero Content --}}
        <div data-peserta-reveal class="max-w-2xl">

            <p class="flex items-center gap-2 text-xs font-semibold
                      uppercase tracking-widest text-indigo-200">

                <x-icon name="wallet" class="size-5" />

                Payment Center

            </p>

            <h1 class="mt-5 text-4xl font-semibold tracking-tight
                       text-white sm:text-5xl">

                Your payments.

            </h1>

            <p class="mt-4 max-w-lg text-sm leading-relaxed
                      text-indigo-200 sm:text-base">

                Selesaikan pembayaran seminar Anda dengan mudah
                dan pantau status konfirmasi dalam satu tempat.

            </p>

            <a href="#pembayaran" class="mt-7 inline-flex items-center gap-3 rounded-lg
                      bg-white px-5 py-3 text-sm font-semibold
                      text-indigo-950 transition-colors
                      hover:bg-indigo-50">

                Lihat Pembayaran

                <x-icon name="arrow-down" class="size-4" />

            </a>

        </div>

    </section>


    {{-- ================================================== --}}
    {{-- 2. PAYMENT CONTENT --}}
    {{-- ================================================== --}}

    <section id="pembayaran" class="scroll-mt-28 py-8 sm:py-12">

        <div data-peserta-reveal class="flex flex-wrap items-end justify-between gap-4">

            <div>

                <p class="text-xs font-semibold uppercase
                          tracking-widest text-indigo-600">

                    My Transactions

                </p>

                <h2 class="mt-3 text-3xl font-semibold
                           tracking-tight sm:text-4xl">

                    Pembayaran saya.

                </h2>

                <p class="mt-3 text-sm text-slate-500">

                    Kelola tagihan dan konfirmasi pembayaran seminar.

                </p>

            </div>

            <div class="inline-flex items-center gap-2 rounded-lg
                        border border-slate-200 bg-white
                        px-4 py-3 text-sm text-slate-600">

                <x-icon name="wallet" class="size-5 text-indigo-600" />

                <span class="font-mono font-semibold">
                    {{ $counts['all'] }}
                </span>

                Tagihan

            </div>

        </div>


        {{-- ================================================== --}}
        {{-- 3. STATUS FILTER --}}
        {{-- ================================================== --}}

        <div data-peserta-reveal class="mt-8 flex flex-wrap gap-2">

            @foreach ($tabs as [$value, $label, $key, $icon])

                @php
                    $active = $status === $value;

                    $tabFilters = array_filter(
                        [
                            'search' => $search,
                            'status' => $value,
                        ],
                        fn($item) =>
                            $item !== null && $item !== ''
                    );
                @endphp

                <a href="{{ route('peserta.payments.index', $tabFilters) }}#pembayaran" @if ($active) aria-current="page"
                @endif @class([
                        'inline-flex items-center gap-2 rounded-lg',
                        'border px-4 py-3 text-sm font-medium transition-colors',
                        'border-indigo-600 bg-indigo-600 text-white' => $active,
                        'border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-indigo-600' => !$active,
                    ])>

                    <x-icon :name="$icon" class="size-5" />

                    {{ $label }}

                    <span @class([
                        'rounded-md px-2 py-0.5 font-mono text-xs',
                        'bg-white/20 text-white' => $active,
                        'bg-slate-100 text-slate-500' => !$active,
                    ])>

                        {{ $counts[$key] }}

                    </span>

                </a>

            @endforeach

        </div>


        {{-- ================================================== --}}
        {{-- 4. SEARCH --}}
        {{-- ================================================== --}}

        <form action="{{ route('peserta.payments.index') }}#pembayaran" method="GET" class="mt-5 flex flex-col gap-3 rounded-xl
                     border border-slate-200 bg-white p-4
                     sm:flex-row sm:items-center">

            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <div class="relative min-w-0 flex-1">

                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3
                               top-1/2 size-5 -translate-y-1/2
                               text-slate-400" />

                <input type="search" name="search" value="{{ $search }}" maxlength="100" aria-label="Cari pembayaran"
                    placeholder="Cari seminar atau kode pendaftaran..." class="block w-full rounded-lg border border-slate-200
                           bg-white py-3 pl-11 pr-4 text-sm outline-none
                           placeholder:text-slate-400
                           focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20">

            </div>

            <div class="flex items-center gap-2">

                <x-button type="submit">

                    <x-icon name="magnifying-glass" class="size-4" />

                    Cari

                </x-button>

                @if ($hasFilter)

                    <x-button variant="ghost" :href="route('peserta.payments.index') . '#pembayaran'">

                        Reset

                    </x-button>

                @endif

            </div>

        </form>

        <p class="mt-6 text-sm text-slate-500">

            {{ $registrations->total() }} tagihan ditemukan.

        </p>


        {{-- ================================================== --}}
        {{-- 5. PAYMENT CARDS --}}
        {{-- ================================================== --}}

        @if ($registrations->isNotEmpty())

            <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">

                @foreach ($registrations as $registration)

                    @php
                        $seminar = $registration->seminar;
                        $payment = $registration->payment;

                        $presentation = $getPresentation($payment);

                        $paymentUrl = route(
                            'peserta.payments.create',
                            array_merge($filters, [
                                'registration_id' => $registration->id,
                            ])
                        );

                        $detailUrl = route(
                            'peserta.payments.index',
                            array_merge($filters, [
                                'detail' => $registration->id,
                            ])
                        );
                    @endphp

                    <article data-peserta-reveal class="flex h-full flex-col overflow-hidden
                                                            rounded-xl border border-slate-200
                                                            bg-white transition-shadow
                                                            hover:shadow-md">

                        {{-- Card Header --}}
                        <div class="flex items-center gap-3 border-b
                                                            border-slate-200 px-5 py-4 sm:px-6">

                            <div class="flex size-10 shrink-0 items-center
                                                                justify-center rounded-lg
                                                                bg-indigo-50 text-indigo-600">

                                <x-icon name="wallet" class="size-5" />

                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="text-xs text-slate-500">

                                    Kode Pendaftaran

                                </p>

                                <p class="mt-1 break-all font-mono
                                                                  text-xs font-medium">

                                    {{ $registration->registration_code }}

                                </p>

                            </div>

                        </div>


                        {{-- Card Body --}}
                        <div class="flex-1 space-y-5 p-5 sm:p-6">

                            <x-badge :status="$presentation['status']" :label="$presentation['label']" />

                            {{-- Seminar Information --}}
                            <div class="flex items-start gap-4">

                                <div class="flex h-20 w-24 shrink-0
                                                                    items-center justify-center
                                                                    overflow-hidden rounded-lg
                                                                    bg-indigo-50">

                                    @if ($seminar->poster)

                                        <img src="{{ asset('storage/' . $seminar->poster) }}" alt="Poster {{ $seminar->title }}"
                                            loading="lazy" class="size-full object-cover">

                                    @else

                                        <x-icon name="academic-cap" class="size-9 text-indigo-400" />

                                    @endif

                                </div>

                                <div class="min-w-0 flex-1">

                                    <h3 class="break-words text-lg
                                                                       font-semibold tracking-tight">

                                        {{ $seminar->title }}

                                    </h3>

                                    <p class="mt-2 flex items-center gap-2
                                                                      text-xs text-slate-500">

                                        <x-icon name="calendar-days" class="size-4 shrink-0" />

                                        {{ $seminar->event_date
                    ->locale('id')
                    ->translatedFormat('d F Y') }}

                                    </p>

                                </div>

                            </div>


                            {{-- Total Amount --}}
                            <div class="rounded-xl border border-indigo-100
                                                                bg-indigo-50 p-5">

                                <p class="text-xs font-medium text-indigo-600">

                                    Total Tagihan

                                </p>

                                <p class="mt-2 break-all font-mono text-3xl
                                                                  font-semibold tracking-tight
                                                                  text-indigo-900 tabular-nums">

                                    {{ $money($registration->amount_due) }}

                                </p>

                            </div>


                            {{-- Status Information --}}
                            <div class="flex items-start gap-3 rounded-lg p-4
                                                                {{ $presentation['color'] }}">

                                <x-icon :name="$presentation['icon']" class="size-5 shrink-0" />

                                <p class="text-sm leading-relaxed">

                                    {{ $presentation['description'] }}

                                </p>

                            </div>


                            {{-- Payment Information --}}
                            @if ($payment)

                                <dl class="divide-y divide-slate-100">

                                    @foreach ([
                                            ['Nama Pengirim', $payment->sender_name],
                                            ['Metode Pembayaran', $payment->payment_method],
                                            [
                                                'Tanggal Pembayaran',
                                                $payment->payment_date
                                                    ->locale('id')
                                                    ->translatedFormat('d M Y, H:i'),
                                            ],
                                        ] as [$label, $value])

                                        <div class="flex flex-wrap justify-between
                                                                                                    gap-2 py-3">

                                            <dt class="text-xs text-slate-500">

                                                {{ $label }}

                                            </dt>

                                            <dd class="break-words text-xs font-medium">

                                                {{ $value }}

                                            </dd>

                                        </div>

                                    @endforeach

                                </dl>

                            @endif


                            {{-- Rejection Reason --}}
                            @if ($payment?->status === 'rejected')

                                <div class="rounded-lg border
                                                                                border-rose-100 bg-rose-50 p-4">

                                    <p class="text-xs font-semibold text-rose-800">

                                        Alasan Penolakan

                                    </p>

                                    <p class="mt-2 whitespace-pre-line
                                                                                  break-words text-sm leading-relaxed
                                                                                  text-rose-700">{{ $payment->rejection_reason }}
                                    </p>

                                </div>

                            @endif

                        </div>


                        {{-- Card Footer --}}
                        <div class="flex flex-col gap-3 border-t
                                                            border-slate-200 bg-slate-50/50
                                                            p-5 sm:p-6">

                            @if (!$payment || $payment->status === 'rejected')

                                    <x-button :href="$paymentUrl" class="w-full">

                                        <x-icon name="wallet" class="size-5" />

                                        {{ $payment?->status === 'rejected'
                                ? 'Konfirmasi Ulang'
                                : 'Konfirmasi Pembayaran' }}

                                    </x-button>

                            @elseif ($payment->status === 'pending')

                                <x-button variant="secondary" class="w-full" disabled>

                                    <x-icon name="clock" class="size-5" />

                                    Sedang Diverifikasi

                                </x-button>

                            @elseif ($payment->status === 'approved')

                                <div class="flex items-center justify-center
                                                        gap-2 rounded-lg bg-emerald-50
                                                        px-4 py-3 text-sm font-semibold
                                                        text-emerald-700">

                                    <x-icon name="check-circle" class="size-5" />

                                    Pembayaran Berhasil

                                </div>

                                <x-button :href="$detailUrl" class="w-full">

                                    <x-icon name="ticket" class="size-5" />

                                    Lihat Tiket Digital

                                </x-button>

                            @endif

                            @if ($payment && $payment->status !== 'approved')

                                <x-button variant="secondary" :href="$detailUrl" class="w-full">

                                    <x-icon name="eye" class="size-4" />

                                    Detail Pembayaran

                                </x-button>

                            @endif

                            <a href="{{ route('peserta.registrations.show', $registration) }}" class="inline-flex items-center justify-center
                                                              gap-2 py-2 text-sm font-medium
                                                              text-indigo-600 hover:text-indigo-700">

                                Lihat Pendaftaran

                                <x-icon name="arrow-up-right" class="size-4" />

                            </a>

                        </div>

                    </article>

                @endforeach

            </div>


            {{-- Pagination --}}
            <div class="mt-8 border-t border-slate-200 pt-6">

                @if ($registrations->hasPages())

                    {{ $registrations->fragment('pembayaran')->links() }}

                @else

                    <p class="text-center text-sm text-slate-500">

                        Menampilkan {{ $registrations->firstItem() }}
                        hingga {{ $registrations->lastItem() }}
                        dari {{ $registrations->total() }} tagihan.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="mt-6">

                <x-empty-state icon="wallet" :title="$hasFilter
                ? 'Pembayaran tidak ditemukan'
                : 'Belum ada tagihan'"
                    :description="$hasFilter
                ? 'Coba gunakan kata kunci atau filter lainnya.'
                : 'Tagihan tersedia setelah pendaftaran disetujui admin.'">

                    @if ($hasFilter || $registrations->total() > 0)

                        <x-button variant="secondary" :href="route('peserta.payments.index') . '#pembayaran'">

                            <x-icon name="arrow-path" class="size-4" />

                            Reset Filter

                        </x-button>

                    @else

                        <x-button :href="route('peserta.registrations.index')">

                            Lihat Pendaftaran

                            <x-icon name="arrow-right" class="size-4" />

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>


    {{-- ================================================== --}}
    {{-- 6. PAYMENT MODAL --}}
    {{-- ================================================== --}}

    @if ($mode !== 'index' && $selectedRegistration)

        @php
            $registration = $selectedRegistration;
            $seminar = $registration->seminar;
            $payment = $registration->payment;

            $isForm = $mode === 'create';

            $isRetry = $payment?->status === 'rejected';

            $presentation = $getPresentation($payment);

            $modalTitle = $isForm
                ? ($isRetry
                    ? 'Konfirmasi Ulang Pembayaran'
                    : 'Konfirmasi Pembayaran')
                : 'Detail Pembayaran';

            $bankAvailable =
                filled($bank['bank_name'] ?? null)
                && filled($bank['account_number'] ?? null)
                && filled($bank['account_name'] ?? null);
        @endphp

        <dialog id="payment-modal" open aria-labelledby="payment-modal-title" class="fixed inset-0 z-50 m-auto
                               max-h-[calc(100dvh_-_2rem)]
                               w-[calc(100%_-_2rem)] max-w-5xl
                               overflow-y-auto rounded-xl
                               border border-slate-200 bg-white
                               p-0 text-slate-900 shadow-2xl
                               backdrop:bg-slate-900/40
                               backdrop:backdrop-blur-sm">

            {{-- Modal Header --}}
            <div class="sticky top-0 z-20 flex items-start
                                    justify-between gap-4 border-b
                                    border-slate-200 bg-white px-6 py-5">

                <div>

                    <h2 id="payment-modal-title" class="text-xl font-semibold tracking-tight">

                        {{ $modalTitle }}

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        {{ $isForm
            ? 'Lengkapi informasi transaksi Anda.'
            : 'Informasi dan status pembayaran seminar.' }}

                    </p>

                </div>

                <a href="{{ $indexUrl }}" autofocus aria-label="Tutup modal" class="flex size-9 shrink-0 items-center
                                      justify-center rounded-lg text-slate-500
                                      transition-colors hover:bg-slate-100">

                    <x-icon name="x-mark" class="size-6" />

                </a>

            </div>


            {{-- Modal Body --}}
            <div class="space-y-6 p-4 sm:p-6">

                <x-alert />
                {{-- Digital Ticket --}}
                @if (
                        !$isForm
                        && $registration->status === 'approved'
                        && $payment?->status === 'approved'
                    )

                    <section class="rounded-xl border border-slate-200
                            bg-slate-50 p-4 sm:p-6">

                        <div class="mb-6 text-center">

                            <x-icon name="check-badge" class="mx-auto size-10 text-emerald-600" />

                            <h3 class="mt-3 text-xl font-semibold">

                                Tiket Anda Sudah Tersedia!

                            </h3>

                            <p class="mt-2 text-sm text-slate-500">

                                Gunakan tiket digital berikut saat
                                menghadiri seminar.

                            </p>

                        </div>

                        <x-seminar-ticket :registration="$registration" :participant-name="auth()->user()->name" />

                    </section>

                @endif

                @error('registration_id')

                    <p class="text-sm text-rose-600">
                        {{ $message }}
                    </p>

                @enderror


                {{-- Rejected Payment Notice --}}
                @if ($isRetry)

                    <div class="flex items-start gap-3
                                                        rounded-lg bg-rose-50 p-4">

                        <x-icon name="x-circle" class="size-5 shrink-0 text-rose-600" />

                        <div>

                            <p class="text-sm font-semibold text-rose-800">

                                Pembayaran Sebelumnya Ditolak

                            </p>

                            <p class="mt-2 whitespace-pre-line break-words
                                                              text-sm text-rose-700">{{ $payment->rejection_reason }}</p>

                            @if ($isForm)

                                <p class="mt-3 text-xs leading-relaxed text-rose-700">

                                    Perbaiki data dan bukti pembayaran.
                                    Jika dana sudah ditransfer, jangan langsung
                                    melakukan transfer ulang.

                                </p>

                            @endif

                        </div>

                    </div>

                @endif


                <div class="grid grid-cols-1 items-start gap-6
                                        lg:grid-cols-[minmax(0,1fr)_minmax(0,1.4fr)]">


                    {{-- ================================================== --}}
                    {{-- LEFT COLUMN --}}
                    {{-- ================================================== --}}

                    <div class="min-w-0 space-y-6">


                        {{-- 7. Bill Summary --}}
                        <section class="relative isolate overflow-hidden
                                                    rounded-xl bg-linear-to-br
                                                    from-indigo-950 to-indigo-700
                                                    p-6 text-white">

                            <div aria-hidden="true" class="pointer-events-none absolute
                                                    -right-16 -top-16 -z-10
                                                    size-56 rounded-full
                                                    border border-indigo-300/20">
                            </div>

                            <x-icon name="wallet" class="size-8 text-indigo-200" />

                            <p class="mt-5 text-sm text-indigo-200">

                                Total Tagihan

                            </p>

                            <p class="mt-2 break-all font-mono text-3xl
                                                  font-semibold tracking-tight tabular-nums">

                                {{ $money($registration->amount_due) }}

                            </p>

                            <div class="mt-6 border-t border-white/20 pt-5">

                                <p class="break-words text-sm font-medium">

                                    {{ $seminar->title }}

                                </p>

                                <p class="mt-2 break-all font-mono
                                                      text-xs text-indigo-200">

                                    {{ $registration->registration_code }}

                                </p>

                            </div>

                        </section>


                        {{-- 8. Bank Information --}}
                        @if ($isForm)

                            <section class="rounded-xl border
                                                                    border-slate-200 p-5">

                                <div class="flex items-center gap-3">

                                    <div class="flex size-11 shrink-0
                                                                        items-center justify-center
                                                                        rounded-lg bg-indigo-50
                                                                        text-indigo-600">

                                        <x-icon name="building-library" class="size-6" />

                                    </div>

                                    <div>

                                        <h3 class="font-semibold">

                                            Rekening Tujuan

                                        </h3>

                                        <p class="mt-1 text-xs text-slate-500">

                                            Informasi pembayaran seminar.

                                        </p>

                                    </div>

                                </div>

                                @if ($bankAvailable)

                                    <dl class="mt-5 divide-y divide-slate-100">

                                        <div class="space-y-2 py-4">

                                            <dt class="text-xs text-slate-500">

                                                Nama Bank

                                            </dt>

                                            <dd class="font-semibold">

                                                {{ $bank['bank_name'] }}

                                            </dd>

                                        </div>

                                        <div class="space-y-2 py-4">

                                            <dt class="text-xs text-slate-500">

                                                Nomor Rekening

                                            </dt>

                                            <dd class="flex flex-wrap items-center
                                                                                           justify-between gap-3">

                                                <span class="select-all break-all
                                                                                                 font-mono text-xl
                                                                                                 font-semibold">

                                                    {{ $bank['account_number'] }}

                                                </span>

                                                <button type="button" data-copy-value="{{ $bank['account_number'] }}" class="inline-flex items-center gap-2
                                                                                               rounded-lg bg-indigo-50
                                                                                               px-3 py-2 text-xs font-medium
                                                                                               text-indigo-600
                                                                                               hover:bg-indigo-100">

                                                    <x-icon name="clipboard-document" class="size-4" />

                                                    <span data-copy-label>Salin</span>

                                                </button>

                                            </dd>

                                        </div>

                                        <div class="space-y-2 py-4">

                                            <dt class="text-xs text-slate-500">

                                                Atas Nama

                                            </dt>

                                            <dd class="break-words font-semibold">

                                                {{ $bank['account_name'] }}

                                            </dd>

                                        </div>

                                    </dl>

                                    <p data-copy-feedback class="sr-only" aria-live="polite">
                                    </p>

                                @else

                                    <div class="mt-5 flex items-start gap-3
                                                                                    rounded-lg bg-amber-50 p-4">

                                        <x-icon name="information-circle" class="size-5 shrink-0 text-amber-600" />

                                        <p class="text-xs leading-relaxed text-amber-700">

                                            Informasi rekening belum dikonfigurasi.
                                            Hubungi penyelenggara untuk mendapatkan
                                            rekening tujuan yang benar.

                                        </p>

                                    </div>

                                @endif

                            </section>


                            {{-- 9. Payment Instructions --}}
                            <section class="rounded-xl border
                                                                    border-slate-200 p-5">

                                <h3 class="font-semibold">

                                    Cara Pembayaran

                                </h3>

                                <ol class="mt-5 space-y-5">

                                    @foreach ([
                                            [
                                                'banknotes',
                                                'Lakukan transfer',
                                                'Transfer sesuai nominal tagihan ke rekening resmi penyelenggara.',
                                            ],
                                            [
                                                'clipboard-document-list',
                                                'Lengkapi informasi',
                                                'Masukkan data transaksi sesuai pembayaran Anda.',
                                            ],
                                            [
                                                'photo',
                                                'Unggah bukti',
                                                'Sertakan gambar bukti pembayaran yang jelas.',
                                            ],
                                            [
                                                'shield-check',
                                                'Tunggu verifikasi',
                                                'Admin akan memeriksa pembayaran yang dikirimkan.',
                                            ],
                                        ] as [$icon, $label, $description])

                                        <li class="flex items-start gap-3">

                                            <div class="flex size-9 shrink-0
                                                                                            items-center justify-center
                                                                                            rounded-lg bg-indigo-50
                                                                                            text-indigo-600">

                                                <x-icon :name="$icon" class="size-5" />

                                            </div>

                                            <div>

                                                <p class="text-sm font-medium">

                                                    {{ $label }}

                                                </p>

                                                <p class="mt-1 text-xs
                                                                                              leading-relaxed text-slate-500">

                                                    {{ $description }}

                                                </p>

                                            </div>

                                        </li>

                                    @endforeach

                                </ol>

                            </section>

                        @else

                            {{-- Registration Status --}}
                            <section class="rounded-xl border
                                                                    border-slate-200 p-5">

                                <h3 class="font-semibold">

                                    Status Pendaftaran

                                </h3>

                                <div class="mt-4">

                                    <x-badge :status="$registration->status" />

                                </div>

                                <x-button variant="secondary" :href="route('peserta.registrations.show', $registration)"
                                    class="mt-5 w-full">

                                    Lihat Pendaftaran

                                    <x-icon name="arrow-up-right" class="size-4" />

                                </x-button>

                            </section>

                        @endif

                    </div>


                    {{-- ================================================== --}}
                    {{-- RIGHT COLUMN --}}
                    {{-- ================================================== --}}

                    <div class="min-w-0 space-y-6">

                        @if ($isForm)

                                {{-- ================================================== --}}
                                {{-- 10. PAYMENT CONFIRMATION FORM --}}
                                {{-- ================================================== --}}

                                <form id="payment-form" action="{{ route('peserta.payments.store') }}" method="POST"
                                    data-confirm-form
                                    data-confirm-title="Kirim konfirmasi pembayaran?"
                                    data-confirm-message="Pastikan informasi dan bukti pembayaran sudah benar sebelum dikirim."
                                    data-confirm-variant="success"
                                    enctype="multipart/form-data" class="space-y-6 rounded-xl
                                                                           border border-slate-200 p-5 sm:p-6">

                                    @csrf

                                    <input type="hidden" name="registration_id" value="{{ $registration->id }}">

                                    <div class="flex items-center gap-3">

                                        <div class="flex size-11 shrink-0
                                                                                    items-center justify-center
                                                                                    rounded-lg bg-indigo-50
                                                                                    text-indigo-600">

                                            <x-icon name="clipboard-document-list" class="size-6" />

                                        </div>

                                        <div>

                                            <h3 class="font-semibold">

                                                Detail Transaksi

                                            </h3>

                                            <p class="mt-1 text-xs text-slate-500">

                                                Isi sesuai dengan bukti pembayaran.

                                            </p>

                                        </div>

                                    </div>


                                    {{-- Sender Name --}}
                                    <x-input name="sender_name" label="Nama Pengirim" :value="$payment?->sender_name"
                                        placeholder="Masukkan nama pengirim" maxlength="100" required />


                                    {{-- Payment Amount --}}
                                    <div class="space-y-2">

                                        <x-input type="number" name="amount" label="Nominal Pembayaran (Rp)"
                                            :value="$payment?->amount
                            ?? $registration->amount_due" min="1" max="9999999999.99"
                                            step="0.01" required />

                                        <p class="text-xs text-slate-500">

                                            Nominal harus sesuai tagihan sebesar

                                            <span class="font-semibold text-indigo-600">

                                                {{ $money($registration->amount_due) }}

                                            </span>

                                        </p>

                                    </div>


                                    {{-- Payment Method --}}
                                    <x-input name="payment_method" label="Metode Pembayaran" :value="$payment?->payment_method ?? 'Transfer Bank'" placeholder="Contoh: Transfer Bank BCA" maxlength="50" required />


                                    {{-- Payment Date --}}
                                    <x-input type="datetime-local" name="payment_date" label="Tanggal dan Waktu Pembayaran"
                                        :value="$payment?->payment_date?->format('Y-m-d\TH:i')
                            ?? now()->format('Y-m-d\TH:i')"
                                        :max="now()->format('Y-m-d\TH:i')" required />


                                    {{-- Payment Proof --}}
                                    <div class="space-y-3 border-t
                                                                                border-slate-200 pt-6">

                                        <x-file-upload name="payment_proof" label="Bukti Pembayaran" required />

                                        @if ($isRetry)

                                            <p class="text-xs leading-relaxed text-slate-500">

                                                Unggah kembali bukti pembayaran
                                                yang sudah diperbaiki.

                                            </p>

                                            @if ($proofAvailable)

                                                            <a href="{{ route('peserta.payments.proof', [
                                                    'payment' => $payment->id,
                                                    'preview' => 1,
                                                ]) }}" target="_blank" rel="noopener noreferrer"
                                                                class="inline-flex items-center gap-2
                                                                                                                                                       text-xs font-medium
                                                                                                                                                       text-indigo-600 hover:text-indigo-700">

                                                                <x-icon name="eye" class="size-4" />

                                                                Lihat Bukti Sebelumnya

                                                            </a>

                                            @endif

                                        @else

                                            <p class="text-xs leading-relaxed text-slate-500">

                                                Pastikan nominal, tanggal transaksi,
                                                dan informasi transfer terlihat jelas.

                                            </p>

                                        @endif

                                    </div>


                                    {{-- Verification Notice --}}
                                    <div class="flex items-start gap-3
                                                                                rounded-lg bg-indigo-50 p-4">

                                        <x-icon name="information-circle" class="size-5 shrink-0 text-indigo-600" />

                                        <p class="text-xs leading-relaxed text-indigo-700">

                                            Konfirmasi pembayaran akan berstatus
                                            Menunggu Verifikasi hingga admin
                                            menyetujui atau menolaknya.

                                        </p>

                                    </div>

                                </form>

                        @else

                            {{-- ================================================== --}}
                            {{-- 11. PAYMENT DETAIL --}}
                            {{-- ================================================== --}}

                            <section class="rounded-xl border
                                                                    border-slate-200 p-5">

                                <h3 class="flex items-center gap-2 font-semibold">

                                    <x-icon name="wallet" class="size-5 text-indigo-600" />

                                    Informasi Pembayaran

                                </h3>

                                <div class="mt-5">

                                    <x-badge :status="$presentation['status']" :label="$presentation['label']" />

                                </div>

                                <div class="mt-5 flex items-start gap-3
                                                                    rounded-lg p-4
                                                                    {{ $presentation['color'] }}">

                                    <x-icon :name="$presentation['icon']" class="size-5 shrink-0" />

                                    <p class="text-sm leading-relaxed">

                                        {{ $presentation['description'] }}

                                    </p>

                                </div>

                                @if ($payment)

                                    <dl class="mt-5 divide-y divide-slate-100">

                                        @foreach ([
                                                ['Nama Pengirim', $payment->sender_name],
                                                ['Metode Pembayaran', $payment->payment_method],
                                                ['Nominal Pembayaran', $money($payment->amount)],
                                                [
                                                    'Tanggal Pembayaran',
                                                    $payment->payment_date
                                                        ->locale('id')
                                                        ->translatedFormat('d F Y, H:i'),
                                                ],
                                                [
                                                    'Pembaruan Terakhir',
                                                    $payment->updated_at
                                                        ->locale('id')
                                                        ->translatedFormat('d F Y, H:i'),
                                                ],
                                            ] as [$label, $value])

                                            <div class="flex flex-wrap
                                                                                                        justify-between gap-3 py-4">

                                                <dt class="text-sm text-slate-500">

                                                    {{ $label }}

                                                </dt>

                                                <dd class="break-words text-sm
                                                                                                           font-medium">

                                                    {{ $value }}

                                                </dd>

                                            </div>

                                        @endforeach

                                    </dl>

                                @endif

                            </section>


                            {{-- ================================================== --}}
                            {{-- 12. PAYMENT PROOF PREVIEW --}}
                            {{-- ================================================== --}}

                            @if ($payment)

                                <section class="rounded-xl border
                                                                                    border-slate-200 p-5">

                                    <h3 class="flex items-center gap-2 font-semibold">

                                        <x-icon name="photo" class="size-5 text-indigo-600" />

                                        Bukti Pembayaran

                                    </h3>

                                    @if ($proofAvailable)

                                        @php
                                            $proofUrl = route(
                                                'peserta.payments.proof',
                                                [
                                                    'payment' => $payment->id,
                                                    'preview' => 1,
                                                ]
                                            );

                                            $downloadUrl = route(
                                                'peserta.payments.proof',
                                                $payment
                                            );
                                        @endphp

                                        <a href="{{ $proofUrl }}" target="_blank" rel="noopener noreferrer" class="mt-5 block cursor-zoom-in
                                                                                                  overflow-hidden rounded-lg
                                                                                                  border border-slate-200
                                                                                                  bg-slate-50 p-3">

                                            <img src="{{ $proofUrl }}" alt="Bukti pembayaran {{ $registration->registration_code }}"
                                                class="mx-auto max-h-[450px]
                                                                                                       w-full object-contain">

                                        </a>

                                        <div class="mt-4 flex flex-wrap gap-3">

                                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center
                                                                                                      gap-2 rounded-lg border
                                                                                                      border-slate-200
                                                                                                      bg-white px-4 py-3
                                                                                                      text-sm font-medium
                                                                                                      text-slate-600
                                                                                                      hover:bg-slate-50">

                                                <x-icon name="magnifying-glass-plus" class="size-4" />

                                                Perbesar

                                            </a>

                                            <x-button variant="secondary" :href="$downloadUrl">

                                                <x-icon name="arrow-down-tray" class="size-4" />

                                                Unduh Bukti

                                            </x-button>

                                        </div>

                                    @else

                                        <div class="mt-5">

                                            <x-empty-state icon="photo" title="Bukti tidak tersedia"
                                                description="File bukti pembayaran tidak ditemukan." />

                                        </div>

                                    @endif

                                </section>

                            @endif

                        @endif

                    </div>

                </div>

            </div>


            {{-- ================================================== --}}
            {{-- 13. MODAL FOOTER --}}
            {{-- ================================================== --}}

            <div class="sticky bottom-0 z-20 flex flex-wrap
                                    items-center justify-end gap-3
                                    border-t border-slate-200
                                    bg-white px-6 py-4">

                <x-button variant="secondary" :href="$indexUrl">

                    {{ $isForm ? 'Batal' : 'Tutup' }}

                </x-button>

                @if ($isForm)

                    <x-button type="submit" form="payment-form" data-payment-submit>

                        <x-icon name="paper-airplane" class="size-5" />

                        <span data-submit-label>

                            Kirim Konfirmasi

                        </span>

                    </x-button>

                @elseif (!$payment || $payment->status === 'rejected')

                    <x-button :href="route(
                        'peserta.payments.create',
                        array_merge($filters, [
                            'registration_id' => $registration->id,
                        ])
                    )">

                        <x-icon name="wallet" class="size-5" />

                        {{ $isRetry
                    ? 'Konfirmasi Ulang'
                    : 'Konfirmasi Pembayaran' }}

                    </x-button>

                @endif

            </div>

        </dialog>


        {{-- ================================================== --}}
        {{-- 14. MODAL JAVASCRIPT --}}
        {{-- ================================================== --}}

        <script>
            (() => {

                const modal = document.getElementById('payment-modal');

                const indexUrl = @js($indexUrl);

                if (!modal) return;

                // Open modal
                if (typeof modal.showModal === 'function') {

                    modal.removeAttribute('open');

                    modal.showModal();

                    document.documentElement.classList.add(
                        'overflow-hidden'
                    );

                }

                // Entrance animation
                if (!window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches) {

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

                function closeModal() {
                    window.location.assign(indexUrl);
                }

                // Close using Escape
                modal.addEventListener('cancel', (event) => {

                    event.preventDefault();

                    closeModal();

                });

                // Close when clicking outside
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

                // Copy account number
                modal.querySelectorAll('[data-copy-value]')
                    .forEach((button) => {

                        button.addEventListener('click', async () => {

                            const label = button.querySelector(
                                '[data-copy-label]'
                            );

                            const feedback = modal.querySelector(
                                '[data-copy-feedback]'
                            );

                            try {

                                await navigator.clipboard.writeText(
                                    button.dataset.copyValue
                                );

                                if (label) {
                                    label.textContent = 'Tersalin';
                                }

                                if (feedback) {
                                    feedback.textContent =
                                        'Nomor rekening berhasil disalin.';
                                }

                                setTimeout(() => {

                                    if (label) {
                                        label.textContent = 'Salin';
                                    }

                                }, 2000);

                            } catch (error) {

                                alert(
                                    'Silakan salin nomor rekening secara manual.'
                                );

                            }

                        });

                    });

                // Prevent double submission
                const form = document.getElementById('payment-form');

                form?.addEventListener('submit', (event) => {

                    const button = modal.querySelector(
                        '[data-payment-submit]'
                    );

                    const label = button?.querySelector(
                        '[data-submit-label]'
                    );

                    if (button) {
                        button.disabled = true;
                    }

                    if (label) {
                        label.textContent = 'Mengirim konfirmasi...';
                    }

                });

            })();
        </script>

    @endif

</x-peserta-layout>
