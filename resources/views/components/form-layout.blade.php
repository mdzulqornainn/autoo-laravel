{{--
    Tata letak form — konversi dari desain "Tambah Servis":
    kolom kiri (5) judul sticky, kolom kanan (7) kartu form putih.
    <x-form-layout :action="..." method="PUT" pill="Kelola data" light="Tambah" bold="Bengkel" desc="..." :back="route(...)">
        ...field...
    </x-form-layout>
--}}
@props(['action', 'method' => 'POST', 'pill' => 'Form', 'light', 'bold', 'desc' => null, 'back', 'backLabel' => 'Kembali', 'submit' => 'Simpan Data'])
<section class="mx-auto max-w-[1280px] px-page-margin pb-section pt-8 lg:pt-12">
    <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
        <div class="flex flex-col items-start gap-6 lg:sticky lg:top-28 lg:col-span-5">
            <a href="{{ $back }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-muted transition-colors duration-state-change hover:text-ink">← {{ $backLabel }}</a>
            <x-pill>{{ $pill }}</x-pill>
            <x-heading :light="$light" :bold="$bold" size="lg" as="h1" />
            @if ($desc)
                <p class="max-w-prose text-pretty font-body text-body-lg text-muted">{{ $desc }}</p>
            @endif
            {{ $samping ?? '' }}
        </div>

        <div class="lg:col-span-7">
            <form method="POST" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex flex-col gap-8 rounded-xl bg-surface p-8 shadow-[0_16px_44px_-10px_rgba(31,31,31,0.08)] lg:p-10']) }}>
                @csrf
                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                {{ $slot }}

                <div class="flex flex-wrap items-center justify-end gap-5 pt-2">
                    <a href="{{ $back }}" class="font-label text-label-lg text-muted underline underline-offset-4 hover:text-ink">Batal</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-3.5 text-on-primary shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)] transition-opacity duration-state-change hover:opacity-90">
                        <span class="font-label text-label-lg">{{ $submit }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
