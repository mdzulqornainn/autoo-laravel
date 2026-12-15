@php($edit = $kendaraan->exists)
<x-app-layout :title="$edit ? 'Edit Kendaraan' : 'Tambah Kendaraan'">
    <x-form-layout :action="$edit ? route('kendaraan.update', $kendaraan) : route('kendaraan.store')" :method="$edit ? 'PUT' : 'POST'"
                   pill="Kelola data" :light="$edit ? 'Edit' : 'Tambah'" bold="Kendaraan"
                   desc="Plat nomor harus unik. Kilometer terakhir diperbarui otomatis oleh trigger setiap ada servis baru."
                   :back="route('kendaraan.index')" back-label="Kembali ke Data Kendaraan">

        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Jenis kendaraan</h2>
            {{-- Kartu pilihan jenis (gaya desain Stitch), dikendalikan Alpine --}}
            <div x-data="{ jenis: @js(old('jenis', $kendaraan->jenis ?? 'motor')) }" class="grid grid-cols-2 gap-4">
                @foreach (['motor' => ['two_wheeler', 'Roda dua'], 'mobil' => ['directions_car', 'Roda empat']] as $nilai => [$ikon, $ket])
                    <label class="flex cursor-pointer items-center gap-4 rounded-lg p-4 transition-colors duration-state-change"
                           :class="jenis === '{{ $nilai }}' ? 'border-2 border-primary bg-primary-tint' : 'border border-outline bg-background hover:border-ink/30'">
                        <input type="radio" name="jenis" value="{{ $nilai }}" x-model="jenis" class="sr-only">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-surface" :class="jenis === '{{ $nilai }}' ? 'text-primary' : 'text-muted'">
                            <span class="material-symbols-outlined text-[24px]">{{ $ikon }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title text-title-md capitalize" :class="jenis === '{{ $nilai }}' ? 'text-on-primary-tint' : 'text-ink'">{{ $nilai }}</span>
                            <span class="font-body text-body-sm text-muted">{{ $ket }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('jenis')" />
        </div>

        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data kendaraan</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <x-field name="plat_nomor" label="Plat Nomor" :value="$kendaraan->plat_nomor" placeholder="BE 1234 AB" maxlength="12" required />
                <x-field name="merk" label="Merk" :value="$kendaraan->merk" placeholder="Honda" required />
                <x-field name="model" label="Model" :value="$kendaraan->model" placeholder="Vario 125" required />
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-field name="tahun" label="Tahun" type="number" :value="$kendaraan->tahun ?? now()->year" min="1990" max="2100" required />
                <x-field name="sopir_id" label="Sopir Penanggung Jawab" type="select" help="Boleh dikosongkan.">
                    <option value="">— Belum ada sopir —</option>
                    @foreach ($daftarSopir as $s)
                        <option value="{{ $s->id }}" @selected((string) old('sopir_id', $kendaraan->sopir_id) === (string) $s->id)>{{ $s->name }}</option>
                    @endforeach
                </x-field>
            </div>
        </div>
    </x-form-layout>
</x-app-layout>
