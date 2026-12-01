@props([
    'name',
    'label' => null,
    'value' => null,
    'placeholder' => '',
    'rows' => 4,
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

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @required($required)
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        @if ($errors->has($name))
            aria-describedby="{{ $name }}-error"
        @endif
        {{ $attributes->class([
            'block w-full resize-y rounded-lg border',
            'bg-white px-4 py-3 text-sm text-slate-900',
            'placeholder:text-slate-400 outline-none',
            'transition focus:ring-2',
            'border-slate-200 focus:border-indigo-600 focus:ring-indigo-600/20'
                => !$errors->has($name),
            'border-rose-300 focus:border-rose-600 focus:ring-rose-600/20'
                => $errors->has($name),
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p id="{{ $name }}-error"
           class="text-xs text-rose-600">

            {{ $message }}

        </p>
    @enderror

</div>