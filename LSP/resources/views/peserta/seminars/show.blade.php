@php
    $payment = $registration?->payment;

    $remaining = max(
        0,
        $seminar->quota - $seminar->approved_count
    );

    $effectiveStatus = match (true) {
        $seminar->status !== 'open' => 'closed',
        $seminar->registration_deadline->isPast() => 'closed',
        $seminar->event_date->lessThanOrEqualTo(now()) => 'closed',
        $remaining === 0 => 'full',
        default => 'open',
    };

    $canRegister = $effectiveStatus === 'open'
        && $registration === null;

    $percentage = $seminar->quota > 0
        ? min(100, $seminar->approved_count / $seminar->quota * 100)
        : 0;

    $price = 'Rp' . number_format(
        $seminar->price,
        2,
        ',',
        '.'
    );

    $details = [
        [
            'calendar-days',
            'Tanggal Pelaksanaan',
            $seminar->event_date
                ->locale('id')
                ->translatedFormat('d F Y, H:i'),
        ],
        [
            'clock',
            'Batas Pendaftaran',
            $seminar->registration_deadline
                ->locale('id')
                ->translatedFormat('d F Y, H:i'),
        ],
        [
            'map-pin',
            'Lokasi Seminar',
            $seminar->location,
        ],
    ];
@endphp

<x-peserta-layout title="Detail Seminar">

    {{-- ====================================== --}}
    {{-- 1. BACK NAVIGATION --}}
    {{-- ====================================== --}}

    <a
        href="{{ route('peserta.seminars.index') }}"
        class="inline-flex items-center gap-2
               text-sm font-medium text-slate-500
               transition-colors hover:text-indigo-600"
    >

        <x-icon name="arrow-left" class="size-4" />

        Kembali ke Katalog Seminar

    </a>


    {{-- ====================================== --}}
    {{-- 2. PAGE HEADER --}}
    {{-- ====================================== --}}

    <header data-peserta-reveal class="max-w-4xl py-4">

        <p class="flex items-center gap-2
                  text-xs font-semibold uppercase
                  tracking-widest text-indigo-600">

            <x-icon name="academic-cap" class="size-5" />

            Seminar Overview

        </p>

        <h1 class="mt-4 break-words text-3xl
                   font-semibold leading-tight
                   tracking-tight sm:text-5xl">

            {{ $seminar->title }}

        </h1>

        <div class="mt-5 flex flex-wrap
                    items-center gap-x-6 gap-y-3
                    text-sm text-slate-500">

            <span class="inline-flex items-center gap-2">

                <x-icon name="user" class="size-5" />

                {{ $seminar->speaker }}

            </span>

            <span class="inline-flex items-center gap-2">

                <x-icon name="calendar-days" class="size-5" />

                {{ $seminar->event_date
                    ->locale('id')
                    ->translatedFormat('d F Y') }}

            </span>

            <span class="inline-flex items-center gap-2">

                <x-icon name="map-pin" class="size-5" />

                {{ $seminar->location }}

            </span>

        </div>

    </header>


    {{-- ====================================== --}}
    {{-- 3. MAIN CONTENT --}}
    {{-- ====================================== --}}

    <div class="grid grid-cols-1 items-start gap-6
                lg:grid-cols-[minmax(0,1fr)_360px]
                xl:grid-cols-[minmax(0,1fr)_390px]">


        {{-- ====================================== --}}
        {{-- LEFT COLUMN --}}
        {{-- ====================================== --}}

        <div class="min-w-0 space-y-6">


            {{-- ====================================== --}}
            {{-- 4. SEMINAR POSTER --}}
            {{-- ====================================== --}}

            <section
                data-peserta-reveal
                class="overflow-hidden rounded-xl
                       border border-slate-200 bg-white"
            >

                @if ($seminar->poster)

                    <div class="flex items-center
                                justify-center
                                bg-slate-100 p-4">

                        <img
                            src="{{ asset('storage/' . $seminar->poster) }}"
                            alt="Poster {{ $seminar->title }}"
                            class="max-h-[650px] w-full
                                   rounded-lg object-contain"
                        >

                    </div>

                @else

                    {{-- Fallback Poster --}}
                    <div class="relative isolate flex
                                min-h-[320px] flex-col
                                justify-between
                                overflow-hidden
                                bg-linear-to-br
                                from-slate-900
                                via-indigo-950
                                to-indigo-800
                                p-8 text-white sm:p-12">

                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute
                                   -right-20 -top-16 -z-10
                                   size-[440px]
                                   rounded-[35%]
                                   border border-indigo-300/20
                                   motion-safe:animate-[spin_40s_linear_infinite]"
                        >

                            <div class="absolute inset-12
                                        rotate-45 rounded-[35%]
                                        border border-indigo-300/20">
                            </div>

                            <div class="absolute inset-24
                                        rounded-full
                                        border border-indigo-300/20">
                            </div>

                        </div>

                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute
                                   -bottom-10 -right-6 -z-10"
                        >

                            <x-icon
                                name="academic-cap"
                                class="size-64 -rotate-12
                                       text-indigo-300/20"
                            />

                        </div>

                        <div class="flex items-center gap-2">

                            <x-icon
                                name="academic-cap"
                                class="size-6"
                            />

                            <span class="text-xs font-semibold
                                         uppercase tracking-widest
                                         text-indigo-200">

                                SeminarHub

                            </span>

                        </div>

                        <div class="mt-12 max-w-xl">

                            <h2 class="break-words text-3xl
                                       font-semibold
                                       tracking-tight sm:text-5xl">

                                {{ $seminar->title }}

                            </h2>

                            <p class="mt-5 text-sm text-indigo-200">

                                Explore. Learn. Grow.

                            </p>

                        </div>

                    </div>

                @endif

            </section>


            {{-- ====================================== --}}
            {{-- 5. SEMINAR DESCRIPTION --}}
            {{-- ====================================== --}}

            <section
                data-peserta-reveal
                class="rounded-xl border
                       border-slate-200
                       bg-white p-6 sm:p-8"
            >

                <p class="text-xs font-semibold
                          uppercase tracking-widest
                          text-indigo-600">

                    About The Seminar

                </p>

                <h2 class="mt-3 text-2xl font-semibold
                           tracking-tight">

                    Tentang Seminar.

                </h2>

                <div class="mt-6 whitespace-pre-line
                            break-words text-sm
                            leading-loose text-slate-600">{{ $seminar->description }}</div>


                {{-- Speaker --}}
                <div class="mt-8 border-t
                            border-slate-200 pt-6">

                    <h3 class="font-semibold">

                        Pembicara Seminar

                    </h3>

                    <div class="mt-4 flex items-center
                                gap-4 rounded-xl
                                bg-slate-50 p-4">

                        <div class="flex size-14 shrink-0
                                    items-center justify-center
                                    rounded-xl bg-indigo-50
                                    text-indigo-600">

                            <x-icon
                                name="user"
                                class="size-7"
                            />

                        </div>

                        <div class="min-w-0">

                            <p class="break-words font-semibold">

                                {{ $seminar->speaker }}

                            </p>

                            <p class="mt-1 text-xs text-slate-500">

                                Seminar Speaker

                            </p>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ====================================== --}}
            {{-- 6. SEMINAR VIDEO --}}
            {{-- ====================================== --}}

            <x-seminar-video
                :url="$seminar->video_url"
                :title="$seminar->title"
                data-peserta-reveal
            />

        </div>


        {{-- ====================================== --}}
        {{-- RIGHT COLUMN --}}
        {{-- ====================================== --}}

        <aside class="min-w-0 space-y-5
                      lg:sticky lg:top-28">


            {{-- ====================================== --}}
            {{-- 7. REGISTRATION PANEL --}}
            {{-- ====================================== --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <p class="text-xs font-semibold uppercase
                          tracking-widest text-indigo-600">

                    Join This Seminar

                </p>

                <p class="mt-5 text-sm text-slate-500">

                    Biaya Pendaftaran

                </p>

                <p class="mt-2 break-all font-mono
                          text-3xl font-semibold
                          tracking-tight tabular-nums">

                    {{ $price }}

                </p>

                <div class="mt-4">

                    <x-badge
                        :status="$effectiveStatus"
                        :label="match ($effectiveStatus) {
                            'open' => 'Pendaftaran Dibuka',
                            'full' => 'Kuota Penuh',
                            default => 'Pendaftaran Ditutup',
                        }"
                    />

                </div>


                {{-- Schedule Information --}}
                <dl class="mt-6 divide-y divide-slate-100
                           border-y border-slate-200">

                    @foreach ($details as [$icon, $label, $value])

                        <div class="flex items-start gap-3 py-4">

                            <div class="flex size-9 shrink-0
                                        items-center justify-center
                                        rounded-lg bg-slate-50
                                        text-slate-500">

                                <x-icon
                                    :name="$icon"
                                    class="size-5"
                                />

                            </div>

                            <div class="min-w-0">

                                <dt class="text-xs text-slate-500">

                                    {{ $label }}

                                </dt>

                                <dd class="mt-1 break-words
                                           text-sm font-medium">

                                    {{ $value }}

                                </dd>

                            </div>

                        </div>

                    @endforeach

                </dl>


                {{-- ====================================== --}}
                {{-- 8. SEMINAR CAPACITY --}}
                {{-- ====================================== --}}

                <div class="mt-6">

                    <div class="flex items-center
                                justify-between gap-3">

                        <span class="flex items-center
                                     gap-2 text-sm text-slate-500">

                            <x-icon
                                name="user-group"
                                class="size-5"
                            />

                            Kuota Tersedia

                        </span>

                        <span class="font-mono text-sm
                                     font-semibold tabular-nums">

                            {{ $remaining }} / {{ $seminar->quota }}

                        </span>

                    </div>

                    <div
                        role="progressbar"
                        aria-label="Kapasitas seminar terisi"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ round($percentage, 2) }}"
                        class="mt-4 h-2 overflow-hidden
                               rounded-full bg-slate-100"
                    >

                        <div
                            style="--capacity: {{ $percentage }}%"
                            @class([
                                'h-full w-[var(--capacity)] rounded-full',
                                'bg-indigo-600' => $remaining > 0,
                                'bg-rose-600' => $remaining === 0,
                            ])
                        ></div>

                    </div>

                    <p class="mt-3 text-xs text-slate-500">

                        {{ $seminar->approved_count }}
                        dari {{ $seminar->quota }}
                        pendaftaran telah disetujui.

                    </p>

                </div>


                {{-- ====================================== --}}
                {{-- 9. REGISTRATION ACTION --}}
                {{-- ====================================== --}}

                <div class="mt-6 space-y-4">

                    @error('seminar_id')

                        <p class="text-sm leading-relaxed
                                  text-rose-600">

                            {{ $message }}

                        </p>

                    @enderror


                    {{-- Available --}}
                    @if ($canRegister)

                        <x-button
                            type="button"
                            data-open-registration
                            aria-haspopup="dialog"
                            aria-controls="registration-confirmation"
                            class="w-full py-3.5"
                        >

                            Daftar Seminar

                            <x-icon
                                name="arrow-right"
                                class="size-5"
                            />

                        </x-button>

                        <p class="text-center text-xs
                                  leading-relaxed text-slate-500">

                            Pendaftaran akan diverifikasi
                            oleh admin sebelum Anda melakukan
                            pembayaran.

                        </p>


                    {{-- Already Registered --}}
                    @elseif ($registration)

                        <div class="flex items-start gap-3
                                    rounded-lg bg-indigo-50
                                    p-4">

                            <x-icon
                                name="clipboard-document-check"
                                class="size-5 shrink-0
                                       text-indigo-600"
                            />

                            <div>

                                <p class="text-sm font-semibold
                                          text-indigo-800">

                                    Anda Sudah Mendaftar

                                </p>

                                <p class="mt-2 break-all
                                          font-mono text-xs
                                          text-indigo-700">

                                    {{ $registration->registration_code }}

                                </p>

                            </div>

                        </div>


                        {{-- Pending Registration --}}
                        @if ($registration->status === 'pending')

                            <x-badge status="pending" />

                            <p class="text-sm leading-relaxed
                                      text-slate-500">

                                Pendaftaran Anda sedang
                                ditinjau oleh admin.

                            </p>

                            <x-button
                                variant="secondary"
                                :href="route(
                                    'peserta.registrations.show',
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


                        {{-- Rejected Registration --}}
                        @elseif ($registration->status === 'rejected')

                            <x-badge status="rejected" />

                            <div class="rounded-lg
                                        bg-rose-50 p-4">

                                <p class="text-xs font-semibold
                                          text-rose-800">

                                    Alasan Penolakan

                                </p>

                                <p class="mt-2 whitespace-pre-line
                                          break-words text-sm
                                          leading-relaxed
                                          text-rose-700">{{ $registration->rejection_reason ?: 'Tidak ada alasan penolakan.' }}</p>

                            </div>

                            <x-button
                                variant="secondary"
                                :href="route(
                                    'peserta.registrations.show',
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


                        {{-- Approved Registration --}}
                        @elseif ($registration->status === 'approved')

                            @if ($payment?->status === 'approved')

                                <x-badge
                                    status="approved"
                                    label="Pendaftaran Terkonfirmasi"
                                />

                                <p class="text-sm leading-relaxed
                                          text-emerald-700">

                                    Pendaftaran dan pembayaran
                                    Anda telah disetujui.

                                    Sampai jumpa di seminar!

                                </p>

                                <x-button
                                    variant="secondary"
                                    :href="route(
                                        'peserta.registrations.show',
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


                            @elseif ($payment?->status === 'pending')

                                <x-badge
                                    status="pending"
                                    label="Pembayaran Sedang Ditinjau"
                                />

                                <p class="text-sm leading-relaxed
                                          text-slate-500">

                                    Bukti pembayaran Anda
                                    sedang diperiksa oleh admin.

                                </p>

                                <x-button
                                    variant="secondary"
                                    :href="route('peserta.payments.index')"
                                    class="w-full"
                                >

                                    Lihat Pembayaran

                                    <x-icon
                                        name="arrow-up-right"
                                        class="size-4"
                                    />

                                </x-button>


                            @else

                                <x-badge
                                    :status="$payment?->status === 'rejected'
                                        ? 'rejected'
                                        : 'unpaid'"
                                    :label="$payment?->status === 'rejected'
                                        ? 'Pembayaran Ditolak'
                                        : 'Belum Membayar'"
                                />

                                <p class="text-sm leading-relaxed
                                          text-slate-500">

                                    @if ($payment?->status === 'rejected')

                                        Pembayaran Anda ditolak.
                                        Silakan perbaiki
                                        konfirmasi pembayaran.

                                    @else

                                        Pendaftaran telah disetujui.
                                        Silakan lanjutkan proses
                                        pembayaran.

                                    @endif

                                </p>

                                <x-button
                                    :href="route(
                                        'peserta.payments.create',
                                        [
                                            'registration_id' =>
                                                $registration->id,
                                        ]
                                    )"
                                    class="w-full"
                                >

                                    <x-icon
                                        name="wallet"
                                        class="size-5"
                                    />

                                    {{ $payment?->status === 'rejected'
                                        ? 'Konfirmasi Ulang'
                                        : 'Konfirmasi Pembayaran' }}

                                </x-button>

                            @endif

                        @endif


                    {{-- Quota Full --}}
                    @elseif ($effectiveStatus === 'full')

                        <x-button
                            variant="secondary"
                            class="w-full"
                            disabled
                        >

                            <x-icon
                                name="user-group"
                                class="size-5"
                            />

                            Kuota Telah Penuh

                        </x-button>

                        <p class="text-center text-xs
                                  leading-relaxed text-slate-500">

                            Kapasitas seminar telah terpenuhi.
                            Jelajahi seminar lainnya
                            yang masih tersedia.

                        </p>


                    {{-- Registration Closed --}}
                    @else

                        <x-button
                            variant="secondary"
                            class="w-full"
                            disabled
                        >

                            <x-icon
                                name="lock-closed"
                                class="size-5"
                            />

                            Pendaftaran Ditutup

                        </x-button>

                        <p class="text-center text-xs
                                  leading-relaxed text-slate-500">

                            Seminar ini tidak lagi
                            menerima pendaftaran baru.

                        </p>

                    @endif

                </div>

            </section>


            {{-- ====================================== --}}
            {{-- 10. REGISTRATION GUIDE --}}
            {{-- ====================================== --}}

            <section class="rounded-xl border
                            border-slate-200
                            bg-white p-6">

                <div class="flex items-center gap-3">

                    <x-icon
                        name="information-circle"
                        class="size-6 text-indigo-600"
                    />

                    <h2 class="font-semibold">

                        Cara Mengikuti Seminar

                    </h2>

                </div>

                <ol class="mt-5 space-y-5">

                    @foreach ([
                        [
                            'clipboard-document-list',
                            'Daftar seminar',
                            'Ajukan pendaftaran seminar yang Anda minati.',
                        ],
                        [
                            'shield-check',
                            'Verifikasi admin',
                            'Tunggu persetujuan pendaftaran.',
                        ],
                        [
                            'wallet',
                            'Konfirmasi pembayaran',
                            'Lakukan pembayaran dan unggah bukti transaksi.',
                        ],
                        [
                            'check-badge',
                            'Ikuti seminar',
                            'Pendaftaran terkonfirmasi setelah pembayaran disetujui.',
                        ],
                    ] as [$icon, $label, $description])

                        <li class="flex items-start gap-3">

                            <div class="flex size-9 shrink-0
                                        items-center justify-center
                                        rounded-lg bg-indigo-50
                                        text-indigo-600">

                                <x-icon
                                    :name="$icon"
                                    class="size-5"
                                />

                            </div>

                            <div>

                                <p class="text-sm font-medium">

                                    {{ $label }}

                                </p>

                                <p class="mt-1 text-xs
                                          leading-relaxed
                                          text-slate-500">

                                    {{ $description }}

                                </p>

                            </div>

                        </li>

                    @endforeach

                </ol>

            </section>

        </aside>

    </div>


    {{-- ====================================== --}}
    {{-- 11. REGISTRATION CONFIRMATION MODAL --}}
    {{-- ====================================== --}}

    @if ($canRegister)

        <dialog
            id="registration-confirmation"
            aria-labelledby="registration-confirmation-title"
            class="fixed inset-0 m-auto
                   max-h-[calc(100dvh_-_2rem)]
                   w-[calc(100%_-_2rem)] max-w-lg
                   overflow-y-auto rounded-xl
                   border border-slate-200 bg-white
                   p-0 text-slate-900 shadow-2xl
                   backdrop:bg-slate-900/40
                   backdrop:backdrop-blur-sm"
        >

            {{-- Modal Header --}}
            <div class="flex items-start
                        justify-between gap-4
                        border-b border-slate-200 p-6">

                <div class="flex items-start gap-3">

                    <div class="flex size-11 shrink-0
                                items-center justify-center
                                rounded-lg bg-indigo-50
                                text-indigo-600">

                        <x-icon
                            name="clipboard-document-check"
                            class="size-6"
                        />

                    </div>

                    <div>

                        <h2
                            id="registration-confirmation-title"
                            class="text-lg font-semibold"
                        >

                            Konfirmasi Pendaftaran

                        </h2>

                        <p class="mt-1 text-xs text-slate-500">

                            Periksa informasi sebelum melanjutkan.

                        </p>

                    </div>

                </div>

                <button
                    type="button"
                    data-close-registration
                    autofocus
                    aria-label="Tutup modal"
                    class="flex size-9 shrink-0
                           items-center justify-center
                           rounded-lg text-slate-500
                           transition-colors
                           hover:bg-slate-100"
                >

                    <x-icon name="x-mark" class="size-6" />

                </button>

            </div>


            {{-- Modal Content --}}
            <div class="space-y-5 p-6">

                <div class="flex items-center gap-4
                            rounded-xl bg-slate-50 p-4">

                    <div class="flex h-16 w-20 shrink-0
                                items-center justify-center
                                overflow-hidden rounded-lg
                                bg-indigo-50
                                text-indigo-600">

                        @if ($seminar->poster)

                            <img
                                src="{{ asset('storage/' . $seminar->poster) }}"
                                alt="Poster seminar"
                                class="size-full object-cover"
                            >

                        @else

                            <x-icon
                                name="academic-cap"
                                class="size-8"
                            />

                        @endif

                    </div>

                    <div class="min-w-0">

                        <h3 class="break-words
                                   text-sm font-semibold">

                            {{ $seminar->title }}

                        </h3>

                        <p class="mt-2 text-xs text-slate-500">

                            {{ $seminar->event_date
                                ->locale('id')
                                ->translatedFormat('d F Y, H:i') }}

                        </p>

                    </div>

                </div>


                <dl class="divide-y divide-slate-100">

                    <div class="flex flex-wrap
                                justify-between gap-3 py-3">

                        <dt class="text-sm text-slate-500">

                            Nama Peserta

                        </dt>

                        <dd class="break-words
                                   text-sm font-medium">

                            {{ auth()->user()->name }}

                        </dd>

                    </div>

                    <div class="flex flex-wrap
                                justify-between gap-3 py-3">

                        <dt class="text-sm text-slate-500">

                            Email

                        </dt>

                        <dd class="break-all
                                   text-sm font-medium">

                            {{ auth()->user()->email }}

                        </dd>

                    </div>

                    <div class="flex flex-wrap
                                justify-between gap-3 py-3">

                        <dt class="text-sm text-slate-500">

                            Biaya Seminar

                        </dt>

                        <dd class="font-mono
                                   text-lg font-semibold">

                            {{ $price }}

                        </dd>

                    </div>

                </dl>


                <div class="flex items-start gap-3
                            rounded-lg bg-indigo-50 p-4">

                    <x-icon
                        name="information-circle"
                        class="size-5 shrink-0
                               text-indigo-600"
                    />

                    <p class="text-xs leading-relaxed
                              text-indigo-700">

                        Dengan melanjutkan, Anda mengajukan
                        pendaftaran untuk seminar ini.

                        Pembayaran dilakukan setelah
                        pendaftaran disetujui admin.

                    </p>

                </div>

            </div>


            {{-- Modal Footer --}}
            <form
                action="{{ route('peserta.registrations.store') }}"
                method="POST"
                class="flex flex-wrap justify-end gap-3
                       border-t border-slate-200
                       bg-white px-6 py-4"
            >

                @csrf

                <input
                    type="hidden"
                    name="seminar_id"
                    value="{{ $seminar->id }}"
                >

                <x-button
                    type="button"
                    variant="secondary"
                    data-close-registration
                >

                    Batal

                </x-button>

                <x-button type="submit">

                    <x-icon
                        name="check"
                        class="size-5"
                    />

                    Konfirmasi Pendaftaran

                </x-button>

            </form>

        </dialog>


        {{-- ====================================== --}}
        {{-- 12. MODAL JAVASCRIPT --}}
        {{-- ====================================== --}}

        <script>
            (() => {

                const modal = document.getElementById(
                    'registration-confirmation'
                );

                const trigger = document.querySelector(
                    '[data-open-registration]'
                );

                if (!modal || !trigger) return;

                const reducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                );


                // Open confirmation modal
                trigger.addEventListener('click', () => {

                    if (modal.open) return;

                    if (!reducedMotion.matches) {

                        modal.classList.add(
                            'opacity-0',
                            'translate-y-4',
                            'transition',
                            'duration-200',
                            'ease-out'
                        );

                    }

                    modal.showModal();

                    document.documentElement.classList.add(
                        'overflow-hidden'
                    );

                    requestAnimationFrame(() => {

                        requestAnimationFrame(() => {

                            modal.classList.remove(
                                'opacity-0',
                                'translate-y-4'
                            );

                        });

                    });

                });


                // Close buttons
                modal.querySelectorAll(
                    '[data-close-registration]'
                ).forEach((button) => {

                    button.addEventListener('click', () => {

                        modal.close();

                    });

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

                        modal.close();

                    }

                });


                // Restore document scroll and focus
                modal.addEventListener('close', () => {

                    document.documentElement.classList.remove(
                        'overflow-hidden'
                    );

                    modal.classList.remove(
                        'opacity-0',
                        'translate-y-4'
                    );

                    trigger.focus();

                });

            })();
        </script>

    @endif

</x-peserta-layout>
