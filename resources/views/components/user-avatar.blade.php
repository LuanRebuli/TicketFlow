@props(['user', 'size' => 'h-8 w-8 text-xs'])

@php
    $palette = ['#4c8dff', '#e0a730', '#3ecf8e', '#ef4444', '#a78bfa', '#f472b6'];
    $initials = $user
        ? collect(explode(' ', trim($user->name)))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('')
        : '?';
    $color = $user ? $palette[crc32($user->id) % count($palette)] : '#4a5160';
@endphp

<span
    {{ $attributes->merge(['class' => "inline-flex $size items-center justify-center rounded-full font-mono font-semibold text-ink-950 shrink-0"]) }}
    style="background-color: {{ $color }}"
    title="{{ $user?->name }}"
>
    {{ strtoupper($initials) }}
</span>
