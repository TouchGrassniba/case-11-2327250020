@php
    $initials = collect(
        preg_split('/\s+/', trim($user->name))
    )
        ->take(2)
        ->map(fn ($word) =>
            mb_strtoupper(mb_substr($word, 0, 1))
        )
        ->implode('');

    $details = [
        [
            'label' => 'Nama lengkap',
            'value' => $user->name,
            'icon' => 'user',
        ],
        [
            'label' => 'Email',
            'value' => $user->email,
            'icon' => 'envelope',
        ],
        [
            'label' => 'Nomor telepon',
            'value' => $user->phone ?: 'Tidak tersedia',
            'icon' => 'phone',
        ],
        [
            'label' => 'Institusi',
            'value' => $user->institution ?: 'Tidak tersedia',
            'icon' => 'building-office-2',
        ],
        [
            'label' => 'Tanggal pendaftaran',
            'value' => $user->created_at
                ->locale('id')
                ->translatedFormat('d M Y, H:i'),
            'icon' => 'calendar-days',
        ],
    ];
@endphp

<x-app-layout title="Detail Peserta">

    {{-- ====================================== --}}
    {{-- 1. BACK NAVIGATION --}}
    {{-- ====================================== --}}

    <a
        href="{{ route('admin.users.index') }}"
        class="inline-flex items-center gap-2
               text-sm font-medium text-slate-500
               transition-colors hover:text-indigo-600"
    >

        <x-icon
            name="arrow-left"
            class="size-4"
        />

        Kembali ke Data Peserta

    </a>


    {{-- ====================================== --}}
    {{-- 2. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Detail Peserta"
        description="Periksa informasi akun peserta sebelum melakukan verifikasi."
        eyebrow="User Management"
    />


    <div class="grid grid-cols-1 items-start
                gap-6 xl:grid-cols-3">


        {{-- ====================================== --}}
        {{-- 3. PARTICIPANT INFORMATION --}}
        {{-- ====================================== --}}

        <section class="overflow-hidden rounded-xl
                        border border-slate-200
                        bg-white xl:col-span-2">

            {{-- Profile Header --}}
            <div class="flex flex-wrap items-center
                        justify-between gap-4
                        border-b border-slate-200 p-6">

                <div class="flex min-w-0 items-center gap-4">

                    <div class="flex size-16 shrink-0
                                items-center justify-center
                                rounded-full bg-indigo-50
                                text-xl font-semibold
                                text-indigo-600">

                        {{ $initials }}

                    </div>

                    <div class="min-w-0">

                        <h2 class="break-words text-xl
                                   font-semibold tracking-tight">

                            {{ $user->name }}

                        </h2>

                        <p class="mt-1 break-all
                                  text-sm text-slate-500">

                            {{ $user->email }}

                        </p>

                    </div>

                </div>

                <x-badge :status="$user->status" />

            </div>


            {{-- Information --}}
            <div class="p-6">

                <h3 class="font-semibold">

                    Informasi Akun

                </h3>

                <p class="mt-1 text-sm text-slate-500">

                    Informasi yang diberikan peserta
                    ketika melakukan registrasi.

                </p>

                <dl class="mt-6 divide-y divide-slate-100">

                    @foreach ($details as $detail)

                        <div class="grid grid-cols-1
                                    gap-2 py-4
                                    sm:grid-cols-[200px_minmax(0,1fr)]
                                    sm:items-center">

                            <dt class="flex items-center
                                       gap-3 text-sm
                                       text-slate-500">

                                <x-icon
                                    :name="$detail['icon']"
                                    class="size-5 shrink-0"
                                />

                                {{ $detail['label'] }}

                            </dt>

                            <dd class="min-w-0 break-words
                                       text-sm font-medium
                                       text-slate-900">

                                {{ $detail['value'] }}

                            </dd>

                        </div>

                    @endforeach

                </dl>

            </div>

        </section>


        {{-- ====================================== --}}
        {{-- 4. ACCOUNT VERIFICATION --}}
        {{-- ====================================== --}}

        <section class="rounded-xl border
                        border-slate-200 bg-white p-6">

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

                    <h2 class="font-semibold">

                        Verifikasi Akun

                    </h2>

                    <p class="mt-1 text-xs
                              leading-relaxed
                              text-slate-500">

                        Tentukan hasil verifikasi
                        akun peserta.

                    </p>

                </div>

            </div>


            {{-- Current Status --}}
            <div class="mt-6 flex flex-wrap
                        items-center justify-between
                        gap-3 rounded-lg
                        bg-slate-50 p-4">

                <span class="text-sm text-slate-500">

                    Status saat ini

                </span>

                <x-badge :status="$user->status" />

            </div>


            {{-- ====================================== --}}
            {{-- 5. PENDING STATUS --}}
            {{-- ====================================== --}}

            @if ($user->status === 'pending')

                <div class="mt-6 space-y-3">

                    <p class="text-sm leading-relaxed
                              text-slate-500">

                        Pastikan informasi peserta telah
                        diperiksa sebelum menyetujui
                        atau menolak akun.

                    </p>


                    {{-- Approve Form --}}
                    <form
                        action="{{ route(
                            'admin.users.verify',
                            $user
                        ) }}"
                        method="POST"
                        data-confirm-form
                        data-confirm-title="Setujui akun peserta?"
                        data-confirm-message="Akun peserta akan disetujui dan dapat mengakses fitur peserta."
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
                        >

                            <x-icon
                                name="check-circle"
                                class="size-5"
                            />

                            Setujui Akun

                        </x-button>

                    </form>

                </div>


                {{-- Rejection Form --}}
                <div class="mt-6 border-t
                            border-slate-200 pt-6">

                    <form
                        action="{{ route(
                            'admin.users.verify',
                            $user
                        ) }}"
                        method="POST"
                        class="space-y-4"
                        data-confirm-form
                        data-confirm-title="Tolak akun peserta?"
                        data-confirm-message="Akun peserta akan ditolak. Pastikan alasan penolakan sudah diisi."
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
                            placeholder="Jelaskan alasan akun peserta ditolak..."
                            :rows="4"
                            maxlength="1000"
                            required
                        />

                        <p class="text-xs leading-relaxed
                                  text-slate-500">

                            Alasan ini akan ditampilkan
                            pada halaman status akun peserta.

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

                            Tolak Akun

                        </x-button>

                    </form>

                </div>


                {{-- Verification Warning --}}
                <div class="mt-6 flex items-start
                            gap-2 rounded-lg
                            bg-amber-50 p-3">

                    <x-icon
                        name="exclamation-triangle"
                        class="size-5 shrink-0
                               text-amber-600"
                    />

                    <p class="text-xs leading-relaxed
                              text-amber-700">

                        Keputusan verifikasi bersifat final
                        dan tidak dapat diubah kembali
                        melalui halaman ini.

                    </p>

                </div>


            {{-- ====================================== --}}
            {{-- 6. APPROVED STATUS --}}
            {{-- ====================================== --}}

            @elseif ($user->status === 'approved')

                <div class="mt-6 rounded-lg
                            border border-emerald-100
                            bg-emerald-50 p-4">

                    <div class="flex items-center gap-2
                                text-emerald-700">

                        <x-icon
                            name="check-circle"
                            class="size-5 shrink-0"
                        />

                        <h3 class="text-sm font-semibold">

                            Akun Telah Disetujui

                        </h3>

                    </div>

                    <p class="mt-3 text-sm leading-relaxed
                              text-emerald-700">

                        Peserta telah mendapatkan akses
                        ke dashboard dan dapat melakukan
                        pendaftaran seminar.

                    </p>

                </div>


            {{-- ====================================== --}}
            {{-- 7. REJECTED STATUS --}}
            {{-- ====================================== --}}

            @elseif ($user->status === 'rejected')

                <div class="mt-6 rounded-lg
                            border border-rose-100
                            bg-rose-50 p-4">

                    <div class="flex items-center
                                gap-2 text-rose-700">

                        <x-icon
                            name="x-circle"
                            class="size-5 shrink-0"
                        />

                        <h3 class="text-sm font-semibold">

                            Akun Telah Ditolak

                        </h3>

                    </div>

                    <p class="mt-3 text-sm
                              leading-relaxed
                              text-rose-700">

                        Peserta tidak memiliki akses
                        ke dashboard dan fitur
                        pendaftaran seminar.

                    </p>

                    <div class="mt-4 border-t
                                border-rose-200 pt-4">

                        <h4 class="text-xs font-semibold
                                   text-rose-800">

                            Alasan Penolakan

                        </h4>

                        <p class="mt-2 whitespace-pre-line
                                  break-words text-sm
                                  leading-relaxed
                                  text-rose-700">{{ $user->rejection_reason ?: 'Tidak ada alasan penolakan.' }}</p>

                    </div>

                </div>

            @endif

        </section>

    </div>

</x-app-layout>
