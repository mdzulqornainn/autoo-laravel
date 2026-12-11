<x-app-layout title="Suku Cadang">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Master data" light="Suku" bold="Cadang"
                       desc="Stok berkurang otomatis saat dipakai di transaksi servis (trigger) dan tidak pernah boleh negatif.">
            <a href="{{ route('suku-cadang.create') }}" class="btn-primary">+ Tambah Suku Cadang</a>
        </x-page-header>

        <x-search-bar placeholder="Cari kode atau nama...">
            <x-filter-select name="menipis" label="Stok" :options="['1' => 'Menipis (≤ ' . \App\Models\SukuCadang::BATAS_STOK_MENIPIS . ')']" />
        </x-search-bar>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Kode</th>
                        <th class="th">Nama</th>
                        <th class="th">Satuan</th>
                        <th class="th text-right">Harga</th>
                        <th class="th text-right">Stok</th>
                        <th class="th text-right">Dipakai</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($sukuCadang as $s)
                        @php($menipis = $s->stok <= \App\Models\SukuCadang::BATAS_STOK_MENIPIS)
                        <tr class="{{ $s->stok === 0 ? 'bg-status-overdue-bg/25' : '' }}">
                            <td class="td font-label text-label-md">{{ $s->kode }}</td>
                            <td class="td font-title text-title-md">{{ $s->nama }}</td>
                            <td class="td text-muted">{{ $s->satuan }}</td>
                            <td class="td text-right tabular-nums">{{ rupiah($s->harga) }}</td>
                            <td class="td text-right">
                                @if ($s->stok === 0)
                                    <span class="inline-flex rounded-full bg-status-overdue-bg px-3 py-1 font-label text-label-md text-on-status-overdue-bg">Habis</span>
                                @elseif ($menipis)
                                    <span class="inline-flex rounded-full bg-status-soon-bg px-3 py-1 font-label text-label-md tabular-nums text-on-status-soon-bg">{{ $s->stok }} · menipis</span>
                                @else
                                    <span class="tabular-nums">{{ $s->stok }}</span>
                                @endif
                            </td>
                            <td class="td text-right tabular-nums text-muted">{{ $s->servis_count }}×</td>
                            <td class="td">
                                <x-row-actions :edit="route('suku-cadang.edit', $s)" :hapus="route('suku-cadang.destroy', $s)" :label="$s->kode" />
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="7" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sukuCadang->links() }}
    </section>
</x-app-layout>
