{{-- Pengingat — konversi dari desain_stitch/pengingat_autooto. Sumber: VIEW v_status_pengingat --}}
@php
    $gaya = [
        'Terlambat' => ['bg-status-overdue', 'border-status-overdue', 'md:grid-cols-3'],
        'Segera' => ['bg-status-soon', 'border-status-soon', 'md:grid-cols-2 lg:grid-cols-4'],
        'Aman' => ['bg-status-safe', 'border-status-safe', 'md:grid-cols-2 lg:grid-cols-4'],
    ];
@endphp
<x-app-layout title="Pengingat">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-10 pt-6">
        <x-page-header pill="Pengingat" light="Jadwal" bold="Servis"
                       desc="Jadwal berikutnya = tanggal servis terakhir + interval hari jenis servis. Terlambat (< 0 hari), Segera (0–7 hari), Aman (> 7 hari)." />

        {{-- Chip status (GET ?status=...) + pencarian --}}
        <form method="GET" class="card flex flex-col gap-4 p-5 lg:flex-row lg:items-end">
            <div class="flex flex-1 flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Cari</span>
                <div class="relative">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[18px] text-muted">search</span>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Plat, merk, atau jenis servis..." class="input-sm w-full pl-10">
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Filter</span>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach (['' => 'Semua', 'motor' => 'Motor', 'mobil' => 'Mobil'] as $nilai => $teks)
                        <button type="submit" name="jenis" value="{{ $nilai }}" class="{{ (string) request('jenis') === $nilai ? 'chip-active' : 'chip' }}">{{ $teks }}</button>
                    @endforeach
                    <span class="text-outline" aria-hidden="true">|</span>
                    @foreach ($rekap as $status => $jumlah)
                        <a href="{{ request()->fullUrlWithQuery(['status' => request('status') === $status ? null : $status]) }}"
                           class="{{ request('status') === $status ? 'ring-2 ring-ink' : '' }} rounded-full">
                            <x-status-badge :status="$status" class="tabular-nums">{{ $status }} ({{ $jumlah }})</x-status-badge>
                        </a>
                    @endforeach
                </div>
            </div>
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <a href="{{ route('pengingat.index') }}" class="font-label text-label-md text-muted underline underline-offset-4 hover:text-ink">Reset</a>
        </form>
    </section>

    @foreach (['Terlambat', 'Segera', 'Aman'] as $status)
        @continue(! isset($kelompok[$status]))
        @php([$titik, $garis, $grid] = $gaya[$status])
        <section class="mx-auto flex max-w-[1280px] flex-col gap-6 px-page-margin pb-14">
            <div class="flex items-center gap-3">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $titik }}" aria-hidden="true"></span>
                <h2 class="font-headline text-headline-md tabular-nums text-ink">{{ $status }} ({{ $kelompok[$status]->count() }})</h2>
            </div>
            <div class="grid grid-cols-1 items-stretch gap-6 {{ $grid }}">
                @foreach ($kelompok[$status] as $p)
                    <article class="flex h-full flex-col gap-4 rounded-xl border-t-4 {{ $garis }} bg-surface p-6 shadow-card">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex flex-col gap-0.5">
                                <h3 class="font-title text-title-lg tabular-nums text-ink">{{ $p->plat_nomor }}</h3>
                                <p class="font-body text-body-sm capitalize text-muted">{{ $p->merk }} {{ $p->model }} · {{ $p->jenis_kendaraan }}</p>
                            </div>
                            <x-status-badge :status="$status" class="shrink-0 tabular-nums">
                                {{ $p->sisa_hari < 0 ? 'lewat ' . abs($p->sisa_hari) . ' hari' : $p->sisa_hari . ' hari lagi' }}
                            </x-status-badge>
                        </div>
                        <p class="font-body text-body-md text-ink">
                            {{ $p->nama_jenis_servis }} · Jatuh tempo {{ tgl($p->tanggal_berikutnya) }}
                        </p>
                        <p class="font-body text-body-sm text-muted">Terakhir {{ tgl($p->tanggal_terakhir) }} · interval {{ $p->interval_hari }} hari · {{ $p->nama_sopir ?? 'tanpa sopir' }}</p>
                        <a href="{{ route('servis.create') }}" class="mt-auto self-start font-label text-label-lg text-primary hover:underline">Catat servis baru →</a>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    @if ($kelompok->isEmpty())
        <section class="mx-auto max-w-[1280px] px-page-margin pb-section">
            <p class="card p-10 text-center font-body text-body-md text-muted">Tidak ada pengingat yang cocok dengan filter.</p>
        </section>
    @endif
</x-app-layout>
