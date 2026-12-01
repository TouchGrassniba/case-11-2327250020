<x-app-layout title="Data Peserta">

    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Data Peserta"
        description="Kelola dan verifikasi akun peserta SeminarHub."
        eyebrow="User Management"
    />


    {{-- ====================================== --}}
    {{-- 2. MAIN TABLE CONTAINER --}}
    {{-- ====================================== --}}

    <section class="overflow-hidden rounded-xl
                    border border-slate-200 bg-white">

        {{-- Table Header --}}
        <div class="flex flex-wrap items-center
                    justify-between gap-4 p-6">

            <div>

                <h2 class="font-semibold">
                    Daftar Peserta
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi seluruh akun peserta terdaftar.
                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        px-3 py-2 text-sm text-slate-600">

                <x-icon name="user-group" class="size-5" />

                <span class="font-mono font-semibold tabular-nums">
                    {{ $users->total() }}
                </span>

                Peserta

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. SEARCH & FILTER --}}
        {{-- ====================================== --}}

        <form
            action="{{ route('admin.users.index') }}"
            method="GET"
            class="grid gap-3 px-6 pb-6
                   sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_220px_auto]"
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
                    aria-label="Cari peserta"
                    placeholder="Cari nama, email, atau institusi..."
                    class="block w-full rounded-lg
                           border border-slate-200
                           bg-white py-3 pl-11 pr-4
                           text-sm outline-none
                           placeholder:text-slate-400
                           focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

            </div>


            {{-- Status Filter --}}
            <x-select
                name="status"
                :value="$status"
                placeholder="Semua Status"
                aria-label="Filter status akun"
                :options="[
                    'pending' => 'Menunggu Verifikasi',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ]"
            />


            {{-- Filter Actions --}}
            <div class="flex items-center gap-2">

                <x-button type="submit">

                    <x-icon
                        name="funnel"
                        class="size-4"
                    />

                    Filter

                </x-button>

                @if ($search || $status)

                    <x-button
                        variant="ghost"
                        :href="route('admin.users.index')"
                    >

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 4. PARTICIPANT TABLE --}}
        {{-- ====================================== --}}

        @if ($users->isNotEmpty())

            <x-table table-class="min-w-[950px]">

                <thead>

                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama Peserta</th>
                        <th scope="col">Institusi</th>
                        <th scope="col">Nomor Telepon</th>
                        <th scope="col">Tanggal Daftar</th>
                        <th scope="col">Status Akun</th>
                        <th scope="col">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($users as $participant)

                        @php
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
                            <td class="font-mono text-xs
                                       text-slate-500">

                                {{ $users->firstItem() + $loop->index }}

                            </td>


                            {{-- Participant --}}
                            <td>

                                <div class="flex items-center gap-3">

                                    <div class="flex size-10
                                                shrink-0 items-center
                                                justify-center
                                                rounded-full bg-indigo-50
                                                text-xs font-semibold
                                                text-indigo-600">

                                        {{ $initials }}

                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-medium text-slate-900">

                                            {{ $participant->name }}

                                        </p>

                                        <p class="mt-1 break-all
                                                  text-xs text-slate-500">

                                            {{ $participant->email }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Institution --}}
                            <td class="text-slate-600">

                                {{ $participant->institution ?: '—' }}

                            </td>


                            {{-- Phone --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs
                                       text-slate-600">

                                {{ $participant->phone ?: '—' }}

                            </td>


                            {{-- Registration Date --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs
                                       text-slate-500">

                                {{ $participant->created_at
                                    ->locale('id')
                                    ->translatedFormat('d M Y') }}

                            </td>


                            {{-- Status --}}
                            <td class="whitespace-nowrap">

                                <x-badge
                                    :status="$participant->status"
                                />

                            </td>


                            {{-- Action --}}
                            <td>

                                <a
                                    href="{{ route(
                                        'admin.users.show',
                                        $participant
                                    ) }}"
                                    aria-label="Lihat detail {{ $participant->name }}"
                                    title="Lihat Detail"
                                    class="inline-flex size-9
                                           items-center justify-center
                                           rounded-lg text-slate-500
                                           transition-colors
                                           hover:bg-indigo-50
                                           hover:text-indigo-600"
                                >

                                    <x-icon
                                        name="eye"
                                        class="size-5"
                                    />

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </x-table>


            {{-- ====================================== --}}
            {{-- 5. PAGINATION --}}
            {{-- ====================================== --}}

            <div class="border-t border-slate-200
                        px-6 py-4">

                @if ($users->hasPages())

                    {{ $users->links() }}

                @else

                    <p class="text-sm text-slate-500">

                        Menampilkan {{ $users->firstItem() }}
                        hingga {{ $users->lastItem() }}
                        dari {{ $users->total() }} peserta.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="px-6 pb-6">

                <x-empty-state
                    icon="user-group"
                    :title="($search || $status)
                        ? 'Peserta tidak ditemukan'
                        : 'Belum ada peserta'"
                    :description="($search || $status)
                        ? 'Coba gunakan kata kunci atau filter status lainnya.'
                        : 'Akun peserta yang terdaftar akan ditampilkan di sini.'"
                >

                    @if ($search || $status)

                        <x-button
                            variant="secondary"
                            :href="route('admin.users.index')"
                        >

                            <x-icon
                                name="arrow-path"
                                class="size-4"
                            />

                            Reset Filter

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>

</x-app-layout>