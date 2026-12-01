@php
    $filters = request()->only(['search', 'status', 'page']);
    $indexUrl = route('peserta.registrations.index', $filters);
    $hasFilter = filled($search) || $status !== null;
    $tabs = [
        ['value' => null, 'label' => 'Semua', 'count' => $counts['all']],
        ['value' => 'pending', 'label' => 'Menunggu Verifikasi', 'count' => $counts['pending']],
        ['value' => 'approved', 'label' => 'Disetujui', 'count' => $counts['approved']],
        ['value' => 'rejected', 'label' => 'Ditolak', 'count' => $counts['rejected']],
    ];

    $getPresentation = function ($registration) {
        $paymentStatus = $registration->payment?->status;

        return match (true) {
            $registration->status === 'pending' => ['label' => 'Menunggu Verifikasi', 'description' => 'Pendaftaran sedang diperiksa oleh admin.', 'color' => 'bg-amber-50 text-amber-700', 'canPay' => false],
            $registration->status === 'rejected' => ['label' => 'Ditolak', 'description' => 'Pendaftaran ini tidak dapat dilanjutkan.', 'color' => 'bg-rose-50 text-rose-700', 'canPay' => false],
            $paymentStatus === 'approved' => ['label' => 'Pembayaran Diterima', 'description' => 'Pendaftaran Anda sudah terkonfirmasi.', 'color' => 'bg-emerald-50 text-emerald-700', 'canPay' => false],
            $paymentStatus === 'pending' => ['label' => 'Pembayaran Menunggu Verifikasi', 'description' => 'Bukti pembayaran sedang diperiksa.', 'color' => 'bg-amber-50 text-amber-700', 'canPay' => false],
            $paymentStatus === 'rejected' => ['label' => 'Pembayaran Ditolak', 'description' => 'Silakan unggah bukti pembayaran kembali.', 'color' => 'bg-rose-50 text-rose-700', 'canPay' => true],
            default => ['label' => 'Belum Membayar', 'description' => 'Pendaftaran disetujui. Silakan lanjutkan pembayaran.', 'color' => 'bg-indigo-50 text-indigo-700', 'canPay' => true],
        };
    };
@endphp

<x-peserta-layout title="Pendaftaran Saya">
    <section class="relative isolate overflow-hidden rounded-2xl bg-linear-to-br from-slate-900 via-indigo-950 to-indigo-800 px-6 py-10 text-white sm:px-10 lg:px-14 lg:py-14">
        <div class="relative z-10 max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-200">Aktivitas Anda</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Pendaftaran saya</h1>
            <p class="mt-4 max-w-xl text-sm leading-6 text-indigo-100 sm:text-base">Pantau status pendaftaran seminar dan pembayaran Anda dalam satu halaman.</p>
        </div>
        <div aria-hidden="true" class="absolute -right-20 -top-24 size-72 rounded-full bg-indigo-400/20 blur-3xl"></div>
    </section>

    <section id="pendaftaran" class="scroll-mt-24 py-8 sm:py-10">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar pendaftaran</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $counts['all'] }} pendaftaran tercatat.</p>
            </div>
            <a href="{{ route('peserta.seminars.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Jelajahi seminar</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2 rounded-xl border border-slate-200 bg-white p-2">
            @foreach ($tabs as $tab)
                @php
                    $tabFilters = array_filter(['search' => $search, 'status' => $tab['value']]);
                    $isActive = $status === $tab['value'];
                @endphp
                <a href="{{ route('peserta.registrations.index', $tabFilters) }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ $isActive ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $tab['label'] }} <span class="ml-1 text-xs opacity-75">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('peserta.registrations.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
            <input type="search" name="search" value="{{ $search }}" placeholder="      Cari seminar..." class="min-w-0 flex-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @if ($status !== null)<input type="hidden" name="status" value="{{ $status }}">@endif
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Cari</button>
            @if ($hasFilter)<a href="{{ route('peserta.registrations.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>@endif
        </form>

        @if ($registrations->isNotEmpty())
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                @foreach ($registrations as $registration)
                    @php $presentation = $getPresentation($registration); @endphp
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-medium text-slate-400">Pendaftaran #{{ $registration->id }}</p>
                                <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $registration->seminar?->title ?? 'Seminar' }}</h3>
                            </div>
                            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $presentation['color'] }}">{{ $presentation['label'] }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-500">{{ $presentation['description'] }}</p>
                        <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm text-slate-600">
                            <p>Tanggal daftar: {{ $registration->created_at?->format('d M Y') ?? '-' }}</p>
                            <p>Status pembayaran: {{ $registration->payment?->status ? ucfirst($registration->payment->status) : 'Belum ada' }}</p>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-2">
                            @if ($presentation['canPay'])
                                <a href="{{ route('peserta.payments.create', ['registration_id' => $registration->id]) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Lanjutkan pembayaran</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $registrations->withQueryString()->links() }}</div>
        @else
            <div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h3 class="text-lg font-semibold text-slate-900">Belum ada pendaftaran</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">{{ $hasFilter ? 'Tidak ada pendaftaran yang sesuai dengan filter.' : 'Daftarkan diri Anda ke seminar yang tersedia untuk mulai belajar.' }}</p>
                <a href="{{ route('peserta.seminars.index') }}" class="mt-5 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Lihat seminar</a>
            </div>
        @endif

        @if ($selectedRegistration)
            @php $selectedPresentation = $getPresentation($selectedRegistration); @endphp
            <div id="detail-pendaftaran" class="mt-8 scroll-mt-24 rounded-xl border border-indigo-100 bg-indigo-50/60 p-5">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="font-bold text-slate-900">Detail pendaftaran</h2>
                    <a href="{{ $indexUrl }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Tutup</a>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $selectedRegistration->seminar?->title ?? 'Seminar' }}</h3>
                <p class="mt-2 text-sm text-slate-500">{{ $selectedPresentation['description'] }}</p>
                <div class="mt-4 grid gap-3 text-sm text-slate-600 sm:grid-cols-2">
                    <p><span class="font-semibold text-slate-800">Kode pendaftaran:</span> {{ $selectedRegistration->registration_code }}</p>
                    <p><span class="font-semibold text-slate-800">Status:</span> {{ $selectedPresentation['label'] }}</p>
                    <p><span class="font-semibold text-slate-800">Tanggal daftar:</span> {{ $selectedRegistration->created_at?->format('d M Y, H:i') ?? '-' }}</p>
                    <p><span class="font-semibold text-slate-800">Pembayaran:</span> {{ $selectedRegistration->payment?->status ? ucfirst($selectedRegistration->payment->status) : 'Belum ada' }}</p>
                </div>
                @if ($selectedPresentation['canPay'])
                    <a href="{{ route('peserta.payments.create', ['registration_id' => $selectedRegistration->id]) }}" class="mt-5 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Lanjutkan pembayaran</a>
                @endif
            </div>
        @endif
    </section>
</x-peserta-layout>
