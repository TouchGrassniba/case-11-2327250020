@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'description' => null,
])

<div {{ $attributes->class([
    'rounded-xl border border-dashed',
    'border-slate-300 bg-white',
    'px-6 py-12 text-center',
]) }}>

    <div class="mx-auto flex size-16 items-center
                justify-center rounded-xl bg-slate-50">

        <x-icon
            :name="$icon"
            class="size-8 text-slate-400"
        />

    </div>

    <h3 class="mt-5 text-lg font-semibold
               text-slate-900">

        {{ $title }}

    </h3>

    @if ($description)

        <p class="mx-auto mt-2 max-w-md
                  text-sm leading-relaxed text-slate-500">

            {{ $description }}

        </p>

    @endif

    @if ($slot->isNotEmpty())

        <div class="mt-6">

            {{ $slot }}

        </div>

    @endif

</div>