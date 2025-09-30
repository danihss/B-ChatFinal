@props(['src' => null])

<div {{ $attributes->merge(['class' => 'shrink-0 inline-flex items-center justify-center']) }}>
    @if ($src)
        <img @class(['shrink-0 w-full h-full object-cover object-center rounded-full'])
             src="{{ $src }}" />
    @endif

    @if (!$src)
        <svg class="shrink-0 w-full h-full text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-full"
             fill="currentColor"
             viewBox="0 0 24 24">
            <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0 1 12 12c5.523 0 10 4.477 10 10zM12 0a6 6 0 1 1 0 12A6 6 0 0 1 12 0z"/>
        </svg>
    @endif
</div>
