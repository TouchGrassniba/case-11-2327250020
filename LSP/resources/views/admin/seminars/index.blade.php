@php
    $filters = request()->only([
        'search',
        'status',
        'page',
    ]);

    $indexUrl = route('admin.seminars.index', $filters);

    $isEdit = $mode === 'edit';
    $isForm = in_array($mode, ['create', 'edit'], true);

    $modalTitle = match ($mode) {
        'create' => 'Tambah Seminar',
        'edit' => 'Edit Seminar',
        'show' => 'Detail Seminar',
        default => '',
    };
@endphp

<x-app-layout title="Data Seminar">

    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Data Seminar"
        description="Kelola seluruh seminar yang tersedia pada SeminarHub."
        eyebrow="Seminar Management"
    >

        <x-button :href="route('admin.seminars.create', $filters)">

            <x-icon name="plus" class="size-5" />

            Tambah Seminar

        </x-button>

    </x-page-header>


    {{-- ====================================== --}}
    {{-- 2. SEMINAR TABLE --}}
    {{-- ====================================== --}}

    <section class="overflow-hidden rounded-xl
                    border border-slate-200 bg-white">

        {{-- Table Header --}}
        <div class="flex flex-wrap items-center
                    justify-between gap-4 p-6">

            <div>

                <h2 class="font-semibold">
                    Daftar Seminar
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi dan pengelolaan seminar terdaftar.
                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        px-3 py-2 text-sm text-slate-600">

                <x-icon name="calendar-days" class="size-5" />

                <span class="font-mono font-semibold">
                    {{ $seminars->total() }}
                </span>

                Seminar

            </div>

        </div>


        {{-- Search & Filter --}}
        <form
            action="{{ route('admin.seminars.index') }}"
            method="GET"
            class="grid gap-3 px-6 pb-6
                   sm:grid-cols-2
                   lg:grid-cols-[minmax(0,1fr)_220px_auto]"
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
                    aria-label="Cari seminar"
                    placeholder="Cari judul, pembicara, atau lokasi..."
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
            <div class="relative">

                <select
                    id="filter-status"
                    name="status"
                    aria-label="Filter status seminar"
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

                    <option value="open"
                            @selected($status === 'open')>
                        Dibuka
                    </option>

                    <option value="closed"
                            @selected($status === 'closed')>
                        Ditutup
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

                @if ($search !== null || $status)

                    <x-button
                        variant="ghost"
                        :href="route('admin.seminars.index')"
                    >

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 3. TABLE CONTENT --}}
        {{-- ====================================== --}}

        @if ($seminars->isNotEmpty())

            <x-table table-class="min-w-[1100px]">

                <thead>

                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Seminar</th>
                        <th scope="col">Pelaksanaan</th>
                        <th scope="col">Biaya</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($seminars as $seminar)

                        @php
                            $routeParams = array_merge(
                                ['seminar' => $seminar->id],
                                $filters
                            );

                            $effectiveStatus = match (true) {
                                $seminar->status !== 'open' => 'closed',

                                $seminar->registration_deadline
                                    ->isPast() => 'closed',

                                $seminar->event_date
                                    ->lessThanOrEqualTo(now()) => 'closed',

                                $seminar->approved_count
                                    >= $seminar->quota => 'full',

                                default => 'open',
                            };
                        @endphp

                        <tr>

                            {{-- Number --}}
                            <td class="font-mono text-xs text-slate-500">

                                {{ $seminars->firstItem() + $loop->index }}

                            </td>


                            {{-- Seminar Information --}}
                            <td>

                                <div class="flex items-center gap-4">

                                    <div class="flex h-16 w-20 shrink-0
                                                items-center justify-center
                                                overflow-hidden rounded-lg
                                                bg-indigo-50 text-indigo-400">

                                        @if ($seminar->poster)

                                            <img
                                                src="{{ asset('storage/' . $seminar->poster) }}"
                                                alt="Poster {{ $seminar->title }}"
                                                loading="lazy"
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

                                        <p class="max-w-72 font-medium
                                                  text-slate-900">

                                            {{ $seminar->title }}

                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">

                                            {{ $seminar->speaker }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Event Date --}}
                            <td>

                                <p class="whitespace-nowrap
                                          font-mono text-xs">

                                    {{ $seminar->event_date
                                        ->locale('id')
                                        ->translatedFormat('d M Y, H:i') }}

                                </p>

                                <p class="mt-2 max-w-48
                                          text-xs text-slate-500">

                                    {{ $seminar->location }}

                                </p>

                            </td>


                            {{-- Price --}}
                            <td class="whitespace-nowrap
                                       font-mono text-xs font-medium">

                                Rp{{ number_format(
                                    $seminar->price,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            </td>


                            {{-- Quota --}}
                            <td>

                                <p class="whitespace-nowrap
                                          font-mono font-semibold">

                                    {{ $seminar->approved_count }}
                                    / {{ $seminar->quota }}

                                </p>

                                <p class="mt-1 text-xs text-slate-500">

                                    {{ $seminar->registrations_count }}
                                    pendaftaran

                                </p>

                            </td>


                            {{-- Status --}}
                            <td class="whitespace-nowrap">

                                <x-badge :status="$effectiveStatus" />

                                @if ($effectiveStatus !== $seminar->status)

                                    <p class="mt-2 text-xs text-slate-500">

                                        Pengaturan admin: Dibuka

                                    </p>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td>

                                <div class="flex items-center gap-1">

                                    {{-- Detail --}}
                                    <a
                                        href="{{ route('admin.seminars.show', $routeParams) }}"
                                        title="Lihat Detail"
                                        aria-label="Lihat detail {{ $seminar->title }}"
                                        class="inline-flex size-9 items-center
                                               justify-center rounded-lg
                                               text-slate-500 transition-colors
                                               hover:bg-indigo-50
                                               hover:text-indigo-600"
                                    >

                                        <x-icon
                                            name="eye"
                                            class="size-5"
                                        />

                                    </a>


                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.seminars.edit', $routeParams) }}"
                                        title="Edit Seminar"
                                        aria-label="Edit {{ $seminar->title }}"
                                        class="inline-flex size-9 items-center
                                               justify-center rounded-lg
                                               text-indigo-600 transition-colors
                                               hover:bg-indigo-50"
                                    >

                                        <x-icon
                                            name="pencil-square"
                                            class="size-5"
                                        />

                                    </a>


                                    {{-- Delete --}}
                                    @if ((int) $seminar->registrations_count === 0)

                                        <form
                                            action="{{ route('admin.seminars.destroy', $seminar) }}"
                                            method="POST"
                                            data-confirm-form
                                            data-confirm-title="Hapus seminar?"
                                            data-confirm-message="Seminar ini akan dihapus secara permanen dan tidak dapat dipulihkan."
                                            data-confirm-variant="danger"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                title="Hapus Seminar"
                                                aria-label="Hapus {{ $seminar->title }}"
                                                class="inline-flex size-9
                                                       items-center justify-center
                                                       rounded-lg text-rose-600
                                                       transition-colors
                                                       hover:bg-rose-50"
                                            >

                                                <x-icon
                                                    name="trash"
                                                    class="size-5"
                                                />

                                            </button>

                                        </form>

                                    @else

                                        <span
                                            title="Seminar sudah memiliki pendaftaran"
                                            class="inline-flex size-9
                                                   items-center justify-center
                                                   rounded-lg cursor-not-allowed
                                                   text-slate-300"
                                        >

                                            <x-icon
                                                name="trash"
                                                class="size-5"
                                            />

                                            <span class="sr-only">
                                                Seminar tidak dapat dihapus.
                                            </span>

                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </x-table>


            {{-- Pagination --}}
            <div class="border-t border-slate-200 px-6 py-4">

                @if ($seminars->hasPages())

                    {{ $seminars->links() }}

                @else

                    <p class="text-sm text-slate-500">

                        Menampilkan {{ $seminars->firstItem() }}
                        hingga {{ $seminars->lastItem() }}
                        dari {{ $seminars->total() }} seminar.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="px-6 pb-6">

                <x-empty-state
                    icon="calendar-days"
                    :title="($search !== null || $status)
                        ? 'Seminar tidak ditemukan'
                        : 'Belum ada seminar'"
                    :description="($search !== null || $status)
                        ? 'Coba gunakan kata kunci atau filter lainnya.'
                        : 'Tambahkan seminar pertama Anda.'"
                >

                    @if ($search !== null || $status || $seminars->total() > 0)

                        <x-button
                            variant="secondary"
                            :href="route('admin.seminars.index')"
                        >

                            <x-icon
                                name="arrow-path"
                                class="size-4"
                            />

                            Reset Filter

                        </x-button>

                    @else

                        <x-button :href="route('admin.seminars.create')">

                            <x-icon name="plus" class="size-4" />

                            Tambah Seminar

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>


    {{-- ====================================== --}}
    {{-- 4. SEMINAR MODAL --}}
    {{-- ====================================== --}}

    @if ($mode !== 'index' && $selectedSeminar)

        <dialog
            id="seminar-modal"
            open
            aria-labelledby="seminar-modal-title"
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
                        id="seminar-modal-title"
                        class="text-xl font-semibold tracking-tight"
                    >

                        {{ $modalTitle }}

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        {{ match ($mode) {
                            'create' => 'Lengkapi informasi seminar baru.',
                            'edit' => 'Perbarui informasi seminar.',
                            'show' => 'Informasi lengkap seminar.',
                            default => '',
                        } }}

                    </p>

                </div>

                <a
                    href="{{ $indexUrl }}"
                    aria-label="Tutup modal"
                    class="flex size-9 shrink-0 items-center
                           justify-center rounded-lg
                           text-slate-500 transition-colors
                           hover:bg-slate-100"
                >

                    <x-icon
                        name="x-mark"
                        class="size-6"
                    />

                </a>

            </div>


            {{-- ====================================== --}}
            {{-- 5. CREATE & EDIT FORM --}}
            {{-- ====================================== --}}

            @if ($isForm)

                <form
                    action="{{ $isEdit
                        ? route('admin.seminars.update', $selectedSeminar)
                        : route('admin.seminars.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    @if ($isEdit)

                        @method('PUT')

                    @endif


                    {{-- Modal Content --}}
                    <div class="space-y-6 p-6">

                        <x-alert />


                        {{-- Edit Warning --}}
                        @if ($isEdit && $selectedSeminar->approved_count > 0)

                            <div class="flex items-start gap-3
                                        rounded-lg bg-amber-50
                                        p-4 text-amber-700">

                                <x-icon
                                    name="exclamation-triangle"
                                    class="size-5 shrink-0"
                                />

                                <div>

                                    <p class="text-sm font-semibold">

                                        Seminar telah memiliki peserta.

                                    </p>

                                    <p class="mt-2 text-sm leading-relaxed">

                                        Terdapat {{ $selectedSeminar->approved_count }}
                                        pendaftaran yang telah disetujui.

                                        Pastikan perubahan jadwal, lokasi,
                                        dan kuota tidak merugikan peserta
                                        yang telah terdaftar.

                                        Perubahan biaya tidak memengaruhi
                                        tagihan yang telah dibuat.

                                    </p>

                                </div>

                            </div>

                        @endif


                        <div class="grid grid-cols-1
                                    items-start gap-6
                                    lg:grid-cols-3">


                            {{-- ====================================== --}}
                            {{-- LEFT COLUMN --}}
                            {{-- ====================================== --}}

                            <div class="min-w-0 space-y-6 lg:col-span-2">


                                {{-- Seminar Information --}}
                                <section class="space-y-5">

                                    <div class="flex items-center gap-2">

                                        <x-icon
                                            name="clipboard-document-list"
                                            class="size-5 text-indigo-600"
                                        />

                                        <h3 class="font-semibold">

                                            Informasi Seminar

                                        </h3>

                                    </div>

                                    <x-input
                                        name="title"
                                        label="Judul Seminar"
                                        :value="$selectedSeminar->title"
                                        placeholder="Masukkan judul seminar"
                                        maxlength="200"
                                        required
                                    />

                                    <x-select
                                        name="kategori"
                                        label="Kategori Seminar"
                                        :value="$selectedSeminar->kategori"
                                        placeholder="Pilih kategori"
                                        :options="array_combine(\App\Models\Seminar::KATEGORI, \App\Models\Seminar::KATEGORI)"
                                        required
                                    />

                                    <x-input
                                        name="speaker"
                                        label="Nama Pembicara"
                                        :value="$selectedSeminar->speaker"
                                        placeholder="Masukkan nama pembicara"
                                        maxlength="150"
                                        required
                                    />

                                    <x-input
                                        name="location"
                                        label="Lokasi Seminar"
                                        :value="$selectedSeminar->location"
                                        placeholder="Masukkan lokasi seminar"
                                        maxlength="255"
                                        required
                                    />

                                    <x-textarea
                                        name="description"
                                        label="Deskripsi Seminar"
                                        :value="$selectedSeminar->description"
                                        placeholder="Tuliskan deskripsi seminar..."
                                        :rows="5"
                                        required
                                    />

                                </section>


                                {{-- Schedule & Registration --}}
                                <section class="space-y-5
                                                border-t border-slate-200
                                                pt-6">

                                    <div class="flex items-center gap-2">

                                        <x-icon
                                            name="calendar-days"
                                            class="size-5 text-indigo-600"
                                        />

                                        <h3 class="font-semibold">

                                            Jadwal & Pendaftaran

                                        </h3>

                                    </div>

                                    <div class="grid grid-cols-1
                                                gap-5 sm:grid-cols-2">

                                        {{-- Event Date --}}
                                        <x-input
                                            type="datetime-local"
                                            name="event_date"
                                            label="Tanggal Pelaksanaan"
                                            :value="$selectedSeminar->event_date?->format('Y-m-d\TH:i')"
                                            required
                                        />


                                        {{-- Registration Deadline --}}
                                        <x-input
                                            type="datetime-local"
                                            name="registration_deadline"
                                            label="Batas Pendaftaran"
                                            :value="$selectedSeminar->registration_deadline?->format('Y-m-d\TH:i')"
                                            required
                                        />


                                        {{-- Price --}}
                                        <div class="space-y-2">

                                            <x-input
                                                type="number"
                                                name="price"
                                                label="Biaya Seminar (Rp)"
                                                :value="$selectedSeminar->price"
                                                min="1"
                                                max="9999999999.99"
                                                step="0.01"
                                                placeholder="50000"
                                                required
                                            />

                                            <p class="text-xs text-slate-500">

                                                Masukkan nominal dalam Rupiah.

                                            </p>

                                        </div>


                                        {{-- Quota --}}
                                        <div class="space-y-2">

                                            <x-input
                                                type="number"
                                                name="quota"
                                                label="Kuota Peserta"
                                                :value="$selectedSeminar->quota"
                                                :min="max(1, $selectedSeminar->approved_count ?? 0)"
                                                max="4294967295"
                                                step="1"
                                                placeholder="100"
                                                required
                                            />

                                            @if ($isEdit)

                                                <p class="text-xs text-slate-500">

                                                    {{ $selectedSeminar->approved_count }}
                                                    peserta telah disetujui.

                                                </p>

                                            @else

                                                <p class="text-xs text-slate-500">

                                                    Jumlah maksimal peserta.

                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="flex items-start gap-3
                                                rounded-lg bg-indigo-50
                                                p-4">

                                        <x-icon
                                            name="information-circle"
                                            class="size-5 shrink-0
                                                   text-indigo-600"
                                        />

                                        <p class="text-xs leading-relaxed
                                                  text-indigo-700">

                                            Batas pendaftaran tidak boleh
                                            melebihi tanggal pelaksanaan.
                                            Pendaftaran baru akan ditolak
                                            setelah periode berakhir.

                                        </p>

                                    </div>

                                </section>

                            </div>


                            {{-- ====================================== --}}
                            {{-- RIGHT COLUMN --}}
                            {{-- ====================================== --}}

                            <div class="min-w-0 space-y-6">


                                {{-- Publication --}}
                                <section class="space-y-5
                                                rounded-xl border
                                                border-slate-200 p-5">

                                    <div class="flex items-center gap-2">

                                        <x-icon
                                            name="globe-alt"
                                            class="size-5 text-indigo-600"
                                        />

                                        <h3 class="font-semibold">

                                            Publikasi

                                        </h3>

                                    </div>

                                    <x-select
                                        name="status"
                                        label="Status Seminar"
                                        :value="$selectedSeminar->status ?? 'open'"
                                        :options="[
                                            'open' => 'Dibuka',
                                            'closed' => 'Ditutup',
                                        ]"
                                        required
                                    />

                                    <div class="space-y-4">

                                        <div class="flex items-start gap-3">

                                            <x-icon
                                                name="lock-open"
                                                class="size-5 shrink-0
                                                       text-emerald-600"
                                            />

                                            <div>

                                                <p class="text-sm font-medium">

                                                    Dibuka

                                                </p>

                                                <p class="mt-1 text-xs
                                                          leading-relaxed
                                                          text-slate-500">

                                                    Seminar menerima pendaftaran
                                                    selama periode masih berlaku
                                                    dan kuota tersedia.

                                                </p>

                                            </div>

                                        </div>

                                        <div class="flex items-start gap-3">

                                            <x-icon
                                                name="lock-closed"
                                                class="size-5 shrink-0
                                                       text-rose-600"
                                            />

                                            <div>

                                                <p class="text-sm font-medium">

                                                    Ditutup

                                                </p>

                                                <p class="mt-1 text-xs
                                                          leading-relaxed
                                                          text-slate-500">

                                                    Tidak menerima
                                                    pendaftaran baru.

                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </section>


                                {{-- Media --}}
                                <section class="space-y-5
                                                rounded-xl border
                                                border-slate-200 p-5">

                                    <div class="flex items-center gap-2">

                                        <x-icon
                                            name="photo"
                                            class="size-5 text-indigo-600"
                                        />

                                        <h3 class="font-semibold">

                                            Media Seminar

                                        </h3>

                                    </div>

                                    <x-file-upload
                                        name="poster"
                                        label="Poster Seminar"
                                        :existing-url="$selectedSeminar->poster
                                            ? asset('storage/' . $selectedSeminar->poster)
                                            : null"
                                    />

                                    <div class="space-y-2">

                                        <x-input
                                            type="url"
                                            name="video_url"
                                            label="URL Video"
                                            :value="$selectedSeminar->video_url"
                                            placeholder="https://..."
                                            maxlength="500"
                                        />

                                        <p class="text-xs leading-relaxed
                                                  text-slate-500">

                                            Opsional. Masukkan tautan YouTube
                                            atau video pendukung seminar.

                                        </p>

                                    </div>

                                </section>

                            </div>

                        </div>

                    </div>


                    {{-- Form Footer --}}
                    <div class="sticky bottom-0 z-20 flex
                                flex-wrap justify-end gap-3
                                border-t border-slate-200
                                bg-white px-6 py-4">

                        <x-button
                            variant="secondary"
                            :href="$indexUrl"
                        >

                            Batal

                        </x-button>

                        <x-button type="submit">

                            <x-icon
                                name="check"
                                class="size-5"
                            />

                            {{ $isEdit
                                ? 'Simpan Perubahan'
                                : 'Simpan Seminar' }}

                        </x-button>

                    </div>

                </form>


            {{-- ====================================== --}}
            {{-- 6. DETAIL SEMINAR --}}
            {{-- ====================================== --}}

            @elseif ($mode === 'show')

                @php
                    $remaining = max(
                        0,
                        $selectedSeminar->quota
                        - $selectedSeminar->approved_count
                    );

                    $percentage = $selectedSeminar->quota > 0
                        ? min(
                            100,
                            $selectedSeminar->approved_count
                            / $selectedSeminar->quota * 100
                        )
                        : 0;

                    $detailStatus = match (true) {
                        $selectedSeminar->status !== 'open' => 'closed',

                        $selectedSeminar->registration_deadline
                            ->isPast() => 'closed',

                        $selectedSeminar->event_date
                            ->lessThanOrEqualTo(now()) => 'closed',

                        $remaining === 0 => 'full',

                        default => 'open',
                    };

                    $details = [
                        [
                            'user',
                            'Pembicara',
                            $selectedSeminar->speaker,
                        ],
                        [
                            'calendar-days',
                            'Tanggal Pelaksanaan',
                            $selectedSeminar->event_date
                                ->locale('id')
                                ->translatedFormat('d M Y, H:i'),
                        ],
                        [
                            'clock',
                            'Batas Pendaftaran',
                            $selectedSeminar->registration_deadline
                                ->locale('id')
                                ->translatedFormat('d M Y, H:i'),
                        ],
                        [
                            'map-pin',
                            'Lokasi',
                            $selectedSeminar->location,
                        ],
                        [
                            'wallet',
                            'Biaya Seminar',
                            'Rp' . number_format(
                                $selectedSeminar->price,
                                2,
                                ',',
                                '.'
                            ),
                        ],
                    ];


                    // Video Preview
                    $videoUrl = $selectedSeminar->video_url;

                    $videoParts = parse_url($videoUrl ?? '') ?: [];

                    $videoHost = strtolower(
                        $videoParts['host'] ?? ''
                    );

                    $videoPath = $videoParts['path'] ?? '';

                    $validVideoUrl = $videoUrl
                        && filter_var($videoUrl, FILTER_VALIDATE_URL)
                        && in_array(
                            strtolower($videoParts['scheme'] ?? ''),
                            ['http', 'https'],
                            true
                        );

                    $youtubeId = null;
                    $embedUrl = null;

                    if ($validVideoUrl) {

                        if ($videoHost === 'youtu.be') {

                            $youtubeId = trim($videoPath, '/');

                        } elseif (in_array($videoHost, [
                            'youtube.com',
                            'www.youtube.com',
                            'm.youtube.com',
                        ], true)) {

                            parse_str(
                                $videoParts['query'] ?? '',
                                $query
                            );

                            if ($videoPath === '/watch') {

                                $youtubeId = $query['v'] ?? null;

                            } elseif (preg_match(
                                '~^/(embed|shorts|live)/([A-Za-z0-9_-]{11})/?$~',
                                $videoPath,
                                $matches
                            )) {

                                $youtubeId = $matches[2];

                            }

                        }

                        if (
                            is_string($youtubeId)
                            && preg_match(
                                '/^[A-Za-z0-9_-]{11}$/',
                                $youtubeId
                            )
                        ) {

                            $embedUrl =
                                'https://www.youtube-nocookie.com/embed/'
                                . $youtubeId;

                        }

                    }

                    $isDirectVideo = $validVideoUrl
                        && preg_match(
                            '/\.(mp4|webm|ogg)$/i',
                            $videoPath
                        );
                @endphp


                {{-- Detail Content --}}
                <div class="space-y-6 p-6">

                    <x-alert />

                    <div class="grid grid-cols-1
                                items-start gap-6
                                lg:grid-cols-3">


                        {{-- ====================================== --}}
                        {{-- DETAIL LEFT COLUMN --}}
                        {{-- ====================================== --}}

                        <div class="min-w-0 space-y-6 lg:col-span-2">


                            {{-- Poster --}}
                            <div class="relative flex min-h-56
                                        items-center justify-center
                                        overflow-hidden rounded-xl
                                        bg-indigo-50 p-4">

                                @if ($selectedSeminar->poster)

                                    <img
                                        src="{{ asset('storage/' . $selectedSeminar->poster) }}"
                                        alt="Poster {{ $selectedSeminar->title }}"
                                        class="max-h-[450px] w-full
                                               rounded-lg object-contain"
                                    >

                                @else

                                    <div class="flex flex-col items-center
                                                gap-4 py-10 text-indigo-400">

                                        <x-icon
                                            name="academic-cap"
                                            class="size-24"
                                        />

                                        <span class="text-xs font-semibold
                                                     uppercase tracking-widest">

                                            SeminarHub

                                        </span>

                                    </div>

                                @endif

                                <x-badge
                                    :status="$detailStatus"
                                    class="absolute left-4 top-4"
                                />

                            </div>


                            {{-- Title & Description --}}
                            <div>

                                <h3 class="break-words text-2xl
                                           font-bold tracking-tight">

                                    {{ $selectedSeminar->title }}

                                </h3>

                                <h4 class="mt-6 font-semibold">

                                    Deskripsi Seminar

                                </h4>

                                <p class="mt-3 whitespace-pre-line
                                          break-words text-sm
                                          leading-relaxed
                                          text-slate-600">{{ $selectedSeminar->description }}</p>

                            </div>


                            {{-- Video --}}
                            @if ($validVideoUrl)

                                <section class="space-y-4
                                                border-t border-slate-200
                                                pt-6">

                                    <div class="flex items-center gap-2">

                                        <x-icon
                                            name="play-circle"
                                            class="size-5 text-indigo-600"
                                        />

                                        <h3 class="font-semibold">

                                            Video Pendukung

                                        </h3>

                                    </div>

                                    @if ($embedUrl)

                                        <iframe
                                            src="{{ $embedUrl }}"
                                            title="Video {{ $selectedSeminar->title }}"
                                            loading="lazy"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allow="encrypted-media; picture-in-picture; fullscreen"
                                            allowfullscreen
                                            class="aspect-video w-full
                                                   rounded-lg bg-slate-900"
                                        ></iframe>

                                    @elseif ($isDirectVideo)

                                        <video
                                            src="{{ $videoUrl }}"
                                            controls
                                            playsinline
                                            preload="metadata"
                                            class="aspect-video w-full
                                                   rounded-lg bg-slate-900"
                                        ></video>

                                    @endif

                                    <a
                                        href="{{ $videoUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center
                                               gap-2 text-sm font-medium
                                               text-indigo-600
                                               hover:text-indigo-700"
                                    >

                                        Buka Video

                                        <x-icon
                                            name="arrow-up-right"
                                            class="size-4"
                                        />

                                    </a>

                                </section>

                            @endif

                        </div>


                        {{-- ====================================== --}}
                        {{-- DETAIL RIGHT COLUMN --}}
                        {{-- ====================================== --}}

                        <div class="min-w-0 space-y-6">


                            {{-- Seminar Information --}}
                            <section class="rounded-xl border
                                            border-slate-200 p-5">

                                <h3 class="font-semibold">

                                    Informasi Pelaksanaan

                                </h3>

                                <div class="mt-4 rounded-lg
                                            bg-slate-50 p-4">

                                    <p class="mb-2 text-xs text-slate-500">

                                        Status Pendaftaran Aktual

                                    </p>

                                    <x-badge :status="$detailStatus" />

                                    <p class="mt-3 text-xs text-slate-500">

                                        Pengaturan admin:

                                        {{ $selectedSeminar->status === 'open'
                                            ? 'Dibuka'
                                            : 'Ditutup' }}

                                    </p>

                                </div>

                                <dl class="mt-4 divide-y divide-slate-100">

                                    @foreach ($details as [$icon, $label, $value])

                                        <div class="flex items-start gap-3 py-4">

                                            <x-icon
                                                :name="$icon"
                                                class="size-5 shrink-0
                                                       text-slate-400"
                                            />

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

                            </section>


                            {{-- Capacity --}}
                            <section class="rounded-xl border
                                            border-slate-200 p-5">

                                <div class="flex items-center gap-2">

                                    <x-icon
                                        name="user-group"
                                        class="size-5 text-indigo-600"
                                    />

                                    <h3 class="font-semibold">

                                        Kapasitas Peserta

                                    </h3>

                                </div>

                                <p class="mt-5 font-mono
                                          text-3xl font-semibold
                                          tracking-tight tabular-nums">

                                    {{ $selectedSeminar->approved_count }}

                                    <span class="text-lg font-normal
                                                 text-slate-400">

                                        / {{ $selectedSeminar->quota }}

                                    </span>

                                </p>

                                <p class="mt-2 text-xs text-slate-500">

                                    Pendaftaran yang telah disetujui

                                </p>


                                {{-- Capacity Progress --}}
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
                                        class="h-full w-[var(--capacity)]
                                               rounded-full bg-indigo-600"
                                    ></div>

                                </div>

                                <div class="mt-3 flex items-center
                                            justify-between gap-3
                                            text-xs text-slate-500">

                                    <span>

                                        {{ $remaining }} kuota tersisa

                                    </span>

                                    <span class="font-mono">

                                        {{ number_format(
                                            $percentage,
                                            1,
                                            ',',
                                            '.'
                                        ) }}%

                                    </span>

                                </div>


                                {{-- Registration Status --}}
                                <div class="mt-5 divide-y divide-slate-100">

                                    @foreach ([
                                        [
                                            'clock',
                                            'Menunggu Verifikasi',
                                            $selectedSeminar->pending_count,
                                            'text-amber-600',
                                        ],
                                        [
                                            'check-circle',
                                            'Disetujui',
                                            $selectedSeminar->approved_count,
                                            'text-emerald-600',
                                        ],
                                        [
                                            'x-circle',
                                            'Ditolak',
                                            $selectedSeminar->rejected_count,
                                            'text-rose-600',
                                        ],
                                    ] as [$icon, $label, $count, $color])

                                        <div class="flex items-center
                                                    justify-between
                                                    gap-3 py-3">

                                            <div class="flex items-center
                                                        gap-2 text-xs
                                                        text-slate-600">

                                                <x-icon
                                                    :name="$icon"
                                                    class="size-5 shrink-0 {{ $color }}"
                                                />

                                                {{ $label }}

                                            </div>

                                            <span class="font-mono
                                                         font-semibold">

                                                {{ $count }}

                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                                <div class="mt-4 border-t
                                            border-slate-200 pt-5">

                                    <x-button
                                        variant="secondary"
                                        :href="route('admin.registrations.index', [
                                            'seminar_id' => $selectedSeminar->id,
                                        ])"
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

                    </div>

                </div>


                {{-- ====================================== --}}
                {{-- 7. DETAIL FOOTER --}}
                {{-- ====================================== --}}

                <div class="sticky bottom-0 z-20 flex
                            flex-wrap items-center
                            justify-between gap-3
                            border-t border-slate-200
                            bg-white px-6 py-4">

                    {{-- Delete Action --}}
                    @if ((int) $selectedSeminar->registrations_count === 0)

                        <form
                            action="{{ route(
                                'admin.seminars.destroy',
                                $selectedSeminar
                            ) }}"
                            method="POST"
                            data-confirm-form
                            data-confirm-title="Hapus seminar?"
                            data-confirm-message="Seminar ini akan dihapus secara permanen dan tidak dapat dipulihkan."
                            data-confirm-variant="danger"
                        >

                            @csrf
                            @method('DELETE')

                            <x-button
                                type="submit"
                                variant="danger"
                            >

                                <x-icon
                                    name="trash"
                                    class="size-4"
                                />

                                Hapus Seminar

                            </x-button>

                        </form>

                    @else

                        <p class="flex items-center gap-2
                                  text-xs text-slate-500">

                            <x-icon
                                name="lock-closed"
                                class="size-4 shrink-0"
                            />

                            Seminar tidak dapat dihapus
                            karena memiliki pendaftaran.

                        </p>

                    @endif


                    {{-- Other Actions --}}
                    <div class="flex flex-wrap gap-3">

                        <x-button
                            variant="secondary"
                            :href="$indexUrl"
                        >

                            Tutup

                        </x-button>

                        <x-button :href="route(
                            'admin.seminars.edit',
                            array_merge(
                                ['seminar' => $selectedSeminar->id],
                                $filters
                            )
                        )">

                            <x-icon
                                name="pencil-square"
                                class="size-4"
                            />

                            Edit Seminar

                        </x-button>

                    </div>

                </div>

            @endif

        </dialog>


        {{-- ====================================== --}}
        {{-- 8. MODAL INITIALIZATION --}}
        {{-- ====================================== --}}

        <script>
            (() => {

                const modal = document.getElementById(
                    'seminar-modal'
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


                // Modal entrance animation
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


                // Close using Escape
                modal.addEventListener('cancel', (event) => {

                    event.preventDefault();

                    closeModal();

                });


                // Close when backdrop is clicked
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
