@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'required' => false,
])

<div class="space-y-2">

    @if ($label)
        <label for="{{ $name }}"
               class="block text-sm font-medium text-slate-700">

            {{ $label }}

            @if ($required)
                <span class="text-rose-600">*</span>
            @endif

        </label>
    @endif

    <div class="relative">

        <select
            id="{{ $name }}"
            name="{{ $name }}"
            @required($required)
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
            @if ($errors->has($name))
                aria-describedby="{{ $name }}-error"
            @endif
            {{ $attributes->class([
                'block w-full appearance-none rounded-lg border',
                'bg-white px-4 py-3 pr-10 text-sm',
                'text-slate-900 outline-none transition focus:ring-2',
                'border-slate-200 focus:border-indigo-600 focus:ring-indigo-600/20'
                    => !$errors->has($name),
                'border-rose-300 focus:border-rose-600 focus:ring-rose-600/20'
                    => $errors->has($name),
            ]) }}
        >

            @if ($placeholder !== null)
                <option value="">
                    {{ $placeholder }}
                </option>
            @endif

            @foreach ($options as $key => $text)

                <option
                    value="{{ $key }}"
                    @selected(
                        (string) old($name, $value)
                        === (string) $key
                    )
                >

                    {{ $text }}

                </option>

            @endforeach

        </select>

        <x-icon
            name="chevron-down"
            class="pointer-events-none absolute
                   right-3 top-1/2 size-4
                   -translate-y-1/2 text-slate-400"
        />

    </div>

    @error($name)
        <p id="{{ $name }}-error"
           class="text-xs text-rose-600">

            {{ $message }}

        </p>
    @enderror

</div>