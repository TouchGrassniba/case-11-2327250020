@php
    $statuses = [
        'pending' => [
            'icon' => 'clock',
            'background' => 'bg-amber-50',
            'color' => 'text-amber-600',
            'title' => 'Menunggu verifikasi.',
            'description' =>
                'Akun Anda telah berhasil didaftarkan dan
                sedang menunggu persetujuan admin.
                Anda dapat mengakses seminar setelah
                akun disetujui.',
        ],

        'approved' => [
            'icon' => 'check-circle',
            'background' => 'bg-emerald-50',
            'color' => 'text-emerald-600',
            'title' => 'Akun telah disetujui.',
            'description' =>
                'Selamat! Akun Anda telah disetujui.
                Kini Anda dapat mengakses dashboard
                dan mendaftar seminar yang tersedia.',
        ],

        'rejected' => [
            'icon' => 'x-circle',
            'background' => 'bg-rose-50',
            'color' => 'text-rose-600',
            'title' => 'Akun belum disetujui.',
            'description' =>
                'Pengajuan akun Anda ditolak oleh admin.
                Silakan periksa alasan penolakan
                yang tercantum di bawah.',
        ],
    ];

    $config = $statuses[$user->status];
@endphp

<x-guest-layout title="Status Akun">

    {{-- ====================================== --}}
    {{-- 1. STATUS HEADING --}}
    {{-- ====================================== --}}

    <div class="w-full max-w-2xl text-center">

        {{-- Status Icon --}}
        <div class="mx-auto flex size-24
                    items-center justify-center
                    rounded-xl
                    {{ $config['background'] }}
                    {{ $config['color'] }}">

            <x-icon
                :name="$config['icon']"
                class="size-12"
            />

        </div>

        {{-- Heading --}}
        <h1 class="mt-8 text-4xl font-bold
                   tracking-tight text-slate-900
                   sm:text-5xl">

            {{ $config['title'] }}

        </h1>

        {{-- Description --}}
        <p class="mx-auto mt-5 max-w-lg
                  text-base leading-relaxed
                  text-slate-500">

            {{ $config['description'] }}

        </p>

    </div>


    {{-- ====================================== --}}
    {{-- 2. ACCOUNT INFORMATION --}}
    {{-- ====================================== --}}

    <div class="mt-10 w-full max-w-md space-y-6">

        <x-alert />

        <div class="rounded-xl border
                    border-slate-200 bg-white p-6">

            {{-- Information Header --}}
            <div class="mb-5">

                <h2 class="text-sm font-semibold
                           text-slate-900">

                    Informasi Akun

                </h2>

                <p class="mt-1 text-xs text-slate-500">

                    Detail akun yang Anda daftarkan.

                </p>

            </div>


            <dl class="divide-y divide-slate-200 text-sm">

                {{-- Nama --}}
                <div class="flex items-start
                            justify-between gap-4 py-4">

                    <dt class="shrink-0 text-slate-500">

                        Nama lengkap

                    </dt>

                    <dd class="min-w-0 break-words
                               text-right font-medium
                               text-slate-900">

                        {{ $user->name }}

                    </dd>

                </div>


                {{-- Email --}}
                <div class="flex items-start
                            justify-between gap-4 py-4">

                    <dt class="shrink-0 text-slate-500">

                        Email

                    </dt>

                    <dd class="min-w-0 break-all
                               text-right font-medium
                               text-slate-900">

                        {{ $user->email }}

                    </dd>

                </div>


                {{-- Tanggal Registrasi --}}
                <div class="flex items-center
                            justify-between gap-4 py-4">

                    <dt class="shrink-0 text-slate-500">

                        Tanggal daftar

                    </dt>

                    <dd class="text-right font-mono
                               text-xs font-medium
                               text-slate-900">

                        {{ $user->created_at
                            ->locale('id')
                            ->translatedFormat('d M Y') }}

                    </dd>

                </div>


                {{-- Status Akun --}}
                <div class="flex flex-wrap items-center
                            justify-between gap-3 pt-4">

                    <dt class="text-slate-500">

                        Status akun

                    </dt>

                    <dd>

                        <x-badge :status="$user->status" />

                    </dd>

                </div>

            </dl>

        </div>


        {{-- ====================================== --}}
        {{-- 3. REJECTION REASON --}}
        {{-- ====================================== --}}

        @if ($user->status === 'rejected')

            <div class="flex items-start gap-3
                        rounded-xl border border-rose-200
                        bg-rose-50 p-5">

                <x-icon
                    name="exclamation-circle"
                    class="size-6 shrink-0 text-rose-600"
                />

                <div class="min-w-0">

                    <h3 class="text-sm font-semibold
                               text-rose-800">

                        Alasan Penolakan

                    </h3>

                    <p class="mt-2 whitespace-pre-line
                              break-words text-sm
                              leading-relaxed
                              text-rose-700">{{ $user->rejection_reason ?: 'Tidak ada alasan penolakan yang tersedia.' }}</p>

                </div>

            </div>

        @endif


        {{-- ====================================== --}}
        {{-- 4. PRIMARY ACTION --}}
        {{-- ====================================== --}}

        @if ($user->status === 'pending')

            <x-button
                :href="route('account.status')"
                class="w-full"
            >

                Periksa Status Terbaru

            </x-button>

            <p class="text-center text-xs
                      leading-relaxed text-slate-500">

                Periksa kembali status akun Anda
                setelah admin melakukan verifikasi.

            </p>

        @elseif ($user->status === 'approved')

            <x-button
                :href="route('peserta.dashboard')"
                class="w-full"
            >

                Buka Dashboard

            </x-button>

        @endif


        {{-- ====================================== --}}
        {{-- 5. SECONDARY ACTION --}}
        {{-- ====================================== --}}

        <div class="flex flex-wrap items-center
                    justify-center gap-4
                    border-t border-slate-200 pt-6">

            {{-- Kembali ke Beranda --}}
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2
                       text-sm font-medium text-slate-500
                       transition-colors
                       hover:text-indigo-600"
            >

                Kembali ke Beranda

            </a>

            {{-- Separator --}}
            <span
                aria-hidden="true"
                class="h-4 w-px bg-slate-200"
            ></span>

            {{-- Logout --}}
            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center gap-2
                           text-sm font-medium text-rose-600
                           transition-colors
                           hover:text-rose-700"
                >

                    Logout

                </button>

            </form>

        </div>

    </div>

</x-guest-layout>
