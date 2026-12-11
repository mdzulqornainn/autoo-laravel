<x-app-layout title="Akun Sopir">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Master data" light="Akun" bold="Sopir"
                       desc="Registrasi publik dimatikan — akun sopir hanya dibuat oleh admin. Akun nonaktif tidak bisa login.">
            <a href="{{ route('sopir.create') }}" class="btn-primary">+ Tambah Sopir</a>
        </x-page-header>

        <x-search-bar placeholder="Cari nama atau email...">
            <x-filter-select name="aktif" label="Status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" />
        </x-search-bar>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Nama</th>
                        <th class="th">Email</th>
                        <th class="th">No. HP</th>
                        <th class="th text-right">Kendaraan</th>
                        <th class="th text-right">Servis Dicatat</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($sopir as $s)
                        <tr>
                            <td class="td font-title text-title-md">{{ $s->name }}</td>
                            <td class="td">{{ $s->email }}</td>
                            <td class="td tabular-nums text-muted">{{ $s->no_hp ?? '—' }}</td>
                            <td class="td text-right tabular-nums">{{ $s->kendaraan_count }}</td>
                            <td class="td text-right tabular-nums">{{ $s->servis_dicatat_count }}</td>
                            <td class="td">
                                @if ($s->aktif)
                                    <span class="inline-flex rounded-full bg-status-safe-bg px-3 py-1 font-label text-label-md text-on-status-safe-bg">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-background px-3 py-1 font-label text-label-md text-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="td">
                                <x-row-actions :edit="route('sopir.edit', $s)" :hapus="route('sopir.destroy', $s)" :label="$s->name" />
                            </td>
                        </tr>
                    @empty
                        <x-empty-row :cols="7" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sopir->links() }}
    </section>
</x-app-layout>
