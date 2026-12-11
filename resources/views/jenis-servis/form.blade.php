@php($edit = $jenisServis->exists)
<x-app-layout :title="$edit ? 'Edit Jenis Servis' : 'Tambah Jenis Servis'">
    <x-form-layout :action="$edit ? route('jenis-servis.update', $jenisServis) : route('jenis-servis.store')" :method="$edit ? 'PUT' : 'POST'"
                   pill="Master data" :light="$edit ? 'Edit' : 'Tambah'" bold="Jenis Servis"
                   desc="Nama jenis servis unik. Interval wajib lebih dari 0 hari dan biaya tidak boleh negatif (CHECK constraint)."
                   :back="route('jenis-servis.index')" back-label="Kembali ke Jenis Servis">
        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data jenis servis</h2>
            <x-field name="nama" label="Nama" :value="$jenisServis->nama" placeholder="Ganti Oli Mesin" required />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-field name="interval_hari" label="Interval (hari)" type="number" :value="$jenisServis->interval_hari" min="1" required />
                <x-field name="biaya_jasa_standar" label="Biaya Jasa Standar (Rp)" type="number" :value="$jenisServis->biaya_jasa_standar !== null ? (int) $jenisServis->biaya_jasa_standar : null" min="0" step="500" required />
            </div>
        </div>
    </x-form-layout>
</x-app-layout>
