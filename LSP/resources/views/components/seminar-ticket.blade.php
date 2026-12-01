@props([
    'registration',
    'participantName',
])

@php
    $seminar = $registration->seminar;
    $payment = $registration->payment;

    $isConfirmed =
        $registration->status === 'approved'
        && $payment?->status === 'approved';
@endphp

@if ($isConfirmed)

    <div {{ $attributes->class([
        'mx-auto w-full max-w-lg overflow-hidden',
        'rounded-2xl border border-slate-200 bg-white shadow-sm',
    ]) }}>

        {{-- ====================================== --}}
        {{-- 1. TICKET HEADER --}}
        {{-- ====================================== --}}

        <div class="relative isolate overflow-hidden
                    bg-linear-to-br from-slate-900
                    via-indigo-950 to-indigo-700
                    p-6 text-white sm:p-8">

            {{-- Decorative Background --}}
            <div aria-hidden="true"
                 class="pointer-events-none absolute
                        -right-20 -top-20 -z-10
                        size-80 rounded-full
                        border border-indigo-300/20">

                <div class="absolute inset-10 rounded-full
                            border border-indigo-300/20">
                </div>

                <div class="absolute inset-20 rounded-full
                            border border-indigo-300/20">
                </div>

            </div>

            {{-- Brand --}}
            <div class="flex flex-wrap items-center
                        justify-between gap-3">

                <div class="flex items-center gap-2">

                    <x-icon name="academic-cap" class="size-8" />

                    <span class="text-lg font-semibold">
                        SeminarHub
                    </span>

                </div>

                <span class="rounded-lg border border-white/20
                             bg-white/10 px-3 py-1.5
                             text-xs font-medium tracking-widest">

                    E-TICKET

                </span>

            </div>


            {{-- Seminar Title --}}
            <div class="mt-10">

                <p class="text-xs font-medium uppercase
                          tracking-widest text-indigo-200">

                    Your Learning Journey

                </p>

                <h2 class="mt-3 break-words text-3xl
                           font-semibold leading-tight
                           tracking-tight">

                    {{ $seminar->title }}

                </h2>

            </div>


            {{-- Confirmation Status --}}
            <div class="mt-6 inline-flex items-center gap-2
                        rounded-full bg-emerald-400/15
                        px-3 py-2 text-xs font-medium
                        text-emerald-200">

                <x-icon name="check-badge" class="size-5" />

                Pendaftaran Terkonfirmasi

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 2. PARTICIPANT INFORMATION --}}
        {{-- ====================================== --}}

        <div class="space-y-6 p-6 sm:p-8">

            <div>

                <p class="text-xs font-medium text-slate-500">

                    Nama Peserta

                </p>

                <h3 class="mt-2 break-words
                           text-2xl font-semibold tracking-tight">

                    {{ $participantName }}

                </h3>

            </div>


            {{-- Seminar Details --}}
            <div class="grid grid-cols-2 gap-x-4 gap-y-6
                        border-t border-slate-200 pt-6">

                {{-- Event Date --}}
                <div>

                    <p class="flex items-center gap-2
                              text-xs text-slate-500">

                        <x-icon name="calendar-days" class="size-4" />

                        Tanggal

                    </p>

                    <p class="mt-2 text-sm font-semibold">

                        {{ $seminar->event_date
                            ->locale('id')
                            ->translatedFormat('d F Y') }}

                    </p>

                </div>


                {{-- Event Time --}}
                <div>

                    <p class="flex items-center gap-2
                              text-xs text-slate-500">

                        <x-icon name="clock" class="size-4" />

                        Waktu

                    </p>

                    <p class="mt-2 font-mono text-sm font-semibold">

                        {{ $seminar->event_date->format('H:i') }}

                    </p>

                </div>


                {{-- Event Location --}}
                <div class="col-span-2">

                    <p class="flex items-center gap-2
                              text-xs text-slate-500">

                        <x-icon name="map-pin" class="size-4" />

                        Lokasi

                    </p>

                    <p class="mt-2 break-words text-sm font-semibold">

                        {{ $seminar->location }}

                    </p>

                </div>


                {{-- Speaker --}}
                <div class="col-span-2">

                    <p class="flex items-center gap-2
                              text-xs text-slate-500">

                        <x-icon name="user" class="size-4" />

                        Pembicara

                    </p>

                    <p class="mt-2 break-words text-sm font-semibold">

                        {{ $seminar->speaker }}

                    </p>

                </div>


                {{-- Ticket Type --}}
                <div>

                    <p class="text-xs text-slate-500">

                        Jenis Tiket

                    </p>

                    <p class="mt-2 text-sm font-semibold">

                        Peserta Seminar

                    </p>

                </div>


                {{-- Payment Status --}}
                <div>

                    <p class="text-xs text-slate-500">

                        Pembayaran

                    </p>

                    <p class="mt-2 flex items-center gap-2
                              text-sm font-semibold
                              text-emerald-600">

                        <x-icon name="check-circle" class="size-5" />

                        Lunas

                    </p>

                </div>

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. TICKET SEPARATOR --}}
        {{-- ====================================== --}}

        <div class="relative flex h-6 items-center">

            <div class="absolute -left-3 size-6
                        rounded-full border border-slate-200
                        bg-slate-50">
            </div>

            <div class="mx-5 w-full border-t-2
                        border-dashed border-slate-200">
            </div>

            <div class="absolute -right-3 size-6
                        rounded-full border border-slate-200
                        bg-slate-50">
            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 4. TICKET CODE --}}
        {{-- ====================================== --}}

        <div class="space-y-4 px-6 pb-8 pt-4
                    text-center sm:px-8">

            <p class="text-xs font-semibold uppercase
                      tracking-widest text-slate-500">

                Kode Tiket

            </p>

            <div class="rounded-lg border border-indigo-100
                        bg-indigo-50 p-4">

                <x-icon name="ticket"
                        class="mx-auto mb-3 size-9 text-indigo-600" />

                <p class="select-all break-all font-mono
                          text-sm font-semibold
                          tracking-wide text-indigo-900">

                    {{ $registration->registration_code }}

                </p>

            </div>

            <p class="text-xs leading-relaxed text-slate-500">

                Tunjukkan tiket digital ini kepada petugas
                saat menghadiri seminar.

            </p>

            <p class="text-xs text-slate-400">

                Tiket ini berlaku untuk satu peserta terdaftar.

            </p>

        </div>


        {{-- ====================================== --}}
        {{-- 5. TICKET FOOTER --}}
        {{-- ====================================== --}}

        <div class="border-t border-slate-200
                    bg-slate-50 px-6 py-4 text-center">

            <p class="text-xs font-medium text-slate-500">

                SeminarHub — Explore. Learn. Grow.

            </p>

        </div>

    </div>

@endif