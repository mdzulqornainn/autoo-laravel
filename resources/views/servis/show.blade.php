{{-- Detail nota servis: header + detail jasa + detail suku cadang + jadwal berikutnya --}}
<x-app-layout :title="$servis->no_servis">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header :pill="'Nota ' . $servis->no_servis" light="Detail" bold="Servis" :back="route('servis.index')" back-label="Kembali ke Riwayat Servis">
            @can('update', $servis)
                <a href="{{ route('servis.edit', $servis) }}" class="btn-secondary">
                    <span class="material-symbols-outlined text-[18px]">edit</span> Edit
                </a>
            @endcan
            @can('delete', $servis)
                <form method="POST" action="{{ route('servis.destroy', $servis) }}"
                      onsubmit="return confirm('Hapus nota {{ $servis->no_servis }}? Stok suku cadang akan dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
                    </button>
                </form>
            @endcan
        </x-page-header>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kartu ringkasan header --}}
            <article class="flex flex-col gap-6 rounded-xl bg-ink p-8 text-on-ink lg:col-span-1">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-pill uppercase tracking-widest text-outline">Total biaya</span>
                    <span class="font-display text-display-md-bold-mobile tabular-nums lg:text-[44px] lg:leading-[48px]">{{ rupiah($servis->total_biaya) }}</span>
                </div>
                <dl class="grid grid-cols-2 gap-5 border-t border-on-ink/15 pt-5">
                    @foreach ([
                        ['Kendaraan', $servis->kendaraan->plat_nomor . ' · ' . $servis->kendaraan->nama],
                        ['Sopir', $servis->kendaraan->sopir?->name ?? '—'],
                        ['Bengkel', $servis->bengkel->nama],
                        ['Tanggal', tgl($servis->tanggal)],
                        ['KM Servis', angka($servis->km_servis)],
                        ['Dicatat oleh', $servis->pencatat->name],
                    ] as [$label, $nilai])
                        <div class="flex flex-col gap-1">
                            <dt class="font-body text-body-sm text-outline">{{ $label }}</dt>
                            <dd class="font-title text-title-md">{{ $nilai }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($servis->catatan)
                    <p class="border-t border-on-ink/15 pt-5 font-body text-body-md text-outline">“{{ $servis->catatan }}”</p>
                @endif
            </article>

            <div class="flex flex-col gap-6 lg:col-span-2">
                {{-- Detail jasa (detail_servis) --}}
                <div class="card overflow-x-auto">
                    <div class="px-6 pt-6"><h2 class="font-title text-title-lg">Jenis Pekerjaan</h2></div>
                    <table class="mt-2 w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-outline">
                                <th class="th">Jenis Servis</th>
                                <th class="th text-right">Biaya Jasa</th>
                                <th class="th">Berikutnya</th>
                                <th class="th">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach ($servis->jenisServis as $j)
                                @php($p = $pengingat[$j->id] ?? null)
                                <tr>
                                    <td class="td font-title text-title-md">{{ $j->nama }}</td>
                                    <td class="td text-right tabular-nums">{{ rupiah($j->pivot->biaya_jasa) }}</td>
                                    <td class="td">
                                        @if ($p && (int) $p->servis_terakhir_id === $servis->id)
                                            <div class="flex flex-col">
                                                <span class="tabular-nums">{{ tgl($p->tanggal_berikutnya) }}</span>
                                                <span class="font-label text-label-md text-muted">{{ $p->sisa_hari < 0 ? 'lewat ' . abs($p->sisa_hari) . ' hari' : $p->sisa_hari . ' hari lagi' }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted">Sudah ada servis lebih baru</span>
                                        @endif
                                    </td>
                                    <td class="td">
                                        @if ($p && (int) $p->servis_terakhir_id === $servis->id)
                                            <x-status-badge :status="$p->status" />
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Detail suku cadang (detail_suku_cadang) --}}
                <div class="card overflow-x-auto">
                    <div class="px-6 pt-6"><h2 class="font-title text-title-lg">Suku Cadang</h2></div>
                    <table class="mt-2 w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-outline">
                                <th class="th">Kode</th>
                                <th class="th">Nama</th>
                                <th class="th text-right">Qty</th>
                                <th class="th text-right">Harga Satuan</th>
                                <th class="th text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @forelse ($servis->sukuCadang as $p)
                                <tr>
                                    <td class="td font-label text-label-md">{{ $p->kode }}</td>
                                    <td class="td">{{ $p->nama }}</td>
                                    <td class="td text-right tabular-nums">{{ $p->pivot->qty }} {{ $p->satuan }}</td>
                                    <td class="td text-right tabular-nums">{{ rupiah($p->pivot->harga_satuan) }}</td>
                                    <td class="td text-right tabular-nums">{{ rupiah($p->pivot->subtotal) }}</td>
                                </tr>
                            @empty
                                <x-empty-row :cols="5" pesan="Servis ini tidak memakai suku cadang." />
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
