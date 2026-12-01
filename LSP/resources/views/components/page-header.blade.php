@props([
    'title',
    'description' => null,
    'eyebrow' => null,
])

<div {{ $attributes->class([
    'flex flex-col justify-between gap-4',
    'sm:flex-row sm:items-center',
]) }}>

    <div class="min-w-0">

        @if ($eyebrow)

            <p class="mb-2 text-xs font-semibold
                      uppercase tracking-widest
                      text-indigo-600">

                {{ $eyebrow }}

            </p>

        @endif

        <h1 class="text-2xl font-bold tracking-tight
                   text-slate-900 sm:text-3xl">

            {{ $title }}

        </h1>

        @if ($description)

            <p class="mt-2 text-sm leading-relaxed
                      text-slate-500">

                {{ $description }}

            </p>

        @endif

    </div>

    @if ($slot->isNotEmpty())

        <div class="flex shrink-0 flex-wrap
                    items-center gap-3">

            {{ $slot }}

        </div>

    @endif

</div>