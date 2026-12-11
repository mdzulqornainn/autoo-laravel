{{--
    Heading 2 baris khas design system: baris 1 ExtraLight sentence case,
    baris 2 ExtraBold UPPERCASE.
    <x-heading light="Data" bold="Kendaraan" />            → ukuran md (h2)
    <x-heading light="Servis" bold="Tepat Waktu" size="lg" as="h1" />
--}}
@props(['light', 'bold', 'size' => 'md', 'as' => 'h2', 'inverse' => false])
@php
    $lightCls = $size === 'lg'
        ? 'text-display-lg-light-mobile lg:text-display-lg-light'
        : 'text-display-md-light-mobile lg:text-display-md-light';
    $boldCls = $size === 'lg'
        ? 'text-display-lg-bold-mobile lg:text-display-lg-bold'
        : 'text-display-md-bold-mobile lg:text-display-md-bold';
@endphp
<{{ $as }} {{ $attributes->merge(['class' => 'flex flex-col ' . ($inverse ? 'text-on-ink' : 'text-ink')]) }}>
    <span class="font-display {{ $lightCls }}">{{ $light }}</span>
    <span class="font-display {{ $boldCls }} uppercase">{{ $bold }}</span>
</{{ $as }}>
