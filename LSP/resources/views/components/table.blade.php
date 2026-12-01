@props([
    'tableClass' => 'min-w-[760px]',
])

<div {{ $attributes->class([
    'w-full overflow-x-auto',
]) }}>

    <table class="w-full text-left text-sm
                  {{ $tableClass }}

                  [&_thead]:border-y
                  [&_thead]:border-slate-200
                  [&_thead]:bg-slate-50
                  [&_thead]:text-xs
                  [&_thead]:text-slate-500

                  [&_th]:whitespace-nowrap
                  [&_th]:px-6
                  [&_th]:py-3
                  [&_th]:font-medium

                  [&_tbody]:divide-y
                  [&_tbody]:divide-slate-100

                  [&_tbody_tr]:transition-colors
                  [&_tbody_tr:hover]:bg-slate-50

                  [&_td]:px-6
                  [&_td]:py-4
                  [&_td]:align-middle">

        {{ $slot }}

    </table>

</div>