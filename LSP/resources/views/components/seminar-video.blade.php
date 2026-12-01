@props([
    'url' => null,
    'title' => 'Video Seminar',
])

@php
    $videoParts = parse_url($url ?? '') ?: [];

    $videoHost = strtolower($videoParts['host'] ?? '');
    $videoPath = $videoParts['path'] ?? '';
    $videoScheme = strtolower($videoParts['scheme'] ?? '');

    $validVideoUrl = $url
        && filter_var($url, FILTER_VALIDATE_URL)
        && in_array($videoScheme, ['http', 'https'], true);

    $youtubeId = null;
    $embedUrl = null;

    if ($validVideoUrl) {

        if ($videoHost === 'youtu.be') {

            $youtubeId = trim($videoPath, '/');

        } elseif (in_array($videoHost, [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
        ], true)) {

            parse_str(
                $videoParts['query'] ?? '',
                $query
            );

            if ($videoPath === '/watch') {

                $youtubeId = $query['v'] ?? null;

            } elseif (preg_match(
                '~^/(embed|shorts|live)/([A-Za-z0-9_-]{11})/?$~',
                $videoPath,
                $matches
            )) {

                $youtubeId = $matches[2];

            }

        }

        if (
            is_string($youtubeId)
            && preg_match('/^[A-Za-z0-9_-]{11}$/', $youtubeId)
        ) {

            $embedUrl =
                'https://www.youtube-nocookie.com/embed/'
                . $youtubeId;

        }

    }

    $isDirectVideo = $validVideoUrl
        && preg_match('/\.(mp4|webm|ogg)$/i', $videoPath);
@endphp

@if ($validVideoUrl)

    <section {{ $attributes->class([
        'rounded-xl border border-slate-200',
        'bg-white p-5 sm:p-6',
    ]) }}>

        {{-- Video Header --}}
        <div class="mb-6 flex items-start gap-3">

            <div class="flex size-11 shrink-0
                        items-center justify-center
                        rounded-lg bg-indigo-50
                        text-indigo-600">

                <x-icon name="play-circle" class="size-6" />

            </div>

            <div>

                <h2 class="text-lg font-semibold">
                    Video Pendukung
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Kenali lebih jauh topik seminar melalui video berikut.
                </p>

            </div>

        </div>


        {{-- YouTube Embed --}}
        @if ($embedUrl)

            <iframe
                src="{{ $embedUrl }}"
                title="{{ $title }}"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="accelerometer; autoplay; encrypted-media;
                       gyroscope; picture-in-picture; fullscreen"
                allowfullscreen
                class="aspect-video w-full
                       rounded-xl bg-slate-900"
            ></iframe>


        {{-- Direct Video --}}
        @elseif ($isDirectVideo)

            <video
                src="{{ $url }}"
                controls
                playsinline
                preload="metadata"
                class="aspect-video w-full
                       rounded-xl bg-slate-900"
            ></video>


        {{-- External Video --}}
        @else

            <div class="flex flex-col items-center
                        justify-center gap-4
                        rounded-xl bg-slate-50
                        px-6 py-12 text-center">

                <x-icon
                    name="play-circle"
                    class="size-16 text-indigo-400"
                />

                <p class="text-sm text-slate-500">
                    Video tersedia melalui tautan eksternal.
                </p>

            </div>

        @endif


        {{-- External Video Link --}}
        <a
            href="{{ $url }}"
            target="_blank"
            rel="noopener noreferrer"
            class="mt-5 inline-flex items-center gap-2
                   text-sm font-medium text-indigo-600
                   transition-colors hover:text-indigo-700"
        >

            Buka Video

            <x-icon
                name="arrow-up-right"
                class="size-4"
            />

        </a>

    </section>

@endif