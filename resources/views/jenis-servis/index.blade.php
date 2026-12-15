<x-app-layout title="Jenis Servis">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Kelola data" light="Jenis" bold="Servis"
                       desc="Interval hari dipakai untuk menghitung jadwal servis berikutnya pada pengingat.">
            <a href="{{ route('jenis-servis.create') }}" class="btn-primary">+ Tambah Jenis Servis</a>
        </x-page-header>

        <x-search-bar placeholder="Cari nama jenis servis..." />

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Jenis Servis</th>
                        <th class="th text-right">Interval</th>
                        <th class="th text-right">Biaya Jasa Standar</th>
                        <th class="th text-right">Dikerjakan</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($jenis as $j)
                        <tr>
                            <td class="td font-title text-title-md">{{ $j->nama }}</td>
                            <td class="td text-right tabular-nums">{{ $j->interval_hari }} hari</td>
                            <td class="td text-right tabular-nums">{{ rupiah($j->biaya_jasa_standar) }}</td>
                            <td class="td text-right tabular-nums text-muted">{{ $j->servis_count }}×</td>
                            <td class="td">
                                <x-row-actions :edit="route('jenis-servis.edit', $j)" :hapus="route('jenis-servis.destroy', $j)" :label="$j->nama" />
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="5" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $jenis->links() }}
    </section>
</x-app-layout>
