@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
])

@php
    $invalid = $errors->has($name);
@endphp

<div class="space-y-2">

    @if ($label)
        <label
            for="{{ $name }}"
            class="block text-sm font-medium text-slate-900"
        >
            {{ $label }}

            @if ($required)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative">

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            placeholder="{{ $placeholder }}"

            @if ($type !== 'password')
                value="{{ old($name, $value) }}"
            @endif

            @required($required)

            aria-invalid="{{ $invalid ? 'true' : 'false' }}"

            @if ($invalid)
                aria-describedby="{{ $name }}-error"
            @endif

            {{ $attributes->class([
                'block w-full rounded-lg border bg-white',
                'px-4 py-3 text-sm text-slate-900',
                'placeholder:text-slate-400',
                'outline-none transition-colors duration-150',
                'focus:ring-2',
                'border-slate-200 focus:border-indigo-600 focus:ring-indigo-600/10'
                    => !$invalid,
                'border-rose-400 focus:ring-rose-100'
                    => $invalid,
                'pr-12' => $type === 'password',
            ]) }}
        >

        @if ($type === 'password')
            <button
                type="button"
                data-password-toggle="{{ $name }}"
                aria-label="Tampilkan password"
                aria-pressed="false"
                class="absolute inset-y-0 right-0
                       flex items-center px-4
                       text-slate-400 hover:text-slate-700"
            >
                <x-icon name="eye" data-eye-open />

                <x-icon name="eye-slash"
                        data-eye-closed
                        class="hidden" />
            </button>
        @endif

    </div>

    @error($name)
        <p id="{{ $name }}-error"
           class="text-xs text-rose-600">
            {{ $message }}
        </p>
    @enderror

</div>