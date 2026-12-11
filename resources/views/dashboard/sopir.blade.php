{{-- Dashboard sopir — konversi dari desain_stitch/dashboard_sopir_autooto --}}
@php
    $user = auth()->user();
    $perluMingguIni = $kendaraan->filter(fn ($k) => $k->pengingat_terdekat && $k->pengingat_terdekat->sisa_hari <= 7)->count();
@endphp
<x-app-layout title="Dashboard">
    <section class="mx-auto max-w-[1280px] px-page-margin pb-14 pt-2">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="flex flex-col items-start gap-6 lg:col-span-6">
                <x-pill>{{ now()->locale('id')->translatedFormat('l, d M Y') }}</x-pill>
                <x-heading light="Halo," :bold="$user->name" size="lg" as="h1" />
                <p class="max-w-prose text-pretty font-body text-body-lg text-muted">
                    Kamu bertanggung jawab atas {{ $kendaraan->count() }} kendaraan.
                    @if ($perluMingguIni > 0)
                        Ada {{ $perluMingguIni }} kendaraan yang perlu diservis dalam 7 hari ini atau sudah terlambat.
                    @else
                        Semua jadwal servis masih aman.
                    @endif
                </p>
                <div class="flex flex-wrap gap-6 pt-1">
                    <div class="flex flex-col"><span class="font-body text-body-sm text-muted">Total servis</span><span class="font-headline text-headline-md tabular-nums">{{ $ringkasan->jumlah_servis }}×</span></div>
                    <div class="flex flex-col"><span class="font-body text-body-sm text-muted">Total biaya</span><span class="font-headline text-headline-md tabular-nums">{{ rupiah($ringkasan->total_biaya) }}</span></div>
                    <div class="flex flex-col"><span class="font-body text-body-sm text-muted">Rata-rata / servis</span><span class="font-headline text-headline-md tabular-nums">{{ rupiah($ringkasan->rata_rata) }}</span></div>
                </div>
            </div>

            {{-- Kartu hitam: servis terdekat --}}
            <div class="lg:col-span-6">
                <article class="flex flex-col gap-6 rounded-xl bg-ink p-8 text-on-ink shadow-[0_18px_48px_-12px_rgba(31,31,31,0.18)] lg:p-10">
                    <div class="flex items-center justify-between gap-4">
                        <span class="font-label text-label-pill uppercase tracking-widest text-outline">Servis terdekat</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-primary/20 text-primary">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">notifications_active</span>
                        </div>
                    </div>
                    @if ($terdekat)
                        <div class="flex items-baseline gap-3">
                            <span class="font-display text-display-lg-bold-mobile tabular-nums lg:text-display-lg-bold">{{ abs($terdekat->sisa_hari) }}</span>
                            <span class="font-headline text-headline-md text-outline">{{ $terdekat->sisa_hari < 0 ? 'hari terlambat' : 'hari lagi' }}</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h2 class="font-title text-title-lg">{{ $terdekat->nama_jenis_servis }} · {{ $terdekat->plat_nomor }} · {{ $terdekat->merk }} {{ $terdekat->model }}</h2>
                            <p class="font-body text-body-md text-outline">Jatuh tempo {{ \Illuminate\Support\Carbon::parse($terdekat->tanggal_berikutnya)->locale('id')->translatedFormat('l, d M Y') }}</p>
                        </div>
                    @else
                        <p class="font-body text-body-lg text-outline">Belum ada riwayat servis untuk kendaraanmu.</p>
                    @endif
                    <div class="pt-1">
                        <a href="{{ route('servis.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-7 py-3.5 text-on-primary transition-opacity duration-state-change hover:opacity-90">
                            <span class="font-label text-label-lg">Catat Servis Selesai</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Kendaraan saya --}}
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-14">
        <x-heading light="Kendaraan" bold="Saya" />
        <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
            @forelse ($kendaraan as $k)
                @php
                    $p = $k->pengingat_terdekat;
                    // Progres = umur sejak servis terakhir / interval (maks 100%)
                    $persen = $p ? min(100, max(4, round((($p->interval_hari - $p->sisa_hari) / $p->interval_hari) * 100))) : 0;
                    [$bar, $barBg, $teks] = match ($p->status ?? null) {
                        'Terlambat' => ['bg-status-overdue', 'bg-status-overdue-bg', 'text-on-status-overdue-bg'],
                        'Segera' => ['bg-status-soon', 'bg-status-soon-bg', 'text-on-status-soon-bg'],
                        default => ['bg-status-safe', 'bg-status-safe-bg', 'text-on-status-safe-bg'],
                    };
                @endphp
                <article class="card flex h-full flex-col gap-6 p-7">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <h3 class="font-headline text-headline-md tabular-nums text-ink">{{ $k->plat_nomor }}</h3>
                            <p class="font-body text-body-md capitalize text-muted">{{ $k->nama }} · {{ $k->jenis }}</p>
                        </div>
                        @if ($p)
                            <x-status-badge :status="$p->status" />
                        @endif
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="flex flex-col gap-1 rounded-md bg-background p-3.5">
                            <span class="font-body text-body-sm text-muted">KM Terakhir</span>
                            <span class="font-title text-title-md tabular-nums">{{ angka($k->km_terakhir) }}</span>
                        </div>
                        <div class="flex flex-col gap-1 rounded-md bg-background p-3.5">
                            <span class="font-body text-body-sm text-muted">Servis Terakhir</span>
                            <span class="font-title text-title-md tabular-nums">{{ $k->servis_max_tanggal ? \Illuminate\Support\Carbon::parse($k->servis_max_tanggal)->locale('id')->translatedFormat('d M') : '—' }}</span>
                        </div>
                        <div class="flex flex-col gap-1 rounded-md bg-background p-3.5">
                            <span class="font-body text-body-sm text-muted">Berikutnya</span>
                            <span class="font-title text-title-md tabular-nums">{{ $p ? \Illuminate\Support\Carbon::parse($p->tanggal_berikutnya)->locale('id')->translatedFormat('d M') : '—' }}</span>
                        </div>
                    </div>
                    @if ($p)
                        <div class="mt-auto flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-body-sm text-muted">{{ $p->nama_jenis_servis }}</span>
                                <span class="font-label text-label-md tabular-nums {{ $teks }}">{{ $p->sisa_hari < 0 ? 'lewat ' . abs($p->sisa_hari) . ' hari' : $p->sisa_hari . ' hari lagi' }}</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full {{ $barBg }}">
                                <div class="h-full rounded-full {{ $bar }}" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @else
                        <p class="mt-auto font-body text-body-sm text-muted">Belum pernah diservis.</p>
                    @endif
                </article>
            @empty
                <p class="card p-7 font-body text-body-md text-muted">Belum ada kendaraan yang ditugaskan kepadamu. Hubungi admin.</p>
            @endforelse
        </div>
    </section>

    {{-- Riwayat terakhir --}}
    <section class="mx-auto flex max-w-[1280px] flex-col gap-6 px-page-margin pb-section">
        <x-section-title light="Riwayat" bold="Terakhir">
            <a href="{{ route('servis.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat semua →</a>
        </x-section-title>
        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <tbody class="divide-y divide-outline">
                    @forelse ($riwayat as $s)
                        <tr>
                            <td class="td"><a href="{{ route('servis.show', $s->servis_id) }}" class="font-label text-label-md text-primary hover:underline">{{ $s->no_servis }}</a></td>
                            <td class="td font-label text-label-md">{{ $s->plat_nomor }}</td>
                            <td class="td">{{ $s->daftar_jasa }}</td>
                            <td class="td text-muted">{{ $s->nama_bengkel }}</td>
                            <td class="td tabular-nums text-muted">{{ tgl($s->tanggal) }}</td>
                            <td class="td text-right tabular-nums">{{ rupiah($s->total_biaya) }}</td>
                        </tr>
                    @empty
                        <x-empty-row :cols="6" pesan="Belum ada riwayat servis." />
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
