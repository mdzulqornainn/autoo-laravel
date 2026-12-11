{{-- Laporan agregasi — halaman baru mengikuti design system AutoOto --}}
@php
    $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $maxBulan = max(1, collect($perBulan)->max('total_biaya') ?? 1);
    $totalTahun = collect($perBulan)->sum('total_biaya');
    $jumlahTahun = collect($perBulan)->sum('jumlah_servis');
@endphp
<x-app-layout title="Laporan">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Laporan" light="Laporan" bold="Biaya Servis"
                       desc="Rekap agregasi (COUNT, SUM, AVG, MIN, MAX dengan GROUP BY / HAVING), stored procedure sp_laporan_biaya, dan view database. Setiap tabel bisa diunduh sebagai CSV." />

        {{-- Filter periode --}}
        <form method="GET" class="card grid grid-cols-1 items-end gap-4 p-5 md:grid-cols-4">
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Tahun</span>
                <select name="tahun" class="input-sm">
                    @foreach ($daftarTahun as $t)
                        <option value="{{ $t }}" @selected($t == $tahun)>{{ $t }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Bulan (untuk SP)</span>
                <select name="bulan" class="input-sm">
                    <option value="">Semua bulan</option>
                    @foreach ($namaBulan as $no => $nama)
                        <option value="{{ $no }}" @selected($no === $bulan)>{{ $nama }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Biaya kendaraan &gt; (Rp)</span>
                <input type="number" name="min" min="0" step="50000" value="{{ (int) $min }}" class="input-sm tabular-nums">
            </label>
            <div class="flex items-center gap-4">
                <button type="submit" class="rounded-full bg-primary px-5 py-2.5 font-label text-label-md text-on-primary hover:opacity-90">Terapkan</button>
                <a href="{{ route('laporan.index') }}" class="font-label text-label-md text-muted underline underline-offset-4 hover:text-ink">Reset</a>
            </div>
        </form>

        {{-- L1: per bulan + grafik batang sederhana --}}
        <div class="card flex flex-col gap-6 p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-title-lg">Biaya per Bulan · {{ $tahun }}</h2>
                    <span class="font-body text-body-sm text-muted">COUNT · SUM · AVG … GROUP BY MONTH(tanggal)</span>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex flex-col items-end"><span class="font-body text-body-sm text-muted">Total setahun</span><span class="font-headline text-headline-md tabular-nums">{{ rupiah($totalTahun) }}</span></div>
                    <div class="flex flex-col items-end"><span class="font-body text-body-sm text-muted">Jumlah nota</span><span class="font-headline text-headline-md tabular-nums">{{ $jumlahTahun }}</span></div>
                    <a href="{{ route('laporan.export', ['jenis' => 'bulanan'] + request()->only('tahun')) }}" class="inline-flex items-center gap-1.5 rounded-full bg-primary-tint px-3.5 py-1.5 font-label text-label-md text-on-primary-tint hover:opacity-80">
                        <span class="material-symbols-outlined text-[16px]">download</span> CSV
                    </a>
                </div>
            </div>
            @php($perBulanMap = collect($perBulan)->keyBy('bulan'))
            <div class="grid h-56 grid-cols-12 items-end gap-2" role="img" aria-label="Grafik total biaya per bulan">
                @foreach ($namaBulan as $no => $nama)
                    @php($b = $perBulanMap[$no] ?? null)
                    <div class="flex h-full flex-col items-center justify-end gap-2" title="{{ $nama }}: {{ $b ? rupiah($b->total_biaya) . ' (' . $b->jumlah_servis . ' nota)' : 'tidak ada servis' }}">
                        @if ($b)
                            <span class="font-label text-[10px] tabular-nums text-muted">{{ number_format($b->total_biaya / 1000, 0, ',', '.') }}rb</span>
                        @endif
                        <div class="w-full rounded-t-md {{ $b ? 'bg-primary' : 'bg-outline/60' }}" style="height: {{ $b ? max(4, round($b->total_biaya / $maxBulan * 100)) : 2 }}%"></div>
                        <span class="font-label text-label-md text-muted">{{ mb_substr($nama, 0, 3) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- L2: hasil STORED PROCEDURE (2 result set) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @include('laporan._tabel', [
                    'judul' => 'Biaya per Bengkel' . ($bulan ? ' · ' . $namaBulan[$bulan] : '') . ' ' . $tahun,
                    'sumber' => "CALL sp_laporan_biaya({$tahun}, " . ($bulan ?? 'NULL') . ') — result set 1 (HAVING SUM > 0)',
                    'export' => 'bengkel',
                    'kolom' => [
                        'nama_bengkel' => ['Bengkel', 'teks'], 'jumlah_servis' => ['Servis', 'angka'],
                        'total_biaya' => ['Total', 'rupiah'], 'rata_rata_biaya' => ['Rata-rata', 'rupiah'],
                        'biaya_terendah' => ['Min', 'rupiah'], 'biaya_tertinggi' => ['Max', 'rupiah'],
                    ],
                    'baris' => $sp['per_bengkel'],
                ])
            </div>
            @include('laporan._tabel', [
                'judul' => 'Per Jenis Kendaraan',
                'sumber' => 'sp_laporan_biaya — result set 2',
                'kolom' => [
                    'jenis_kendaraan' => ['Jenis', 'teks'], 'jumlah_servis' => ['Servis', 'angka'],
                    'jumlah_kendaraan' => ['Unit', 'angka'], 'total_biaya' => ['Total', 'rupiah'],
                ],
                'baris' => $sp['per_jenis_kendaraan'],
            ])
        </div>

        {{-- L3 & L4 --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            @include('laporan._tabel', [
                'judul' => 'Per Jenis Servis · ' . $tahun,
                'sumber' => 'COUNT · SUM · AVG · MIN · MAX, LEFT JOIN agar jenis tanpa transaksi tetap muncul',
                'export' => 'jenis-servis',
                'kolom' => [
                    'jenis_servis' => ['Jenis Servis', 'teks'], 'kali_dikerjakan' => ['Kali', 'angka'],
                    'total_jasa' => ['Total Jasa', 'rupiah'], 'termurah' => ['Min', 'rupiah'], 'termahal' => ['Max', 'rupiah'],
                ],
                'baris' => $perJenisServis,
            ])
            @include('laporan._tabel', [
                'judul' => 'Kendaraan dengan Biaya > ' . rupiah($min),
                'sumber' => 'GROUP BY kendaraan HAVING SUM(total_biaya) > ? (semua periode)',
                'export' => 'kendaraan',
                'kolom' => [
                    'plat_nomor' => ['Plat', 'teks'], 'kendaraan' => ['Kendaraan', 'teks'], 'sopir' => ['Sopir', 'teks'],
                    'jumlah_servis' => ['Servis', 'angka'], 'total_biaya' => ['Total', 'rupiah'],
                ],
                'baris' => $kendaraanMahal,
            ])
        </div>

        {{-- L5 & L6 --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            @include('laporan._tabel', [
                'judul' => 'Suku Cadang Paling Sering Dipakai',
                'sumber' => 'SUM(qty) per suku cadang dari detail_suku_cadang',
                'export' => 'suku-cadang',
                'kolom' => [
                    'kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'dipakai_di_nota' => ['Nota', 'angka'],
                    'total_qty' => ['Qty', 'angka'], 'total_nilai' => ['Nilai', 'rupiah'],
                ],
                'baris' => $terlaris,
            ])
            @include('laporan._tabel', [
                'judul' => 'Stok Menipis (≤ ' . \App\Models\SukuCadang::BATAS_STOK_MENIPIS . ')',
                'sumber' => 'WHERE stok <= ? ORDER BY stok',
                'export' => 'stok',
                'kolom' => [
                    'kode' => ['Kode', 'teks'], 'nama' => ['Nama', 'teks'], 'satuan' => ['Satuan', 'teks'],
                    'harga' => ['Harga', 'rupiah'], 'stok' => ['Stok', 'angka'],
                ],
                'baris' => $stokMenipis,
            ])
        </div>

        @if (app()->environment('local'))
            <a href="{{ route('demo-keamanan') }}" class="self-start font-label text-label-md text-muted underline underline-offset-4 hover:text-ink">Halaman demo keamanan (SQL Injection) →</a>
        @endif
    </section>
</x-app-layout>
