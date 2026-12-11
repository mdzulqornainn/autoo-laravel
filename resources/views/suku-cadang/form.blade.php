@php($edit = $sukuCadang->exists)
<x-app-layout :title="$edit ? 'Edit Suku Cadang' : 'Tambah Suku Cadang'">
    <x-form-layout :action="$edit ? route('suku-cadang.update', $sukuCadang) : route('suku-cadang.store')" :method="$edit ? 'PUT' : 'POST'"
                   pill="Master data" :light="$edit ? 'Edit' : 'Tambah'" bold="Suku Cadang"
                   desc="Kode harus unik. Ubah stok di sini untuk restok; pemakaian di servis mengurangi stok otomatis."
                   :back="route('suku-cadang.index')" back-label="Kembali ke Suku Cadang">
        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data suku cadang</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <x-field name="kode" label="Kode" :value="$sukuCadang->kode" placeholder="OLI-001" required />
                <div class="md:col-span-2">
                    <x-field name="nama" label="Nama" :value="$sukuCadang->nama" placeholder="Oli Mesin 10W-40" required />
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <x-field name="satuan" label="Satuan" :value="$sukuCadang->satuan" placeholder="liter / pcs / set" required />
                <x-field name="harga" label="Harga (Rp)" type="number" :value="$sukuCadang->harga !== null ? (int) $sukuCadang->harga : null" min="0" step="500" required />
                <x-field name="stok" label="Stok" type="number" :value="$sukuCadang->stok" min="0" required />
            </div>
        </div>
    </x-form-layout>
</x-app-layout>
