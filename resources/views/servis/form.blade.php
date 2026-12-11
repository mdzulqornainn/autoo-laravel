{{--
    Form tambah/edit servis — konversi dari desain_stitch/tambah_servis_autooto.
    Baris jasa & suku cadang ditambah/dihapus secara dinamis dengan Alpine.js.
    Nama input berbentuk array: jasa[0][jenis_servis_id], part[0][qty], ...
    Estimasi total di layar hanya bantuan; total resmi dihitung TRIGGER database.
--}}
@php
    $edit = $servis->exists;

    // Baris awal: old() (setelah gagal validasi) → data servis (edit) → 1 baris kosong
    $jasaAwal = old('jasa', $edit
        ? $servis->jenisServis->map(fn ($j) => ['jenis_servis_id' => $j->id, 'biaya_jasa' => (int) $j->pivot->biaya_jasa])->all()
        : [['jenis_servis_id' => '', 'biaya_jasa' => '']]);
    $partAwal = old('part', $edit
        ? $servis->sukuCadang->map(fn ($p) => ['suku_cadang_id' => $p->id, 'qty' => $p->pivot->qty])->all()
        : []);

    // Saat edit, stok yang tampil ditambah qty lama (karena akan dikembalikan dulu oleh trigger)
    $qtyLama = $edit ? $servis->sukuCadang->pluck('pivot.qty', 'id') : collect();
@endphp

<x-app-layout :title="$edit ? 'Edit Servis' : 'Catat Servis'">
    <div x-data="formServis({
            jenis: @js($daftarJenis->map(fn ($j) => ['id' => (string) $j->id, 'nama' => $j->nama, 'biaya' => (int) $j->biaya_jasa_standar, 'interval' => $j->interval_hari])),
            part: @js($daftarPart->map(fn ($p) => ['id' => (string) $p->id, 'kode' => $p->kode, 'nama' => $p->nama, 'satuan' => $p->satuan, 'harga' => (int) $p->harga, 'stok' => $p->stok + (int) ($qtyLama[$p->id] ?? 0)])),
            jasaAwal: @js($jasaAwal),
            partAwal: @js($partAwal),
            tanggal: @js(old('tanggal', optional($servis->tanggal)->format('Y-m-d'))),
         })">
        <x-form-layout :action="$edit ? route('servis.update', $servis) : route('servis.store')" :method="$edit ? 'PUT' : 'POST'"
                       pill="Form servis" :light="$edit ? 'Edit' : 'Tambah'" bold="Servis"
                       desc="Isi data servis kendaraan. Stok suku cadang, total biaya, dan jadwal servis berikutnya dihitung otomatis oleh database."
                       :back="$edit ? route('servis.show', $servis) : route('servis.index')" :back-label="$edit ? 'Kembali ke Detail' : 'Kembali ke Riwayat Servis'">

            <x-slot:samping>
                {{-- Ringkasan estimasi (sticky di kiri) --}}
                <div class="card flex w-full flex-col gap-3 p-6">
                    <span class="font-label text-label-md uppercase tracking-wider text-muted">Estimasi biaya</span>
                    <div class="flex justify-between font-body text-body-md"><span class="text-muted">Jasa</span><span class="tabular-nums" x-text="rp(totalJasa)"></span></div>
                    <div class="flex justify-between font-body text-body-md"><span class="text-muted">Suku cadang</span><span class="tabular-nums" x-text="rp(totalPart)"></span></div>
                    <div class="flex justify-between border-t border-outline pt-3"><span class="font-title text-title-md">Total</span><span class="font-headline text-headline-md tabular-nums" x-text="rp(totalJasa + totalPart)"></span></div>
                    @if ($edit)
                        <p class="font-body text-body-sm text-muted">No. servis: <span class="font-semibold text-ink">{{ $servis->no_servis }}</span></p>
                    @endif
                </div>
            </x-slot:samping>

            {{-- Seksi 1: kendaraan & bengkel --}}
            <div class="flex flex-col gap-5">
                <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data kendaraan</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-field name="kendaraan_id" label="Kendaraan" type="select" required>
                        <option value="">— Pilih kendaraan —</option>
                        @foreach ($daftarKendaraan as $k)
                            <option value="{{ $k->id }}" @selected((string) old('kendaraan_id', $servis->kendaraan_id ?? ($daftarKendaraan->count() === 1 ? $k->id : '')) === (string) $k->id)>
                                {{ $k->plat_nomor }} — {{ $k->nama }} ({{ $k->jenis }})
                            </option>
                        @endforeach
                    </x-field>
                    <x-field name="bengkel_id" label="Bengkel" type="select" required>
                        <option value="">— Pilih bengkel —</option>
                        @foreach ($daftarBengkel as $b)
                            <option value="{{ $b->id }}" @selected((string) old('bengkel_id', $servis->bengkel_id) === (string) $b->id)>{{ $b->nama }} · {{ $b->kota }}</option>
                        @endforeach
                    </x-field>
                    <x-field name="tanggal" label="Tanggal Servis" type="date" :value="optional($servis->tanggal)->format('Y-m-d')" max="{{ now()->format('Y-m-d') }}" x-model="tanggal" required />
                    <x-field name="km_servis" label="KM Servis" type="number" :value="$servis->km_servis" min="0" placeholder="18400" required />
                </div>
                @if ($daftarKendaraan->isEmpty())
                    <p class="rounded-md bg-status-soon-bg px-4 py-3 font-body text-body-sm text-on-status-soon-bg">Belum ada kendaraan yang terdaftar atas namamu. Hubungi admin.</p>
                @endif
            </div>

            {{-- Seksi 2: jenis pekerjaan (1..N) --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Jenis pekerjaan <span class="text-status-overdue">*</span></h2>
                    <button type="button" @click="tambahJasa()" class="inline-flex items-center gap-1 rounded-full bg-primary-tint px-4 py-1.5 font-label text-label-md text-on-primary-tint hover:opacity-80">
                        <span class="material-symbols-outlined text-[16px]">add</span> Tambah jasa
                    </button>
                </div>

                <template x-for="(baris, i) in jasa" :key="baris.kunci">
                    <div class="grid grid-cols-[minmax(0,1fr)_150px_40px] items-end gap-3">
                        <label class="flex flex-col gap-2">
                            <span class="font-label text-label-md text-ink" x-show="i === 0">Jenis servis</span>
                            <select :name="`jasa[${i}][jenis_servis_id]`" x-model="baris.jenis_servis_id" @change="isiBiayaStandar(baris)"
                                    class="w-full rounded-md border border-outline bg-background px-4 py-3 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <option value="">— Pilih —</option>
                                <template x-for="j in daftarJenis" :key="j.id">
                                    <option :value="j.id" x-text="`${j.nama} (${j.interval} hari)`" :selected="j.id == baris.jenis_servis_id"></option>
                                </template>
                            </select>
                        </label>
                        <label class="flex flex-col gap-2">
                            <span class="font-label text-label-md text-ink" x-show="i === 0">Biaya jasa (Rp)</span>
                            <input type="number" min="0" step="500" :name="`jasa[${i}][biaya_jasa]`" x-model.number="baris.biaya_jasa"
                                   class="w-full rounded-md border bg-background px-4 py-3 font-body text-body-md tabular-nums focus:outline-none focus:ring-2"
                                   :class="baris.biaya_jasa < 0 ? 'border-2 border-status-overdue bg-status-overdue-bg text-on-status-overdue-bg focus:ring-status-overdue/20' : 'border-outline focus:border-primary focus:ring-primary/20'">
                        </label>
                        <button type="button" @click="jasa.splice(i, 1)" :disabled="jasa.length === 1" class="btn-icon mb-1.5 bg-status-overdue-bg text-status-overdue disabled:opacity-30" aria-label="Hapus baris jasa">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </div>
                </template>
                @foreach ($errors->get('jasa*') as $pesan)
                    <p class="font-body text-body-sm text-on-status-overdue-bg">{{ implode(' ', (array) $pesan) }}</p>
                @endforeach
            </div>

            {{-- Seksi 3: suku cadang (0..N) --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Suku cadang dipakai</h2>
                    <button type="button" @click="tambahPart()" class="inline-flex items-center gap-1 rounded-full bg-primary-tint px-4 py-1.5 font-label text-label-md text-on-primary-tint hover:opacity-80">
                        <span class="material-symbols-outlined text-[16px]">add</span> Tambah suku cadang
                    </button>
                </div>
                <p x-show="part.length === 0" class="font-body text-body-sm text-muted">Tidak ada suku cadang (opsional).</p>

                <template x-for="(baris, i) in part" :key="baris.kunci">
                    <div class="flex flex-col gap-1.5">
                        <div class="grid grid-cols-[minmax(0,1fr)_90px_130px_40px] items-end gap-3">
                            <label class="flex flex-col gap-2">
                                <span class="font-label text-label-md text-ink" x-show="i === 0">Suku cadang</span>
                                <select :name="`part[${i}][suku_cadang_id]`" x-model="baris.suku_cadang_id"
                                        class="w-full rounded-md border border-outline bg-background px-4 py-3 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                    <option value="">— Pilih —</option>
                                    <template x-for="p in daftarPart" :key="p.id">
                                        <option :value="p.id" x-text="`${p.kode} · ${p.nama} (stok ${p.stok})`" :selected="p.id == baris.suku_cadang_id"></option>
                                    </template>
                                </select>
                            </label>
                            <label class="flex flex-col gap-2">
                                <span class="font-label text-label-md text-ink" x-show="i === 0">Qty</span>
                                <input type="number" min="1" :name="`part[${i}][qty]`" x-model.number="baris.qty"
                                       class="w-full rounded-md border border-outline bg-background px-3 py-3 font-body text-body-md tabular-nums focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            </label>
                            <div class="flex flex-col gap-2">
                                <span class="font-label text-label-md text-ink" x-show="i === 0">Subtotal</span>
                                <span class="py-3 text-right font-body text-body-md tabular-nums" x-text="rp(subtotalPart(baris))"></span>
                            </div>
                            <button type="button" @click="part.splice(i, 1)" class="btn-icon mb-1.5 bg-status-overdue-bg text-status-overdue" aria-label="Hapus baris suku cadang">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </div>
                        {{-- Peringatan di sisi klien; penolakan final tetap oleh trigger database --}}
                        <p x-show="stokKurang(baris)" class="font-body text-body-sm text-on-status-soon-bg">
                            ⚠ Stok tidak mencukupi — jika tetap disimpan, database akan menolak dan seluruh transaksi dibatalkan (ROLLBACK).
                        </p>
                    </div>
                </template>
                @foreach ($errors->get('part*') as $pesan)
                    <p class="font-body text-body-sm text-on-status-overdue-bg">{{ implode(' ', (array) $pesan) }}</p>
                @endforeach
            </div>

            <x-field name="catatan" label="Catatan" type="textarea" :value="$servis->catatan" placeholder="Keluhan atau keterangan tambahan (opsional)" />

            {{-- Strip info jadwal berikutnya (gaya desain) --}}
            <div x-show="infoBerikutnya" class="flex items-center gap-3 rounded-md bg-primary-tint px-4 py-3.5 text-on-primary-tint">
                <span class="material-symbols-outlined shrink-0 text-[20px] text-primary" aria-hidden="true">calendar_month</span>
                <p class="font-label text-label-lg tabular-nums" x-text="infoBerikutnya"></p>
            </div>
        </x-form-layout>
    </div>

    <script>
        // Komponen Alpine untuk form servis dinamis
        function formServis(cfg) {
            let n = 0;
            const beriKunci = (b) => ({ ...b, kunci: ++n });

            return {
                daftarJenis: cfg.jenis,
                daftarPart: cfg.part,
                jasa: (cfg.jasaAwal.length ? cfg.jasaAwal : [{ jenis_servis_id: '', biaya_jasa: '' }]).map(beriKunci),
                part: cfg.partAwal.map(beriKunci),
                tanggal: cfg.tanggal,

                tambahJasa() { this.jasa.push(beriKunci({ jenis_servis_id: '', biaya_jasa: '' })); },
                tambahPart() { this.part.push(beriKunci({ suku_cadang_id: '', qty: 1 })); },

                // Isi biaya jasa dengan biaya standar saat jenis dipilih
                isiBiayaStandar(baris) {
                    const j = this.daftarJenis.find(x => x.id == baris.jenis_servis_id);
                    if (j) baris.biaya_jasa = j.biaya;
                },
                cariPart(baris) { return this.daftarPart.find(x => x.id == baris.suku_cadang_id); },
                subtotalPart(baris) { const p = this.cariPart(baris); return p ? p.harga * (Number(baris.qty) || 0) : 0; },
                stokKurang(baris) { const p = this.cariPart(baris); return p && Number(baris.qty) > p.stok; },

                get totalJasa() { return this.jasa.reduce((t, b) => t + (Number(b.biaya_jasa) || 0), 0); },
                get totalPart() { return this.part.reduce((t, b) => t + this.subtotalPart(b), 0); },

                // Jadwal terdekat dari jenis servis yang dipilih (tanggal + interval)
                get infoBerikutnya() {
                    if (!this.tanggal) return '';
                    const interval = this.jasa
                        .map(b => this.daftarJenis.find(x => x.id == b.jenis_servis_id))
                        .filter(Boolean).map(j => j.interval);
                    if (!interval.length) return '';
                    const tgl = new Date(this.tanggal);
                    tgl.setDate(tgl.getDate() + Math.min(...interval));
                    const sisa = Math.round((tgl - new Date(new Date().toDateString())) / 86400000);
                    const status = sisa < 0 ? 'Terlambat' : (sisa <= 7 ? 'Segera' : 'Aman');
                    return `Servis berikutnya: ${tgl.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })} · ${sisa} hari lagi · ${status}`;
                },

                rp(x) { return 'Rp ' + Math.round(x).toLocaleString('id-ID'); },
            };
        }
    </script>
</x-app-layout>
