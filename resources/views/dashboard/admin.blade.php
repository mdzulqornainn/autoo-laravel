{{-- Dashboard admin — konversi dari desain_stitch/dashboard_admin_autooto --}}
<x-app-layout title="Dashboard">
    {{-- Hero + 4 kartu statistik (dari LaporanService::ringkasanAdmin) --}}
    <section class="mx-auto max-w-[1280px] px-page-margin pb-16 pt-2">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="flex flex-col items-start gap-6 lg:col-span-6">
                <x-pill>Pengingat servis</x-pill>
                <x-heading light="Rawat" bold="Kendaraanmu" size="lg" as="h1" />
                <p class="max-w-prose text-pretty font-body text-body-lg text-muted">
                    Pantau jadwal servis berkala, kelola riwayat perawatan {{ $ringkasan->total_kendaraan }} kendaraan
                    dan {{ $ringkasan->sopir_aktif }} sopir aktif, serta cek status pengingat dalam satu tampilan.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <a href="{{ route('servis.create') }}" class="btn-primary px-7 py-3.5 shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)]">+ Tambah Servis</a>
                    <a href="{{ route('pengingat.index') }}" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-ink px-7 py-3.5 font-label text-label-lg text-ink transition-colors duration-state-change hover:bg-ink hover:text-on-ink">Lihat Pengingat</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-5 pb-7 lg:col-span-6">
                <div class="flex flex-col gap-5">
                    <x-stat-card icon="directions_car" tone="primary" :value="$ringkasan->total_kendaraan" label="Total Kendaraan" />
                    <x-stat-card icon="calendar_month" tone="soon" :value="$ringkasan->servis_bulan_ini" label="Servis Bulan Ini" />
                </div>
                <div class="flex translate-y-7 flex-col gap-5">
                    <x-stat-card icon="notifications_active" tone="overdue" :value="$ringkasan->terlambat" label="Terlambat Servis" />
                    <x-stat-card icon="payments" tone="safe" :value="'Rp ' . number_format($ringkasan->biaya_tahun_ini / 1000000, 1, ',', '.') . ' jt'" label="Biaya Tahun Ini" />
                </div>
            </div>
        </div>
    </section>

    {{-- Tabel pengingat paling mendesak (VIEW v_status_pengingat) --}}
    <section class="mx-auto flex max-w-[1280px] flex-col gap-6 px-page-margin pb-14">
        <x-section-title light="Pengingat" bold="Terdekat">
            @foreach ($rekap as $status => $jumlah)
                <a href="{{ route('pengingat.index', ['status' => $status]) }}"><x-status-badge :status="$status" class="tabular-nums">{{ $status }} · {{ $jumlah }}</x-status-badge></a>
            @endforeach
        </x-section-title>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Plat Nomor</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Jenis Servis</th>
                        <th class="th">Terakhir</th>
                        <th class="th text-ink">Berikutnya ↑</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($pengingat as $p)
                        <tr class="{{ $p->status === 'Terlambat' ? 'bg-status-overdue-bg/25' : '' }}">
                            <td class="td font-label text-label-md tabular-nums">{{ $p->plat_nomor }}</td>
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md">{{ $p->merk }} {{ $p->model }}</span>
                                    <span class="text-muted">{{ $p->nama_sopir ?? 'Tanpa sopir' }}</span>
                                </div>
                            </td>
                            <td class="td">{{ $p->nama_jenis_servis }}</td>
                            <td class="td tabular-nums text-muted">{{ tgl($p->tanggal_terakhir) }}</td>
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="tabular-nums">{{ tgl($p->tanggal_berikutnya) }}</span>
                                    <span class="font-label text-label-md tabular-nums {{ $p->sisa_hari < 0 ? 'text-on-status-overdue-bg' : 'text-muted' }}">
                                        {{ $p->sisa_hari < 0 ? 'lewat ' . abs($p->sisa_hari) . ' hari' : $p->sisa_hari . ' hari lagi' }}
                                    </span>
                                </div>
                            </td>
                            <td class="td"><x-status-badge :status="$p->status" /></td>
                            <td class="td text-right">
                                <a href="{{ route('servis.create') }}" class="font-label text-label-md text-primary hover:underline">Catat servis →</a>
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="7" pesan="Belum ada data pengingat." />
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Servis terbaru + stok menipis --}}
    <section class="mx-auto grid max-w-[1280px] grid-cols-1 gap-6 px-page-margin pb-section lg:grid-cols-3">
        <div class="card overflow-x-auto lg:col-span-2">
            <div class="flex items-center justify-between px-6 pt-6">
                <h2 class="font-title text-title-lg">Servis Terbaru</h2>
                <a href="{{ route('servis.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat semua →</a>
            </div>
            <table class="mt-2 w-full border-collapse text-left">
                <tbody class="divide-y divide-outline">
                    @foreach ($terbaru as $s)
                        <tr>
                            <td class="td"><a href="{{ route('servis.show', $s->servis_id) }}" class="font-label text-label-md text-primary hover:underline">{{ $s->no_servis }}</a></td>
                            <td class="td font-label text-label-md">{{ $s->plat_nomor }}</td>
                            <td class="td text-muted">{{ $s->daftar_jasa }}</td>
                            <td class="td tabular-nums text-muted">{{ tgl($s->tanggal) }}</td>
                            <td class="td text-right tabular-nums">{{ rupiah($s->total_biaya) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card flex flex-col gap-4 p-6">
            <div class="flex items-center justify-between">
                <h2 class="font-title text-title-lg">Stok Menipis</h2>
                <a href="{{ route('suku-cadang.index', ['menipis' => 1]) }}" class="font-label text-label-md text-primary hover:underline">Kelola →</a>
            </div>
            @forelse ($stokMenipis as $s)
                <div class="flex items-center justify-between gap-3">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md">{{ $s->nama }}</span>
                        <span class="font-body text-body-sm text-muted">{{ $s->kode }}</span>
                    </div>
                    <span class="inline-flex rounded-full px-3 py-1 font-label text-label-md tabular-nums {{ $s->stok == 0 ? 'bg-status-overdue-bg text-on-status-overdue-bg' : 'bg-status-soon-bg text-on-status-soon-bg' }}">
                        {{ $s->stok == 0 ? 'Habis' : $s->stok . ' ' . $s->satuan }}
                    </span>
                </div>
            @empty
                <p class="font-body text-body-sm text-muted">Semua stok aman.</p>
            @endforelse
        </div>
    </section>
</x-app-layout>
