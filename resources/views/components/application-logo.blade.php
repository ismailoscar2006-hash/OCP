@props([
    'alt' => 'OCP Logo',
    'src' => null,
    'imgClass' => 'h-11 max-h-12 w-auto sm:h-12 sm:max-h-14',
])

@php
    $logoSrc = $src ?? asset('images/ocp-logo.png');
@endphp

<div {{ $attributes->merge(['class' => 'logo-wrapper shrink-0']) }}>
    <img
        src="{{ $logoSrc }}"
        alt="{{ $alt }}"
        class="logo-img {{ $imgClass }}"
        loading="eager"
        decoding="async"
    />
</div>
