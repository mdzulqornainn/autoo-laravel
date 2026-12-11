{{-- Daftar riwayat servis — sumber data: VIEW v_riwayat_servis --}}
<x-app-layout title="Riwayat Servis">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Transaksi" light="Riwayat" bold="Servis"
                       :desc="auth()->user()->isAdmin() ? 'Seluruh nota servis kendaraan. Edit atau hapus nota akan tercatat di log audit.' : 'Nota servis untuk kendaraan yang kamu pegang.'">
            <a href="{{ route('servis.create') }}" class="btn-primary shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)]">+ Catat Servis</a>
        </x-page-header>

        <x-search-bar placeholder="Cari plat, merk, model, atau no. servis...">
            <x-filter-select name="jenis" label="Jenis" :options="['motor' => 'Motor', 'mobil' => 'Mobil']" />
            <x-filter-select name="bengkel" label="Bengkel" :options="$daftarBengkel->pluck('nama', 'id')->all()" />
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Dari</span>
                <input type="date" name="dari" value="{{ request('dari') }}" class="input-sm tabular-nums">
            </label>
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Sampai</span>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="input-sm tabular-nums">
            </label>
        </x-search-bar>

        <x-section-title light="Data Servis" bold="Kendaraan">
            <span class="font-body text-body-sm tabular-nums text-muted">{{ $servis->total() }} nota</span>
            <span class="inline-flex items-center rounded-full bg-primary-tint px-3.5 py-1.5 font-label text-label-md text-on-primary-tint">Sumber: v_riwayat_servis</span>
        </x-section-title>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">No. Servis</th>
                        <th class="th">Plat Nomor</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Jenis Servis</th>
                        <th class="th">Tgl Servis</th>
                        <th class="th text-right">KM</th>
                        <th class="th text-right">Biaya</th>
                        <th class="th">Bengkel</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($servis as $s)
                        <tr>
                            <td class="td">
                                <a href="{{ route('servis.show', $s->servis_id) }}" class="font-label text-label-md text-primary hover:underline">{{ $s->no_servis }}</a>
                            </td>
                            <td class="td font-label text-label-md tabular-nums">{{ $s->plat_nomor }}</td>
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md">{{ $s->merk }} {{ $s->model }}</span>
                                    <span class="text-muted">{{ $s->nama_sopir ?? 'Tanpa sopir' }}</span>
                                </div>
                            </td>
                            <td class="td max-w-[220px]">{{ $s->daftar_jasa ?? '—' }}</td>
                            <td class="td tabular-nums text-muted">{{ tgl($s->tanggal) }}</td>
                            <td class="td text-right tabular-nums">{{ angka($s->km_servis) }}</td>
                            <td class="td text-right tabular-nums">{{ rupiah($s->total_biaya) }}</td>
                            <td class="td text-muted">{{ $s->nama_bengkel }}</td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('servis.show', $s->servis_id) }}" class="btn-icon bg-background text-ink" aria-label="Detail {{ $s->no_servis }}">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <x-row-actions :edit="route('servis.edit', $s->servis_id)" :hapus="route('servis.destroy', $s->servis_id)" :label="$s->no_servis" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="9" pesan="Belum ada data servis yang cocok dengan pencarian." />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $servis->links() }}
    </section>
</x-app-layout>
