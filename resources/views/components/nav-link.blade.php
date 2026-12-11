{{-- Link navbar: aktif = teks hitam + garis bawah indigo (sesuai desain) --}}
@props(['active' => false])
@php
    $kelas = $active
        ? 'font-label text-label-lg text-ink border-b-2 border-primary pb-1'
        : 'font-label text-label-lg text-muted hover:text-ink transition-colors duration-state-change ease-state-change pb-1 border-b-2 border-transparent';
@endphp
<a {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 $kelas"]) }}>
    {{ $slot }}
</a>
