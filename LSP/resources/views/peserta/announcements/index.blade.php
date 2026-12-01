@php
    $filters = request()->only([
        'search',
        'sort',
        'page',
    ]);

    $indexUrl = route(
        'peserta.announcements.index',
        $filters
    );

    $hasFilter =
        ($search !== null && $search !== '')
        || $sort !== 'newest';

    $themes = [
        'indigo',
        'soft',
        'dark',
    ];
@endphp

<x-peserta-layout title="Pengumuman">

    {{-- ================================================== --}}
    {{-- 1. HERO SECTION --}}
    {{-- ================================================== --}}

    <section class="relative isolate overflow-hidden rounded-xl
                    bg-linear-to-br from-slate-900 via-indigo-950
                    to-indigo-800 px-6 py-12 sm:px-10
                    lg:px-14 lg:py-16">

        {{-- Decorative Glow --}}
        <div aria-hidden="true" class="pointer-events-none absolute -right-20
                    -top-28 -z-10 size-[400px]
                    rounded-full bg-indigo-500/25 blur-3xl">
        </div>

        {{-- Decorative Geometry --}}
        <div aria-hidden="true" class="pointer-events-none absolute -right-16
                    top-1/2 -z-10 hidden size-[340px]
                    -translate-y-1/2 rounded-[35%]
                    border border-indigo-300/20
                    motion-safe:animate-[spin_45s_linear_infinite]
                    md:block">

            <div class="absolute inset-10 rotate-45
                        rounded-[35%]
                        border border-indigo-300/20">
            </div>

            <div class="absolute inset-20 rounded-full
                        border border-indigo-300/20">
            </div>

        </div>

        {{-- Decorative Icon --}}
        <div aria-hidden="true" class="pointer-events-none absolute right-12
                    top-1/2 -z-10 hidden
                    -translate-y-1/2 lg:block">

            <x-icon name="megaphone" class="size-56 -rotate-12 text-indigo-300/20" />

        </div>

        {{-- Hero Content --}}
        <div data-peserta-reveal class="max-w-2xl">

            <p class="flex items-center gap-2 text-xs
                      font-semibold uppercase tracking-widest
                      text-indigo-200">

                <x-icon name="megaphone" class="size-5" />

                SeminarHub Update

            </p>

            <h1 class="mt-5 text-4xl font-semibold
                       tracking-tight text-white sm:text-5xl">

                Stay informed.

            </h1>

            <p class="mt-4 max-w-lg text-sm leading-relaxed
                      text-indigo-200 sm:text-base">

                Jangan lewatkan informasi penting,
                perkembangan terbaru, dan berbagai
                pengumuman mengenai kegiatan seminar Anda.

            </p>

            <a href="#pengumuman" class="mt-7 inline-flex items-center gap-3
                      rounded-lg bg-white px-5 py-3
                      text-sm font-semibold text-indigo-950
                      transition-colors hover:bg-indigo-50">

                Lihat Pengumuman

                <x-icon name="arrow-down" class="size-4" />

            </a>

        </div>

    </section>


    {{-- ================================================== --}}
    {{-- 2. ANNOUNCEMENT CONTENT --}}
    {{-- ================================================== --}}

    <section id="pengumuman" class="scroll-mt-28 py-8 sm:py-12">

        {{-- Section Header --}}
        <div data-peserta-reveal class="flex flex-wrap items-end
                    justify-between gap-4">

            <div>

                <p class="text-xs font-semibold uppercase
                          tracking-widest text-indigo-600">

                    News and Updates

                </p>

                <h2 class="mt-3 text-3xl font-semibold
                           tracking-tight sm:text-4xl">

                    Informasi terbaru.

                </h2>

                <p class="mt-3 text-sm leading-relaxed
                          text-slate-500">

                    Temukan informasi dan pengumuman resmi
                    dari penyelenggara SeminarHub.

                </p>

            </div>

            <div class="inline-flex items-center gap-2
                        rounded-lg border border-slate-200
                        bg-white px-4 py-3
                        text-sm text-slate-600">

                <x-icon name="megaphone" class="size-5 text-indigo-600" />

                <span class="font-mono font-semibold
                             tabular-nums">

                    {{ $announcements->total() }}

                </span>

                Pengumuman

            </div>

        </div>


        {{-- ================================================== --}}
        {{-- 3. SEARCH AND SORTING --}}
        {{-- ================================================== --}}

        <form action="{{ route('peserta.announcements.index') }}#pengumuman" method="GET" data-peserta-reveal class="mt-8 grid items-end gap-4
                   rounded-xl border border-slate-200
                   bg-white p-4 sm:p-5
                   lg:grid-cols-[minmax(0,1fr)_200px_auto]">

            {{-- Search --}}
            <div class="min-w-0 space-y-2">

                <label for="announcement-search" class="block text-xs font-medium
                           text-slate-500">

                    Pencarian

                </label>

                <div class="relative">

                    <x-icon name="magnifying-glass" class="pointer-events-none absolute
                               left-3 top-1/2 size-5
                               -translate-y-1/2
                               text-slate-400" />

                    <input id="announcement-search" type="search" name="search" value="{{ $search }}" maxlength="100"
                        placeholder="Cari judul atau isi pengumuman..." class="block w-full rounded-lg
                               border border-slate-200
                               bg-white py-3 pl-11 pr-4
                               text-sm text-slate-900
                               outline-none
                               placeholder:text-slate-400
                               focus:border-indigo-600
                               focus:ring-2
                               focus:ring-indigo-600/20">

                </div>

            </div>


            {{-- Sorting --}}
            <div class="space-y-2">

                <label for="sort" class="block text-xs font-medium
                           text-slate-500">

                    Urutkan

                </label>

                <x-select name="sort" :value="$sort" :options="[
        'newest' => 'Terbaru',
        'oldest' => 'Terlama',
    ]" />

            </div>


            {{-- Search Actions --}}
            <div class="flex items-center gap-2">

                <x-button type="submit" class="flex-1 lg:flex-none">

                    <x-icon name="magnifying-glass" class="size-4" />

                    Cari

                </x-button>

                @if ($hasFilter)

                    <x-button variant="ghost" :href="route('peserta.announcements.index') . '#pengumuman'">

                        Reset

                    </x-button>

                @endif

            </div>

        </form>


        {{-- Search Result Information --}}
        @if ($hasFilter)

            <div class="mt-6 flex flex-wrap
                            items-center gap-2
                            text-sm text-slate-500">

                <x-icon name="funnel" class="size-4 text-indigo-600" />

                Menampilkan {{ $announcements->total() }} pengumuman

                @if ($search !== null && $search !== '')

                    untuk

                    <span class="break-all font-semibold
                                         text-slate-900">

                        "{{ $search }}"

                    </span>

                @endif

            </div>

        @endif


        {{-- ================================================== --}}
        {{-- 4. ANNOUNCEMENT GRID --}}
        {{-- ================================================== --}}

        @if ($announcements->isNotEmpty())

            <div class="mt-8 grid grid-cols-1 gap-6
                            md:grid-cols-2 xl:grid-cols-3">

                @foreach ($announcements as $announcement)

                    @php
                        $detailUrl = route(
                            'peserta.announcements.show',
                            array_merge(
                                [
                                    'announcement' =>
                                        $announcement->id,
                                ],
                                $filters
                            )
                        );

                        $theme = $themes[
                            $loop->index % count($themes)
                        ];
                    @endphp

                    <div data-peserta-reveal class="h-full">

                        <x-announcement-card :announcement="$announcement" :href="$detailUrl" :theme="$theme" class="h-full" />

                    </div>

                @endforeach

            </div>


            {{-- ================================================== --}}
            {{-- 5. PAGINATION --}}
            {{-- ================================================== --}}

            <div class="mt-10 border-t
                            border-slate-200 pt-6">

                @if ($announcements->hasPages())

                    {{ $announcements
                    ->fragment('pengumuman')
                    ->links() }}

                @else

                    <p class="text-center
                                      text-sm text-slate-500">

                        Menampilkan {{ $announcements->firstItem() }}
                        hingga {{ $announcements->lastItem() }}
                        dari {{ $announcements->total() }} pengumuman.

                    </p>

                @endif

            </div>

        @else

            {{-- Empty State --}}
            <div class="mt-8" data-peserta-reveal>

                <x-empty-state icon="megaphone" :title="$hasFilter
                ? 'Pengumuman tidak ditemukan'
                : 'Belum ada pengumuman'"
                    :description="$hasFilter
                ? 'Coba gunakan kata kunci pencarian lainnya.'
                : 'Informasi terbaru dari penyelenggara akan ditampilkan di sini.'">

                    @if ($hasFilter || $announcements->total() > 0)

                        <x-button variant="secondary" :href="route('peserta.announcements.index') . '#pengumuman'">

                            <x-icon name="arrow-path" class="size-4" />

                            Reset Pencarian

                        </x-button>

                    @else

                        <x-button variant="secondary" :href="route('peserta.dashboard')">

                            <x-icon name="arrow-left" class="size-4" />

                            Kembali ke Dashboard

                        </x-button>

                    @endif

                </x-empty-state>

            </div>

        @endif

    </section>


    {{-- ================================================== --}}
    {{-- 6. ANNOUNCEMENT DETAIL MODAL --}}
    {{-- ================================================== --}}

    @if ($selectedAnnouncement)

        <dialog id="announcement-detail-modal" open aria-labelledby="announcement-detail-title" class="fixed inset-0 z-50 m-auto
                       max-h-[calc(100dvh_-_2rem)]
                       w-[calc(100%_-_2rem)] max-w-4xl
                       overflow-y-auto rounded-xl
                       border border-slate-200 bg-white
                       p-0 text-slate-900 shadow-2xl
                       backdrop:bg-slate-900/40
                       backdrop:backdrop-blur-sm">

            {{-- Modal Header --}}
            <div class="sticky top-0 z-20 flex
                            items-center justify-between
                            gap-4 border-b border-slate-200
                            bg-white px-6 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex size-10 shrink-0
                                    items-center justify-center
                                    rounded-lg bg-indigo-50
                                    text-indigo-600">

                        <x-icon name="megaphone" class="size-5" />

                    </div>

                    <div>

                        <h2 id="announcement-detail-title" class="font-semibold">

                            Detail Pengumuman

                        </h2>

                        <p class="mt-1 text-xs text-slate-500">

                            SeminarHub Update

                        </p>

                    </div>

                </div>

                <a href="{{ $indexUrl }}" autofocus aria-label="Tutup modal" class="flex size-9 shrink-0
                               items-center justify-center
                               rounded-lg text-slate-500
                               transition-colors
                               hover:bg-slate-100">

                    <x-icon name="x-mark" class="size-6" />

                </a>

            </div>


            {{-- ================================================== --}}
            {{-- 7. ANNOUNCEMENT ARTICLE --}}
            {{-- ================================================== --}}

            <article class="space-y-8 p-5 sm:p-8">

                {{-- Article Header --}}
                <header>

                    <p class="inline-flex items-center gap-2
                                  rounded-lg bg-indigo-50
                                  px-3 py-2 text-xs font-semibold
                                  uppercase tracking-wider
                                  text-indigo-600">

                        <x-icon name="megaphone" class="size-4" />

                        Pengumuman Resmi

                    </p>

                    <h3 class="mt-5 break-words text-3xl
                                   font-semibold leading-tight
                                   tracking-tight sm:text-4xl">

                        {{ $selectedAnnouncement->title }}

                    </h3>


                    {{-- Author and Publication Date --}}
                    <div class="mt-6 flex flex-wrap
                                    items-center gap-x-6 gap-y-4">

                        <div class="flex items-center gap-3">

                            <div class="flex size-10 shrink-0
                                            items-center justify-center
                                            rounded-full bg-indigo-50
                                            text-indigo-600">

                                <x-icon name="user" class="size-5" />

                            </div>

                            <div>

                                <p class="text-sm font-medium">

                                    {{ $selectedAnnouncement->user->name }}

                                </p>

                                <p class="mt-1 text-xs text-slate-500">

                                    Administrator

                                </p>

                            </div>

                        </div>

                        <div class="flex items-center
                                        gap-3 text-sm text-slate-500">

                            <x-icon name="calendar-days" class="size-5 shrink-0" />

                            {{ $selectedAnnouncement->created_at
            ->locale('id')
            ->translatedFormat('d F Y, H:i') }}

                        </div>

                    </div>

                </header>


                {{-- ================================================== --}}
                {{-- 8. ANNOUNCEMENT BANNER --}}
                {{-- ================================================== --}}

                @if ($selectedAnnouncement->image)

                        <div class="flex items-center
                                            justify-center
                                            overflow-hidden rounded-xl
                                            border border-slate-200
                                            bg-slate-50 p-3 sm:p-5">

                            <img src="{{ asset(
                        'storage/' . $selectedAnnouncement->image
                    ) }}" alt="Gambar {{ $selectedAnnouncement->title }}" class="max-h-[550px] w-full
                                               rounded-lg object-contain">

                        </div>

                @else

                    {{-- Fallback Banner --}}
                    <div class="relative isolate flex
                                        min-h-48 items-center
                                        overflow-hidden rounded-xl
                                        bg-linear-to-br
                                        from-slate-900
                                        via-indigo-950
                                        to-indigo-700
                                        p-6 text-white sm:p-10">

                        {{-- Decorative Geometry --}}
                        <div aria-hidden="true" class="pointer-events-none absolute
                                            -right-16 -top-20 -z-10
                                            size-80 rounded-full
                                            border border-indigo-300/20">

                            <div class="absolute inset-10
                                                rounded-full
                                                border border-indigo-300/20">
                            </div>

                            <div class="absolute inset-20
                                                rounded-full
                                                border border-indigo-300/20">
                            </div>

                        </div>

                        <div aria-hidden="true" class="pointer-events-none absolute
                                            -bottom-8 right-4 -z-10">

                            <x-icon name="megaphone" class="size-48 -rotate-12
                                               text-indigo-300/20" />

                        </div>

                        <div>

                            <p class="text-xs font-medium
                                              uppercase tracking-widest
                                              text-indigo-200">

                                SeminarHub Update

                            </p>

                            <h4 class="mt-4 text-3xl
                                               font-semibold
                                               tracking-tight sm:text-4xl">

                                Stay informed.<br>
                                Stay connected.

                            </h4>

                        </div>

                    </div>

                @endif


                {{-- ================================================== --}}
                {{-- 9. ANNOUNCEMENT CONTENT --}}
                {{-- ================================================== --}}

                <section>

                    <div class="whitespace-pre-line
                                    break-words text-base
                                    leading-loose text-slate-600">{{ $selectedAnnouncement->content }}</div>

                </section>


                {{-- Updated Information --}}
                @if (
                        $selectedAnnouncement->updated_at->gt(
                            $selectedAnnouncement->created_at
                        )
                    )

                    <div class="flex items-center gap-2
                                        border-t border-slate-200
                                        pt-5 text-xs text-slate-400">

                        <x-icon name="arrow-path" class="size-4 shrink-0" />

                        Terakhir diperbarui:

                        {{ $selectedAnnouncement->updated_at
                    ->locale('id')
                    ->translatedFormat('d F Y, H:i') }}

                    </div>

                @endif


                {{-- Official Announcement Notice --}}
                <div class="flex items-start gap-3
                                rounded-xl border
                                border-indigo-100
                                bg-indigo-50 p-5">

                    <x-icon name="information-circle" class="size-6 shrink-0 text-indigo-600" />

                    <div>

                        <h4 class="text-sm font-semibold
                                       text-indigo-800">

                            Informasi Resmi SeminarHub

                        </h4>

                        <p class="mt-2 text-xs leading-relaxed
                                      text-indigo-700">

                            Pastikan Anda membaca informasi
                            dengan lengkap dan mengikuti
                            ketentuan yang disampaikan
                            oleh penyelenggara seminar.

                        </p>

                    </div>

                </div>

            </article>


            {{-- ================================================== --}}
            {{-- 10. MODAL FOOTER --}}
            {{-- ================================================== --}}

            <div class="sticky bottom-0 z-20 flex
                            flex-wrap items-center justify-between
                            gap-3 border-t border-slate-200
                            bg-white px-6 py-4">

                <p class="flex items-center gap-2
                              text-xs text-slate-500">

                    <x-icon name="academic-cap" class="size-5 text-indigo-600" />

                    SeminarHub

                </p>

                <x-button variant="secondary" :href="$indexUrl">

                    <x-icon name="arrow-left" class="size-4" />

                    Kembali ke Pengumuman

                </x-button>

            </div>

        </dialog>


        {{-- ================================================== --}}
        {{-- 11. MODAL JAVASCRIPT --}}
        {{-- ================================================== --}}

        <script>
            (() => {

                const modal = document.getElementById(
                    'announcement-detail-modal'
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

            })();
        </script>

    @endif

</x-peserta-layout>