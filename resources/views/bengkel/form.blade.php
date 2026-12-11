@php($edit = $bengkel->exists)
<x-app-layout :title="$edit ? 'Edit Bengkel' : 'Tambah Bengkel'">
    <x-form-layout :action="$edit ? route('bengkel.update', $bengkel) : route('bengkel.store')" :method="$edit ? 'PUT' : 'POST'"
                   pill="Master data" :light="$edit ? 'Edit' : 'Tambah'" bold="Bengkel"
                   desc="Nomor telepon setiap bengkel harus unik."
                   :back="route('bengkel.index')" back-label="Kembali ke Data Bengkel">
        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data bengkel</h2>
            <x-field name="nama" label="Nama Bengkel" :value="$bengkel->nama" placeholder="AHASS Rajabasa" required />
            <x-field name="alamat" label="Alamat" :value="$bengkel->alamat" placeholder="Jl. Z.A. Pagar Alam No. 45" required />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-field name="no_telp" label="No. Telepon" :value="$bengkel->no_telp" placeholder="0721781122" required />
                <x-field name="kota" label="Kota" :value="$bengkel->kota" required />
            </div>
        </div>
    </x-form-layout>
</x-app-layout>
