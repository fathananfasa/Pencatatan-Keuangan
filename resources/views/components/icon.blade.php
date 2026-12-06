@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('home')
            <path d="m3 10.5 9-7 9 7" />
            <path d="M5.5 9.5V20h13V9.5" />
            <path d="M9.5 20v-6h5v6" />
            @break
        @case('receipt')
            <path d="M6 3.5h12v17l-2.5-1.6L13 20.5l-2.5-1.6L8 20.5 6 19V3.5Z" />
            <path d="M9 8h6M9 12h6" />
            @break
        @case('chart')
            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
            @break
        @case('tags')
            <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l8.5 8.5a2 2 0 0 1 0 2.8l-4.2 4.2a2 2 0 0 1-2.8 0L4 11V5.5Z" />
            <circle cx="8" cy="8" r="1.2" />
            @break
        @case('mic')
            <rect x="9" y="3" width="6" height="11" rx="3" />
            <path d="M5.5 11.5a6.5 6.5 0 0 0 13 0M12 18v3M9 21h6" />
            @break
        @case('stop')
            <rect x="7" y="7" width="10" height="10" rx="2" fill="currentColor" stroke="none" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('arrow-right')
            <path d="M5 12h14m-6-6 6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19 12H5m6 6-6-6 6-6" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4.5 21a7.5 7.5 0 0 1 15 0" />
            @break
        @case('logout')
            <path d="M14 8V5.5A1.5 1.5 0 0 0 12.5 4h-6A1.5 1.5 0 0 0 5 5.5v13A1.5 1.5 0 0 0 6.5 20h6a1.5 1.5 0 0 0 1.5-1.5V16" />
            <path d="M10 12h11m-4-4 4 4-4 4" />
            @break
        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
            <path d="M8 3v4M16 3v4M3.5 10h17" />
            @break
        @case('wallet')
            <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H18a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H6.5A2.5 2.5 0 0 1 4 17.5v-10Z" />
            <path d="M4 8h14.5a1.5 1.5 0 0 1 0 3H18" />
            <circle cx="17.5" cy="15" r="1" fill="currentColor" stroke="none" />
            @break
        @case('trend-up')
            <path d="m3 17 6-6 4 4 8-8" />
            <path d="M15 7h6v6" />
            @break
        @case('trend-down')
            <path d="m3 7 6 6 4-4 8 8" />
            <path d="M15 17h6v-6" />
            @break
        @case('trash')
            <path d="M4 7h16M9 7V4.5h6V7M6.5 7l.8 13h9.4l.8-13M10 11v5M14 11v5" />
            @break
        @case('pencil')
            <path d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" />
            <path d="m13.5 8.5 2 2" />
            @break
        @case('alert')
            <path d="M12 4 3.5 20h17L12 4Z" />
            <path d="M12 9v5M12 17.5v.1" />
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7" />
            @break
        @case('sparkles')
            <path d="M12 3.5 13.6 9l5.4 1.6-5.4 1.6L12 17.5l-1.6-5.3L5 10.6 10.4 9 12 3.5Z" />
            <path d="M19 16.5v3M17.5 18h3" />
            @break
        @case('inbox')
            <path d="M4.5 5.5h15l1.5 9.5h-5l-1.5 3h-5L8 15H3L4.5 5.5Z" />
            @break
        @default
            <circle cx="12" cy="12" r="8" />
    @endswitch
</svg>
