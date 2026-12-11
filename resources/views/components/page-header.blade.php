{{--
    Kepala halaman: pil + heading 2 baris + deskripsi + tombol aksi (slot).
    <x-page-header pill="Master data" light="Data" bold="Kendaraan" desc="...">
        <a class="btn-primary" ...>+ Tambah</a>
    </x-page-header>
--}}
@props(['pill' => null, 'light', 'bold', 'desc' => null, 'back' => null, 'backLabel' => 'Kembali'])
<div {{ $attributes->merge(['class' => 'flex flex-col justify-between gap-6 lg:flex-row lg:items-end']) }}>
    <div class="flex flex-col items-start gap-5">
        @if ($back)
            <a href="{{ $back }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-muted transition-colors duration-state-change hover:text-ink">← {{ $backLabel }}</a>
        @endif
        @if ($pill)
            <x-pill>{{ $pill }}</x-pill>
        @endif
        <x-heading :light="$light" :bold="$bold" as="h1" />
        @if ($desc)
            <p class="max-w-prose text-pretty font-body text-body-lg text-muted">{{ $desc }}</p>
        @endif
    </div>
    @if (trim($slot) !== '')
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
</div>
