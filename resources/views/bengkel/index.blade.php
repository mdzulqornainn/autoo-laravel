<x-app-layout title="Bengkel">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Master data" light="Bengkel" bold="Partner"
                       desc="Bengkel yang sudah dipakai di transaksi servis tidak dapat dihapus (FOREIGN KEY ON DELETE RESTRICT).">
            <a href="{{ route('bengkel.create') }}" class="btn-primary">+ Tambah Bengkel</a>
        </x-page-header>

        <x-search-bar placeholder="Cari nama, alamat, atau kota..." />

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Bengkel</th>
                        <th class="th">No. Telepon</th>
                        <th class="th">Kota</th>
                        <th class="th text-right">Servis</th>
                        <th class="th text-right">Total Transaksi</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($bengkel as $b)
                        <tr>
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md">{{ $b->nama }}</span>
                                    <span class="text-muted">{{ $b->alamat }}</span>
                                </div>
                            </td>
                            <td class="td tabular-nums">{{ $b->no_telp }}</td>
                            <td class="td text-muted">{{ $b->kota }}</td>
                            <td class="td text-right tabular-nums">{{ $b->servis_count }}</td>
                            <td class="td text-right tabular-nums">{{ rupiah($b->servis_sum_total_biaya ?? 0) }}</td>
                            <td class="td">
                                <x-row-actions :edit="route('bengkel.edit', $b)" :hapus="route('bengkel.destroy', $b)" :label="$b->nama" />
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="6" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bengkel->links() }}
    </section>
</x-app-layout>
