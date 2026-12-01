@if (session('success'))
    <div
        role="status"
        class="flex items-start gap-3 rounded-lg
               border border-emerald-200 bg-emerald-50
               p-4 text-sm text-emerald-800"
    >
        <x-icon name="check-circle" class="shrink-0" />

        <p>{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div
        role="alert"
        class="flex items-start gap-3 rounded-lg
               border border-rose-200 bg-rose-50
               p-4 text-sm text-rose-800"
    >
        <x-icon name="exclamation-circle" class="shrink-0" />

        <p>{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div
        role="alert"
        class="flex items-start gap-3 rounded-lg
               border border-rose-200 bg-rose-50
               p-4 text-sm text-rose-800"
    >
        <x-icon name="exclamation-circle" class="shrink-0" />

        <p>
            Terdapat kesalahan pada input Anda.
            Silakan periksa kembali.
        </p>
    </div>
@endif