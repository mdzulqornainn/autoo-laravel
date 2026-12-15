<x-app-layout title="Kendaraan">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Kelola data" light="Data" bold="Kendaraan"
                       desc="Daftar motor dan mobil beserta sopir penanggung jawab dan kilometer terakhir.">
            <a href="{{ route('kendaraan.create') }}" class="btn-primary">+ Tambah Kendaraan</a>
        </x-page-header>

        <x-search-bar placeholder="Cari plat, merk, atau model...">
            <x-filter-select name="jenis" label="Jenis" :options="['motor' => 'Motor', 'mobil' => 'Mobil']" />
            <x-filter-select name="sopir" label="Sopir" :options="['kosong' => 'Belum ada sopir']" />
        </x-search-bar>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Plat Nomor</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Tahun</th>
                        <th class="th">Sopir</th>
                        <th class="th text-right">KM Terakhir</th>
                        <th class="th text-right">Riwayat</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($kendaraan as $k)
                        <tr>
                            <td class="td font-label text-label-md tabular-nums">{{ $k->plat_nomor }}</td>
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md">{{ $k->nama }}</span>
                                    <span class="capitalize text-muted">{{ $k->jenis }}</span>
                                </div>
                            </td>
                            <td class="td tabular-nums text-muted">{{ $k->tahun }}</td>
                            <td class="td">{{ $k->sopir?->name ?? '—' }}</td>
                            <td class="td text-right tabular-nums">{{ angka($k->km_terakhir) }}</td>
                            <td class="td text-right tabular-nums text-muted">{{ $k->servis_count }}×</td>
                            <td class="td">
                                <x-row-actions :edit="route('kendaraan.edit', $k)" :hapus="route('kendaraan.destroy', $k)" :label="$k->plat_nomor" />
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="7" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kendaraan->links() }}
    </section>
</x-app-layout>
