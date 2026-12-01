@props(['name'])

@php
    $classes = $attributes->get('class', '');

    $hasSize = preg_match(
        '/(?:^|\s)(?:size|w|h)-\S+/',
        $classes
    );

    $classes = trim(
        ($hasSize ? '' : 'size-6 ') .
        'stroke-[1.75] ' .
        '[&_path]:stroke-[1.75] ' .
        $classes
    );
@endphp

{{ svg(
    'heroicon-o-' . $name,
    $classes,
    $attributes->except('class')
        ->merge(['aria-hidden' => 'true'])
        ->getAttributes()
) }}