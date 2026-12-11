{{--
    Kartu tabel laporan generik.
    @include('laporan._tabel', [
        'judul' => '...', 'sumber' => 'teks kecil (asal data)', 'export' => 'bengkel',
        'kolom' => ['field' => ['Label', 'tipe']],  // tipe: teks|angka|rupiah|tanggal
        'baris' => $array,
    ])
--}}
<div class="card flex flex-col overflow-hidden">
    <div class="flex flex-wrap items-start justify-between gap-3 px-6 pt-6">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-title-lg text-ink">{{ $judul }}</h2>
            <span class="font-body text-body-sm text-muted">{{ $sumber }}</span>
        </div>
        @isset($export)
            <a href="{{ route('laporan.export', array_merge(['jenis' => $export], request()->only('tahun', 'bulan', 'min'))) }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-primary-tint px-3.5 py-1.5 font-label text-label-md text-on-primary-tint hover:opacity-80">
                <span class="material-symbols-outlined text-[16px]">download</span> CSV
            </a>
        @endisset
    </div>
    <div class="mt-3 overflow-x-auto">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="border-b border-outline">
                    @foreach ($kolom as [$label, $tipe])
                        <th class="th {{ in_array($tipe, ['angka', 'rupiah']) ? 'text-right' : '' }}">{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-outline">
                @forelse ($baris as $b)
                    <tr>
                        @foreach ($kolom as $field => [$label, $tipe])
                            @php($v = $b->$field ?? null)
                            <td class="td {{ in_array($tipe, ['angka', 'rupiah']) ? 'text-right tabular-nums' : '' }}">
                                @switch($tipe)
                                    @case('rupiah') {{ $v === null ? '—' : rupiah($v) }} @break
                                    @case('angka') {{ $v === null ? '—' : angka($v) }} @break
                                    @case('tanggal') {{ tgl($v) }} @break
                                    @default {{ $v ?? '—' }}
                                @endswitch
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <x-empty-row :cols="count($kolom)" pesan="Tidak ada data pada periode ini." />
                @endforelse
            </tbody>
        </table>
    </div>
</div>
