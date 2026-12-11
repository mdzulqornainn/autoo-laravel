<section class="flex flex-col gap-6">
    <header>
        <h2 class="font-title text-title-lg text-ink">Ganti Password</h2>
        <p class="mt-1 font-body text-body-sm text-muted">Gunakan password yang panjang dan sulit ditebak.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="flex flex-col gap-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" value="Password Saat Ini" />
            <x-text-input id="current_password" name="current_password" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>
        <div>
            <x-input-label for="password" value="Password Baru" />
            <x-text-input id="password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Ulangi Password Baru" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>
        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>
            @if (session('status') === 'password-updated')
                <p class="font-body text-body-sm text-status-safe">Password berhasil diganti.</p>
            @endif
        </div>
    </form>
</section>
