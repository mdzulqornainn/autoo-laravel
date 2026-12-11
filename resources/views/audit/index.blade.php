{{-- Audit log viewer (read-only). Isi ditulis oleh trigger trg_servis_after_* --}}
@php
    $warnaAksi = [
        'INSERT' => 'bg-status-safe-bg text-on-status-safe-bg',
        'UPDATE' => 'bg-status-soon-bg text-on-status-soon-bg',
        'DELETE' => 'bg-status-overdue-bg text-on-status-overdue-bg',
    ];
@endphp
<x-app-layout title="Audit Log">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Keamanan data" light="Log" bold="Audit"
                       desc="Setiap INSERT, UPDATE, dan DELETE pada tabel servis dicatat otomatis oleh trigger database beserta data lama & baru (JSON). Halaman ini hanya-baca." />

        <form method="GET" class="card grid grid-cols-1 items-end gap-4 p-5 md:grid-cols-4">
            <x-filter-select name="aksi" label="Aksi" :options="['INSERT' => 'INSERT', 'UPDATE' => 'UPDATE', 'DELETE' => 'DELETE']" />
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">ID Servis</span>
                <input type="number" name="id_data" min="1" value="{{ request('id_data') }}" class="input-sm tabular-nums" placeholder="mis. 3">
            </label>
            <label class="flex flex-col gap-2">
                <span class="font-label text-label-md uppercase tracking-wider text-muted">Sejak tanggal</span>
                <input type="date" name="dari" value="{{ request('dari') }}" class="input-sm tabular-nums">
            </label>
            <div class="flex items-center gap-4">
                <button type="submit" class="rounded-full bg-primary px-5 py-2.5 font-label text-label-md text-on-primary hover:opacity-90">Terapkan</button>
                <a href="{{ route('audit.index') }}" class="font-label text-label-md text-muted underline underline-offset-4 hover:text-ink">Reset</a>
            </div>
        </form>

        <x-section-title light="Riwayat" bold="Perubahan">
            @foreach ($warnaAksi as $aksi => $kelas)
                <span class="inline-flex rounded-full px-3 py-1 font-label text-label-md tabular-nums {{ $kelas }}">{{ $aksi }} · {{ $rekap[$aksi] ?? 0 }}</span>
            @endforeach
        </x-section-title>

        <div class="card overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline">
                        <th class="th">Waktu</th>
                        <th class="th">Aksi</th>
                        <th class="th">Tabel · ID</th>
                        <th class="th">Data Lama</th>
                        <th class="th">Data Baru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline align-top">
                    @forelse ($log as $l)
                        <tr>
                            <td class="td whitespace-nowrap tabular-nums text-muted">{{ $l->waktu->format('d/m/Y H:i:s') }}</td>
                            <td class="td"><span class="inline-flex rounded-full px-3 py-1 font-label text-label-md {{ $warnaAksi[$l->aksi] }}">{{ $l->aksi }}</span></td>
                            <td class="td whitespace-nowrap">
                                {{ $l->tabel }} ·
                                @if ($l->aksi !== 'DELETE' && \App\Models\Servis::whereKey($l->id_data)->exists())
                                    <a href="{{ route('servis.show', $l->id_data) }}" class="font-label text-primary hover:underline">#{{ $l->id_data }}</a>
                                @else
                                    #{{ $l->id_data }}
                                @endif
                            </td>
                            @foreach ([$l->data_lama, $l->data_baru] as $json)
                                <td class="td">
                                    @if ($json)
                                        <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-0.5 font-body text-body-sm">
                                            @foreach ($json as $kunci => $nilai)
                                                @php($berubah = $l->aksi === 'UPDATE' && ($l->data_lama[$kunci] ?? null) != ($l->data_baru[$kunci] ?? null))
                                                <dt class="text-muted">{{ $kunci }}</dt>
                                                <dd class="tabular-nums {{ $berubah ? 'font-semibold text-primary' : '' }}">{{ is_scalar($nilai) ? $nilai : json_encode($nilai) }}</dd>
                                            @endforeach
                                        </dl>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <x-empty-row :cols="5" pesan="Belum ada log audit." />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $log->links() }}
    </section>
</x-app-layout>
