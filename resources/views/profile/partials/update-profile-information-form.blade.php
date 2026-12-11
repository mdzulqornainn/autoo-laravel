<section class="flex flex-col gap-6">
    <header>
        <h2 class="font-title text-title-lg text-ink">Informasi Akun</h2>
        <p class="mt-1 font-body text-body-sm text-muted">Perbarui nama, email, dan nomor HP. Role: <span class="font-semibold capitalize">{{ $user->role }}</span></p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="flex flex-col gap-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="no_hp" value="No. HP" />
            <x-text-input id="no_hp" name="no_hp" type="text" :value="old('no_hp', $user->no_hp)" />
            <x-input-error :messages="$errors->get('no_hp')" />
        </div>
        <div><x-primary-button>Simpan</x-primary-button></div>
    </form>
</section>
