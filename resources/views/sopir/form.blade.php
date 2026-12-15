@php($edit = $sopir->exists)
<x-app-layout :title="$edit ? 'Edit Sopir' : 'Tambah Sopir'">
    <x-form-layout :action="$edit ? route('sopir.update', $sopir) : route('sopir.store')" :method="$edit ? 'PUT' : 'POST'"
                   pill="Kelola data" :light="$edit ? 'Edit' : 'Tambah'" bold="Akun Sopir"
                   desc="Email harus unik. Saat edit, kosongkan password bila tidak ingin menggantinya."
                   :back="route('sopir.index')" back-label="Kembali ke Akun Sopir">
        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Data akun</h2>
            <x-field name="name" label="Nama Lengkap" :value="$sopir->name" required />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-field name="email" label="Email" type="email" :value="$sopir->email" required />
                <x-field name="no_hp" label="No. HP" :value="$sopir->no_hp" placeholder="0812xxxxxxxx" />
            </div>
            <label class="flex items-center gap-2.5">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $sopir->aktif)) class="h-4 w-4 rounded-sm border-outline text-primary focus:ring-primary/30">
                <span class="font-body text-body-md text-ink">Akun aktif (boleh login)</span>
            </label>
        </div>
        <div class="flex flex-col gap-5">
            <h2 class="font-label text-label-md uppercase tracking-wider text-muted">Password</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-field name="password" label="Password" type="password" autocomplete="new-password" :help="$edit ? 'Kosongkan bila tidak diganti.' : 'Minimal 8 karakter.'" />
                <x-field name="password_confirmation" label="Ulangi Password" type="password" autocomplete="new-password" />
            </div>
        </div>
    </x-form-layout>
</x-app-layout>
