{{--
    Judul tabel satu baris (gaya "Data Servis Kendaraan" di desain):
    <x-section-title light="Data Servis" bold="Kendaraan">slot kanan (opsional)</x-section-title>
--}}
@props(['light', 'bold'])
<div {{ $attributes->merge(['class' => 'flex flex-col justify-between gap-4 sm:flex-row sm:items-center']) }}>
    <h2 class="flex items-baseline gap-2.5 text-headline-lg text-ink">
        <span class="font-display font-extralight">{{ $light }}</span>
        <span class="font-display font-extrabold">{{ $bold }}</span>
    </h2>
    @if (trim($slot) !== '')
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
</div>
