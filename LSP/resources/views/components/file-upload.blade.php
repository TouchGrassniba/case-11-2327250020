@props([
    'name',
    'label' => null,
    'existingUrl' => null,
    'required' => false,
    'accept' => 'image/jpeg,image/png,image/webp',
    'help' => 'JPG, JPEG, PNG, WEBP. Maksimal 2 MB.',
])

<div data-file-upload class="space-y-2">

    @if ($label)

        <label for="{{ $name }}"
               class="block text-sm font-medium text-slate-700">

            {{ $label }}

            @if ($required)
                <span class="text-rose-600">*</span>
            @endif

        </label>

    @endif

    <div @class([
        'overflow-hidden rounded-xl border border-dashed p-5',
        'border-slate-300 bg-slate-50' => !$errors->has($name),
        'border-rose-300 bg-rose-50' => $errors->has($name),
    ])>

        {{-- Image Placeholder --}}
        <div
            data-file-placeholder
            @if ($existingUrl) hidden @endif
            class="py-5 text-center"
        >

            <div class="mx-auto flex size-14
                        items-center justify-center
                        rounded-xl bg-indigo-50
                        text-indigo-600">

                <x-icon name="photo" class="size-7" />

            </div>

            <p class="mt-4 text-sm font-semibold">
                Unggah gambar
            </p>

        </div>

        {{-- Image Preview --}}
        <img
            data-file-preview
            data-existing-url="{{ $existingUrl }}"
            @if ($existingUrl)
                src="{{ $existingUrl }}"
            @else
                hidden
            @endif
            alt="Preview {{ $label ?? 'gambar' }}"
            class="mx-auto mb-5 max-h-72 w-full
                   rounded-lg object-contain"
        >

        {{-- File Input --}}
        <input
            type="file"
            id="{{ $name }}"
            name="{{ $name }}"
            accept="{{ $accept }}"
            data-file-input
            @required($required)
            aria-label="{{ $label ?? 'Unggah gambar' }}"
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
            aria-describedby="{{ $name }}-help{{ $errors->has($name) ? ' ' . $name . '-error' : '' }}"
            {{ $attributes->class([
                'block w-full cursor-pointer rounded-lg',
                'text-sm text-slate-500',
                'file:mr-4 file:cursor-pointer',
                'file:rounded-lg file:border-0',
                'file:bg-indigo-50 file:px-4 file:py-3',
                'file:text-sm file:font-semibold',
                'file:text-indigo-600',
                'hover:file:bg-indigo-100',
            ]) }}
        >

        <p id="{{ $name }}-help"
           class="mt-3 text-xs text-slate-500">

            {{ $help }}

        </p>

        @if ($existingUrl)

            <p class="mt-2 text-xs text-slate-500">
                Kosongkan apabila tidak ingin mengganti gambar.
            </p>

        @endif

        <button
            type="button"
            data-file-reset
            hidden
            class="mt-4 items-center gap-2
                   text-xs font-medium text-rose-600
                   hover:text-rose-700"
        >

            <x-icon
                name="x-mark"
                class="inline size-4"
            />

            Batalkan pilihan gambar

        </button>

    </div>

    @error($name)

        <p id="{{ $name }}-error"
           class="text-xs text-rose-600">

            {{ $message }}

        </p>

    @enderror

</div>