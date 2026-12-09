@props([
    'height' => '84',
    'blend' => true,
    'glow' => false,
])

@php
    $inlineStyle = "height: {$height}px; width: auto; object-fit: contain;";
    if ($blend) {
        $inlineStyle .= ' mix-blend-mode: multiply;';
    }
    if ($glow) {
        $inlineStyle .= ' filter: drop-shadow(0 0 6px rgba(253, 248, 245, 0.35));';
    }
@endphp

<img
    src="{{ asset('images/yonik-chocolate-logo.png') }}"
    alt="Logo Yonik Chocolate"
    style="{{ $inlineStyle }}"
    {{ $attributes }}
>
