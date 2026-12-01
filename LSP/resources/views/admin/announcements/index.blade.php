@php
    $filters = request()->only([
        'search',
        'page',
    ]);

    $indexUrl = route(
        'admin.announcements.index',
        $filters
    );

    $hasSearch = $search !== null && $search !== '';

    $isEdit = $mode === 'edit';

    $isForm = in_array(
        $mode,
        ['create', 'edit'],
        true
    );

    $modalTitle = match ($mode) {
        'create' => 'Buat Pengumuman',
        'edit' => 'Edit Pengumuman',
        'show' => 'Detail Pengumuman',
        default => '',
    };
@endphp

<x-app-layout title="Pengumuman">

    {{-- ====================================== --}}
    {{-- 1. PAGE HEADER --}}
    {{-- ====================================== --}}

    <x-page-header
        title="Pengumuman"
        description="Kelola informasi terbaru untuk peserta SeminarHub."
        eyebrow="Announcement Management"
    >

        <x-button :href="route('admin.announcements.create', $filters)">

            <x-icon name="plus" class="size-5" />

            Buat Pengumuman

        </x-button>

    </x-page-header>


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
                    Daftar Pengumuman
                </h2>

                <p class="mt-1 text-sm text-slate-500">

                    Informasi yang telah dipublikasikan
                    kepada peserta seminar.

                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        px-3 py-2 text-sm text-slate-600">

                <x-icon name="megaphone" class="size-5" />

                <span class="font-mono font-semibold tabular-nums">

                    {{ $announcements->total() }}

                </span>

                Pengumuman

            </div>

        </div>


        {{-- ====================================== --}}
        {{-- 3. SEARCH --}}
        {{-- ====================================== --}}

        <form
            action="{{ route('admin.announcements.index') }}"
            method="GET"
            class="flex flex-col gap-3 px-6 pb-6
                   sm:flex-row sm:items-center"
        >

            <div class="relative min-w-0 flex-1">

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
                    aria-label="Cari pengumuman"
                    placeholder="Cari judul, isi, atau pembuat pengumuman..."
                    class="block w-full rounded-lg
                           border border-slate-200
                           bg-white py-3 pl-11 pr-4
                           text-sm outline-none
                           placeholder:text-slate-400
                           focus:border-indigo-600
                           focus:ring-2 focus:ring-indigo-600/20"
                >

            </div>

            <div class="flex shrink-0 items-center gap-2">

                <x-button type="submit">

                    <x-icon
                        name="magnifying-glass"
                        class="size-4"
                    />

                    Cari

                </x-button>

                @if ($hasSearch)

                    <x-button
                        variant="ghost"
                        :href="route('admin.announcements.index')"
                    >

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- ====================================== --}}
        {{-- 4. ANNOUNCEMENT TABLE --}}
        {{-- ====================================== --}}

        @if ($announcements->isNotEmpty())

            <x-table table-class="min-w-[900px]">

                <thead>

                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Pengumuman</th>
                        <th scope="col">Dibuat Oleh</th>
                        <th scope="col">Tanggal Publikasi</th>
                        <th scope="col">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($announcements as $announcement)

                        @php
                            $routeParams = array_merge(
                                ['announcement' => $announcement->id],
                                $filters
                            );

                            $initials = collect(
                                preg_split(
                                    '/\s+/',
                                    trim($announcement->user->name)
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

                                {{ $announcements->firstItem() + $loop->index }}

                            </td>


                            {{-- Announcement Information --}}
                            <td>

                                <div class="flex items-center gap-4">

                                    {{-- Thumbnail --}}
                                    <div class="flex h-16 w-24 shrink-0
                                                items-center justify-center
                                                overflow-hidden rounded-lg
                                                bg-indigo-50 text-indigo-400">

                                        @if ($announcement->image)

                                            <img
                                                src="{{ asset('storage/' . $announcement->image) }}"
                                                alt="Gambar {{ $announcement->title }}"
                                                loading="lazy"
                                                class="size-full object-cover"
                                            >

                                        @else

                                            <x-icon
                                                name="megaphone"
                                                class="size-8"
                                            />

                                        @endif

                                    </div>


                                    {{-- Title & Content --}}
                                    <div class="min-w-0 max-w-96">

                                        <p class="line-clamp-2
                                                  font-medium text-slate-900">

                                            {{ $announcement->title }}

                                        </p>

                                        <p class="mt-2 line-clamp-2
                                                  text-xs leading-relaxed
                                                  text-slate-500">

                                            {{ \Illuminate\Support\Str::limit(
                                                strip_tags($announcement->content),
                                                100
                                            ) }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Author --}}
                            <td>

                                <div class="flex items-center gap-3">

                                    <div class="flex size-9 shrink-0
                                                items-center justify-center
                                                rounded-full bg-indigo-50
                                                text-xs font-semibold
                                                text-indigo-600">

                                        {{ $initials }}

                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-medium">

                                            {{ $announcement->user->name }}

                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">

                                            Administrator

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Publication Date --}}
                            <td class="whitespace-nowrap">

                                <p class="font-mono text-xs text-slate-600">

                                    {{ $announcement->created_at
                                        ->locale('id')
                                        ->translatedFormat('d M Y') }}

                                </p>

                                <p class="mt-1 font-mono text-xs text-slate-400">

                                    {{ $announcement->created_at->format('H:i') }}

                                </p>

                            </td>


                            {{-- Actions --}}
                            <td>

                                <div class="flex items-center gap-1">

                                    {{-- Detail --}}
                                    <a
                                        href="{{ route(
                                            'admin.announcements.show',
                                            $routeParams
                                        ) }}"
                                        title="Lihat Detail"
                                        aria-label="Lihat detail {{ $announcement->title }}"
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


                                    {{-- Edit --}}
                                    <a
                                        href="{{ route(
                                            'admin.announcements.edit',
                                            $routeParams
                                        ) }}"
                                        title="Edit Pengumuman"
                                        aria-label="Edit {{ $announcement->title }}"
                                        class="inline-flex size-9
                                               items-center justify-center
                                               rounded-lg text-indigo-600
                                               transition-colors
                                               hover:bg-indigo-50"
                                    >

                                        <x-icon
                                            name="pencil-square"
                                            class="size-5"
                                        />

                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        action="{{ route(
                                            'admin.announcements.destroy',
                                            $announcement
                                        ) }}"
                                        method="POST"
                                        data-confirm-form
                                        data-confirm-title="Hapus pengumuman?"
                                        data-confirm-message="Pengumuman ini akan dihapus secara permanen dan tidak dapat dipulihkan."
                                        data-confirm-variant="danger"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus Pengumuman"
                                            aria-label="Hapus {{ $announcement->title }}"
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

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </x-table>


            {{-- Pagination --}}
            <div class="border-t border-slate-200 px-6 py-4">

                @if ($announcements->hasPages())

                    {{ $announcements->links() }}

                @else

                    <p class="text-sm text-slate-500">

                        Menampilkan {{ $announcements->firstItem() }}
                        hingga {{ $announcements->lastItem() }}
                        dari {{ $announcements->total() }} pengumuman.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="px-6 pb-6">

                <x-empty-state
                    icon="megaphone"
                    :title="$hasSearch
                        ? 'Pengumuman tidak ditemukan'
                        : 'Belum ada pengumuman'"
                    :description="$hasSearch
                        ? 'Coba gunakan kata kunci pencarian lainnya.'
                        : 'Buat pengumuman pertama untuk menyampaikan informasi kepada peserta.'"
                >

                    @if ($hasSearch || $announcements->total() > 0)

                        <x-button
                            variant="secondary"
                            :href="route('admin.announcements.index')"
                        >

                            <x-icon
                                name="arrow-path"
                                class="size-4"
                            />

                            Reset Pencarian

                        </x-button>

                    @else

                        <x-button :href="route('admin.announcements.create')">

                            <x-icon
                                name="plus"
                                class="size-4"
                            />

                            Buat Pengumuman

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>


    {{-- ====================================== --}}
    {{-- 5. ANNOUNCEMENT MODAL --}}
    {{-- ====================================== --}}

    @if ($mode !== 'index' && $selectedAnnouncement)

        <dialog
            id="announcement-modal"
            open
            aria-labelledby="announcement-modal-title"
            class="fixed inset-0 z-50 m-auto
                   max-h-[calc(100dvh_-_2rem)]
                   w-[calc(100%_-_2rem)]
                   max-w-4xl overflow-y-auto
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
                        id="announcement-modal-title"
                        class="text-xl font-semibold tracking-tight"
                    >

                        {{ $modalTitle }}

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        {{ match ($mode) {
                            'create' => 'Buat informasi terbaru untuk peserta seminar.',
                            'edit' => 'Perbarui informasi pengumuman.',
                            'show' => 'Informasi yang telah dipublikasikan.',
                            default => '',
                        } }}

                    </p>

                </div>

                <a
                    href="{{ $indexUrl }}"
                    autofocus
                    aria-label="Tutup modal"
                    class="flex size-9 shrink-0
                           items-center justify-center
                           rounded-lg text-slate-500
                           transition-colors
                           hover:bg-slate-100"
                >

                    <x-icon name="x-mark" class="size-6" />

                </a>

            </div>


            {{-- ====================================== --}}
            {{-- 6. CREATE & EDIT FORM --}}
            {{-- ====================================== --}}

            @if ($isForm)

                <form
                    action="{{ $isEdit
                        ? route('admin.announcements.update', $selectedAnnouncement)
                        : route('admin.announcements.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    @if ($isEdit)

                        @method('PUT')

                    @endif


                    {{-- Form Content --}}
                    <div class="space-y-6 p-4 sm:p-6">

                        <x-alert />


                        {{-- Form Header --}}
                        <div class="flex items-start gap-3">

                            <div class="flex size-11 shrink-0
                                        items-center justify-center
                                        rounded-lg bg-indigo-50
                                        text-indigo-600">

                                <x-icon
                                    name="megaphone"
                                    class="size-6"
                                />

                            </div>

                            <div>

                                <h3 class="font-semibold">

                                    Informasi Pengumuman

                                </h3>

                                <p class="mt-1 text-sm text-slate-500">

                                    Sampaikan informasi secara jelas
                                    kepada peserta.

                                </p>

                            </div>

                        </div>


                        {{-- Announcement Title --}}
                        <x-input
                            name="title"
                            label="Judul Pengumuman"
                            :value="$selectedAnnouncement->title"
                            placeholder="Contoh: Pendaftaran Seminar Telah Dibuka"
                            maxlength="200"
                            required
                        />


                        <div class="grid grid-cols-1
                                    items-start gap-6
                                    lg:grid-cols-3">


                            {{-- Announcement Content --}}
                            <div class="min-w-0 space-y-3 lg:col-span-2">

                                <x-textarea
                                    name="content"
                                    label="Isi Pengumuman"
                                    :value="$selectedAnnouncement->content"
                                    placeholder="Tuliskan informasi pengumuman secara lengkap..."
                                    :rows="12"
                                    required
                                />

                                <p class="text-xs leading-relaxed
                                          text-slate-500">

                                    Gunakan paragraf untuk membuat
                                    informasi lebih mudah dibaca.

                                </p>

                            </div>


                            {{-- Announcement Image --}}
                            <div class="min-w-0">

                                <x-file-upload
                                    name="image"
                                    label="Gambar Pendukung"
                                    :existing-url="$selectedAnnouncement->image
                                        ? asset('storage/' . $selectedAnnouncement->image)
                                        : null"
                                />

                                <p class="mt-3 text-xs leading-relaxed
                                          text-slate-500">

                                    Opsional. Gambar akan ditampilkan
                                    sebagai banner pengumuman.

                                </p>

                            </div>

                        </div>


                        {{-- Publication Notice --}}
                        <div class="flex items-start gap-3
                                    rounded-lg border
                                    border-indigo-100
                                    bg-indigo-50 p-4">

                            <x-icon
                                name="information-circle"
                                class="size-5 shrink-0
                                       text-indigo-600"
                            />

                            <div>

                                <h4 class="text-sm font-semibold
                                           text-indigo-800">

                                    Informasi Publikasi

                                </h4>

                                <p class="mt-2 text-xs leading-relaxed
                                          text-indigo-700">

                                    @if ($isEdit)

                                        Perubahan pengumuman akan
                                        langsung ditampilkan kepada
                                        peserta setelah disimpan.

                                    @else

                                        Pengumuman akan langsung
                                        dipublikasikan setelah disimpan.

                                    @endif

                                    Judul, gambar, dan ringkasan
                                    pengumuman dapat terlihat
                                    pada landing page. Hindari
                                    memasukkan informasi pribadi
                                    atau informasi rahasia.

                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Form Footer --}}
                    <div class="sticky bottom-0 z-20 flex
                                flex-wrap items-center
                                justify-end gap-3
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
                                :name="$isEdit
                                    ? 'check'
                                    : 'paper-airplane'"
                                class="size-5"
                            />

                            {{ $isEdit
                                ? 'Simpan Perubahan'
                                : 'Publikasikan' }}

                        </x-button>

                    </div>

                </form>


            {{-- ====================================== --}}
            {{-- 7. DETAIL ANNOUNCEMENT --}}
            {{-- ====================================== --}}

            @elseif ($mode === 'show')

                <div class="space-y-6 p-4 sm:p-6">

                    <x-alert />


                    {{-- Announcement Banner --}}
                    @if ($selectedAnnouncement->image)

                        <div class="flex items-center
                                    justify-center overflow-hidden
                                    rounded-xl border
                                    border-slate-200
                                    bg-slate-50 p-4">

                            <img
                                src="{{ asset('storage/' . $selectedAnnouncement->image) }}"
                                alt="Gambar {{ $selectedAnnouncement->title }}"
                                class="max-h-[450px] w-full
                                       rounded-lg object-contain"
                            >

                        </div>

                    @else

                        {{-- Fallback Banner --}}
                        <div class="relative isolate flex
                                    min-h-56 flex-col
                                    justify-between
                                    overflow-hidden rounded-xl
                                    bg-linear-to-br
                                    from-indigo-600
                                    to-indigo-950
                                    p-6 text-white sm:p-8">

                            {{-- Decorative Geometry --}}
                            <div
                                aria-hidden="true"
                                class="pointer-events-none
                                       absolute -right-20
                                       -top-20 -z-10
                                       size-80 rounded-full
                                       border border-white/15"
                            ></div>

                            <div
                                aria-hidden="true"
                                class="pointer-events-none
                                       absolute -right-10
                                       -top-10 -z-10
                                       size-64 rounded-full
                                       border border-white/15"
                            ></div>

                            <div
                                aria-hidden="true"
                                class="pointer-events-none
                                       absolute right-0 top-0
                                       -z-10 size-48
                                       rounded-full
                                       border border-white/15"
                            ></div>

                            <div class="flex items-center gap-2">

                                <x-icon
                                    name="megaphone"
                                    class="size-5"
                                />

                                <span class="text-xs font-medium
                                             uppercase tracking-widest
                                             text-indigo-200">

                                    SeminarHub Update

                                </span>

                            </div>

                            <h3 class="mt-10 max-w-2xl
                                       break-words text-3xl
                                       font-semibold tracking-tight
                                       sm:text-4xl">

                                {{ $selectedAnnouncement->title }}

                            </h3>

                        </div>

                    @endif


                    {{-- Announcement Title --}}
                    <div>

                        <h3 class="break-words text-2xl
                                   font-bold tracking-tight
                                   sm:text-3xl">

                            {{ $selectedAnnouncement->title }}

                        </h3>

                        <div class="mt-4 flex flex-wrap
                                    items-center gap-x-5 gap-y-3
                                    text-xs text-slate-500">

                            {{-- Author --}}
                            <span class="inline-flex items-center gap-2">

                                <x-icon
                                    name="user"
                                    class="size-4"
                                />

                                {{ $selectedAnnouncement->user->name }}

                            </span>


                            {{-- Publication Date --}}
                            <span class="inline-flex items-center gap-2">

                                <x-icon
                                    name="calendar-days"
                                    class="size-4"
                                />

                                {{ $selectedAnnouncement->created_at
                                    ->locale('id')
                                    ->translatedFormat('d F Y, H:i') }}

                            </span>


                            {{-- Published Information --}}
                            <span class="inline-flex items-center
                                         gap-2 text-emerald-600">

                                <x-icon
                                    name="globe-alt"
                                    class="size-4"
                                />

                                Dipublikasikan

                            </span>

                        </div>

                    </div>


                    {{-- Announcement Content --}}
                    <article class="border-t
                                    border-slate-200 pt-6">

                        <h4 class="font-semibold">

                            Isi Pengumuman

                        </h4>

                        <p class="mt-4 whitespace-pre-line
                                  break-words text-sm
                                  leading-loose
                                  text-slate-600">{{ $selectedAnnouncement->content }}</p>

                    </article>


                    {{-- Publication Information --}}
                    <section class="rounded-xl border
                                    border-slate-200
                                    bg-slate-50 p-5">

                        <div class="flex items-center gap-2">

                            <x-icon
                                name="information-circle"
                                class="size-5 text-indigo-600"
                            />

                            <h4 class="text-sm font-semibold">

                                Informasi Pengumuman

                            </h4>

                        </div>

                        <dl class="mt-5 grid grid-cols-1
                                   gap-5 sm:grid-cols-2">

                            <div>

                                <dt class="text-xs text-slate-500">

                                    Dibuat Oleh

                                </dt>

                                <dd class="mt-2 text-sm font-medium">

                                    {{ $selectedAnnouncement->user->name }}

                                </dd>

                            </div>

                            <div>

                                <dt class="text-xs text-slate-500">

                                    Tanggal Publikasi

                                </dt>

                                <dd class="mt-2 font-mono
                                           text-xs text-slate-700">

                                    {{ $selectedAnnouncement->created_at
                                        ->locale('id')
                                        ->translatedFormat('d M Y, H:i') }}

                                </dd>

                            </div>

                            <div>

                                <dt class="text-xs text-slate-500">

                                    Pembaruan Terakhir

                                </dt>

                                <dd class="mt-2 font-mono
                                           text-xs text-slate-700">

                                    {{ $selectedAnnouncement->updated_at
                                        ->locale('id')
                                        ->translatedFormat('d M Y, H:i') }}

                                </dd>

                            </div>

                            <div>

                                <dt class="text-xs text-slate-500">

                                    Visibilitas

                                </dt>

                                <dd class="mt-2 flex items-center
                                           gap-2 text-sm font-medium
                                           text-emerald-600">

                                    <x-icon
                                        name="globe-alt"
                                        class="size-4"
                                    />

                                    Dipublikasikan

                                </dd>

                            </div>

                        </dl>

                    </section>

                </div>


                {{-- ====================================== --}}
                {{-- 8. DETAIL FOOTER --}}
                {{-- ====================================== --}}

                <div class="sticky bottom-0 z-20 flex
                            flex-wrap items-center
                            justify-between gap-3
                            border-t border-slate-200
                            bg-white px-6 py-4">

                    {{-- Delete Action --}}
                    <form
                        action="{{ route(
                            'admin.announcements.destroy',
                            $selectedAnnouncement
                        ) }}"
                        method="POST"
                        data-confirm-form
                        data-confirm-title="Hapus pengumuman?"
                        data-confirm-message="Pengumuman ini akan dihapus secara permanen dan tidak dapat dipulihkan."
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

                            Hapus Pengumuman

                        </x-button>

                    </form>


                    {{-- Other Actions --}}
                    <div class="flex flex-wrap gap-3">

                        <x-button
                            variant="secondary"
                            :href="$indexUrl"
                        >

                            Tutup

                        </x-button>

                        <x-button :href="route(
                            'admin.announcements.edit',
                            array_merge(
                                ['announcement' => $selectedAnnouncement->id],
                                $filters
                            )
                        )">

                            <x-icon
                                name="pencil-square"
                                class="size-4"
                            />

                            Edit Pengumuman

                        </x-button>

                    </div>

                </div>

            @endif

        </dialog>


        {{-- ====================================== --}}
        {{-- 9. MODAL INITIALIZATION --}}
        {{-- ====================================== --}}

        <script>
            (() => {

                const modal = document.getElementById(
                    'announcement-modal'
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

                    document.documentElement.classList.add(
                        'overflow-hidden'
                    );

                }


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
