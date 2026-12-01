@php
    $flashType = null;
    $flashMessage = null;

    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session()->has($type)) {
            $flashType = $type;
            $flashMessage = session($type);
            break;
        }
    }

    if ($errors->any()) {
        $flashType = 'error';
        $flashMessage = 'Terdapat kesalahan pada input. Silakan periksa kembali.';
    }

    $styles = [
        'success' => ['container' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'icon' => 'check-circle'],
        'error' => ['container' => 'border-rose-200 bg-rose-50 text-rose-800', 'icon' => 'exclamation-circle'],
        'warning' => ['container' => 'border-amber-200 bg-amber-50 text-amber-800', 'icon' => 'exclamation-circle'],
        'info' => ['container' => 'border-sky-200 bg-sky-50 text-sky-800', 'icon' => 'information-circle'],
    ];
@endphp

@if ($flashMessage)
    <div
        data-alert
        data-auto-dismiss="4500"
        role="{{ $flashType === 'success' ? 'status' : 'alert' }}"
        class="flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-sm transition duration-300 ease-out {{ $styles[$flashType]['container'] }}"
    >
        <x-icon name="{{ $styles[$flashType]['icon'] }}" class="mt-0.5 size-5 shrink-0" />
        <p class="min-w-0 flex-1 leading-6">{{ is_array($flashMessage) ? implode(' ', $flashMessage) : $flashMessage }}</p>
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi" class="-mr-1 rounded-md p-1 text-current/60 transition hover:bg-black/5 hover:text-current focus:outline-none focus:ring-2 focus:ring-current/30">
            <span aria-hidden="true" class="text-lg leading-none">&times;</span>
        </button>
    </div>
@endif
